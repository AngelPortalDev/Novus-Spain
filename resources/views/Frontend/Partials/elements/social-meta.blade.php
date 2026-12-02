@php
    $siteName = config('novus-seo.site_name');
    $baseUrl = config('novus-seo.base_url');
    $canonicalUrl = $baseUrl . '/' . trim(request()->path(), '/');
    $imagePath = $novusSeoPage['image'] ?? config('novus-seo.default_image');
    $imageUrl = $baseUrl . '/' . ltrim($imagePath, '/');
@endphp

<title>{{ $novusSeoPage['title'] }}</title>
<meta name="description" content="{{ $novusSeoPage['description'] }}">
@if (!empty($novusSeoPage['keywords']))
    <meta name="keywords" content="{{ $novusSeoPage['keywords'] }}">
@endif
<link rel="canonical" href="{{ $canonicalUrl }}">

<meta property="og:title" content="{{ $novusSeoPage['title'] }}">
<meta property="og:description" content="{{ $novusSeoPage['description'] }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $imageUrl }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $siteName }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $novusSeoPage['title'] }}">
<meta name="twitter:description" content="{{ $novusSeoPage['description'] }}">
<meta name="twitter:image" content="{{ $imageUrl }}">
