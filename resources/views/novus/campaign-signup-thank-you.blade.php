<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank You | Novus Education</title>
    <meta name="description" content="Thank you for registering for your free level test with Novus Education.">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/fav.svg') }}">
    <link rel="stylesheet" href="{{ asset('campaign/crm/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('campaign/crm/assets/css/style.css') }}">
    @if (request()->getHost() === 'www.novuseducation.es')
        <!-- Meta Pixel Code -->
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);
            t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}
            (window, document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '1149818187947209');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none" alt=""
            src="https://www.facebook.com/tr?id=1149818187947209&ev=PageView&noscript=1"></noscript>
    @endif
    <style>
        .campaign-thank-you { min-height: 100vh; display: grid; place-items: center; padding: 32px 18px; background: #101b4d; }
        .campaign-thank-you-card { width: min(680px, 100%); padding: clamp(36px, 7vw, 72px); border-radius: 8px; background: #fff; text-align: center; box-shadow: 0 24px 70px #050a2c66; }
        .campaign-thank-you-card img { width: min(180px, 55%); margin-bottom: 32px; }
        .campaign-thank-you-card h1 { margin-bottom: 16px; color: #15263d; }
        .campaign-thank-you-card p { margin: 0 auto; max-width: 480px; color: #4e5d72; font-size: 1.1rem; line-height: 1.6; }
    </style>
</head>
<body>
    <main class="campaign-thank-you">
        <section class="campaign-thank-you-card" aria-labelledby="thank-you-title">
            <img src="{{ asset('campaign/crm/assets/img/authentication/Novus-Logo.png') }}" alt="Novus Education">
            <h1 id="thank-you-title">You’re all set!</h1>
            <p>Thank you for signing up for your free level test. Our team will contact you shortly with more information.</p>
        </section>
    </main>
</body>
</html>
