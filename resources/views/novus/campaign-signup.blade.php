<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campaign Student Sign-up | Novus Education</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/fav.svg') }}">
    <link rel="stylesheet" href="{{ asset('campaign/crm/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('campaign/crm/assets/css/style.css') }}">
    <link rel="stylesheet"
        href="{{ asset('campaign/crm/assets/plugins/choices.js/public/assets/styles/choices.min.css') }}">
    <script src="{{ asset('campaign/crm/assets/plugins/choices.js/public/assets/scripts/choices.min.js') }}"></script>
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

<body class="account-page bg-white">
    <div class="main-wrapper">
        <style>
            .campaign-page {
                --red: #c80a1e;
                --dark: #15263d;
                min-height: 100vh;
                padding: 38px 18px 64px;
                background: radial-gradient(circle at 12% 8%, rgba(200, 10, 30, .12), transparent 28%), linear-gradient(135deg, #fff, #fff8f8 48%, #f5f8fc)
            }

            .campaign-shell {
                max-width: 1120px;
                margin: auto;
                overflow: hidden;
                border-radius: 28px;
                background: #fff;
                box-shadow: 0 24px 70px rgba(21, 38, 61, .15)
            }

            .campaign-hero {
                position: relative;
                overflow: hidden;
                padding: 42px 48px 44px;
                color: #fff;
                background: linear-gradient(120deg, #920717, #c80a1e 58%, #e33c4e)
            }

            .campaign-hero:after,
            .campaign-hero:before {
                content: "";
                position: absolute;
                border: 1px solid rgba(255, 255, 255, .16);
                border-radius: 50%
            }

            .campaign-hero:before {
                width: 360px;
                height: 360px;
                right: -90px;
                top: -210px
            }

            .campaign-hero:after {
                width: 260px;
                height: 260px;
                right: 70px;
                bottom: -220px
            }

            .campaign-logo {
                position: relative;
                z-index: 1;
                width: 178px;
                object-fit: contain;
                object-position: left center;
                margin-bottom: 36px;
                filter: brightness(0) invert(1)
            }

            .campaign-kicker {
                position: relative;
                z-index: 1;
                margin: 0 0 10px;
                font-size: 12px;
                font-weight: 800;
                letter-spacing: .18em;
                text-transform: uppercase;
                opacity: .8
            }

            .campaign-hero h1 {
                position: relative;
                z-index: 1;
                max-width: 620px;
                margin: 0 0 14px;
                color: #fff;
                font-size: clamp(2.1rem, 4vw, 3.7rem);
                font-weight: 800;
                letter-spacing: -.04em;
                line-height: 1.04
            }

            .campaign-hero p {
                position: relative;
                z-index: 1;
                max-width: 610px;
                margin: 0;
                color: rgba(255, 255, 255, .86);
                font-size: 1.04rem;
                line-height: 1.65
            }

            .campaign-body {
                display: grid;
                grid-template-columns: minmax(0, 1.2fr) minmax(260px, .8fr)
            }

            .campaign-form-wrap {
                padding: 42px 48px 48px
            }

            .campaign-section-label {
                display: flex;
                align-items: center;
                gap: 12px;
                margin: 0 0 24px;
                color: var(--dark);
                font-weight: 800
            }

            .campaign-section-label span {
                display: grid;
                place-items: center;
                width: 30px;
                height: 30px;
                border-radius: 50%;
                color: #fff;
                background: var(--red);
                font-size: 13px
            }

            .campaign-field {
                margin-bottom: 19px
            }

            .campaign-field label {
                display: block;
                margin-bottom: 8px;
                color: var(--dark);
                font-size: 13px;
                font-weight: 750
            }

            .campaign-field label em {
                color: var(--red);
                font-style: normal
            }

            .campaign-field .form-control,
            .campaign-field .form-select {
                min-height: 52px;
                padding: 13px 15px;
                border: 1px solid #e3e7ee;
                border-radius: 12px;
                color: var(--dark);
                background: #fbfcfe;
                box-shadow: none;
                transition: .2s
            }

            .campaign-field .form-control:focus,
            .campaign-field .form-select:focus {
                border-color: var(--red);
                background: #fff;
                box-shadow: 0 0 0 4px rgba(200, 10, 30, .11)
            }

            .campaign-field .invalid-feedback {
                display: block;
                margin-top: 6px;
                font-size: 12px
            }

            .campaign-submit {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 20px;
                margin-top: 28px
            }

            .campaign-submit small {
                color: #667085;
                line-height: 1.4
            }

            .campaign-button {
                border: 0;
                border-radius: 12px;
                padding: 14px 24px;
                color: #fff;
                background: linear-gradient(135deg, var(--red), #e33548);
                box-shadow: 0 10px 20px rgba(200, 10, 30, .22);
                font-weight: 600;
                transition: transform .2s, box-shadow .2s
            }

            .campaign-button:hover {
                color: #fff;
                transform: translateY(-2px);
                box-shadow: 0 14px 26px rgba(200, 10, 30, .3)
            }

            .campaign-aside {
                padding: 42px 34px;
                color: #fff;
                background: var(--dark)
            }

            .campaign-aside h2 {
                color: #fff;
                font-size: 1.45rem;
                font-weight: 800
            }

            .campaign-aside p {
                color: rgba(255, 255, 255, .7);
                line-height: 1.6
            }

            .campaign-benefit {
                display: flex;
                gap: 13px;
                margin-top: 25px
            }

            .campaign-benefit-icon {
                flex: 0 0 34px;
                display: grid;
                place-items: center;
                width: 34px;
                height: 34px;
                border-radius: 10px;
                color: #fff;
                background: rgba(255, 255, 255, .12)
            }

            .campaign-benefit strong {
                display: block;
                margin-bottom: 3px;
                font-size: 14px
            }

            .campaign-benefit span {
                display: block;
                color: rgba(255, 255, 255, .62);
                font-size: 12px;
                line-height: 1.45
            }

            .campaign-success {
                padding: 36px;
                border: 1px solid #b7e4ca;
                border-radius: 16px;
                color: #145c32;
                background: #effaf3
            }

            @media(max-width:800px) {
                .campaign-body {
                    grid-template-columns: 1fr
                }

                .campaign-aside {
                    padding: 30px 28px
                }

                .campaign-hero,
                .campaign-form-wrap {
                    padding-left: 28px;
                    padding-right: 28px
                }
            }

            @media(max-width:500px) {
                .campaign-page {
                    padding: 0
                }

                .campaign-shell {
                    border-radius: 0
                }

                .campaign-hero {
                    padding-top: 32px
                }

                .campaign-logo {
                    margin-bottom: 25px
                }

                .campaign-submit {
                    align-items: stretch;
                    flex-direction: column
                }

                .campaign-button {
                    width: 100%
                }
            }

            /* Formal campaign presentation */
            .campaign-page {
                min-height: 100vh;
                padding: 40px 20px;
                background-image: linear-gradient(rgba(10, 18, 48, .22), rgba(10, 18, 48, .34)), url("{{ asset('campaign/assets/img/authentication/novus-campaign-bg.webp') }}");
                background-position: center;
                background-size: cover;
                background-repeat: no-repeat;
            }

            .campaign-shell {
                max-width: 1040px;
                border: 1px solid #e4e7ec;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(21, 38, 61, .08)
            }

            .campaign-hero {
                padding: 34px 44px 36px;
                background: var(--red, #c80a1e)
            }

            .campaign-hero:after,
            .campaign-hero:before {
                display: none
            }

            .campaign-logo {
                width: 160px;
                height: auto;
                margin-bottom: 30px
            }

            .campaign-kicker {
                margin-bottom: 8px;
                font-size: 11px;
                letter-spacing: .14em
            }

            .campaign-hero h1 {
                max-width: 700px;
                margin-bottom: 10px;
                font-size: clamp(1.9rem, 3.5vw, 2.8rem);
                letter-spacing: -.025em
            }

            .campaign-hero p {
                max-width: 650px;
                font-size: .98rem;
                line-height: 1.55
            }

            .campaign-form-wrap {
                padding: 38px 44px 42px
            }

            .campaign-section-label {
                margin-bottom: 20px;
                font-size: 15px
            }

            .campaign-section-label span {
                width: 32px;
                height: 32px;
                font-size: 15px;
                font-weight: 600;
            }

            .campaign-field {
                margin-bottom: 16px
            }

            .campaign-field label {
                font-size: 13px;
                letter-spacing: .01em
            }

            .campaign-field label small,
            .campaign-section-label small {
                margin-left: 5px;
                color: #667085;
                font-size: .82em;
                font-weight: 500;
                letter-spacing: 0;
            }

            .campaign-field label small::before,
            .campaign-section-label small::before {
                content: "/";
                margin-right: 5px;
                color: #a9a9a9;
                font-weight: 700;
            }

            .campaign-hero h1 small {
                display: inline-block;
                margin-top: 8px;
                color: #667085;
                font-size: .62em;
                font-weight: 600;
                letter-spacing: 0;
            }

                {
                % comment %
            }

            .campaign-hero h1 small::before {
                content: "/ ";
                color: #c80a1e;
            }

                {
                % endcomment %
            }

            .campaign-field .form-control,
            .campaign-field .form-select {
                min-height: 48px;
                border-radius: 6px;
                background: #fff
            }

            .campaign-button {
                border-radius: 6px;
                padding: 12px 21px;
                box-shadow: none;
                font-size: 13px
            }

            .campaign-button:hover {
                box-shadow: 0 5px 12px rgba(200, 10, 30, .2)
            }

            .campaign-aside {
                padding: 38px 32px;
                background: #f8f9fb;
                border-left: 1px solid #e4e7ec;
                color: var(--dark)
            }

            .campaign-aside h2 {
                color: var(--dark);
                font-size: 1.25rem
            }

            .campaign-aside p {
                color: #667085;
                font-size: 13px
            }

            .campaign-benefit {
                margin-top: 22px
            }

            .campaign-benefit-icon {
                color: var(--red);
                background: #fbeaec
            }

            .campaign-benefit strong {
                color: var(--dark);
                font-size: 13px
            }

            .campaign-benefit span {
                color: #667085
            }

            .campaign-success {
                border-radius: 8px
            }

            /* Compact form-only layout */
            .campaign-page {
                /* padding: 32px 20px 56px; */
                background-color: rgba(245, 246, 248, .18)
            }

            .campaign-shell {
                max-width: 780px;
                border-radius: 8px;
                overflow: visible
            }

            .campaign-hero {
                padding: 30px 42px 26px;
                background: #fff;
                border-bottom: 1px solid #e4e7ec
            }

            .campaign-logo {
                width: 165px;
                margin-bottom: 20px;
                filter: none
            }

            .campaign-kicker {
                margin: 0;
                color: #c80a1e;
                font-size: 11px;
                letter-spacing: .12em
            }

            .campaign-hero h1 {
                margin: 7px 0 8px;
                color: #15263d;
                font-size: 1.6rem;
                letter-spacing: -.02em
            }

            .campaign-hero p {
                color: #667085;
                font-size: .9rem;
                line-height: 1.5
            }

            .campaign-form-wrap {
                padding: 32px 42px 38px
            }

            .campaign-body {
                display: block
            }

            .campaign-aside {
                display: none
            }

            @media(max-width:500px) {
                .campaign-page {
                    padding: 0 0 30px
                }

                .campaign-shell {
                    border-radius: 0;
                    overflow: visible
                }

                .campaign-hero,
                .campaign-form-wrap {
                    padding-left: 24px;
                    padding-right: 24px
                }
            }

            .campaign-phone-group {
                display: flex;
                align-items: stretch;
                gap: 8px;
                width: 100%;
            }

            .campaign-phone-code {
                flex: 0 0 145px;
                width: 145px;
                max-width: none !important;
            }

            .campaign-phone-group .choices {
                flex: 0 0 145px;
                width: 145px;
                margin: 0;
            }

            .campaign-phone-group .choices__inner {
                min-height: 48px;
                height: 48px;
                padding: 7px 28px 7px 12px;
                border: 1px solid #e3e7ee;
                border-radius: 6px;
                background: #fff;
                font-size: 13px;
            }

            .campaign-phone-group .choices.is-focused .choices__inner,
            .campaign-phone-group .choices.is-open .choices__inner {
                border-color: #c80a1e;
                box-shadow: 0 0 0 4px rgba(200, 10, 30, .11);
            }

            .campaign-phone-group .choices__list--dropdown {
                z-index: 20;
                width: 260px;
            }

            .campaign-phone-group .choices__list--dropdown .choices__input {
                min-height: 38px;
                margin: 8px;
                width: calc(100% - 16px);
                border: 1px solid #e3e7ee;
                border-radius: 5px;
            }

            .campaign-phone-number {
                min-width: 0;
                flex: 1;
            }

            .campaign-phone-group .form-control,
            .campaign-phone-group .form-select {
                height: 48px;
                min-height: 48px;
            }

            .campaign-phone-group .form-select {
                padding-right: 28px;
                font-size: 13px;
            }

            @media(max-width:420px) {
                .campaign-phone-group {
                    gap: 6px;
                }

                .campaign-phone-code,
                .campaign-phone-group .choices {
                    flex-basis: 132px;
                    width: 132px;
                }
            }

            .campaign-phone-group .choices {
                margin: 0 !important;
                align-self: stretch;
            }

            .campaign-phone-group .choices[data-type*=select-one] .choices__inner {
                display: flex;
                align-items: center;
                height: 48px;
                min-height: 48px;
                padding: 0 26px 0 10px;
                box-sizing: border-box;
            }

            .campaign-phone-group .choices__list--single {
                padding: 0;
                width: 100%;
            }

            .campaign-phone-group .choices__item[data-item],
            .campaign-phone-group .choices__list--single .choices__item {
                display: flex;
                align-items: center;
                gap: 7px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                margin: 0;
            }

            .campaign-phone-group .choices__list--dropdown {
                width: min(300px, calc(100vw - 64px));
            }

            .campaign-phone-group .choices__list--dropdown .choices__list {
                max-height: 220px;
            }

            .campaign-phone-group .choices__list--dropdown .choices__item {
                white-space: normal;
                padding: 10px 12px;
            }

            .campaign-phone-group .campaign-phone-number {
                margin: 0;
                height: 48px;
                align-self: stretch;
            }

            .campaign-country-flag {
                width: 20px;
                height: 14px;
                object-fit: cover;
                flex-shrink: 0;
                vertical-align: middle;
                margin-right: 6px;
            }

            #course+.choices {
                width: 100%;
                margin: 0;
            }

            #course+.choices .choices__inner {
                min-height: 48px;
                height: 48px;
                padding: 7px 34px 7px 15px;
                border: 1px solid #e3e7ee;
                border-radius: 6px;
                background: #fff;
            }

            #course+.choices.is-focused .choices__inner,
            #course+.choices.is-open .choices__inner {
                border-color: #c80a1e;
                box-shadow: 0 0 0 4px rgba(200, 10, 30, .11);
            }

            #course+.choices .choices__list--single {
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
                padding: 0;
                line-height: 32px;
            }

            #course+.choices .choices__list--dropdown {
                width: 100%;
                max-width: 100%;
                overflow: hidden;
            }

            #course+.choices .choices__list--dropdown .choices__item {
                white-space: normal;
                overflow-wrap: anywhere;
                padding: 10px 12px;
            }

            #test_date+.choices {
                width: 100%;
                margin: 0;
            }

            #test_date+.choices .choices__inner {
                min-height: 48px;
                height: 48px;
                padding: 7px 34px 7px 15px;
                border: 1px solid #e3e7ee;
                border-radius: 6px;
                background: #fff;
            }

            #test_date+.choices.is-focused .choices__inner,
            #test_date+.choices.is-open .choices__inner {
                border-color: #c80a1e;
                box-shadow: 0 0 0 4px rgba(200, 10, 30, .11);
            }

            #test_date+.choices .choices__list--single {
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
                padding: 0;
                line-height: 32px;
            }

            #test_date+.choices .choices__list--dropdown {
                width: 100%;
                max-width: 100%;
                max-height: 170px;
                overflow-x: hidden;
                overflow-y: auto !important;
            }

            #test_date+.choices .choices__list--dropdown .choices__list {
                max-height: none;
            }

            #test_date+.choices .choices__list--dropdown .choices__item {
                max-width: 100%;
                white-space: normal !important;
                overflow-wrap: anywhere;
                line-height: 1.35;
                padding: 10px 12px;
            }

            #preferred_class_time+.choices {
                width: 100%;
                margin: 0;
            }

            #preferred_class_time+.choices .choices__inner {
                min-height: 48px;
                height: 48px;
                padding: 7px 34px 7px 15px;
                border: 1px solid #e3e7ee;
                border-radius: 6px;
                background: #fff;
            }

            #preferred_class_time+.choices.is-focused .choices__inner,
            #preferred_class_time+.choices.is-open .choices__inner {
                border-color: #c80a1e;
                box-shadow: 0 0 0 4px rgba(200, 10, 30, .11);
            }

            #preferred_class_time+.choices .choices__list--single {
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
                padding: 0;
                line-height: 32px;
            }

            #preferred_class_time+.choices .choices__list--dropdown {
                width: 100%;
                max-width: 100%;
                max-height: 170px;
                overflow-x: hidden;
                overflow-y: auto !important;
            }

            #preferred_class_time+.choices .choices__list--dropdown .choices__list {
                max-height: none;
            }

            #preferred_class_time+.choices .choices__list--dropdown .choices__item {
                max-width: 100%;
                white-space: normal !important;
                overflow-wrap: anywhere;
                line-height: 1.35;
                padding: 10px 12px;
            }

            /* Stable badge and section text wrapping on phone and tablet widths. */
            @media (max-width: 800px) {
                .campaign-page {
                    padding: 20px 12px 32px;
                }

                .campaign-shell {
                    width: 100%;
                    min-width: 0;
                }

                .campaign-form-wrap {
                    padding: 30px 26px 34px;
                }

                .campaign-body {
                    min-width: 0;
                }

                .campaign-section-label {
                    display: flex;
                    align-items: flex-start;
                    gap: 10px;
                    min-width: 0;
                }

                .campaign-section-label>span {
                    display: inline-flex;
                    flex: 0 0 32px;
                    width: 32px;
                    min-width: 32px;
                    height: 32px;
                    min-height: 32px;
                    align-items: center;
                    justify-content: center;
                    box-sizing: border-box;
                    padding: 0;
                    line-height: 1;
                    border-radius: 50%;
                }

                .campaign-section-label>div {
                    flex: 1 1 auto;
                    min-width: 0;
                    overflow-wrap: anywhere;
                }

                .campaign-section-label small {
                    display: inline;
                }

                .campaign-form-wrap .row {
                    --bs-gutter-x: 1rem;
                    margin-right: calc(-.5 * var(--bs-gutter-x));
                    margin-left: calc(-.5 * var(--bs-gutter-x));
                }

                .campaign-field {
                    min-width: 0;
                }

                .campaign-submit,
                .campaign-button {
                    max-width: 100%;
                }
            }

            @media (max-width: 500px) {
                .campaign-page {
                    padding: 0 0 24px;
                }

                .campaign-shell {
                    border-radius: 0;
                }

                .campaign-hero {
                    padding: 28px 20px 30px;
                }

                .campaign-form-wrap {
                    padding: 24px 24px 30px;
                }

                .campaign-logo {
                    max-width: 70%;
                    margin-bottom: 20px;
                }

                .campaign-hero h1 {
                    font-size: clamp(1.6rem, 7vw, 2rem);
                    overflow-wrap: anywhere;
                }

                .campaign-section-label {
                    margin-bottom: 18px;
                    gap: 9px;
                }

                .campaign-section-label>span {
                    flex-basis: 32px;
                }

                .campaign-section-label small {
                    font-size: .78em;
                }

                .campaign-field label {
                    overflow-wrap: anywhere;
                }

                .campaign-phone-group {
                    gap: 6px;
                }

                .campaign-phone-group>.choices {
                    flex: 0 0 132px;
                    width: 132px;
                }

                .campaign-phone-group .campaign-phone-number {
                    min-width: 0;
                    flex: 1 1 0;
                }
            }

            @media (max-width: 360px) {
                .campaign-form-wrap {
                    padding-right: 18px;
                    padding-left: 18px;
                }

                .campaign-phone-group>.choices {
                    flex-basis: 116px;
                    width: 116px;
                }
            }

            /* Keep Choices menus inside the narrow campaign card on phones. */
            @media (max-width: 600px) {
                .campaign-page {
                    overflow-x: clip;
                }

                .campaign-shell,
                .campaign-body,
                .campaign-form-wrap,
                .campaign-field,
                .campaign-field .row,
                .campaign-field [class*="col-"] {
                    min-width: 0;
                }

                .campaign-field .choices {
                    position: relative;
                    width: 100% !important;
                    max-width: 100%;
                    min-width: 0;
                }

                /* Choices wraps the select, so style the generated control itself. */
                .campaign-field:not(:has(.campaign-phone-group)) > .choices[data-type*=select-one] .choices__inner {
                    display: flex;
                    align-items: center;
                    height: 48px;
                    min-height: 48px;
                    padding: 0 34px 0 15px;
                    border: 1px solid #e3e7ee;
                    border-radius: 6px;
                    background: #fff;
                }
                .campaign-field:not(:has(.campaign-phone-group)) > .choices .choices__list--single {
                    display: flex;
                    align-items: center;
                    height: 100%;
                    width: 100%;
                    min-width: 0;
                    padding: 0;
                    line-height: normal;
                }
                .campaign-field:not(:has(.campaign-phone-group)) > .choices .choices__list--single .choices__item {
                    overflow: hidden;
                    white-space: nowrap;
                    text-overflow: ellipsis;
                    line-height: 1.4;
                }

                .campaign-field .choices__inner {
                    width: 100%;
                    min-width: 0;
                    box-sizing: border-box;
                }

                .campaign-field .choices__list--dropdown,
                .campaign-field .choices__list[aria-expanded] {
                    position: absolute;
                    left: 0;
                    right: auto;
                    width: 100% !important;
                    max-width: 100%;
                    box-sizing: border-box;
                    z-index: 30;
                }

                .campaign-field .choices__list--dropdown .choices__list,
                .campaign-field .choices__list[aria-expanded] .choices__list {
                    max-height: min(32vh, 190px);
                    overflow-y: auto;
                    overflow-x: hidden;
                }

                .campaign-field .choices__list--dropdown .choices__item,
                .campaign-field .choices__list[aria-expanded] .choices__item {
                    white-space: normal;
                    overflow-wrap: anywhere;
                    line-height: 1.35;
                }

                .campaign-phone-group {
                    min-width: 0;
                }

                .campaign-phone-group>.choices {
                    min-width: 0;
                    max-width: 145px;
                }

                /* Align the searchable menu with the phone field's left edge, keeping
           its original 220px result-list height. */
                .campaign-phone-group>.choices {
                    z-index: 40;
                    overflow: visible;
                }

                .campaign-phone-group>.choices.is-open {
                    z-index: 41;
                }

                .campaign-phone-group>.choices .choices__list--dropdown,
                .campaign-phone-group>.choices .choices__list[aria-expanded] {
                    left: 0 !important;
                    right: auto !important;
                    width: min(300px, calc(100vw - 48px)) !important;
                    max-width: calc(100vw - 48px);
                    z-index: 42;
                }

                .campaign-phone-group>.choices .choices__list--dropdown .choices__list,
                .campaign-phone-group>.choices .choices__list[aria-expanded] .choices__list {
                    max-height: 220px;
                    overflow-y: auto;
                    overflow-x: hidden;
                }

                .campaign-phone-group>.choices .choices__list--dropdown .choices__item,
                .campaign-phone-group>.choices .choices__list[aria-expanded] .choices__item {
                    box-sizing: border-box;
                    width: 100%;
                    max-width: 100%;
                    padding: 10px 12px !important;
                    white-space: nowrap;
                    overflow: hidden;
                    overflow-wrap: normal;
                    word-break: normal;
                }

                .campaign-phone-group>.choices .choices__list--dropdown .choices__item img,
                .campaign-phone-group>.choices .choices__list[aria-expanded] .choices__item img {
                    display: inline-block;
                    width: 20px;
                    min-width: 20px;
                    max-width: none;
                    height: 14px;
                    object-fit: contain;
                    vertical-align: -2px;
                    margin: 0 6px 0 0;
                    clip-path: none;
                    transform: none;
                }
            }

            /* Align the generated controls and keep the arrow anchored while it flips. */
            .campaign-field .choices[data-type*=select-one] .choices__inner {
                display: flex;
                align-items: center;
                box-sizing: border-box;
                width: 100%;
                height: 48px;
                min-height: 48px;
                padding: 0 34px 0 15px !important;
                background: #fff;
            }
            .campaign-field .choices[data-type*=select-one] .choices__list--single {
                display: flex;
                align-items: center;
                width: 100%;
                min-width: 0;
                height: 100%;
                padding: 0 !important;
                line-height: normal;
            }
            .campaign-field .choices[data-type*=select-one] .choices__list--single .choices__item {
                display: block;
                width: 100%;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
                line-height: 1.4;
                margin: 0;
                padding: 0;
            }
            .campaign-field .choices[data-type*=select-one]::after,
            .campaign-field .choices[data-type*=select-one].is-open::after {
                content: "";
                top: 50%;
                right: 12px;
                width: 0;
                height: 0;
                margin: 0;
                border: 5px solid transparent;
                border-top-color: #333;
                transform: translateY(-25%);
            }
            .campaign-field .choices[data-type*=select-one].is-open::after {
                transform: translateY(-75%) rotate(180deg);
            }
            .campaign-phone-group .choices[data-type*=select-one] .choices__inner {
                padding-left: 10px !important;
            }
            .campaign-phone-group .choices[data-type*=select-one] .choices__list--single .choices__item {
                display: flex;
                align-items: center;
                gap: 7px;
            }
            .campaign-phone-code-error {
                display: none;
                margin-top: 6px;
                color: #dc3545;
                font-size: 12px;
            }

            .campaign-phone-code-error.is-visible {
                display: block;
            }

            .campaign-phone-group.has-country-error .choices__inner {
                border-color: #dc3545;
            }
        </style>
        <main class="campaign-page">
            <section class="campaign-shell">
                <header class="campaign-hero text-center"><img class="campaign-logo"
                        src="{{ asset('campaign/crm/assets/img/authentication/Novus-Logo.png') }}"
                        alt="Novus Education">
                    <!-- <p class="campaign-kicker">NOVUS EDUCATION</p> -->
                    <h1>Registro gratuito de prueba de nivel<br><small>Free Level Test Registration</small></h1>
                    <!-- <p>Please fill in your details below.</p> -->
                </header>
                <div class="campaign-body">
                    <div class="campaign-form-wrap">
                        @if (session('campaign_submitted'))
                            <div class="campaign-success">
                                <h2 class="h4 mb-2">You’re all set!</h2>
                                <p class="mb-0">Thank you for signing up. Our team will contact you shortly with more
                                    information.
                                </p>
                            </div>
                        @else
                            <div class="campaign-section-label"><span>1</span>
                                <div>Introduce tus datos <small>Enter your details</small></div>
                            </div>
                            @if ($errors->has('registration'))
                                <div class="alert alert-danger" role="alert">{{ $errors->first('registration') }}
                                </div>
                            @endif
                            @if (!$options)
                                <div class="alert alert-warning" role="alert">Registration is temporarily unavailable.
                                    Please try again shortly or <a href="{{ url('/contact') }}">contact us</a>.</div>
                            @else
                                <form method="post" action="{{ route('campaign-signup.submit', $campaign) }}" novalidate>@csrf<div
                                        class="row gx-3">
                                        <div class="col-md-6 campaign-field"><label for="first_name">Nombre <small>First
                                                    name</small> <em>*</em></label><input id="first_name"
                                                class="form-control @if ($errors->has('first_name')) is-invalid @endif"
                                                name="first_name" value="{{ old('first_name') }}"
                                                autocomplete="given-name" placeholder="p. ej., María" maxlength="50"
                                                pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]+" required>
                                            @if ($errors->has('first_name'))
                                                <div class="invalid-feedback">{{ $errors->first('first_name') }}</div>
                                            @endif
                                        </div>
                                        <div class="col-md-6 campaign-field"><label for="last_name">Apellidos
                                                <small>Last name</small> <em>*</em></label><input id="last_name"
                                                class="form-control @if ($errors->has('last_name')) is-invalid @endif"
                                                name="last_name" value="{{ old('last_name') }}"
                                                autocomplete="family-name" placeholder="p. ej., García" maxlength="50"
                                                pattern="[A-Za-zÀ-ÖØ-öø-ÿ' -]+" required>
                                            @if ($errors->has('last_name'))
                                                <div class="invalid-feedback">{{ $errors->first('last_name') }}</div>
                                            @endif
                                        </div>
                                        <div class="col-md-6 campaign-field"><label for="email">Correo electrónico
                                                <small>Email address</small> <em>*</em></label><input id="email"
                                                type="email"
                                                class="form-control @if ($errors->has('email')) is-invalid @endif"
                                                name="email" value="{{ old('email') }}" autocomplete="email"
                                                placeholder="you@example.com" required>
                                            @if ($errors->has('email'))
                                                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                                            @endif
                                        </div>
                                        <div class="col-md-6 campaign-field"><label for="phone">Teléfono <small>Phone
                                                    number</small> <em>*</em></label>
                                            <div class="campaign-phone-group">
                                                <select id="country_code"
                                                    class="form-select campaign-phone-code @if ($errors->has('country_code')) is-invalid @endif"
                                                    name="country_code" aria-label="Country calling code" required>
                                                    <option value="">Código / Code</option>
                                                    @foreach ($options['mobile_codes'] as $country)
                                                        <option value="{{ $country['country_code'] }}"
                                                            data-custom-properties="{{ $country['country_flag'] }}|{{ $country['country_name'] }}"
                                                            @if (old('country_code') == $country['country_code'] || (!old('country_code') && $country['country_code'] == '+34')) selected @endif>
                                                            {{ $country['country_code'] }}</option>
                                                    @endforeach
                                                </select>
                                                <input id="phone" type="tel"
                                                    class="form-control campaign-phone-number @if ($errors->has('phone')) is-invalid @endif"
                                                    name="phone" value="{{ old('phone') }}" autocomplete="tel"
                                                    placeholder="600 000 000" maxlength="20"
                                                    pattern="[0-9][0-9 ()-]{6,19}" required>
                                            </div>
                                            <div id="country-code-client-error" class="campaign-phone-code-error">Please
                                                select your country code.</div>
                                            @if ($errors->has('country_code'))
                                                <div class="invalid-feedback d-block">
                                                    {{ $errors->first('country_code') }}</div>
                                            @endif
                                            @if ($errors->has('phone'))
                                                <div class="invalid-feedback d-block">{{ $errors->first('phone') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="campaign-section-label mt-3"><span>2</span>
                                        <div>Tu curso y prueba de nivel <small>Your course and level test</small></div>
                                    </div>
                                    <div class="row gx-3">
                                        <div class="col-md-6 campaign-field align-content-center"><label for="course">Curso
                                                <small>Course</small> <em>*</em></label><select id="course"
                                                class="form-select @if ($errors->has('course')) is-invalid @endif"
                                                name="course" required>
                                                <option value="">Elige un curso / Choose a course</option>
                                                @foreach ($options['courses'] as $course)
                                                    <option value="{{ $course }}"
                                                        @selected(old('course', $selectedCourse) === $course)>
                                                        {{ $course }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('course'))
                                                <div class="invalid-feedback">{{ $errors->first('course') }}</div>
                                            @endif
                                        </div>
                                        <div class="col-md-6 campaign-field"><label for="test_date">Fecha de la prueba
                                                <small>Test date chosen</small>
                                                <em>*</em></label><select id="test_date"
                                                class="form-select @if ($errors->has('test_date')) is-invalid @endif"
                                                name="test_date" required>
                                                <option value="">Elige una fecha / Choose a test date</option>
                                                @foreach ($options['test_dates'] as $test_date_option)
                                                    <option value="{{ $test_date_option }}"
                                                        @if (old('test_date') == $test_date_option) selected @endif>
                                                        {{ $test_date_option }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('test_date'))
                                                <div class="invalid-feedback">{{ $errors->first('test_date') }}</div>
                                            @endif
                                        </div>
                                        <div class="col-12 campaign-field"><label for="preferred_class_time">Horario
                                                de clase preferido <small>Preferred class time</small>
                                                <em>*</em></label><select id="preferred_class_time"
                                                class="form-select @if ($errors->has('preferred_class_time')) is-invalid @endif"
                                                name="preferred_class_time" required>
                                                <option value="">Elige un horario / Choose a time</option>
                                                @foreach ($options['class_times'] as $time)
                                                    <option value="{{ $time }}"
                                                        @if (old('preferred_class_time') == $time) selected @endif>
                                                        {{ ucfirst($time) }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('preferred_class_time'))
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('preferred_class_time') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="campaign-submit">
                                        <!-- <small><span aria-hidden="true">🔒</span> Your details are handled securely.</small> -->
                                        <button class="campaign-button" type="submit">Enviar / Submit <span
                                                aria-hidden="true">→</span></button>
                                    </div>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </section>
        </main>
        <script>
            @if (session('campaign_conversion.campaign_audience'))
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({event: 'paterna_level_test_signup', ...@js(session('campaign_conversion'))});
            @endif

            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->first('email') === 'This email address is already registered.')
                    window.alert('This email address is already registered. Please use a different email address.');
                @endif

                const countryCode = document.getElementById('country_code');
                const countryPhoneGroup = document.querySelector('.campaign-phone-group');
                const countryCodeError = document.getElementById('country-code-client-error');
                if (countryCode && typeof Choices !== 'undefined') {
                    countryCode._choices = new Choices(countryCode, {
                        searchEnabled: true,
                        searchFields: ['label', 'customProperties'],
                        searchPlaceholderValue: 'Search country or code',
                        itemSelectText: '',
                        shouldSort: false,
                        allowHTML: true,
                        noResultsText: 'No country found',
                        noChoicesText: 'No countries available',
                        position: 'auto',
                        callbackOnCreateTemplates: function(template) {
                            const getFlag = function(customProperties) {
                                const parts = (customProperties || '').split('|');
                                let file = (parts[0] || '').split(/[\\/]/).pop().trim();
                                if (file && !/\.(png|jpe?g|svg|webp)$/i.test(file)) file += '.png';
                                return file ? "{{ asset('campaign') }}/crm/assets/img/country_flags/" +
                                    encodeURIComponent(file) : '';
                            };
                            return {
                                item: (classNames, data) => {
                                    if (!data.value) return template(
                                        `<div class="${classNames.item}" data-item>Country Code</div>`
                                        );
                                    const flag = getFlag(data.customProperties);
                                    return template(
                                        `<div class="${classNames.item} ${classNames.itemSelectable}" data-item aria-selected="true"><img src="${flag}" class="campaign-country-flag" alt=""><span>${data.value}</span></div>`
                                        );
                                },
                                choice: (classNames, data) => {
                                    if (!data.value) return template(
                                        `<div class="${classNames.item}" data-choice>Code</div>`
                                        );
                                    const parts = (data.customProperties || '').split('|');
                                    const flag = getFlag(data.customProperties);
                                    return template(
                                        `<div class="${classNames.item} ${classNames.itemChoice}" data-choice data-id="${data.id}" data-value="${data.value}"><img src="${flag}" class="campaign-country-flag" alt="">${data.value} - ${parts[1] || ''}</div>`
                                        );
                                }
                            };
                        }
                    });
                    countryCode.addEventListener('change', function() {
                        if (countryCode.value) {
                            countryCode.setCustomValidity('');
                            countryPhoneGroup?.classList.remove('has-country-error');
                            countryCodeError?.classList.remove('is-visible');
                        }
                    });
                }

                const courseSelect = document.getElementById('course');

                const bilingualizeOptions = function(select, translations) {
                    if (!select) return;
                    Array.from(select.options).forEach(function(option) {
                        const english = option.textContent.trim();
                        if (!english || !translations[english] || english.includes(' / ')) return;
                        option.textContent = translations[english] + ' / ' + english;
                    });
                };

                bilingualizeOptions(document.getElementById('preferred_class_time'), {
                    'Morning': 'Mañana',
                    'Afternoon': 'Tarde',
                    'Evening': 'Noche'
                });

                const testDateSelect = document.getElementById('test_date');
                if (testDateSelect) {
                    Array.from(testDateSelect.options).forEach(function(option) {
                        const english = option.textContent.trim();
                        if (!english || english.includes(' / ')) return;
                        const spanish = english
                            .replace(/^Monday/, 'Lunes')
                            .replace(/^Tuesday/, 'Martes')
                            .replace(/^Wednesday/, 'Miércoles')
                            .replace(/^Thursday/, 'Jueves')
                            .replace(/^Friday/, 'Viernes')
                            .replace(/^Saturday/, 'Sábado')
                            .replace(/^Sunday/, 'Domingo');
                        if (spanish !== english) option.textContent = spanish + ' / ' + english;
                    });
                }

                if (courseSelect && typeof Choices !== 'undefined' && window.matchMedia('(max-width: 600px)').matches) {
                    // Choices converts option newlines into visible line breaks.
                    for (const select of [courseSelect, testDateSelect, document.getElementById('preferred_class_time')]) {
                        if (!select) continue;
                        for (const option of select.options) {
                            option.textContent = option.textContent.trim();
                        }
                    }
                    new Choices(courseSelect, {
                        searchEnabled: false,
                        itemSelectText: '',
                        shouldSort: false,
                        allowHTML: false,
                        position: 'auto',
                        noChoicesText: 'No courses available'
                    });

                    const testDateChoices = document.getElementById('test_date');
                    if (testDateChoices) {
                        new Choices(testDateChoices, {
                            searchEnabled: false,
                            itemSelectText: '',
                            shouldSort: false,
                            allowHTML: false,
                            position: 'auto',
                            noChoicesText: 'No test dates available'
                        });
                    }

                    const classTimeChoices = document.getElementById('preferred_class_time');
                    if (classTimeChoices) {
                        new Choices(classTimeChoices, {
                            searchEnabled: false,
                            itemSelectText: '',
                            shouldSort: false,
                            allowHTML: false,
                            position: 'auto',
                            noChoicesText: 'No class times available'
                        });
                    }
                }

                const form = document.querySelector('.campaign-form-wrap form');
                if (!form) return;

                const firstName = document.getElementById('first_name');
                const lastName = document.getElementById('last_name');
                const email = document.getElementById('email');
                const phone = document.getElementById('phone');
                const namePattern = /^[A-Za-zÀ-ÖØ-öø-ÿ' -]+$/;
                const phonePattern = /^[0-9][0-9 ()-]{6,19}$/;

                form.addEventListener('submit', function(event) {
                    [firstName, lastName, email, phone].forEach(function(field) {
                        if (field) field.setCustomValidity('');
                    });

                    if (!countryCode.value) {
                        countryCode.setCustomValidity('Please select your country code.');
                        countryPhoneGroup.classList.add('has-country-error');
                        countryCodeError.classList.add('is-visible');
                        event.preventDefault();
                        if (countryCode._choices) countryCode._choices.showDropdown();
                    } else {
                        countryCode.setCustomValidity('');
                        countryPhoneGroup.classList.remove('has-country-error');
                        countryCodeError.classList.remove('is-visible');
                    }

                    if (firstName.value && (firstName.value.length > 50 || !namePattern.test(firstName
                        .value))) {
                        firstName.setCustomValidity('Enter a valid first name.');
                    }
                    if (!namePattern.test(lastName.value.trim()) || lastName.value.trim().length > 50) {
                        lastName.setCustomValidity('Enter a valid last name.');
                    }
                    if (!phonePattern.test(phone.value.trim()) || phone.value.replace(/\D/g, '').length < 7) {
                        phone.setCustomValidity('Enter a valid phone number.');
                    }

                    if (!form.checkValidity()) {
                        event.preventDefault();
                        form.reportValidity();
                    } else if (!event.defaultPrevented) {
                        form.querySelector('button[type="submit"]').disabled = true;
                    }
                });
            });
        </script>

    </div>
</body>

</html>
