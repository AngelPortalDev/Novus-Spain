@extends($layout)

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
                        <li aria-current="page">Spanish &amp; Career Programme</li>
                    </ol>
                </nav>
                <h1 id="career-title">Spanish &amp; Career Programme</h1>
                <p class="npw-hero-subtitle">A year of Spanish in Valencia, plus a professional skills course taught in English to build the skills employers look for.</p>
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
                    <li><a href="#career-focus">Professional Skills Course</a></li>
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
                            <dt>NOVUS Professional Skills Course</dt>
                            <dd>3 modules taught in English at NOVUS, in the afternoons (about 225 hours)</dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Certificates</dt>
                            <dd>A Module Certificate for each module, and the NOVUS Diploma in Professional Skills when you complete all three</dd>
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
                <h2 id="career-overview-title">Programme overview</h2>
                <div class="npw-overview-copy">
                    <p>The Spanish &amp; Career Programme is for international students who want to learn Spanish and build practical skills for work. In the mornings, you study Spanish at an Instituto Cervantes-accredited school. In the afternoons, you take the NOVUS Professional Skills Course, taught in English at the NOVUS campus, in a small group, with a final project in each module that you can show employers.</p>
                </div>
            </div>
        </section>

        <section class="npw-section npw-facts-section" id="career-focus" aria-labelledby="career-focus-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="career-focus-title">The NOVUS Professional Skills Course</h2>
                    <span class="npw-section-note">Taught in English &middot; about 225 hours &middot; three modules</span>
                </div>
                <ol class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card">
                        <h3>Module 1 &ndash; Hospitality &amp; Tourism Customer Service</h3>
                        <p>Guest service, complaints, bookings, upselling and working in international teams.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Module 2 &ndash; International Customer Support &amp; Sales</h3>
                        <p>Phone and chat support, sales calls, CRM basics and handling difficult customers.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Module 3 &ndash; Digital Marketing &amp; Social Media</h3>
                        <p>Social media content, basic paid ads, analytics and building a small campaign.</p>
                    </li>
                </ol>
                <p class="mt-4">Each module lasts about 10 weeks and ends with a final project and a Module Certificate. Your intake group takes the three modules one after another during your Spanish year, and you finish with the NOVUS Diploma in Professional Skills.</p>
            </div>
        </section>

        <section class="npw-section npw-after-section" id="career-included" aria-labelledby="career-included-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="career-included-title">Everything in one programme</h2>
                </div>
                <ul class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card">
                        <h3>Your Spanish year</h3>
                        <p>20 hours a week at an Instituto Cervantes-accredited school.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Your NOVUS Professional Skills Course</h3>
                        <p>Three modules taught in English (about 225 hours), a Module Certificate for each, and the NOVUS Diploma in Professional Skills.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Your support</h3>
                        <p>Arrival support, housing options through our partners, and a free first visa consultation with our partner immigration law firm, Wiselegal.</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="npw-section" id="career-faq" aria-labelledby="career-faq-title">
            <div class="npw-wrap npw-split">
                <h2 class="npw-faq-heading" id="career-faq-title">Frequently asked questions</h2>
                <div class="npw-faqs">
                    <details open>
                        <summary>Is this a university degree or an official qualification?</summary>
                        <div class="npw-faq-answer">
                            <p>No. The NOVUS Diploma in Professional Skills and the Module Certificates are issued by NOVUS Education and show the hours and topics covered. They are not official qualifications. Your student visa is based on the Spanish course at an Instituto Cervantes-accredited school.</p>
                        </div>
                    </details>
                    <details>
                        <summary>Do I need to speak English?</summary>
                        <div class="npw-faq-answer">
                            <p>Yes. The course is taught in English, so you need at least an intermediate level (B1).</p>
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
                            <p>No. The course gives you practical skills and projects to show employers, but finding a job depends on each student.</p>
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
