@extends($layout)
@section('content')
    @include($header . 'header-two')
    {{-- @include($elements . 'breadcrumb', [
        'class' => 'breadcrumb-height breadcumb-bg',
        'image' => '../valencia/areas/paterna.webp',
        'title' => 'Aprende idiomas en Paterna, junto a Parc Central',
        'page' => 'Cursos en Paterna'    
    ]) --}}
    <style>
        .spanish-year {
            background: #f8f6f1;
            color: #17243a;
        }

        .spanish-year-hero {
            background: #C80A1E;
            padding: clamp(80px, 10vw, 140px) 0 72px;
        }

        .spanish-year-hero h1 {
            color: #fff;
            max-width: 1000px;
            font-size: clamp(36px, 4.5vw, 62px);
            line-height: 1.12;
        }

        .spanish-year-hero p {
            color: #e2e5eb;
            max-width: 850px;
            margin: 28px 0 0;
            line-height: 1.8;
        }

        .spanish-year-content {
            padding: 72px 0;
        }

        .spanish-year-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            align-items: stretch;
        }

        .year-package {
            position: relative;
            display: flex;
            flex-direction: column;
            padding: 38px 28px;
            border: 1px solid #ded6c5;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 14px 36px #17243a0a;
        }

        .year-package h2 {
            font-size: 34px;
            margin: 0 0 28px;
            color: #17243a;
        }

        .year-package ul {
            list-style: none;
            padding: 0;
            margin: 0 0 32px;
        }

        .year-package li {
            display: flex;
            gap: 12px;
            margin: 0 0 20px;
            line-height: 1.7;
        }

        .year-package li i {
            color: #a17b30;
            margin-top: 7px;
            flex-shrink: 0;
        }

        .year-package--popular {
            border: 2px solid #b8944e;
            background: #17243a;
            color: #fff;
        }

        .year-package--popular h2 {
            color: #fff;
        }

        .year-popular {
            position: absolute;
            top: -16px;
            left: 28px;
            padding: 6px 18px;
            background: #dcc18a;
            color: #17243a;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .year-package--popular li i {
            color: #dcc18a;
        }

        .year-request {
            display: inline-flex;
            justify-content: center;
            padding: 15px 20px;
            border-radius: 6px;
            background: #4a1020;
            color: #fff;
            font-weight: 600;
            text-align: center;
        }

        .year-package .year-request {
            margin-top: auto;
        }

        .year-package--popular .year-request {
            background: #dcc18a;
            color: #17243a;
        }

        .year-request:hover,
        .year-request:focus-visible {
            background: #8c1836;
            color: #fff;
        }

        .year-terms {
            margin-top: 48px;
            padding: clamp(24px, 4vw, 40px);
            background: #fff;
            border-left: 4px solid #b8944e;
            border-radius: 8px;
        }

        .year-terms h2 {
            font-size: 30px;
        }

        .year-terms p {
            margin: 0 0 24px;
            line-height: 1.8;
        }

        .spanish-year .year-disclaimer {
            margin: 16px 0 0;
            font-size: 13px;
            line-height: 1.6;
            color: #596373;
        }

        @media (max-width: 991px) {
            .spanish-year-grid {
                grid-template-columns: 1fr;
                gap: 36px;
            }
        }

        @media (max-width: 576px) {
            .spanish-year-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 30px;
                overflow: visible;
                padding: 18px 0 28px;
                margin: 0;
            }

            .spanish-year-grid .year-package {
                min-height: 0;
                padding: 24px 22px 22px;
                border-radius: 18px;
            }

            .spanish-year-grid .year-package h2 {
                font-size: 30px;
                margin-bottom: 18px;
            }

            .spanish-year-grid .year-package li {
                gap: 10px;
                margin-bottom: 14px;
                font-size: 13px;
                line-height: 1.45;
            }

            .spanish-year-grid .year-request {
                width: 100%;
                margin-top: auto;
                margin-top: 10px;
                padding: 12px 16px;
                font-size: 13px;
                line-height: 1.3;
            }

            .spanish-year-grid .year-package li i {
                margin-top: 4px;
                font-size: 12px;
            }

            .spanish-year-grid .year-popular {
                top: -21px;
                left: 22px;
                transform: none;
                padding: 7px 16px;
                font-size: 12px;
                white-space: nowrap;
            }
        }

        .spanish-year-hero {
            position: relative;
            overflow: hidden;
            background: radial-gradient(ellipse at 90% 10%, #b83b4666, transparent 55%), linear-gradient(125deg, #24080f, #650f25);
        }

        .spanish-year-hero::after {
            content: '';
            position: absolute;
            width: 520px;
            height: 520px;
            right: -220px;
            top: -200px;
            border: 1px solid #dcc18a55;
            border-radius: 50%;
            box-shadow: 0 0 0 50px #dcc18a08, 0 0 0 100px #dcc18a05;
            pointer-events: none;
            /* animation: year-hero-rings 12s ease-in-out infinite; */
        }

        @keyframes year-hero-rings {
            0%, 100% {
                transform: translate(0, 0) scale(1);
                opacity: .7;
            }
            50% {
                transform: translate(-45px, 35px) scale(1.12);
                opacity: 1;
            }
        }

        .spanish-year-hero .container {
            position: relative;
            z-index: 1;
        }

        .year-gold-title {
            color: #ead39e;
            background: linear-gradient(110deg, #b58c42, #fff0c9, #c5a05c, #fff0c9);
            background-size: 220% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: year-gold-shimmer 8s ease-in-out infinite;
        }

        .spanish-year-content {
            background: radial-gradient(ellipse at 50% 0%, #ead39e40, transparent 65%);
        }

        .year-package {
            border-radius: 22px;
            border-color: #c4a76f;
            background: linear-gradient(150deg, #fff, #fffaf0);
            box-shadow: 0 20px 50px #17243a12;
            transition: transform .3s ease, box-shadow .3s ease;
            animation: year-arrive .7s ease-out both;
        }

        .year-package:nth-child(2) {
            animation-delay: .12s;
        }

        .year-package:nth-child(3) {
            animation-delay: .24s;
        }

        .year-package:hover,
        .year-package:focus-within {
            transform: translateY(-8px);
            box-shadow: 0 26px 60px #a17b3033;
        }

        .year-package--popular {
            background: radial-gradient(ellipse at 90% 10%, #b83b4666, transparent 55%), linear-gradient(125deg, #24080f, #650f25);
            box-shadow: 0 20px 55px #17243a33, 0 0 24px #dcc18a30;
        }

        .year-popular {
            background: linear-gradient(110deg, #c5a05c, #fff0c9, #c5a05c);
            background-size: 220% 100%;
            box-shadow: 0 4px 16px #17243a22;
            animation: year-gold-shimmer 6s ease-in-out infinite;
        }

        .year-request {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            transition: box-shadow .25s ease;
        }

        .year-package--popular .year-request {
            background: linear-gradient(110deg, #c5a05c, #fff0c9, #c5a05c);
            color: #4a1020;
        }

        .year-request::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 35%, #ffffff55 50%, transparent 65%);
            transform: translateX(-120%);
            pointer-events: none;
        }

        .year-request:hover::after,
        .year-request:focus-visible::after {
            transform: translateX(120%);
            transition: transform .7s ease;
        }

        .year-request:focus-visible {
            outline: 3px solid #b8944e;
            outline-offset: 4px;
        }

        .year-terms {
            border-radius: 16px;
            box-shadow: 0 12px 36px #17243a08;
        }

        @keyframes year-gold-shimmer {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes year-arrive {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .spanish-year *,
            .spanish-year *::after {
                animation: none !important;
                transition: none !important;
            }

            .year-package:hover,
            .year-package:focus-within {
                transform: none;
            }
        }
    </style>
    <main class="spanish-year">
        <section class="spanish-year-hero">
            <div class="container">
                <h1><span class="year-gold-title">Your Spanish Year in Valencia,</span> at an Instituto Cervantes-accredited
                    school</h1>
                <p>Study Spanish for a full year at an Instituto Cervantes-accredited language school in Valencia. Instituto
                    Cervantes accreditation is the international quality seal for Spanish teaching, and it adds strength to
                    your study plan. You enrol with NOVUS, and we take care of everything else, including your admission and
                    student visa documents, so you can focus on learning.</p>
            </div>
        </section>
        <section class="spanish-year-content" aria-label="Spanish Year packages">
            <div class="container">
                <div class="spanish-year-grid">
                    <article class="year-package">
                        <h2>Basic</h2>
                        <ul>
                            <li>
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>One-year Spanish course at an Instituto Cervantes-accredited school, 20 hours a week</span>
                            </li>
                            <li>
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>Course materials and DELE exam preparation included</span>
                            </li>
                            <li>
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>NOVUS support: admission and visa documents, help finding accommodation, arrival and orientation, residence card (TIE) appointment and follow-up throughout the year</span>
                            </li>
                            <li>
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>Cultural activities</span>
                            </li>
                        </ul>
                        <a class="year-request"
                            href="{{ route('contact', ['subject' => 'Spanish Year packages - Basic']) }}#contact-form"
                            aria-label="Request fees and dates for Basic">Request fees and dates</a>
                    </article>

                    <article class="year-package year-package--popular">
                        <span class="year-popular">Most popular</span>
                        <h2>Plus</h2>
                        <ul>
                            <li class="text-white">
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>Everything in Basic</span>
                            </li>
                            <li class="text-white">
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>Afternoon classes at NOVUS: Spanish conversation, or English or Spanish for your field (for postgraduate students)</span>
                            </li>
                        </ul>
                        <a class="year-request"
                            href="{{ route('contact', ['subject' => 'Spanish Year packages - Plus']) }}#contact-form"
                            aria-label="Request fees and dates for Plus">Request fees and dates</a>
                    </article>

                    <article class="year-package">
                        <h2>Premium</h2>
                        <ul>
                            <li>
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>Everything in Plus</span>
                            </li>
                            <li>
                                <i class="fas fa-check" aria-hidden="true"></i>
                                <span>Exam preparation of your choice: DELE, SIELE or English</span>
                            </li>
                        </ul>
                        <a class="year-request"
                            href="{{ route('contact', ['subject' => 'Spanish Year packages - Premium']) }}#contact-form"
                            aria-label="Request fees and dates for Premium">Request fees and dates</a>
                    </article>
                </div>
                <p class="year-disclaimer">Visa decisions are made by the Spanish authorities. Admission does not guarantee
                    a visa.</p>
                <section class="year-terms" aria-labelledby="year-how-it-works">
                    <h2 id="year-how-it-works">How it works</h2>
                    <p>You enrol with NOVUS and pay the full tuition before your visa application. If your visa is refused,
                        you can move your start date to any date within 6 months at no extra cost, or receive a full tuition
                        refund (conditions apply). The registration fee is non-refundable.</p>
                    <a class="year-request"
                        href="{{ route('contact', ['subject' => 'Spanish Year packages']) }}#contact-form">Request fees and
                        dates</a>
                    <p class="year-disclaimer">Visa decisions are made by the Spanish authorities. Admission does not
                        guarantee a visa.</p>
                </section>
            </div>
        </section>
        @include('Frontend.Partials.elements.spanish-next-step')
    </main>
    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
