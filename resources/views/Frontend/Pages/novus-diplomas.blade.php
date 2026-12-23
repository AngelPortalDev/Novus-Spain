@extends($layout)

@section('css')
    <style>
        .npw-page #diplomas-overview .npw-split { align-items: center; }
        .npw-page #diplomas-overview h2 { margin-bottom: 20px; }
        .npw-page .diplomas-overview-image { display: block; width: 100%; height: auto; border-radius: 12px; }
        .npw-page #diploma-options { background: #F6F3ED; }
        .npw-page #diploma-options .npw-pathway-card,
        .npw-page #diploma-benefits .npw-pathway-card {
            overflow: hidden; border: 1px solid #eadcdf; border-top: 3px solid var(--npw-accent); border-radius: 12px;
        }
        .npw-page #diploma-options .npw-pathway-card { padding: 0; }
        .npw-page .diploma-image { position: relative; aspect-ratio: 16 / 9; background: #fff; }
        .npw-page .diploma-image img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .npw-page .diploma-content { padding: 22px; }
        .npw-page .diploma-coming-soon {
            display: inline-block; margin-bottom: 12px; padding: 5px 11px; border-radius: 999px;
            background: #fbf0f2; color: var(--npw-accent); font-size: 13px; font-weight: 700;
        }
        .npw-page .diploma-benefit-icon {
            display: inline-grid; place-items: center; width: 48px; height: 48px; margin-bottom: 16px;
            border-radius: 50%; background: #fbf0f2; color: var(--npw-accent); font-size: 20px;
        }
        .npw-page #diploma-options .diploma-feature {
            grid-column: 1 / -1;
            display: flex;
            flex-flow: row wrap;
            align-items: center;
            gap: 24px;
            padding: clamp(22px, 3vw, 36px);
            scroll-margin-top: 120px;
        }
        .npw-page .diploma-feature .diploma-content { flex: 1 1 560px; padding: 0; }
        .npw-page .diploma-feature p + p { margin-top: 12px; }
    </style>
@endsection

@section('content')
    @include($header . 'header-two')
    @include('Frontend.Partials.elements.programme-styles')

    @php
        $enquiryUrl = route('contact', ['subject' => 'Novus Diplomas']) . '#contact-form';
    @endphp

    <main class="npw-page">
        <section class="npw-hero" aria-labelledby="diplomas-title">
            <div class="npw-hero-media" aria-hidden="true">
                <img src="{{ asset('assets/images/banner/breadcrumb.jpg') }}" alt="" fetchpriority="high" decoding="async">
            </div>
            <div class="npw-wrap npw-hero-inner">
                <nav aria-label="Breadcrumb">
                    <ol class="npw-breadcrumbs">
                        <li><a href="{{ route('index') }}">Home</a></li>
                        <li class="text-white" aria-current="page">NOVUS Diplomas</li>
                    </ol>
                </nav>
                <h1 id="diplomas-title">NOVUS Diplomas</h1>
                <p class="npw-hero-subtitle">In-depth professional diplomas taught in English at our Valencia campus, built around real projects and the skills employers look for.</p>
                <div class="npw-actions">
                    <a class="npw-btn npw-btn-primary" href="{{ $enquiryUrl }}">Register your interest</a>
                </div>
            </div>
        </section>

        <nav class="npw-jump-bar" aria-label="NOVUS Diplomas sections">
            <div class="npw-wrap">
                <ul class="npw-jump-list">
                    <li><a href="#diplomas-overview">About the diplomas</a></li>
                    <li><a href="#diploma-options">Diplomas</a></li>
                    <li><a href="#diploma-benefits">Why NOVUS</a></li>
                    <li><a href="#diplomas-faq">FAQs</a></li>
                </ul>
            </div>
        </nav>

        <section class="npw-section" id="diplomas-overview" aria-labelledby="diplomas-overview-title">
            <div class="npw-wrap npw-split">
                <div class="npw-overview-copy">
                    <h2 id="diplomas-overview-title">Build deeper professional skills</h2>
                    <p>Our diplomas go deeper into one professional area, with practical training, small groups and a final project you can show employers. They are designed for international students and professionals who want to build a career in Spain's international sectors.</p>
                </div>
                <img class="diplomas-overview-image" src="{{ asset('assets/images/spanish-career/students-checking-test-results-bulletin-board.webp') }}"
                    alt="Students reviewing their work together" width="2000" height="1121" loading="lazy" decoding="async">
            </div>
        </section>

        <section class="npw-section npw-facts-section" id="diploma-options" aria-labelledby="diploma-options-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="diploma-options-title">Explore the diplomas</h2>
                </div>
                <ul class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card diploma-feature" id="tourism-business-operations">
                        <div class="diploma-content">
                            <span class="diploma-coming-soon">Coming soon</span>
                            <h3>NOVUS Diploma in Tourism Business Operations</h3>
                            <p>Follow a visitor&rsquo;s journey through Valencia, from the social media campaign that catches their eye to the welcome they receive on arrival. Explore how marketing, office administration and guest relations work together in a tourism business.</p>
                            <p>Get a first taste through the three modules in our <a class="text-decoration-underline text-primary" href="{{ route('spanish-career-programme') }}#career-focus">Spanish &amp; Career Programme</a>.</p>
                        </div>
                        <a class="npw-btn npw-btn-primary" href="{{ $enquiryUrl }}">Register your interest</a>
                    </li>
                    <li class="npw-pathway-card">
                        <div class="diploma-image">
                            <img src="{{ asset('assets/images/spanish-career/hospitality-tourism.webp') }}" alt="Hospitality and tourism" loading="lazy" decoding="async">
                        </div>
                        <div class="diploma-content">
                            <span class="diploma-coming-soon">Coming soon</span>
                            <h3>NOVUS Diploma in Hospitality &amp; Tourism</h3>
                            <p>Guest experience, front-office and events, service quality and working in international hospitality teams.</p>
                        </div>
                    </li>
                    <li class="npw-pathway-card">
                        <div class="diploma-image">
                            <img src="{{ asset('assets/images/spanish-career/customer-support.webp') }}" alt="Customer support" loading="lazy" decoding="async">
                        </div>
                        <div class="diploma-content">
                            <span class="diploma-coming-soon">Coming soon</span>
                            <h3>NOVUS Diploma in Customer Support &amp; Sales</h3>
                            <p>Multichannel customer support, consultative sales, CRM tools and customer relationships in international companies.</p>
                        </div>
                    </li>
                    <li class="npw-pathway-card">
                        <div class="diploma-image">
                            <img src="{{ asset('assets/images/spanish-career/digital-marketing.webp') }}" alt="Digital marketing" loading="lazy" decoding="async">
                        </div>
                        <div class="diploma-content">
                            <span class="diploma-coming-soon">Coming soon</span>
                            <h3>NOVUS Diploma in Digital Marketing &amp; Social Media</h3>
                            <p>Content strategy, social media, paid campaigns, analytics and building a full marketing campaign.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <section class="npw-section" id="diploma-benefits" aria-labelledby="diploma-benefits-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="diploma-benefits-title">Why a NOVUS Diploma</h2>
                </div>
                <ul class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card">
                        <i class="diploma-benefit-icon fa-solid fa-language" aria-hidden="true"></i>
                        <h3>Taught in English</h3>
                        <p>Learn in English, in small groups.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <i class="diploma-benefit-icon fa-solid fa-diagram-project" aria-hidden="true"></i>
                        <h3>Practical by design</h3>
                        <p>Build skills through practical, project-based learning.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <i class="diploma-benefit-icon fa-solid fa-bullseye" aria-hidden="true"></i>
                        <h3>Employer focused</h3>
                        <p>Designed around the skills employers in Valencia look for.</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="npw-section npw-after-section" id="diplomas-faq" aria-labelledby="diplomas-faq-title">
            <div class="npw-wrap npw-split">
                <div>
                    <p class="npw-eyebrow">Before you register</p>
                    <h2 class="npw-faq-heading" id="diplomas-faq-title">Frequently asked questions</h2>
                </div>
                <div class="npw-faqs">
                    <details>
                        <summary>Is this an official qualification?</summary>
                        <div class="npw-faq-answer">
                            <p>Not at the moment. NOVUS Diplomas are issued by NOVUS Education and show the hours and topics covered. We are currently working on external recognition for our diplomas and will share news on this page as soon as we can.</p>
                        </div>
                    </details>
                </div>
            </div>
        </section>

        <section class="npw-closing" aria-labelledby="diplomas-enquiry-title">
            <div class="npw-wrap npw-closing-inner">
                <div>
                    <h2 id="diplomas-enquiry-title">Interested in a NOVUS Diploma?</h2>
                    <p>Register your interest and we’ll share updates as details become available.</p>
                </div>
                <div class="npw-closing-actions">
                    <a class="npw-btn npw-btn-primary" href="{{ $enquiryUrl }}">Register your interest</a>
                </div>
            </div>
        </section>
    </main>

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
