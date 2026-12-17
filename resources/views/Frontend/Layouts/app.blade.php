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

    @if (request()->getHost() === 'www.novuseducation.es')
        <!-- Meta Pixel Code -->
        <script>
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '1149818187947209');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1149818187947209&ev=PageView&noscript=1"
            alt=""></noscript>
        <!-- End Meta Pixel Code -->
    @endif
</head>
<body class="{{ $body_class ?? '' }}">
    @yield('content')
    @if (request()->routeIs('index', 'cursos-en-paterna', 'cursos-de-ingles-en-paterna', 'learn-spanish-in-paterna', 'empresas'))
        @include('Frontend.Partials.components.paterna-popup')
    @endif

    @include($partials . 'scripts')
    @yield('script')
</body>
</html>
