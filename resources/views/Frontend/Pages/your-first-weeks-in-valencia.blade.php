    @extends($layout)
    @section('content')
        @include($header . 'header-two')
        @include($elements . 'breadcrumb', [
            'class' => 'breadcrumb-height breadcumb-bg',
            'image' => 'breadcrumb.jpg',
            'title' => 'Your First Weeks in Valencia',
            'page' => '',
        ])

        <!-- tution fee -->
        <div class="page-content-top pt--90 pb--30 pt__md--80">
            <div class="container">
                <div class="row">
                    <p class="desc">Valencia is one of Europe's most liveable cities: sunny almost all year, close to the
                        sea,
                        easy to get around and more affordable than Madrid or Barcelona. This guide brings
                        together practical information to help you plan your move: where to live, how to find
                        accommodation, what things cost, how to get around and what to do in your first weeks.
                </div>
            </div>
        </div>


        <div class="semister-fee pb--60">
            <div class="container">
                <div class="row">
                    <div class="semister-fee__content ">
                        <!-- tab item -->
                        <div class="rts-fee-chart__content" id="nav-tabContent">




                            <div class="tab-pane fade show active" id="undergrade-1" role="tabpanel"
                                aria-labelledby="undergrade-1-tab">
                                <div class="valencia-budget section-grey">
                                    <h4 class="">Cost of living</h4>
                                    <p class="desc pt--10">Most students in Valencia spend around €850–1,200 a month,
                                        depending on where they
                                        live and their lifestyle. Here's an approximate monthly budget for a student sharing
                                        a flat:</p>
                                    <table class="table">
                                        <thead class="table-theme">
                                            <tr>
                                                <th>Expense</th>
                                                <th>Approximate monthly cost</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Room in a shared flat</td>
                                                <td>€400–550</td>
                                            </tr>
                                            <tr>
                                                <td>Bills (your share of electricity, water, internet)</td>
                                                <td>€40–70</td>
                                            </tr>
                                            <tr>
                                                <td>Groceries</td>
                                                <td>€200–300</td>
                                            </tr>

                                            <tr>
                                                <td>Public transport</td>
                                                <td>€20–45 (free or discounted passes may be available for under-31s)</td>
                                            </tr>
                                            <tr>
                                                <td>Mobile phone plan</td>
                                                <td>€8–15</td>

                                            </tr>
                                            <tr>
                                                <td>Leisure and eating out</td>
                                                <td>€100–150</td>

                                            </tr>
                                            <tr>
                                                <td>Gym (optional)</td>
                                                <td>€20–40</td>
                                            </tr>

                                        </tbody>
                                    </table>
                            <p class="desc pt--10 valencia-budget-footnote">Figures are estimates based on 2026
                                cost-of-living data for Valencia and will vary.
                                Shopping at local markets and cooking at home can lower your budget considerably.</p>

                            <p class=""><strong>One-off costs to plan for:</strong> your
                                rental deposit (usually one month's rent), health insurance
                                if you need it, a transport card and your residence card fees if applicable.</p>

                            <a class="first-weeks-accommodation-link" href="{{ route('accommodation') }}">
                                <span class="first-weeks-accommodation-link__icon" aria-hidden="true"><i class="fa-solid fa-house"></i></span>
                                <span>
                                    <strong>Looking for a place to live?</strong>
                                    <small>Explore our Valencia accommodation guide, neighbourhoods, costs and trusted partners.</small>
                                </span>
                                <span class="first-weeks-accommodation-link__arrow" aria-hidden="true">&#8594;</span>
                            </a>
                                </div>
                            </div>
                        </div>
                        <style>
                            .section-grey {
                                padding: 50px 0 50px;
                                background: transparent;
                                box-sizing: border-box;
                                position: relative;
                                isolation: isolate;
                            }

                            .section-white {
                                padding: 50px 0 50px;
                                background: transparent;
                                box-sizing: border-box;
                                position: relative;
                                isolation: isolate;
                            }

                            .first-weeks-accommodation-link {
                                display: flex;
                                align-items: center;
                                gap: 16px;
                                margin-top: 28px;
                                padding: 20px 22px;
                                border: 1px solid rgba(200, 10, 30, .18);
                                border-left: 4px solid #c80a1e;
                                border-radius: 10px;
                                background: #fff;
                                color: #202b38;
                                box-shadow: 0 8px 24px rgba(24, 35, 48, .08);
                                transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
                            }

                            .first-weeks-accommodation-link:hover {
                                color: #202b38;
                                border-color: #c80a1e;
                                box-shadow: 0 12px 30px rgba(24, 35, 48, .14);
                                transform: translateY(-3px);
                            }

                            .first-weeks-accommodation-link__icon {
                                display: inline-flex;
                                flex: 0 0 40px;
                                align-items: center;
                                justify-content: center;
                                width: 40px;
                                height: 40px;
                                border-radius: 50%;
                                background: #fff0f1;
                                color: #c80a1e;
                                font-size: 22px;
                            }

                            .first-weeks-accommodation-link strong,
                            .first-weeks-accommodation-link small { display: block; }
                            .first-weeks-accommodation-link strong { margin-bottom: 4px; font-size: 17px; }
                            .first-weeks-accommodation-link small { color: #59616c; font-size: 14px; line-height: 1.6; }
                            .first-weeks-accommodation-link__arrow { margin-left: auto; color: #c80a1e; font-size: 25px; transition: transform .25s ease; }
                            .first-weeks-accommodation-link:hover .first-weeks-accommodation-link__arrow { transform: translateX(5px); }

                            @media (max-width: 575px) {
                                .semister-fee .rts-fee-chart__content .tab-pane.active {
                                    overflow: visible;
                                }

                                .valencia-budget {
                                    width: 100%;
                                    max-width: 100%;
                                    overflow: hidden;
                                }

                                .valencia-budget .table {
                                    width: 100%;
                                    min-width: 0 !important;
                                    table-layout: fixed;
                                }

                                .valencia-budget .table th,
                                .valencia-budget .table td {
                                    min-width: 0 !important;
                                    width: 50%;
                                    padding: 10px 8px;
                                    font-size: 12px;
                                    line-height: 1.35;
                                    overflow-wrap: anywhere;
                                }

                                .first-weeks-accommodation-link { align-items: flex-start; padding: 18px; }
                                .first-weeks-accommodation-link__arrow { display: none; }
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

                            .valencia-housing-guide {
                                display: grid;
                                grid-template-columns: repeat(3, minmax(0, 1fr));
                                gap: 22px;
                                margin-top: 32px;
                            }

                            .housing-guide-card {
                                min-width: 0;
                                padding: 28px 24px;
                                background: #fff;
                                border: 1px solid #e7e9ed;
                                border-top: 3px solid #c80a1e;
                                border-radius: 14px;
                                box-shadow: 0 8px 28px rgba(24, 35, 48, .05);
                            }

                            .housing-guide-card--safety {
                                background: #fff8f6;
                                border-color: #f0ddd7;
                                border-top-color: #c80a1e;
                            }

                            .housing-guide-card h5 {
                                padding: 0 !important;
                                margin: 0 0 22px;
                                font-size: 21px;
                                line-height: 1.3;
                            }

                            .housing-guide-card .check-area-details {
                                display: flex;
                                flex-direction: column;
                                gap: 0;
                                margin: 0;
                            }

                            .housing-guide-card .single-check {
                                display: flex;
                                align-items: flex-start;
                                gap: 12px;
                                margin: 0;
                                padding: 16px 0;
                                border-bottom: 1px solid rgba(30, 40, 50, .08);
                            }

                            .housing-guide-card .single-check:first-child {
                                padding-top: 0;
                            }

                            .housing-guide-card .single-check:last-child {
                                padding-bottom: 0;
                                border-bottom: 0;
                            }

                            .housing-guide-card .single-check i {
                                flex: 0 0 auto;
                                margin-top: 5px;
                                color: #c80a1e;
                                font-size: 16px;
                            }

                            .housing-guide-card .single-check span {
                                min-width: 0;
                                font-size: 15px;
                                line-height: 1.75;
                                color: #4d5661;
                                overflow-wrap: anywhere;
                            }

                            .housing-guide-note {
                                margin: 24px 0 32px;
                                padding: 20px 24px !important;
                                background: #f3f5f8;
                                border-left: 3px solid #c80a1e;
                                border-radius: 0 10px 10px 0;
                                font-size: 15px;
                                line-height: 1.8;
                            }

                            .housing-guide-note strong {
                                color: #202b38;
                            }

                            .valencia-budget {
                                background: #fff;
                            }

                            .valencia-budget h5 {
                                margin-bottom: 12px;
                                padding-bottom: 0 !important;
                                font-size: 26px;
                            }

                            .valencia-budget>.desc {
                                color: #59616c;
                                line-height: 1.8;
                                margin-bottom: 24px;
                            }

                            .valencia-budget .table {
                                width: 100%;
                                table-layout: fixed;
                                margin-bottom: 0;
                            }

                            .valencia-budget .table th,
                            .valencia-budget .table td {
                                padding: 16px 18px;
                                vertical-align: middle;
                                overflow-wrap: anywhere;
                                font-size: 15px;
                                line-height: 1.6;
                            }

                            .valencia-budget .table tbody tr:nth-child(even) {
                                background: #f6f7f9;
                            }

                            .valencia-budget .table td:last-child {
                                font-weight: 600;
                                color: #942035;
                            }

                            .valencia-budget-footnote {
                                margin-top: 14px;
                                font-size: 14px;
                                color: #68717b;
                                line-height: 1.7;
                            }

                            @media (max-width: 991px) {
                                .valencia-housing-guide {
                                    grid-template-columns: 1fr;
                                    gap: 18px;
                                }
                            }

                            @media (max-width: 575px) {
                                .housing-guide-card {
                                    padding: 22px 18px;
                                }

                                .housing-guide-note {
                                    padding: 16px 18px !important;
                                }

                                .valencia-budget {
                                    padding: 20px 12px;
                                }

                                .valencia-budget .table th,
                                .valencia-budget .table td {
                                    padding: 12px 8px;
                                    font-size: 13px;
                                }
                            }
                        </style>
                        <style>
                            .valencia-settling>.container {
                                padding: 0;
                            }

                            .valencia-settling .rts-section-title,
                            .valencia-settling .sub-title {
                                font-size: clamp(26px, 3vw, 34px);
                                line-height: 1.25;
                                margin-bottom: 16px;
                            }

                            .valencia-settling .description,
                            .valencia-settling article>p {
                                line-height: 1.8;
                                color: #59616c;
                            }

                            .valencia-settling .event-details__content--feature {
                                display: grid;
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                                gap: 22px;
                                margin-top: 28px;
                            }

                            .valencia-settling .single-feature {
                                width: auto;
                                min-width: 0;
                                margin: 0;
                                padding: 26px;
                                border: 1px solid #e7e9ed;
                                border-top: 3px solid #c80a1e;
                                border-radius: 14px;
                                background: #fff;
                                box-shadow: 0 8px 28px rgba(24, 35, 48, .05);
                            }

                            .valencia-settling .feature-heading {
                                font-size: 19px;
                                font-weight: 700;
                                line-height: 1.4;
                                margin-bottom: 12px;
                            }

                            .valencia-settling .feature-description {
                                font-size: 15px;
                                line-height: 1.85;
                                color: #4d5661;
                                margin: 0;
                            }

                            .valencia-settling .event-details__content--feature>.desc {
                                grid-column: 1 / -1;
                                margin: 0;
                                padding: 18px 22px !important;
                                background: #f3f5f8;
                                border-radius: 10px;
                                font-size: 15px;
                                line-height: 1.8;
                            }

                            .valencia-settling .event-details__content--feature>.desc:last-child {
                                background: transparent;
                                padding: 0 !important;
                                color: #68717b;
                                font-size: 14px;
                            }

                            .valencia-first-steps {
                                display: grid;
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                                gap: 18px;
                                margin: 26px 0 36px;
                            }

                            .valencia-first-steps>.desc {
                                width: auto;
                                height: 100%;
                                margin: 0;
                                padding: 24px;
                                border: 1px solid #e7e9ed;
                                border-radius: 12px;
                                background: #f8f9fb;
                                font-size: 15px;
                                line-height: 1.85;
                                color: #4d5661;
                            }

                            .valencia-first-steps>.desc strong {
                                color: #202b38;
                            }

                            .valencia-first-steps>.desc:nth-child(5) {
                                grid-column: 1 / -1;
                            }

                            .valencia-first-steps>p:last-child {
                                grid-column: 1 / -1;
                                padding: 0;
                                margin: 0;
                                color: #68717b;
                                font-size: 14px;
                            }

                            .valencia-useful {
                                padding: 30px;
                                border: 1px solid #e7e9ed;
                                border-radius: 14px;
                                background: #fff;
                            }

                            .valencia-useful>h5 {
                                margin: 0 0 26px;
                                padding: 0 !important;
                                font-size: 26px;
                            }

                            .valencia-useful>h6 {
                                margin: 28px 0 14px;
                                padding: 0 !important;
                                color: #c80a1e;
                                font-size: 18px;
                            }

                            .valencia-useful>h6:first-of-type {
                                margin-top: 0;
                            }

                            .valencia-useful .check-area-details {
                                display: grid;
                                gap: 12px;
                                margin: 0;
                            }

                            .valencia-useful .single-check {
                                display: flex;
                                align-items: flex-start;
                                gap: 12px;
                                margin: 0;
                                padding: 14px 18px;
                                background: #f6f7f9;
                                border-radius: 8px;
                            }

                            .valencia-useful .single-check i {
                                flex-shrink: 0;
                                margin-top: 5px;
                                color: #c80a1e;
                            }

                            .valencia-useful .single-check span,
                            .valencia-useful>.desc {
                                font-size: 15px;
                                line-height: 1.8;
                                color: #4d5661;
                            }

                            .valencia-useful .single-check span {
                                min-width: 0;
                                overflow-wrap: anywhere;
                            }

                            .valencia-useful>.desc:last-child {
                                margin: 30px 0 0;
                                padding: 22px !important;
                                background: #fff3f1;
                                border-left: 3px solid #c80a1e;
                                border-radius: 0 10px 10px 0;
                                overflow-wrap: anywhere;
                            }

                            @media (max-width: 767px) {

                                .valencia-settling .event-details__content--feature,
                                .valencia-first-steps {
                                    grid-template-columns: 1fr;
                                    gap: 16px;
                                }

                                .valencia-settling .single-feature,
                                .valencia-first-steps>.desc,
                                .valencia-useful {
                                    padding: 20px;
                                }

                                .valencia-useful .single-check {
                                    padding: 12px;
                                }
                            }
                        </style>
                            <div class="rts-event-details pt--50 valencia-settling">
                        <section class="section-white">
                                <div class="container">
                                    <div class="row justify-content-md-center justify-content-start">
                                        <div class="col-lg-12 col-md-12">
                                            <div class="event-details">
                                                <div class="event-details__content">
                                                    <div class="event-details__content--text">
                                                        <div class="rts-section">
                                                            <h4 class="rts-section-title">Getting around</h4>
                                                            <p class="description">Valencia is flat, compact and easy to
                                                                explore. Our campus in Paterna is a short walk from
                                                                the metro, which connects you to the city centre and the
                                                                rest of
                                                                the network.</p>
                                                        </div>
                                                    </div>
                                                    <div class="event-details__content--feature">
                                                        <!-- single feature -->
                                                        <div class="single-feature">
                                                            <p class="feature-heading" style="color: #c80a1e;">Metro and
                                                                tram
                                                                (Metrovalencia):</p>
                                                            <p class="feature-description">the quickest way to reach the
                                                                campus
                                                                and get
                                                                around the city. Single tickets start at €1.50, loaded onto
                                                                a
                                                                rechargeable card (€1.10 for
                                                                the cardboard card). If you travel every day, a monthly pass
                                                                is
                                                                much better value.</p>
                                                        </div>

                                                        <div class="single-feature">
                                                            <p class="feature-heading" style="color: #c80a1e;">Youth pass:
                                                            </p>
                                                            <p class="feature-description">young people under 31 have been
                                                                able
                                                                to get a free or discounted youth
                                                                travel pass (SUMA Jove) for metro, tram and buses. Check the
                                                                current conditions on
                                                                the Metrovalencia website when you arrive.</p>
                                                        </div>

                                                        <div class="single-feature">
                                                            <p class="feature-heading" style="color: #c80a1e;">Buses (EMT):
                                                            </p>
                                                            <p class="feature-description">cover the whole city, including
                                                                areas
                                                                the metro doesn't reach.
                                                                Valenbisi: Valencia's public bike system, with stations all
                                                                over
                                                                the city and an annual
                                                                subscription. With its many cycle lanes and the Turia
                                                                Gardens
                                                                running through the
                                                                city, cycling is one of the nicest ways to get around.</p>
                                                        </div>

                                                        <div class="single-feature">
                                                            <p class="feature-heading" style="color: #c80a1e;">From the
                                                                airport:
                                                            </p>
                                                            <p class="feature-description">metro lines 3 and 5 connect the
                                                                airport to the city in about 20
                                                                minutes. The airport has its own fare zone, so the ticket
                                                                costs
                                                                more (€4.80 for a
                                                                single). If you arrive with heavy luggage, a taxi is a good
                                                                option: the airport is close to
                                                                Paterna, and a taxi there usually costs around €20–30
                                                                (around
                                                                €25–30 to the city
                                                                centre). Taxis from the airport include a €5.40 supplement
                                                                and
                                                                have a minimum fare of
                                                                €12.50, and night, weekend and holiday rates are a little
                                                                higher. Use the official taxi
                                                                rank outside arrivals.</p>
                                                        </div>

                                                        <p class="desc pt--10">Useful apps: Metrovalencia and EMT València
                                                            for
                                                            routes and times, and Google Maps for
                                                            public transport directions.</p>
                                                        <p class="desc pt--10">Fares checked in 2026; please confirm current
                                                            prices on <a style="color: #c80a1e;"
                                                                href="https://www.metrovalencia.es/"
                                                                target="_blank">metrovalencia.es</a> before you
                                                            travel.</p>
                                                    </div>
                                                </div>
                                            </div>
                        </section>


                        <article class="blog-details pt--50">

                        <section class="section-grey">
                            <h3 class="sub-title">Your first steps</h3>
                            <p>We'll guide you through these during your welcome and orientation week.</p>
                            <div class="valencia-first-steps">
                                <p class="desc">1. <strong>Register at the town hall
                                        (empadronamiento).</strong> Once you have an address, register at
                                    the town hall (ayuntamiento) where you live. It's free, and you'll
                                    usually need your
                                    passport and rental contract. Your registration certificate is often
                                    needed for other
                                    paperwork.</p>
                                <p class="desc">2. <strong>Get your residence documents.</strong> Non-EU
                                    students staying more than six months: apply for your foreign national
                                    identity card (TIE) at the police station within one month of arriving
                                    in Spain. You'll
                                    need an appointment (cita previa).<br>EU students staying more than
                                    three months: register at the Central Register of
                                    Foreign Nationals to get your EU registration certificate.</p>
                                <p class="desc">3. <strong>Get a Spanish phone number.</strong> You can
                                    buy a prepaid SIM with your passport at any
                                    phone shop. Monthly plans with plenty of data start from around €8.</p>
                                <p class="desc">4. <strong>Open a bank account.</strong>Many Spanish and
                                    online banks let you open an account with
                                    your passport. A local account makes it easier to pay rent and bills.
                                </p>
                                <p class="desc">5. <strong>Check your health cover.</strong>EU students
                                    can use their European Health Insurance Card
                                    (EHIC). Non-EU students need private health insurance, which is also
                                    required for a
                                    study visa.</p>
                                <p>Requirements can change; always check the official information for your
                                    situation.</p>

                            </div>
                        </section>
                            <section class="section-white">
                            <section class="valencia-useful">
                                <h5 class="pt--10">Useful information</h5>
                                <h6><strong>Emergency numbers</strong></h6>
                                <div class="check-area-details">
                                    <div class="single-check">
                                        <i class="far fa-check-circle"></i>
                                        <span>112: all emergencies (police, ambulance, fire), free, with
                                            operators who speak English</span>
                                    </div>
                                    <div class="single-check">
                                        <i class="far fa-check-circle"></i>
                                        <span>091: National Police</span>
                                    </div>

                                    <div class="single-check">
                                        <i class="far fa-check-circle"></i>
                                        <span>092: Local Police</span>
                                    </div>

                                </div>
                                <h6 class="pt--10"><strong>Healthcare</strong></h6>
                                <p class="desc">For urgent care, go to the emergency department
                                    (urgencias) of the nearest hospital or
                                    health centre. Pharmacies (farmacias) are easy to find, and there is
                                    always one open late
                                    or overnight in each area (farmacia de guardia).</p>
                                <h6 class="pt--10"><strong>Everyday life</strong></h6>
                                <div class="check-area-details">
                                    <div class="single-check">
                                        <i class="far fa-check-circle"></i>
                                        <span>Many shops close in the afternoon for a few hours, and on
                                            Sundays most are closed.</span>
                                    </div>
                                    <div class="single-check">
                                        <i class="far fa-check-circle"></i>
                                        <span>Lunch is usually between 2 and 4 pm, and dinner from 9
                                            pm.</span>
                                    </div>

                                    <div class="single-check">
                                        <i class="far fa-check-circle"></i>
                                        <span>Valencian (valencià) is spoken alongside Spanish, so you'll
                                            see both languages on signs.</span>
                                    </div>
                                    <div class="single-check">
                                        <i class="far fa-check-circle"></i>
                                        <span>The weather is mild most of the year, but summers are hot and
                                            humid, so plan for air conditioning or a fan.</span>
                                    </div>
                                </div>
                                <p class="desc pt--20"><strong>Questions?</strong> Our team is happy to
                                    help you with anything as you settle in. Contact us at <a
                                        href="mailto:info@novuseducation.es"
                                        class="phone text-decoration-underline">info@novuseducation.es</a>
                                </p>



                            </section>
                            </section>
                        </article>

                    </div>

                </div>

            </div>
        </div>
        </div>

        </div>

        </div>
        </div>
        </div>
        <!-- tution fee end -->

        @include($footer . 'footer__default', ['class' => 'v__1'])
    @endsection
