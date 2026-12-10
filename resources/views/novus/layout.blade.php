<!DOCTYPE html>
<html lang="en" class="no-js" dir="ltr">
<head>
    @include($partials . 'style')
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="noindex, nofollow">
</head>
<body>
    @include($header . 'header-two')
    <main id="main">@yield('content')</main>
    @include($footer . 'footer__default', ['class' => 'v__1'])
    @include($partials . 'scripts')
</body>
</html>
