@extends($layout)

{{--
    NOVUS University Pathway — standalone flagship programme page.
    Use /pathway as a top-level page, outside the Courses menu.
    Uses the same $layout, $header and $footer variables as the supplied page.
    Copy public/assets/images/pathway from the package into your Laravel public directory.
    Optional overrides: $pathwayApplyUrl and $pathwayEnquiryUrl.
    All component styles are scoped to .npw-page. No new JavaScript dependency is required.
--}}

@section('content')
    @include($header . 'header-two')

    @php
        $npwApplyUrl = $pathwayApplyUrl ?? 'https://one.novuseducation.es/crm/admission-form/';
        $npwEnquiryUrl = $pathwayEnquiryUrl ?? 'mailto:info@novuseducation.es?subject=University%20Pathway%20-%20fees%20and%20dates';
    @endphp

    @include('Frontend.Partials.elements.programme-styles')

    <div class="npw-page">
        {{-- HERO: the Pathway page has its own hero rather than a course breadcrumb or course-intro partial. --}}
        <section class="npw-hero" aria-labelledby="npw-title">
            <picture class="npw-hero-media">
                <source srcset="{{ asset('assets/images/banner/breadcrumb.jpg') }}" type="image/webp">
                <img src="{{ asset('assets/images/banner/breadcrumb.jpg') }}" width="3840" height="1000" alt="Valencia's City of Arts and Sciences reflected in the water at dusk" fetchpriority="high" decoding="async">
            </picture>
            <div class="npw-wrap npw-hero-inner">
                <nav aria-label="Breadcrumb">
                    <ol class="npw-breadcrumbs">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li aria-current="page" style="color: #fff;">Spanish University Pathway</li>
                    </ol>
                </nav>
                <p class="npw-eyebrow">Our flagship programme</p>
                <h1 id="npw-title">University Pathway</h1>
                <p class="npw-hero-subtitle">A Spanish year in Valencia, the SIELE Spanish certificate and the entrance exams for Spanish public universities.</p>
                <div class="npw-actions">
                    <div class="npw-enquiry">
                        <a class="npw-btn npw-btn-primary" href="{{ route('contact', ['subject' => 'University Pathway -fees and dates']) }}#contact-form" aria-describedby="npw-hero-enquiry-note">
                            Free consultation + your fees within 24 hours (Mon&ndash;Fri)
                            <svg class="npw-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 12h15M13 5l7 7-7 7"/></svg>
                        </a>
                        <p class="npw-enquiry-note" id="npw-hero-enquiry-note">All-inclusive: Spanish course, SIELE preparation, PCE preparation and arrival support.</p>
                    </div>
                    <a class="npw-btn npw-btn-outline" href="{{ $npwApplyUrl }}">Apply now</a>
                </div>
                <div class="npw-hero-meta"><span>Valencia, Spain</span><span>June &amp; October 2027</span><span>One academic year</span></div>
            </div>
        </section>

        <nav class="npw-jump-bar" aria-label="University Pathway page sections">
            <div class="npw-wrap">
                <ul class="npw-jump-list">
                    <li><a href="#npw-facts">Programme includes</a></li>
                    <li><a href="#npw-overview">Overview</a></li>
                    <li><a href="#npw-how-it-works">How it works</a></li>
                    <li><a href="#npw-after-pathway">After the Pathway</a></li>
                    <li><a href="#npw-included">What's included</a></li>
                    <li><a href="#npw-why">Why NOVUS</a></li>
                    <li><a href="#npw-faq">FAQs</a></li>
                </ul>
            </div>
        </nav>

        {{-- KEY FACTS --}}
        <section class="npw-section npw-facts-section" id="npw-facts" aria-labelledby="npw-facts-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <div><p class="npw-eyebrow">Your academic year at a glance</p><h2 id="npw-facts-title">Programme includes</h2></div>
                    <span class="npw-section-note">Fixed intakes · 2027</span>
                </div>
                <div class="npw-pathway-cards npw-highlights">
                    <div class="npw-pathway-card">
                        <h3>Intakes</h3>
                        <p class="npw-intake-date">June and October 2027</p>
                    </div>
                    <div class="npw-pathway-card">
                        <h3>Study &amp; Work</h3>
                        <p>Work up to 30 hours a week once you start university.</p>
                    </div>
                    <div class="npw-pathway-card">
                        <h3>Your Future in Spain</h3>
                        <p>Options to stay and look for work after graduating.</p>
                    </div>
                </div>
                <div class="npw-facts">
                    <dl class="npw-facts-primary">
                        <div class="npw-fact"><dt>Duration</dt><dd><span class="npw-value">One academic year</span></dd></div>
                        <div class="npw-fact"><dt>Mode</dt><dd>Face to face in Valencia, with online PCE preparation</dd></div>
                        <div class="npw-fact"><dt>Language</dt><dd><span class="npw-value">Spanish</span></dd></div>
                    </dl>
                    <dl class="npw-facts-secondary">
                        <div class="npw-fact"><dt>Spanish classes</dt><dd>20 hours a week at an Instituto Cervantes-accredited school</dd></div>
                        <div class="npw-fact"><dt>Exams</dt><dd>SIELE (Spanish certificate) and PCE (university entrance exams)</dd></div>
                        <div class="npw-fact"><dt>Visa</dt><dd>We issue the admission letter for the student visa</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        {{-- PROGRAMME OVERVIEW --}}
        <section class="npw-section" id="npw-overview" aria-labelledby="npw-overview-title">
            <div class="npw-wrap npw-split">
                <div><p class="npw-eyebrow">A clear direction</p><h2 id="npw-overview-title">Programme overview</h2></div>
                <div class="npw-overview-copy">
                    <p>The University Pathway is for international students who want to study an undergraduate degree at a Spanish public university.</p>
                    <p>To be admitted, international students need two things: a recognised Spanish certificate (public universities in Valencia ask for B2) and the PCE, the entrance exams for international students organised by UNEDasiss.</p>
                    <p>In this programme, students learn Spanish in Valencia, prepare for the SIELE, the official Instituto Cervantes Spanish certificate, and prepare for the PCE. NOVUS guides each student through every step: the visa, the Spanish course, registration for the exams and their preparation.</p>
                    <div class="npw-overview-mark" aria-label="Programme focus"><span>Spanish language</span><span>SIELE</span><span>PCE</span></div>
                </div>
            </div>
        </section>

        {{-- VISUAL TIMELINE --}}
        <section class="npw-section npw-timeline-section" id="npw-how-it-works" aria-labelledby="npw-timeline-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <div><p class="npw-eyebrow">Your pathway, step by step</p><h2 id="npw-timeline-title">How it works</h2></div>
                    <span class="npw-section-note">From arrival to the entrance exams</span>
                </div>
                <ol class="npw-timeline" role="list">
                    <li><span class="npw-step-number" aria-hidden="true">01</span><div class="npw-step-content"><span class="npw-step-label">Arrival in Valencia</span><h3>Arrive</h3><p>Settle in Valencia with our arrival and orientation support.</p></div></li>
                    <li><span class="npw-step-number" aria-hidden="true">02</span><div class="npw-step-content"><span class="npw-step-label">20 hours a week</span><h3>Learn</h3><p>A full year of Spanish, 20 hours a week, in small groups.</p></div></li>
                    <li><span class="npw-step-number" aria-hidden="true">03</span><div class="npw-step-content"><span class="npw-step-label">The SIELE certificate</span><h3>Certify</h3><p>Prepare for and sit the SIELE to certify your Spanish level.</p></div></li>
                    <li><span class="npw-step-number" aria-hidden="true">04</span><div class="npw-step-content"><span class="npw-step-label">January to May</span><h3>Prepare</h3><p>Online PCE course plus a weekly consultation with NOVUS (January to May).</p></div></li>
                    <li><span class="npw-step-number" aria-hidden="true">05</span><div class="npw-step-content"><span class="npw-step-label">May–June</span><h3>Sit the PCE</h3><p>University entrance exams in May–June.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="npw-section npw-after-section" id="npw-after-pathway" aria-labelledby="npw-after-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="npw-after-title">After the Pathway</h2>
                </div>
                <ol class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card">
                        <h3>Start university</h3>
                        <p>With your PCE results and your B2 SIELE certificate, you apply to a Spanish public university and for your university student visa.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Study and work</h3>
                        <p>As a university student, you can work up to 30 hours a week.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Build your future</h3>
                        <p>After graduating, you can apply to stay in Spain to look for work.</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- WHAT'S INCLUDED / NOT INCLUDED --}}
        <section class="npw-section" id="npw-included" aria-labelledby="npw-included-title">
            <div class="npw-wrap npw-inclusions">
                <div>
                    <p class="npw-eyebrow">Your programme, clearly defined</p>
                    <h2 id="npw-included-title">What's included</h2>
                    <ul class="npw-check-list" role="list">
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg><span>One-year Spanish course at an Instituto Cervantes-accredited school (20 h/week)</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg><span>Admission letter for the student visa</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg><span>SIELE preparation and registration support</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg><span>UNEDasiss and PCE registration by NOVUS</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg><span>Online PCE preparation course</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg><span>Weekly consultation at NOVUS from January to May</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m4 12 5 5L20 6"/></svg><span>Arrival, orientation and paperwork support</span></li>
                    </ul>
                </div>
                <aside class="npw-exclusions" aria-labelledby="npw-excluded-title">
                    <h3 id="npw-excluded-title">Not included</h3>
                    <ul class="npw-exclusion-list">
                        <li>SIELE exam fee</li>
                        <li>PCE exam and UNEDasiss fees (paid by the student directly to UNED)</li>
                        <li>University admission (passing the exams and getting a place are not guaranteed)</li>
                        <li>The university student visa after the programme (a new application made by the student)</li>
                    </ul>
                </aside>
            </div>
        </section>

        {{-- WHY CHOOSE NOVUS --}}
        <section class="npw-section npw-why-section" id="npw-why" aria-labelledby="npw-why-title">
            <div class="npw-wrap npw-split">
                <div><p class="npw-eyebrow">Guidance that stays with you</p><h2 class="npw-why-title" id="npw-why-title">Why choose the NOVUS Pathway</h2></div>
                <ul class="npw-reasons" role="list">
                    <li><span class="npw-reason-number" aria-hidden="true">01</span><p>One clear plan from arrival to the university entrance exams</p></li>
                    <li><span class="npw-reason-number" aria-hidden="true">02</span><p>Spanish taught at an Instituto Cervantes-accredited school</p></li>
                    <li><span class="npw-reason-number" aria-hidden="true">03</span><p>Both requirements covered: the Spanish certificate and the entrance exams</p></li>
                    <li><span class="npw-reason-number" aria-hidden="true">04</span><p>Personal guidance from the NOVUS team all year</p></li>
                    <li><span class="npw-reason-number" aria-hidden="true">05</span><p>Help with every step of the paperwork: visa, SIELE, UNEDasiss and PCE</p></li>
                    <li><span class="npw-reason-number" aria-hidden="true">06</span><p>Free first visa consultation with our partner immigration law firm, Wiselegal</p></li>
                    <li><span class="npw-reason-number" aria-hidden="true">07</span><p>Free, up-to-date student visa guide</p></li>
                    <li><span class="npw-reason-number" aria-hidden="true">08</span><p>Student housing partners in Valencia</p></li>
                </ul>
            </div>
        </section>

        {{-- FAQS: native accessible disclosure controls work without Bootstrap or custom JavaScript. --}}
        <section class="npw-section" id="npw-faq" aria-labelledby="npw-faq-title">
            <div class="npw-wrap npw-split">
                <div><p class="npw-eyebrow">Before you apply</p><h2 class="npw-faq-heading" id="npw-faq-title">Frequently asked questions</h2></div>
                <div class="npw-faqs">
                    <details open><summary>Who is this programme for?</summary><div class="npw-faq-answer"><p>Students who have finished secondary school and want to study a degree at a Spanish public university.</p></div></details>
                    <details><summary>What is the SIELE?</summary><div class="npw-faq-answer"><p>The SIELE is the international Spanish certificate of the Instituto Cervantes. It certifies your Spanish level, which Spanish public universities require from international students (B2 in Valencia).</p></div></details>
                    <details><summary>What is the PCE?</summary><div class="npw-faq-answer"><p>The Specific Competence Tests (PCE) are the university entrance exams for international students, organised by UNEDasiss. Students sit them in May–June.</p></div></details>
                    <details><summary>Do I need to speak Spanish before I start?</summary><div class="npw-faq-answer"><p>We assess each student's level when they apply and advise on the best plan to reach the level required.</p></div></details>
                    <details><summary>Is a university place guaranteed?</summary><div class="npw-faq-answer"><p>No. We prepare students to sit the exams, but passing them and getting a university place depend on each student's results.</p></div></details>
                    <details><summary>Can I stay in Spain after the programme?</summary><div class="npw-faq-answer"><p>The University Pathway covers one year. To study at university afterwards, students apply for a new student visa.</p></div></details>
                    <details>
                        <summary>Can I work during the programme?</summary><div class="npw-faq-answer"><p>Yes. During the Spanish year, you can work part-time once you have a work authorisation, and we'll show you how to apply. When you start university, you can work up to 30 hours a week, with no extra permit needed.</p></div>
                </details>
                <details>
                        <summary>Do you help with the visa?</summary><div class="npw-faq-answer"><p>Yes. Our partner immigration law firm, Wiselegal, offers you a free first consultation on your visa and the documents you need. If you then want them to handle your application, their fees are separate. You can also download their free guide for international students, always updated with the latest immigration rules <a href="https://drive.google.com/file/d/1wQz1FP-CFEwZlmLD4umbQjEhpuOb4z5_/view" target="_blank" rel="noopener noreferrer" style="color:blue;text-decoration:underline;">Download the student visa guide</a>.</p></div>
                </details>
                </div>
            </div>
        </section>

        {{-- CLOSING CALL TO ACTION --}}
        <section class="npw-closing" aria-labelledby="npw-closing-title">
            <div class="npw-wrap npw-closing-inner">
                <div>
                    <p class="npw-eyebrow">Your next chapter starts here</p>
                    <h2 id="npw-closing-title">Start your path to a Spanish university</h2>
                    <p>Places are limited for each intake.</p>
                </div>
                <div class="npw-closing-actions">
                    <div class="npw-enquiry">
                        <a class="npw-btn npw-btn-primary" href="{{ route('contact', ['subject' => 'University Pathway -fees and dates']) }}#contact-form" aria-describedby="npw-closing-enquiry-note">
                            Free consultation + your fees within 24 hours (Mon&ndash;Fri)
                            <svg class="npw-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 12h15M13 5l7 7-7 7"/></svg>
                        </a>
                        <p class="npw-enquiry-note" id="npw-closing-enquiry-note">All-inclusive: Spanish course, SIELE preparation, PCE preparation and arrival support.</p>
                    </div>
                    <a class="npw-btn npw-btn-outline" href="{{ $npwApplyUrl }}">Apply now</a>
                </div>
            </div>
        </section>
    </div>

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
