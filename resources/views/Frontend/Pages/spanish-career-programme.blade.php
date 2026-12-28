@extends($layout)

@section('css')
    <style>
        .npw-page #career-overview .npw-split {
            align-items: center;
        }

        .npw-page #career-overview h2 {
            margin-bottom: 20px;
        }

        .npw-page .career-overview-image {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 12px;
        }

        .npw-page #career-focus {
            background: #F6F3ED;
        }

        .npw-page #career-focus .npw-pathway-card,
        .npw-page #career-included .npw-pathway-card {
            overflow: hidden;
            border: 1px solid #eadcdf;
            border-top: 3px solid var(--npw-accent);
            border-radius: 12px;
        }

        .npw-page #career-focus .npw-pathway-card {
            padding: 0;
        }

        .npw-page .career-module-image {
            position: relative;
            aspect-ratio: 16 / 9;
            background: #FFFFFF;
        }

        .npw-page .career-module-image img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            padding: 12px;
            object-fit: contain;
        }

        .npw-page .career-module-content {
            padding: 22px;
        }

        .npw-page .career-included-icon {
            display: inline-grid;
            place-items: center;
            width: 48px;
            height: 48px;
            margin-bottom: 16px;
            border-radius: 50%;
            background: #fbf0f2;
            color: var(--npw-accent);
            font-size: 20px;
        }
        .npw-page #career-focus .career-diploma-teaser {
            margin: 28px 0 0;
            padding: clamp(20px, 3vw, 32px);
            background: #fff;
            border-left: 4px solid var(--npw-accent);
            border-radius: 12px;
        }
        .npw-page .career-diploma-teaser a {
            color: var(--npw-accent);
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .npw-page .career-diploma-teaser a:hover { color: var(--npw-accent-dark); }
    </style>
@endsection

@section('content')
    @include($header . 'header-two')
    @include('Frontend.Partials.elements.programme-styles')

    @php
        $enquiryUrl = route('contact', ['subject' => 'Spanish & Career Programme']) . '#contact-form';
    @endphp

    <main class="npw-page">
        <section class="npw-hero" aria-labelledby="career-title">
            <div class="npw-hero-media" aria-hidden="true">
                <img src="{{ asset('assets/images/banner/breadcrumb.jpg') }}" alt="" fetchpriority="high" decoding="async">
            </div>
            <div class="npw-wrap npw-hero-inner">
                <nav aria-label="Breadcrumb">
                    <ol class="npw-breadcrumbs">
                        <li><a href="{{ route('index') }}">Home</a></li>
                        <li class="text-white" aria-current="page">Spanish &amp; Career Programme</li>
                    </ol>
                </nav>
                <h1 id="career-title">Spanish &amp; Career Programme</h1>
                <p class="npw-hero-subtitle">A year of Spanish in Valencia, plus three modules leading to the NOVUS Diploma in Tourism Business Operations.</p>
                <div class="npw-actions">
                    <a class="npw-btn npw-btn-primary" href="{{ $enquiryUrl }}">Free consultation + your fees within 24 hours (Mon&ndash;Fri)</a>
                    <a class="npw-btn npw-btn-outline" href="https://one.novuseducation.es/crm/admission-form/">Apply now</a>
                </div>
                <div class="npw-hero-meta"><span>Next intakes: June and October 2027</span></div>
            </div>
        </section>

        <nav class="npw-jump-bar" aria-label="Spanish and Career Programme sections">
            <div class="npw-wrap">
                <ul class="npw-jump-list">
                    <li><a href="#career-at-a-glance">At a glance</a></li>
                    <li><a href="#career-overview">Overview</a></li>
                    <li><a href="#career-focus">Career modules</a></li>
                    <li><a href="#career-included">Everything in one programme</a></li>
                    <li><a href="#career-faq">FAQs</a></li>
                </ul>
            </div>
        </nav>

        <section class="npw-section npw-facts-section" id="career-at-a-glance" aria-labelledby="career-at-a-glance-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="career-at-a-glance-title">At a glance</h2>
                </div>
                <div class="npw-facts">
                    <dl class="npw-facts-primary">
                        <div class="npw-fact">
                            <dt>Intakes</dt>
                            <dd>June and October 2027, March 2028</dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Duration</dt>
                            <dd>One academic year</dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Spanish</dt>
                            <dd>20 hours a week at an Instituto Cervantes-accredited school, in the mornings</dd>
                        </div>
                    </dl>
                    <dl class="npw-facts-secondary">
                        <div class="npw-fact">
                            <dt>Career modules</dt>
                            <dd>3 modules taught in English at NOVUS, in the afternoons (about 225 hours)</dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Certificates and diploma</dt>
                            <dd>A Module Certificate for each module, and the NOVUS Diploma in Tourism Business Operations when you complete all three</dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Visa</dt>
                            <dd>Your student visa is based on the Spanish course at the Instituto Cervantes-accredited school</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <section class="npw-section" id="career-overview" aria-labelledby="career-overview-title">
            <div class="npw-wrap npw-split">
                <div class="npw-overview-copy">
                    <h2 id="career-overview-title">Programme overview</h2>
                    <p>The Spanish &amp; Career Programme is for international students who want to learn Spanish and build practical skills for work. In the mornings, you study Spanish at an Instituto Cervantes-accredited school. In the afternoons, you take three modules leading to the NOVUS Diploma in Tourism Business Operations. You study in English in a small group at the NOVUS campus. Each module ends with a final project you can show employers.</p>
                </div>
                <img class="career-overview-image" src="{{ asset('assets/images/spanish-career/students-checking-test-results-bulletin-board.webp') }}"
                    alt="Students checking test results on a bulletin board" width="2000" height="1121" loading="lazy" decoding="async">
            </div>
        </section>

        <section class="npw-section npw-facts-section" id="career-focus" aria-labelledby="career-focus-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="career-focus-title">Three modules leading to the NOVUS Diploma in Tourism Business Operations</h2>
                    <span class="npw-section-note">Taught in English &middot; about 225 hours &middot; three modules</span>
                </div>
                <ol class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card">
                        <div class="career-module-image">
                            <img src="{{ asset('assets/images/spanish-career/digital-marketing.webp') }}" alt="" loading="lazy" decoding="async">
                        </div>
                        <div class="career-module-content">
                            <h3>Digital Marketing &amp; Social Media</h3>
                            <p>Learn how small businesses win customers online: creating content for social media, running simple paid ads, reading the results and planning a small campaign of your own.</p>
                        </div>
                    </li>
                    <li class="npw-pathway-card">
                        <div class="career-module-image">
                            <img src="{{ asset('assets/images/spanish-career/customer-support.webp') }}" alt="" loading="lazy" decoding="async">
                        </div>
                        <div class="career-module-content">
                            <h3>Office &amp; Business Administration</h3>
                            <p>The everyday skills every office needs: client service, scheduling, keeping records, writing professional emails, invoicing basics, and working confidently with Microsoft 365 and Google Workspace.</p>
                        </div>
                    </li>
                    <li class="npw-pathway-card">
                        <div class="career-module-image">
                            <img src="{{ asset('assets/images/spanish-career/hospitality-tourism.webp') }}" alt="" loading="lazy" decoding="async">
                        </div>
                        <div class="career-module-content">
                            <h3>Guest Relations &amp; Destination Experience</h3>
                            <p>Discover how to look after guests and visitors from arrival to departure: recommending the best of Valencia, handling requests, complaints and reviews, and creating a guest welcome pack.</p>
                        </div>
                    </li>
                </ol>
                <p class="mt-4">Each module is taught in English and ends with a short practical project.</p>
                <p>Want to go further? These modules are a first taste of the NOVUS Diploma in Tourism Business Operations. <a href="{{ route('novus-diplomas') }}#tourism-business-operations">Discover the full diploma programme.</a></p>
                <p class="career-diploma-teaser">You receive a <strong>Module Certificate</strong> for each module you complete. Complete all three to earn the <strong>NOVUS Diploma in Tourism Business Operations</strong>. <a href="{{ route('novus-diplomas') }}#tourism-business-operations">Learn more about the diploma.</a></p>
            </div>
        </section>

        <section class="npw-section" id="career-included" aria-labelledby="career-included-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="career-included-title">Everything in one programme</h2>
                </div>
                <ul class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card">
                        <i class="career-included-icon fa-solid fa-language" aria-hidden="true"></i>
                        <h3>Your Spanish year</h3>
                        <p>20 hours a week at an Instituto Cervantes-accredited school.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <i class="career-included-icon fa-solid fa-briefcase" aria-hidden="true"></i>
                        <h3>Your career modules</h3>
                        <p>Three modules taught in English (about 225 hours). Each module you complete earns you a Module Certificate. Completing all three earns you the NOVUS Diploma in Tourism Business Operations.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <i class="career-included-icon fa-solid fa-headset" aria-hidden="true"></i>
                        <h3>Your support</h3>
                        <p>Arrival support, housing options through our partners, and a free first orientation with our partner immigration law firm, Wiselegal.</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="npw-section npw-after-section" id="career-faq" aria-labelledby="career-faq-title">
            <div class="npw-wrap npw-split">
                <div>
                    <p class="npw-eyebrow">Before you apply</p>
                    <h2 class="npw-faq-heading" id="career-faq-title">Frequently asked questions</h2>
                </div>
                <div class="npw-faqs">
                    <details open>
                        <summary>Is this a university degree or an official qualification?</summary>
                        <div class="npw-faq-answer">
                            <p>No. The NOVUS Diploma in Tourism Business Operations and the Module Certificates are issued by NOVUS Education and show the hours and topics covered. They are not official qualifications. Your student visa is based on the Spanish course at an Instituto Cervantes-accredited school.</p>
                        </div>
                    </details>
                    <details>
                        <summary>Do I need to speak English?</summary>
                        <div class="npw-faq-answer">
                            <p>Yes. The three modules are taught in English, so you need at least an intermediate level (B1).</p>
                        </div>
                    </details>
                    <details>
                        <summary>How big are the groups?</summary>
                        <div class="npw-faq-answer">
                            <p>Small groups of 6 to 15 students. We confirm each intake 10 weeks before the start. If a group doesn't fill, you can move to the next intake or receive a full refund.</p>
                        </div>
                    </details>
                    <details>
                        <summary>Can I work during the programme?</summary>
                        <div class="npw-faq-answer">
                            <p>During the Spanish year, you can work part-time once you have a work authorisation, and we'll show you how to apply.</p>
                        </div>
                    </details>
                    <details>
                        <summary>Does the programme guarantee a job?</summary>
                        <div class="npw-faq-answer">
                            <p>No. The modules give you practical skills and projects to show employers, but finding a job depends on each student.</p>
                        </div>
                    </details>
                </div>
            </div>
        </section>

        <section class="npw-closing" aria-labelledby="career-enquiry-title">
            
            <div class="npw-wrap npw-closing-inner">
                <div>
                    <h2 id="career-enquiry-title">Ask us about the programme</h2>
                    <p>Get in touch for details on the course structure, entry requirements and start dates.</p>
                </div>
                <div class="npw-closing-actions">
                    <a class="npw-btn npw-btn-primary" href="{{ $enquiryUrl }}">Contact NOVUS</a>
                </div>
            </div>
        </section>
    </main>

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
