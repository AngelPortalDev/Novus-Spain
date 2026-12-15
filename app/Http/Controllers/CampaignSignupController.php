<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CampaignSignupController extends Controller
{
    private function api()
    {
        $url = config('erp.campaign_url');
        $key = config('erp.campaign_key');
        if (! $url || ! $key || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }
        // Permit HTTP only for local development on a loopback address.
        if (parse_url($url, PHP_URL_SCHEME) !== 'https'
            && ! (app()->environment('local', 'testing') && in_array(parse_url($url, PHP_URL_HOST), ['localhost', '127.0.0.1', '::1'], true))) {
            return null;
        }

        return Http::acceptJson()->asJson()->withToken($key)
            ->connectTimeout(5)->timeout(30)->withoutRedirecting();
    }

    public function show(Request $request)
    {
        $options = null;
        try {
            $response = $this->api()?->get(config('erp.campaign_url'));
            if ($response?->successful()) {
                $data = $response->json();
                if (is_array($data) && isset($data['courses'], $data['mobile_codes'], $data['test_dates'], $data['class_times'])) {
                    $options = $data;
                }
            }
        } catch (ConnectionException $exception) {
            // Show a recoverable message without exposing credentials or ERP internals.
        }

        $campaign = $this->campaignContext($request);
        $selectedCourse = $request->query('course');
        if (isset($campaign['campaign_audience']) && is_string($selectedCourse)) {
            $labels = config("paterna.pages.{$campaign['campaign_audience']}.courses")[$selectedCourse]['erp_labels'] ?? [];
            $availableCourses = collect($options['courses'] ?? []);
            $selectedCourse = $availableCourses->first(function ($course) use ($labels) {
                $parts = preg_split('~\s*/\s*|\r?\n~', $course);

                return collect($parts)->contains(fn ($part) => in_array(
                    Str::lower(Str::ascii(trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $part)))),
                    array_map(fn ($label) => Str::lower(Str::ascii($label)), $labels),
                    true
                ));
            });

            // Keep direct ERP values working as well as the Paterna course slugs.
            $selectedCourse ??= $availableCourses->first(fn ($course) => $course === $request->query('course'));
        }

        return response()->view('novus.campaign-signup', compact('options', 'campaign', 'selectedCourse'), $options || session('campaign_submitted') ? 200 : 503);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['required', 'string', 'max:20'],
            'country_code' => ['required', 'string', 'max:10'],
            'course' => ['required', 'string', 'max:255'],
            'test_date' => ['required', 'string', 'max:100'],
            'preferred_class_time' => ['required', 'in:morning,afternoon,evening'],
        ]);

        try {
<<<<<<< Updated upstream
            $campaign = $this->campaignContext($request);
            $response = $this->api()?->post(config('erp.campaign_url'), $data + $campaign);
            if ($response?->successful() && $response->json('status') === 'success') {
                return redirect()->route('campaign-signup', $campaign)
                    ->with('campaign_submitted', true)
                    ->with('campaign_conversion', $campaign + ['course' => $data['course']]);
=======
            $response = $this->api()?->post(config('erp.campaign_url'), $data);
            if ($response?->status() === 201 && $response->json('status') === 'success') {
                return redirect()->route('campaign-signup.thank-you');
>>>>>>> Stashed changes
            }
            if ($response?->status() === 422 && is_array($response->json('errors'))) {
                return back()->withErrors($response->json('errors'))->withInput();
            }

            Log::warning('Campaign signup ERP request was not accepted', [
                'status' => $response?->status(),
                'body' => $response?->body(),
            ]);
        } catch (ConnectionException $exception) {
            Log::warning('Campaign signup ERP request failed to connect', [
                'message' => $exception->getMessage(),
            ]);
            // Do not retry POST: ERP may already have saved the registration.
        }

        return back()->withErrors(['registration' => 'We could not confirm your registration. Please contact us before submitting again.'])->withInput();
    }

    private function campaignContext(Request $request): array
    {
        $audience = $request->query('campaign_audience');
        if (! in_array($audience, array_keys(config('paterna.pages')), true)) {
            return [];
        }

        return ['campaign_audience' => $audience] + array_filter(
            $request->query(),
            fn ($value, $key) => in_array($key, config('paterna.utm_fields'), true)
                && is_string($value) && strlen($value) <= 255 && $value !== '',
            ARRAY_FILTER_USE_BOTH
        );
    }
}
