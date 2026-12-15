<!DOCTYPE html>
<html lang="{{ $pageLanguage ?? str_replace('_', '-', app()->getLocale()) }}" class="no-js" dir="{{ $dir ?? 'ltr' }}">
<head>
    @php
        $novusSeoPages = config('novus-seo.pages', []);
        $novusSeoPage = $novusSeoPages[request()->path()] ?? null;
    @endphp

    @include($partials . 'style')

    <meta property="og:image" content="https://www.novuseducation.es/assets/images/logo/logo__two.svg">
    <meta name="twitter:image" content="https://www.novuseducation.es/assets/images/logo/logo__two.svg">
    <!-- SEO Protection for Non-Production Site -->
    @if ( !app()->environment("production") )
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
    @endif

    @if ($novusSeoPage)
        @include('Frontend.Partials.elements.social-meta', [
            'novusSeoPage' => $novusSeoPage,
        ])
    @endif

    @yield('css')
    <link rel="stylesheet" href="{{ asset('assets/css/paterna.css') }}">
</head>
<body class="{{ $body_class ?? '' }}">
    @yield('content')
    @unless (request()->routeIs('cursos-de-ingles-en-paterna', 'learn-spanish-in-paterna'))
        @include('Frontend.Partials.components.paterna-popup')
    @endunless

    @include($partials . 'scripts')
    @yield('script')
</body>
</html>
