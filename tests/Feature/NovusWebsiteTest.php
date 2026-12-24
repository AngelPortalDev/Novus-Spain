<?php

namespace Tests\Feature;

use App\Http\Controllers\NovusController;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NovusWebsiteTest extends TestCase
{
    public function test_all_school_and_programmeme_pages_render(): void
    {
        $paths = array_merge(['/', '/programmemes', '/english-school'], array_map(fn ($key) => '/'.$key, array_keys(config('novus.pages'))), array_map(fn ($key) => '/'.$key, array_keys(config('novus.categories'))));
        foreach (NovusController::programmemes() as $item) {
            $paths[] = '/'.$item['category'].'/'.$item['slug'];
        }
        foreach (array_keys(config('novus.english')) as $slug) {
            $paths[] = '/english-school/'.$slug;
        }
        foreach ($paths as $path) {
            $this->get($path)->assertOk()->assertSee('Novus Education')->assertDontSee('Unipix')->assertDontSee('info@ascenciamalta')->assertDontSee('MQF');
        }
    }

    public function test_search_and_category_filters_work_together(): void
    {
        $this->get('/masters-degrees?q=entrepreneurship')->assertOk()->assertSee('1 programmeme')->assertSee('MA in Entrepreneurship')->assertDontSee('MBA in Leadership Excellence');
        $this->get('/programmemes?q=zzzzzz')->assertOk()->assertSee('No programmes found');
        $this->get('/masters-degrees/not-a-course')->assertNotFound();
        $this->get('/english-school/not-a-course')->assertNotFound();
        $this->get('/not-a-page')->assertNotFound();
        $this->get('/admission')->assertOk()->assertSee('rts-breadcrumb')->assertDontSee('novus.css');
        $this->get('/')->assertOk()->assertSee('banner v__2')->assertSee('swiper-wrapper')->assertDontSee('ns-home-hero');
    }

    public function test_spanish_diploma_uses_the_new_url_and_branding(): void
    {
        $diplomaPath = '/novus-diploma-in-spanish';

        $this->get('/')
            ->assertOk()
            ->assertSee('Learn English or Spanish in Valencia')
            ->assertSee('NOVUS Diploma in Spanish')
            ->assertSee('Spanish Year Packages')
            ->assertSee('Spanish & Career Programme')
            ->assertSee('href="' . url($diplomaPath) . '"', false);

        $this->get('/diploma-in-spanish')
            ->assertStatus(301)
            ->assertRedirect($diplomaPath);

        $this->get($diplomaPath)
            ->assertOk()
            ->assertSee('NOVUS Diploma in Spanish | Study in Valencia')
            ->assertSee('rel="canonical" href="' . config('novus-seo.base_url') . $diplomaPath . '"', false);
    }

    public function test_foundation_programme_uses_the_new_name_and_redirects_legacy_urls(): void
    {
        $this->get('/bachelors-degree-pathway')
            ->assertStatus(301)
            ->assertRedirect('/foundation-programme');

        $this->get('/university-pathway')
            ->assertStatus(301)
            ->assertRedirect('/foundation-programme');

        $this->get('/foundation-programme')
            ->assertOk()
            ->assertSee('Foundation Programme')
            ->assertDontSee("Bachelor's Degree Pathway")
            ->assertSee('subject=Foundation%20Programme%20-%20fees%20and%20dates', false);
    }

    public function test_spanish_career_programme_shows_all_modules_and_awards(): void
    {
        $this->get('/spanish-career-programme')
            ->assertOk()
            ->assertSee('Digital Marketing &amp; Social Media', false)
            ->assertSee('Office &amp; Business Administration', false)
            ->assertSee('Guest Relations &amp; Destination Experience', false)
            ->assertSee('Module Certificate', false)
            ->assertSee('NOVUS Diploma in Tourism Business Operations', false);
    }

    public function test_enquiry_is_validated_and_saved_encrypted_without_email(): void
    {
        Storage::fake('local');
        $this->post('/enquiries', [])->assertSessionHasErrors(['name', 'email', 'message', 'consent']);
        $this->assertSame([], Storage::disk('local')->allFiles('novus-enquiries'));
        $payload = ['name' => 'Test Student', 'email' => 'student@example.test', 'message' => 'Please tell me about programme availability.', 'consent' => '1', 'programmeme' => NovusController::programmemes()[0]['title']];
        $this->from('/study-with-us')->post('/enquiries', $payload)->assertRedirect('/study-with-us')->assertSessionHas('enquiry_reference');
        $files = Storage::disk('local')->allFiles('novus-enquiries');
        $this->assertCount(1, $files);
        $encrypted = Storage::disk('local')->get($files[0]);
        $this->assertStringNotContainsString('student@example.test', $encrypted);
        $saved = json_decode(Crypt::decryptString($encrypted), true);
        $this->assertSame($payload['email'], $saved['enquiry']['email']);
        $this->post('/enquiries', array_merge($payload, ['programmeme' => 'Invented course']))->assertSessionHasErrors('programmeme');
        $this->post('/enquiries', array_merge($payload, ['website' => 'spam']))->assertSessionHasErrors('website');
        $this->assertCount(1, Storage::disk('local')->allFiles('novus-enquiries'));
    }
}
