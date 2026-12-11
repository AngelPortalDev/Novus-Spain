<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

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

    public function show()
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

        return response()->view('novus.campaign-signup', compact('options'), $options || session('campaign_submitted') ? 200 : 503);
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
            $response = $this->api()?->post(config('erp.campaign_url'), $data);
            if ($response?->status() === 201 && $response->json('status') === 'success') {
                return redirect()->route('campaign-signup')->with('campaign_submitted', true);
            }
            if ($response?->status() === 422 && is_array($response->json('errors'))) {
                return back()->withErrors($response->json('errors'))->withInput();
            }
        } catch (ConnectionException $exception) {
            // Do not retry POST: ERP may already have saved the registration.
        }

        return back()->withErrors(['registration' => 'We could not confirm your registration. Please contact us before submitting again.'])->withInput();
    }
}
