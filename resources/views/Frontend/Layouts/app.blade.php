<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js" dir="{{ $dir ?? 'ltr' }}">
<head>
    @php
        $novusSeoPages = config('novus-seo.pages', []);
        $novusSeoPage = $novusSeoPages[request()->path()] ?? null;
    @endphp

    @include($partials . 'style')

    <meta property="og:image" content="https://www.novuseducation.es/assets/images/logo/logo__two.svg">
    <meta name="twitter:image" content="https://www.novuseducation.es/assets/images/logo/logo__two.svg">

    @if ($novusSeoPage)
        @include('Frontend.Partials.elements.social-meta', [
            'novusSeoPage' => $novusSeoPage,
        ])
    @endif

    @yield('css')
</head>
<body class="{{ $body_class ?? '' }}">
    @yield('content')

    @include($partials . 'scripts')
    @yield('script')
</body>
</html>