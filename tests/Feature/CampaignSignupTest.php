<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CampaignSignupTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['erp.campaign_url' => 'https://erp.example/crm/api/campaign-student-signup/', 'erp.campaign_key' => 'private-test-key']);
        Http::preventStrayRequests();
    }

    private function data(): array
    {
        return ['first_name' => 'Maria', 'last_name' => 'Garcia', 'email' => 'maria@example.com', 'phone' => '600000000', 'country_code' => '+34', 'course' => 'English', 'test_date' => 'Thursday 14 January, 18:30', 'preferred_class_time' => 'morning'];
    }

    public function test_form_uses_erp_options_without_exposing_key(): void
    {
        Http::fake(['*' => Http::response(['courses' => ['English'], 'mobile_codes' => [['country_code' => '+34', 'country_name' => 'Spain', 'country_flag' => 'es.png']], 'class_times' => ['morning'], 'test_dates' => ['Thursday 14 January, 18:30']])]);
        $this->get('/campaign-student-signup')->assertOk()->assertSee('Registro gratuito')->assertSee('English')->assertDontSee('private-test-key');
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer private-test-key'));
    }

    public function test_success_is_only_shown_after_erp_confirms_save(): void
    {
        Http::fake(['*' => Http::response(['status' => 'success'], 201)]);
        $this->post('/campaign-student-signup', $this->data())->assertRedirect(route('campaign-signup'))->assertSessionHas('campaign_submitted', true);
        Http::assertSent(fn ($request) => $request->method() === 'POST' && $request['email'] === 'maria@example.com' && $request->hasHeader('Authorization', 'Bearer private-test-key'));
    }

    public function test_paterna_landing_preserves_utm_and_preselects_erp_course(): void
    {
        $label = 'Inglés + conversación / English + Conversation (3 days a week)';
        Http::fake(['*' => Http::response([
            'courses' => ['English Conversation', $label],
            'mobile_codes' => [],
            'class_times' => ['morning'],
            'test_dates' => ['Thursday 14 January, 18:30'],
        ])]);

        $query = [
            'course' => 'english-with-conversation',
            'campaign_audience' => 'english',
            'utm_source' => 'ads',
            'utm_campaign' => 'paterna-english',
        ];
        $signup = route('campaign-signup', $query);

        $this->get('/cursos-de-ingles-en-paterna?utm_source=ads')
            ->assertOk()->assertSee('Cursos de inglés en Paterna')->assertSee($signup);
        $this->get($signup)->assertOk()->assertSeeInOrder(['value="'.$label.'"', 'selected', $label], false);
        $this->get('/learn-spanish-in-paterna')
            ->assertOk()->assertSee('Spanish for International Residents')->assertDontSee('Inglés por niveles');
    }

    public function test_success_carries_paterna_attribution_to_the_conversion_event(): void
    {
        Http::fake(['*' => Http::response(['status' => 'success'], 201)]);
        $campaign = ['campaign_audience' => 'spanish', 'utm_source' => 'ads', 'utm_campaign' => 'paterna-spanish'];
        $data = array_replace($this->data(), ['course' => 'Spanish for International Residents']);

        $this->post(route('campaign-signup.submit', $campaign), $data)
            ->assertRedirect(route('campaign-signup', $campaign))
            ->assertSessionHas('campaign_conversion', $campaign + ['course' => $data['course']]);
        Http::assertSent(fn ($request) => $request['utm_campaign'] === 'paterna-spanish');
        $this->get(route('campaign-signup', $campaign))->assertOk()->assertSee('paterna_level_test_signup');
    }

    public function test_erp_validation_errors_and_input_are_preserved(): void
    {
        Http::fake(['*' => Http::response(['errors' => ['email' => 'This email address is already registered.']], 422)]);
        $this->from('/campaign-student-signup')->post('/campaign-student-signup', $this->data())->assertSessionHasErrors('email')->assertSessionHasInput('first_name', 'Maria')->assertSessionMissing('campaign_submitted');
    }

    public function test_outage_does_not_claim_success(): void
    {
        Http::fake(['*' => Http::response([], 503)]);
        $this->post('/campaign-student-signup', $this->data())->assertSessionHasErrors('registration')->assertSessionMissing('campaign_submitted');
        $this->get('/campaign-student-signup')->assertStatus(503)->assertSee('temporarily unavailable');
    }

    public function test_missing_key_disables_requests(): void
    {
        config(['erp.campaign_key' => '']);
        $this->get('/campaign-student-signup')->assertStatus(503);
        Http::assertNothingSent();
    }
}
