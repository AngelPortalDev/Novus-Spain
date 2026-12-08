@extends($layout)
@section('content')
    @include($header . 'header-two')
    @include($elements . 'breadcrumb', [
        'class' => 'breadcrumb-height breadcumb-bg',
        'image' => 'breadcrumb.jpg',
        'title' => 'Diploma in Spanish – Awarded by NOVUS Education',
        'page' => 'Course Details',
    ])
    <style>
        .accordion-body-content {
            margin-top: 0px !important;
            padding: 18px;
        }
        .section-grey {
            padding: 50px 0 50px !important;
            background: transparent;
            box-sizing: border-box;
            position: relative;
            isolation: isolate;
        }

        .section-white {
            padding: 50px 0 50px !important;
            background: transparent;
            box-sizing: border-box;
            position: relative;
            isolation: isolate;
        }

        .section-grey::before,
        .section-white::before {
            position: absolute;
            z-index: -1;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 100vw;
            content: '';
            transform: translateX(-50%);
        }

        .section-grey::before {
            background: #f8f9fb;
        }

        .section-white::before {
            background: #fff;
        }

        .general-english-course {
            --course-accent: #c9002b;
            padding: 80px 0;
        }

        /* Image and course information */
        .general-english-course .course-top {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, 1fr);
            gap: 32px;
            align-items: stretch;
        }

        .general-english-course .course-image {
            position: relative;
            min-width: 0;
            min-height: 360px;
            margin: 0;
            overflow: hidden;
            border-radius: 10px;
            background: #f5f5f5;
        }

        .general-english-course .course-image img {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* Course information card */
        .general-english-course .course-info-card {
            min-width: 0;
            padding: 32px;
            border: 1px solid #e8e8e8;
            border-top: 4px solid var(--course-accent);
            border-radius: 10px;
            background: #f7f7f7;
        }

        .general-english-course .course-info-title {
            margin: 0 0 16px;
            font-size: 26px;
            line-height: 1.3;
        }

        .general-english-course .course-info-list {
            margin: 0;
            padding: 0;
        }

        .general-english-course .course-info-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 12px;
            padding: 18px 0;
            border-bottom: 1px solid #e4e4e4;
            font-size: 15px;
            line-height: 1.5;
        }

        .general-english-course .course-info-row:last-child {
            border-bottom: 0;
        }

        .general-english-course .course-info-row dt {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            margin: 0;
            color: #596373;
            font-weight: 400;
        }

        .general-english-course .course-info-row dd {
            max-width: 150px;
            margin: 0;
            color: #343a40;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .general-english-course .course-info-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            border: 1px solid var(--course-accent);
            border-radius: 50%;
            color: var(--course-accent);
            font-size: 19px;
        }

        .general-english-course .course-info-row .course-intake {
            color: var(--course-accent);
            font-size: 20px;
            font-weight: 700;
        }

        .general-english-course .course-enrol-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 22px;
            text-align: center;
        }

        /* Full-width overview */
        .general-english-course .course-overview {
            margin-top: 40px;
        }

        .general-english-course .course-overview-title {
            margin: 0px 0 18px;
            font-size: 32px;
            line-height: 1.3;
        }

        .general-english-course .course-overview p {
            margin: 0 0 16px;
            color: #596373;
            font-size: 16px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        /* Two-column feature cards */
        .general-english-course .course-feature-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 24px;
            margin-top: 28px;
        }

        .general-english-course .course-feature {
            padding: 24px;
            border: 1px solid #e8e8e8;
            border-left: 3px solid var(--course-accent);
            border-radius: 8px;
            background: #f8f8f8;
        }

        .general-english-course .course-feature h3 {
            margin: 0 0 10px;
            color: var(--course-accent);
            font-size: 20px;
            line-height: 1.4;
        }

        .general-english-course .course-feature p {
            margin: 0;
        }

        /* Tablet */
        @media (max-width: 991.98px) {
            .general-english-course {
                padding: 60px 0;
            }

            .general-english-course .course-top {
                grid-template-columns: minmax(0, 1fr);
                gap: 24px;
            }

            .general-english-course .course-image {
                min-height: 0;
                aspect-ratio: 16 / 9;
            }
        }

        /* Mobile */
        @media (max-width: 767.98px) {
            .general-english-course {
                padding: 40px 0;
            }

            .general-english-course .course-info-card,
            .general-english-course .course-feature {
                padding: 22px;
            }

            .general-english-course .course-feature-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .general-english-course .course-overview {
                margin-top: 30px;
            }

            .general-english-course .course-overview-title {
                font-size: 28px;
            }
        }

        .diploma-selling-points {
            /* margin-bottom: 48px; */
        }

        .diploma-selling-points h2 {
            margin-bottom: 24px;
        }

        .diploma-details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .diploma-detail,
        .diploma-payment {
            padding: 24px;
            border-radius: 10px;
            border: 1px solid #ead9de;
            background: #fff;
        }

        .diploma-detail h3,
        .diploma-payment h3 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .diploma-payments {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .diploma-payment {
            position: relative;
            overflow: hidden;
            min-height: 170px;
            border: 0;
            border-top: 5px solid #c9002b;
            background: linear-gradient(135deg, #fff5f7, #fff 72%);
            box-shadow: 0 14px 30px rgba(201, 0, 43, .12);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .diploma-payment::after {
            content: '';
            position: absolute;
            right: -24px;
            bottom: -34px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(201, 0, 43, .08);
        }

        .diploma-payment:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 38px rgba(201, 0, 43, .2);
        }

        .diploma-payment h3 {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
        }

        .diploma-payment h3>i {
            display: inline-grid;
            place-items: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 50%;
            background: #c9002b;
            color: #fff;
            font-size: 19px;
        }

        .diploma-payment p {
            position: relative;
            z-index: 1;
            font-size: 17px;
        }

        .diploma-offer {
            display: inline-block;
            margin-right: 4px;
            color: #c9002b;
            font-size: 26px;
            font-weight: 700;
        }

        .diploma-offer-label {
            color: #17243a;
            font-weight: 600;
        }

        .diploma-visa-note {
            margin: 14px 0 0 !important;
            font-size: 13px !important;
            color: #596373 !important;
        }

        @media (max-width:767px) {

            .diploma-details-grid,
            .diploma-payments {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <div class="rts-event-details general-english-course">
        <div class="container">



            <!-- Top row: image and course information -->
            <div class="course-top">

                <div class="course-image">
                    <img src="{{ asset('assets/images/event/spanish-language.jpg') }}"
                        alt="Students attending a classroom session">
                </div>

                <aside class="course-info-card" aria-labelledby="course-info-heading">
                    <h2 id="course-info-heading" class="rts-section-title course-info-title">
                        Course Includes:
                    </h2>

                    <dl class="course-info-list">

                        <div class="course-info-row">
                            <dt>
                                <span class="course-info-icon">
                                    <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>
                                </span>
                                Intakes:
                            </dt>
                            <dd class="course-intake">Monthly</dd>
                        </div>

                        <div class="course-info-row">
                            <dt>
                                <span class="course-info-icon">
                                    <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i>
                                </span>
                                Mode:
                            </dt>
                            <dd>Face to Face</dd>
                        </div>

                        <div class="course-info-row">
                            <dt>
                                <span class="course-info-icon">
                                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                                </span>
                                Duration:
                            </dt>
                            <dd>Flexible</dd>
                        </div>

                        <div class="course-info-row">
                            <dt>
                                <span class="course-info-icon">
                                    <i class="fa-solid fa-language" aria-hidden="true"></i>
                                </span>
                                Language:
                            </dt>
                            <dd>Spanish</dd>
                        </div>

                    </dl>

                    <!-- Replace # with your enrolment URL. -->
                    <a href="https://one.novuseducation.es/crm/admission-form/"
                        class="rts-theme-btn primary course-enrol-btn">
                        Click to Enrol
                    </a>
                </aside>

            </div>

            <!-- Full-width content beneath both top columns -->
            <section class="course-overview section-white" aria-labelledby="course-overview-heading">
                <h2 id="course-overview-heading" class="rts-section-title course-overview-title">
                    Course Overview
                </h2>

                <p>The Diploma in Spanish – Awarded by NOVUS Education is designed for international students who want to
                    learn and improve their Spanish while enjoying a unique experience in Valencia, one of the best cities
                    in Spain to study, live, and experience Mediterranean culture.</p>

                <p>Study Spanish in Spain, immerse yourself in an authentic Spanish-speaking environment, and develop the
                    language skills needed to achieve your academic, professional, and personal goals.</p>

                <ul>
                    <li>20 hours a week, from 3 weeks to a full year</li>
                    <li>Levels A1 to B2, with DELE and SIELE exam preparation</li>
                    <li>Need a student visa? We guide you through your admission and visa documents, and you pay the tuition
                        only after your visa is approved</li>
                </ul>


                {{-- <h2 id="course-overview-heading" class="rts-section-title course-overview-title">
                    Course Structure
                </h2>

                <ul>
                    <li>Weekly course: one week at a time.</li>
                    <li>Three-month course: structured short-term progression.</li>
                    <li>Six-month course: extended language development.</li>
                    <li>One-year course: comprehensive long-term progression.</li>


                </ul>
                <p>Short-term students can join every Monday, subject to availability and placement-test arrangements.</p>
                <strong>Each standard week includes:</strong>
                <ul>
                    <li>20 lessons</li>
                    <li>45 minutes per lesson</li>
                    <li>15 hours of classroom learning per week</li>
                    <li>Integrated practice in speaking, listening, reading and writing</li>

                </ul>
                <strong>A minimum of 3 students is required per class; otherwise, reduced teaching hours may be
                    applied.</strong>
                <br> <br> --}}
            </section>

            <section class="section-grey">
                <h2 id="course-overview-heading" class="rts-section-title course-overview-title"> Course Structure
                </h2>

                <div class="programme-credit-area">
                    <div class="programme-accordion">
                        <div class="accordion" id="rts-accordion">
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    SPANISH COURSE A1 / A2
                                </button>
                                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#rts-accordion"
                                    style="">
                                    <div class="accordion-body-content">
                                        <br>
                                        <p>Students begin their Spanish learning journey by developing fundamental
                                            communication skills, vocabulary, grammar, and everyday language use.</p>
                                        <strong>ELE A1 & A2 LEVELS</strong>
                                        <p>The first stage focuses on building a solid foundation in Spanish through:
                                        </p>
                                        <ul>
                                            <li>Social uses of the Spanish language</li>
                                            <li>Alphabet and pronunciation</li>
                                            <li>Essential vocabulary development</li>
                                            <li>Nouns, articles, pronouns, and adjectives</li>
                                            <li>Basic sentence construction</li>
                                            <li>Present tense and simple grammatical structures</li>
                                            <li>Everyday communication skills</li>
                                        </ul>

                                        <p>Students learn how to communicate confidently in common social, academic, and
                                            daily-life situations.</p>

                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    SPANISH COURSE B1-B2
                                </button>

                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#rts-accordion">

                                    <div class="accordion-body-content">
                                        <br>

                                        <p>
                                            Continue developing your Spanish proficiency through more advanced grammar
                                            structures and real-world communication scenarios.
                                        </p>

                                        <strong>ELE B1 & B2 LEVELS</strong>

                                        <p>The second stage focuses on:</p>

                                        <ul>
                                            <li>Past, future and conditional tenses in context</li>
                                            <li>The subjunctive mood: wishes, opinions, doubts and recommendations</li>
                                            <li>Connectors and complex sentence structures</li>
                                            <li>Expressing and defending opinions in discussion</li>
                                            <li>Reading and understanding articles, reports and longer texts</li>
                                            <li>Writing emails, short essays and formal texts</li>
                                            <li>Spanish for work, study and dealing with everyday services</li>
                                        </ul>

                                        <p>
                                            Students strengthen their ability to communicate effectively in a wide range
                                            of
                                            personal, academic, and professional situations.
                                        </p>

                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Course Highlights
                                </button>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body-content">
                                        <br>

                                        <p>Receive training from one of Spain’s leading public universities in a
                                            professional and international learning environment.</p>
                                        <strong>Spanish Language Instruction</strong>
                                        <p>Progress from beginner to intermediate-upper levels through comprehensive
                                            language training designed for international students.</p>

                                        <strong>Practical Communication Skills</strong>
                                        <p>Develop speaking, listening, reading, and writing abilities for academic,
                                            professional, and everyday situations.</p>

                                        <strong>Cultural Immersion Experience</strong>
                                        <p>Learn Spanish while living in Valencia and interacting daily in an authentic
                                            Spanish-speaking environment.</p>

                                        <strong>International Student Support</strong>
                                        <p>Benefit from visa guidance, accommodation options, and personalized support
                                            throughout your studies in Spain.</p>

                                        <strong>Study in Valencia, Spain</strong>
                                        <p>Experience Mediterranean culture, excellent quality of life, and one of
                                            Europe’s
                                            most popular destinations for international students.</p>



                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="diploma-selling-points section-white" aria-labelledby="diploma-course-details">
                {{-- <h2 id="diploma-course-details">Course details</h2>
                    <div class="diploma-details-grid">
                        <article class="diploma-detail">
                            <h3>Flexible study length</h3>
                            <p>20 hours a week, from 3 weeks to a full year.</p>
                        </article>
                        <article class="diploma-detail">
                            <h3>Levels and exams</h3>
                            <p>Levels A1 to B2, with DELE and SIELE exam preparation.</p>
                        </article>
                        <article class="diploma-detail">
                            <h3>Student visa guidance</h3>
                            <p>We guide you through your admission and visa documents, and you pay the tuition only after your
                                visa is approved.</p>
                        </article>
                    </div> --}}
                <h4>Payment options for the one-year course</h4>
                <div class="diploma-payments">
                    <article class="diploma-payment">
                        <h3><i class="fas fa-graduation-cap"></i> Scholarship</h3>
                        <p><span class="diploma-offer">35%</span> <span class="diploma-offer-label">scholarship</span>
                            when you pay in full.</p>
                    </article>
                    <article class="diploma-payment">
                        <h3><i class="fas fa-money-bill"></i> Monthly instalments</h3>
                        <p><span class="diploma-offer">12</span> <span class="diploma-offer-label">monthly
                                instalments</span> available.</p>
                    </article>
                </div>
                <a class="rts-theme-btn primary" href="{{ route('contact') }}">Request fees and dates</a>
                <p class="diploma-visa-note">Visa decisions are made by the Spanish authorities. Admission does not
                    guarantee a visa.</p>
            </section>

            <section class="spanish-year-packages-link section-grey" aria-labelledby="spanish-year-packages-title">
                <h2 id="spanish-year-packages-title">Discover our Spanish Year packages</h2>
                <p>For students who want to study at an Instituto Cervantes-accredited school, NOVUS also offers Spanish
                    Year packages with partner schools in Valencia, with our full support from admission to arrival.</p>
                <a class="rts-theme-btn primary" href="{{ url('/spanish-year-packages') }}">See the packages</a>
            </section>

            <section class="section-white">
                <h2 id="course-overview-heading" class="rts-section-title course-overview-title">Frequently Asked
                    Questions
                </h2>
                <div class="course-feature-grid">

                    <div class="course-feature">
                        <h3>Why study Spanish in Spain?</h3>
                        <p>Studying Spanish in Spain allows students to learn the language faster through complete
                            immersion
                            while experiencing Spanish culture, daily life, and authentic communication in a
                            native-speaking
                            environment.
                        </p>
                    </div>

                    <div class="course-feature">
                        <h3>What levels are included in the Spanish course?</h3>
                        <p>The programme covers Spanish levels from A1 to B2, helping students progress from beginner to
                            intermediate-upper proficiency through language training.</p>
                    </div>

                    <div class="course-feature">
                        <h3>Will I receive a Spanish language certificate?</h3>
                        <p>Yes. Students who meet the attendance and assessment requirements receive the Diploma in
                            Spanish,
                            awarded by NOVUS Education, stating the levels completed.</p>
                    </div>

                    <!-- <div class="course-feature">
                                            <h3>Can I work in Spain while studying Spanish?</h3>
                                            <p>International students may benefit from the work opportunities permitted under current Spanish student visa regulations while completing their studies.</p>
                                        </div> -->

                </div>
            </section>




            </section>

        </div>
    </div>
    <!-- Course details end -->
    @include('Frontend.Partials.elements.spanish-next-step')

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
