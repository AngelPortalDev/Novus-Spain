    @extends($layout)
    @section('content')
        @php
            $housingAnywhereUrl = 'https://housinganywhere.com/universities/novus-education/sign-up';
        @endphp
        @include($header . 'header-two')
        @include($elements . 'breadcrumb', [
            'class' => 'breadcrumb-height breadcumb-bg',
            'image' => 'breadcrumb.jpg',
            'title' => 'Accommodation in Valencia',
            'page' => '',
        ])

        <!-- tution fee -->
        <div class="page-content-top pt--120 pt__md--80">
            <div class="container">
                <div class="row">
                    {{-- <h3 class="rts-section-title">Accommodation in Valencia</h3> --}}
                    <p class="desc">Finding the right place to live is one of the first steps in your move to Valencia.
                        This guide will help you choose an area, understand the types of accommodation and their costs, know
                        where to look, and avoid common scams.
                    <h5>Where to live</h5>
                    <p class="desc">Our campus is in Paterna, a short walk from the metro. Many students choose to live
                        either close to the campus or in Valencia along the metro network, so they can enjoy city
                        life and still reach class easily. Before you decide, check your journey time with the
                        <a href="https://www.metrovalencia.es/" style="color: #c80a1e;" target="_blank">Metrovalencia route
                            planner</a>.
                    </p>
                </div>
            </div>
        </div>
        <div class="semister-fee pb--60">
            <div class="container">
                <div class="row">
                    <div class="semister-fee__content">
                        <div class="valencia-areas-gallery" aria-label="Photos of Valencia areas">
                            @php
                                $valenciaAreas = [
                                    ['name' => 'Paterna', 'image' => 'paterna.webp'],
                                    ['name' => 'Burjassot', 'image' => 'burjassot.jpg'],
                                    ['name' => 'Campanar and Benicalap', 'image' => 'campanar-benicalap.jpg'],
                                    ['name' => 'Benimaclet', 'image' => 'benimaclet.jpg'],
                                    ['name' => 'Ciutat Vella and Ruzafa', 'image' => 'ciutat-vella-ruzafa.jpg'],
                                    ['name' => 'El Cabanyal', 'image' => 'el-cabanyal.jpg'],
                                ];
                            @endphp

                            @foreach ($valenciaAreas as $area)
                                <figure class="valencia-area-card">
                                    <img src="{{ asset('assets/images/valencia/areas/' . $area['image']) }}"
                                        alt="{{ $area['name'] }}" loading="lazy">
                                    <figcaption>{{ $area['name'] }}</figcaption>
                                </figure>
                            @endforeach
                        </div>

                        <style>
                            .valencia-areas-gallery {
                                display: grid;
                                grid-template-columns: repeat(12, 1fr);
                                gap: 18px;
                                margin: 0 0 42px;
                            }

                            .valencia-area-card {
                                position: relative;
                                grid-column: span 4;
                                height: 210px;
                                margin: 0;
                                overflow: hidden;
                                border-radius: 8px;
                                background: #eef1f3;
                                box-shadow: 0 8px 24px rgba(20, 33, 43, .10);
                            }

                            .valencia-area-card img {
                                display: block;
                                width: 100%;
                                height: 100%;
                                object-fit: cover;
                                transition: transform .35s ease;
                            }

                            .valencia-area-card::after {
                                content: '';
                                position: absolute;
                                inset: 35% 0 0;
                                background: linear-gradient(transparent, rgba(0, 0, 0, .72));
                            }

                            .valencia-area-card figcaption {
                                position: absolute;
                                z-index: 1;
                                right: 16px;
                                bottom: 14px;
                                left: 16px;
                                color: #fff;
                                font-size: 17px;
                                font-weight: 600;
                                line-height: 1.25;
                            }

                            .valencia-area-card:hover img {
                                transform: scale(1.06);
                            }

                            @media (max-width: 767px) {
                                .valencia-areas-gallery {
                                    gap: 12px;
                                    margin-bottom: 30px;
                                }

                                .valencia-area-card {
                                    grid-column: span 6;
                                    height: 155px;
                                }

                                .valencia-area-card figcaption {
                                    right: 10px;
                                    bottom: 10px;
                                    left: 10px;
                                    font-size: 14px;
                                }
                            }
                        </style>

                        <!-- tab item -->
                        <div class="rts-fee-chart__content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="undergrade-1" role="tabpanel"
                                aria-labelledby="undergrade-1-tab">
                                <table class="table">
                                    <thead class="table-theme">
                                        <tr>
                                            <th>Area</th>
                                            <th>What it's like</th>
                                            <th>Good for</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Paterna</td>
                                            <td>Calm and residential, with green spaces like Parque Central and everyday
                                                shops and services
                                            </td>
                                            <td>A short commute and a quieter routine
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Burjassot
                                            </td>
                                            <td>A lively student town next to a large university campus, with plenty of
                                                shared flats</td>
                                            <td>Living among other students</td>
                                        </tr>
                                        <tr>
                                            <td>Campanar and Benicalap</td>
                                            <td>Modern residential areas in the north-west of Valencia, between the city
                                                centre and Paterna</td>
                                            <td>Easy access to both the campus and the city</td>
                                        </tr>

                                        <tr>
                                            <td>Benimaclet
                                            </td>
                                            <td>A village-like neighbourhood with a strong student community, bars and cafés
                                            </td>
                                            <td>A social, student atmosphere</td>
                                        </tr>
                                        <tr>
                                            <td>Ciutat Vella and Ruzafa</td>
                                            <td>The historic centre and Valencia's trendiest area, full of restaurants and
                                                nightlife</td>
                                            <td>Being at the heart of everything (but higher rents)</td>
                                        </tr>

                                        <tr>
                                            <td>El Cabanyal</td>
                                            <td>The old fishermen's quarter, next to the beach</td>
                                            <td>Beach lovers who don't mind a longer commute</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
        </div>
        <section class="section-grey" aria-label="Accommodation support">
            <div class="page-content-top">
                <div class="container">
                    <div class="row">
                        <h4>Finding accommodation</h4>
                        <p class="desc">
                            NOVUS <strong>does not provide</strong> accommodation, but these tips will help you find a place
                            that
                            suits
                            you. Start looking early: demand is high, especially before September and January.
                        </p>
                        <!-- <h5>Finding accommodation</h5> -->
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
                                    <h5 class="pb--20">Types of accommodation</h5>
                                    <table class="table">
                                        <thead class="table-theme">
                                            <tr>
                                                <th>Option</th>
                                                <th>Typical monthly cost*</th>
                                                <th>Good to know</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Room in a shared flat</td>
                                                <td>About €400–550</td>
                                                <td>The most popular choice for students; bills are often extra</td>
                                            </tr>
                                            <tr>
                                                <td>Student residence</td>
                                                <td>From about €600</td>
                                                <td>Usually includes bills, cleaning and common areas; book well in advance
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Studio</td>
                                                <td>About €600–800</td>
                                                <td>More privacy, but fewer options and higher cost</td>
                                            </tr>

                                            <tr>
                                                <td>Homestay</td>
                                                <td>Varies</td>
                                                <td>Living with a local family; a great way to practise Spanish</td>
                                            </tr>


                                        </tbody>
                                    </table>
                                </div>
                                <p class="desc">*Approximate prices for Valencia, based on idealista, Fotocasa and student
                                    accommodation listings in 2024–2026. Areas outside the centre, like Paterna or
                                    Burjassot,
                                    are often cheaper.</p>
                                <div class="valencia-housing-guide">
                                    <section class="housing-guide-card">
                                        <h5 class="pb--10">Where to look</h5>
                                        <div class="check-area-details">
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Property portals: idealista, Fotocasa, Habitaclia</span>
                                            </div>
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Room and student platforms: Badi, Spotahome, Uniplaces,
                                                    <a href="{{ $housingAnywhereUrl }}" target="_blank"
                                                        rel="noopener noreferrer" class="text-primary text-decoration-underline">HousingAnywhere</a>
                                                </span>
                                            </div>

                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Facebook groups for flat shares in Valencia</span>
                                            </div>
                                        </div>

                                    </section>
                                    <section class="housing-guide-card">
                                        <h5 class="pt--10">Contracts and deposits</h5>
                                        <div class="check-area-details">
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>For a flat rented as your main home, the legal deposit (fianza) is one
                                                    month's rent.
                                                    Landlords can ask for an extra guarantee, but the total should not
                                                    exceed
                                                    three
                                                    months' rent.</span>
                                            </div>
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>For flats, agency fees are paid by the landlord, not the
                                                    tenant.</span>
                                            </div>

                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Room rentals and short-term contracts follow different rules, so
                                                    always
                                                    read the
                                                    contract carefully and ask what's included (bills, internet,
                                                    cleaning).</span>
                                            </div>
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Always get a written contract and a receipt for every payment.</span>
                                            </div>
                                        </div>

                                    </section>
                                    <section class="housing-guide-card housing-guide-card--safety">
                                        <h5 class="pt--10">Avoiding scams</h5>
                                        <div class="check-area-details">
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Never pay a deposit before seeing the property, in person or on a live
                                                    video call.</span>
                                            </div>
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Be careful with prices that look too good to be true, or landlords who
                                                    say
                                                    they're
                                                    abroad and can't show the flat.</span>
                                            </div>

                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>Pay by bank transfer to an account in the landlord's name, never by
                                                    money
                                                    transfer
                                                    services or in cash without a receipt.</span>
                                            </div>
                                            <div class="single-check">
                                                <i class="far fa-check-circle"></i>
                                                <span>If you're not sure, ask us: we're happy to give you a second
                                                    opinion.</span>
                                            </div>
                                        </div>
                                    </section>

                                </div>
                            </div>

                            <style>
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
                                    text-align: center;
                                    font-size: 24px;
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
                                    margin-top: 40px;
                                    padding: 30px;
                                    border: 1px solid #e7e9ed;
                                    border-radius: 14px;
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

                        </div>

                    </div>

                </div>
            </div>
            </div>
        </section>
        <!-- tution fee end -->

        <!-- New accommodation support sections -->
        <section class="" aria-label="Accommodation support">
            <div class="container">
                <section class="novus-addition-section section-white">
                    <span class="novus-eyebrow">Recommended partners</span>
                    <h3 class="rts-section-title">Our accommodation partners</h3>
                    <p class="desc novus-section-intro">Trusted residences and platforms, with special conditions for Novus
                        students.</p>

                    <div class="novus-partner-grid">
                        <article class="novus-partner-card">
                            <div class="novus-partner-logo novus-partner-logo--micampus">
                                <a href="https://micampusresidencias.com/" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ asset('assets/images/partners/micampus-logo.png') }}" alt="Micampus logo"
                                        loading="lazy">
                                </a>
                            </div>
                            <h4>Micampus</h4>
                            <p>Student accommodation with spaces and services designed for university life.</p>
                            <p class="mt-0 text-center"><span class="text-primary fs-3 fw-bold">50%</span> off the registration
                        fee for Novus students.</p>
                        <div class="text-center mt-0">
                        <a href="https://micampusresidencias.com/en/university-residences-valencia/" target="_blank"
                            class="rts-theme-btn primary">See residences and book</a>
                    </div>
                            <!-- <p class="novus-partner-detail"><strong>Novus student discount:</strong> Details coming
                                soon.
                            </p> -->
                            <!-- <span class="novus-partner-link novus-partner-link--disabled" aria-disabled="true">Booking
                                link
                                coming soon</span> -->
                        </article>

                        <article class="novus-partner-card">
                            <div class="novus-partner-logo novus-partner-logo--micampus">
                                <a href="https://www.spotahome.com/" target="_blank" rel="noopener noreferrer"
                                    aria-label="Visit Spotahome">
                                    <img src="{{ asset('assets/images/partners/Spotahome-logo.png') }}"
                                        alt="Spotahome logo" loading="lazy">
                                </a>
                            </div>
                            <h4>Spotahome</h4>
                            <p>Verified rooms, studios and flats in Valencia for mid and long stays. NOVUS students get an
                                exclusive 20% discount on Spotahome's booking fee, plus personalised help from their booking
                                team. You'll receive your discount code when you enrol.</p>
                            {{-- <p class="novus-partner-detail"><strong>Novus student discount:</strong> Details coming
                            soon.
                        </p>
                        <span class="novus-partner-link novus-partner-link--disabled" aria-disabled="true">Booking
                            link
                            coming soon</span> --}}
                        </article>

                        <article class="novus-partner-card">
                            <div class="novus-partner-logo">
                                <a href="{{ $housingAnywhereUrl }}" target="_blank" rel="noopener noreferrer"
                                    aria-label="Visit HousingAnywhere">
                                    <img src="{{ asset('assets/images/partners/housinganywhere-logo.svg') }}"
                                        alt="HousingAnywhere logo" loading="lazy">
                                </a>
                            </div>
                            <h4>HousingAnywhere</h4>
                            <p>Rooms, studios and flats from verified landlords, booked safely online.</p>
                            <p class="mt-0 text-center">NOVUS students get <span class="text-primary fs-3 fw-bold">20%</span>
                                off the booking fee, refunded after booking.</p>
                            <div class="text-center mt-auto">
                                <a href="{{ $housingAnywhereUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="rts-theme-btn primary">Find accommodation</a>
                            </div>
                        </article>
                    </div>
                    
                    
                </section>

                <section class="novus-addition-section novus-support-section section-grey">
                    <span class="novus-eyebrow">Student support</span>
                    <h3 class="rts-section-title">How Novus helps</h3>
                    <div class="novus-placeholder-panel">
                        <p class="desc">Finding a home in a new country can feel overwhelming, so you won't do it alone.
                            Once you've enrolled, our team will:</p>
                        <ul class="novus-support-list">
                            <li><i class="far fa-check-circle" aria-hidden="true"></i><span><strong>Point you to trusted
                                        options:</strong> our partner residences and platforms, including special conditions
                                    for Novus students where available.</span></li>
                            <li><i class="far fa-check-circle" aria-hidden="true"></i><span><strong>Answer your
                                        questions:</strong> neighbourhoods, transport to campus, budgets and what to look
                                    for in a contract.</span></li>
                            <li><i class="far fa-check-circle" aria-hidden="true"></i><span><strong>Help you spot red
                                        flags:</strong> if a listing or a landlord looks suspicious, send it to us and we'll
                                    take a look.</span></li>
                            <li><i class="far fa-check-circle" aria-hidden="true"></i><span><strong>Welcome you on
                                        arrival:</strong> during orientation week we help you settle in, from your first
                                    metro card to your local registration.</span></li>
                        </ul>
                        <p class="desc novus-support-contact">Have a question about housing? Write to us at <a
                                href="mailto:housing@novuseducation.es">housing@novuseducation.es</a>.</p>
                    </div>
                </section>

                <div class="novus-addition-section">
                    <span class="novus-eyebrow">Need to know</span>
                    <h3 class="rts-section-title">Frequently Asked Questions</h3>
                    <div class="programme-accordion novus-accommodation-accordion">
                        <div class="accordion" id="accommodation-faq-accordion">
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#accommodation-faq-one" aria-expanded="false"
                                    aria-controls="accommodation-faq-one">
                                    When should I start looking for accommodation?
                                </button>
                                <div id="accommodation-faq-one" class="accordion-collapse collapse"
                                    data-bs-parent="#accommodation-faq-accordion">
                                    <div class="accordion-body fs-3">
                                        As soon as you receive your acceptance letter. Some consulates ask for proof of
                                        accommodation for the student visa, so it helps to plan early. Many students book a
                                        short first stay (a few weeks) and look for a longer-term home once they're in
                                        Valencia.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#accommodation-faq-two" aria-expanded="false"
                                    aria-controls="accommodation-faq-two">
                                    Can Novus help me choose an accommodation option?
                                </button>
                                <div id="accommodation-faq-two" class="accordion-collapse collapse"
                                    data-bs-parent="#accommodation-faq-accordion">
                                    <div class="accordion-body fs-3">
                                        Yes. Once you've enrolled, we can point you to our partner residences and platforms,
                                        answer questions about neighbourhoods, transport and budgets, and check a listing if
                                        something looks suspicious. Write to us at housing@novuseducation.es. Please note
                                        that you book and sign directly with the accommodation provider.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#accommodation-faq-three" aria-expanded="false"
                                    aria-controls="accommodation-faq-three">
                                    Are discounts available for Novus students?
                                </button>
                                <div id="accommodation-faq-three" class="accordion-collapse collapse"
                                    data-bs-parent="#accommodation-faq-accordion">
                                    <div class="accordion-body fs-3">
                                        Some of our partners offer special conditions for Novus students. You'll find the
                                        details on each partner card, or write to <a
                                            href="mailto:housing@novuseducation.es"
                                            class="text-primary">housing@novuseducation.es</a> for the latest offers.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="novus-contact-cta">
                    <h3>Need help with your accommodation search?</h3>
                    <p>Our team is happy to point you in the right direction.</p>
                    <a class="novus-contact-button" href="{{ url('/contact') }}">Contact Novus</a>
                </div>
            </div>
        </section>

        <style>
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

            .novus-accommodation-additions {
                padding: 20px 0 100px;
                background: #f8f9fb;
            }

            .novus-addition-section {
                padding: 70px 0 0;
            }

            .novus-eyebrow {
                display: block;
                margin-bottom: 10px;
                color: #c80a1e;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: .12em;
                text-transform: uppercase;
            }

            .novus-section-intro {
                margin-top: 30px;
                margin-bottom: 30px;
            }

            .novus-partner-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 22px;
                align-items: stretch;
            }

            .novus-partner-card {
                display: flex;
                flex-direction: column;
                padding: 26px;
                border: 1px solid #e7e9ed;
                border-top: 3px solid #c80a1e;
                border-radius: 14px;
                background: #fff;
                box-shadow: 0 8px 28px rgba(24, 35, 48, .05);
            }

            .novus-partner-logo {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 250px;
                min-height: 0;
                flex: 0 0 250px;
                margin-bottom: 22px;
                padding: 20px;
                overflow: hidden;
                border-radius: 10px;
                /* background: #f3f5f8; */
                color: #202b38;
                font-size: 22px;
                font-weight: 700;
                text-align: center;
            }

            .novus-partner-logo img {
                display: block;
                width: auto;
                max-width: 100%;
                height: auto;
                max-height: 100%;
                object-fit: contain;
            }

            .novus-partner-logo>a {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
            }

            .novus-partner-logo--micampus {
                flex-direction: column;
                gap: 5px;
            }

            .novus-partner-logo small {
                color: #68717b;
                font-size: 12px;
                font-weight: 500;
            }

            .novus-partner-card h4 {
                margin: 0 0 10px;
                font-size: 21px;
            }

            .novus-partner-card p {
                color: #4d5661;
                font-size: 15px;
                line-height: 1.75;
            }

            .novus-partner-detail {
                margin: 14px 0 20px;
            }

            .novus-partner-link {
                display: inline-block;
                margin-top: auto;
                color: #c80a1e;
                font-size: 14px;
                font-weight: 700;
            }

            .novus-partner-link--disabled {
                color: #68717b;
                font-weight: 500;
            }

            @media (max-width: 991px) {
                .novus-partner-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 767px) {
                .novus-addition-section {
                    padding: 44px 0 0;
                }

                .novus-partner-grid {
                    grid-template-columns: minmax(0, 1fr);
                    gap: 16px;
                }

                .novus-partner-card {
                    padding: 20px;
                }

                .novus-partner-logo {
                    height: 180px;
                    flex-basis: 180px;
                    margin-bottom: 18px;
                    padding: 16px;
                }
            }

            .novus-support-section {}

            .novus-placeholder-panel {
                margin: 30px 0 0;
                padding: 26px;
                border: 1px dashed #cfd5db;
                border-radius: 12px;
                background: #fff;
            }

            .novus-placeholder-panel p {
                margin: 0;
            }

            .novus-support-list {
                display: grid;
                gap: 14px;
                margin: 22px 0 0;
                padding: 0;
                list-style: none;
            }

            .novus-support-list li {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                color: #4d5661;
                font-size: 15px;
                line-height: 1.75;
            }

            .novus-support-list li i {
                flex: 0 0 auto;
                margin-top: 5px;
                color: #c80a1e;
            }

            .novus-support-contact {
                margin-top: 24px !important;
                padding-top: 20px;
                border-top: 1px solid #e7e9ed;
            }

            .novus-support-contact a {
                color: #c80a1e;
                font-weight: 700;
            }

            .novus-faq-list {
                margin-top: 30px;
                display: grid;
                gap: 12px;
            }

            .novus-accommodation-accordion {
                margin-top: 30px;
            }

            .novus-accommodation-accordion .accordion-item {
                overflow: hidden;
            }

            .novus-accommodation-accordion .accordion-body p {
                margin: 0;
            }

            /* Match the Visa Requirements accordion active state. */
            .novus-accommodation-accordion .accordion .accordion-button[aria-expanded="true"] {
                background: var(--rt-primary, #c80a1e);
                color: var(--rt-white, #fff);
                border-color: var(--rt-primary, #c80a1e);
            }

            .novus-accommodation-accordion .accordion .accordion-button[aria-expanded="true"]::after {
                border-color: var(--rt-white, #fff);
            }

            .novus-faq-list details {
                padding: 20px 24px;
                border: 1px solid #e7e9ed;
                border-radius: 10px;
                background: #fff;
            }

            .novus-faq-list summary {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                list-style: none;
                color: #202b38;
                cursor: pointer;
                font-size: 17px;
                font-weight: 700;
            }

            .novus-faq-list summary::-webkit-details-marker {
                display: none;
            }

            .novus-faq-list summary::after {
                content: '+';
                display: inline-flex;
                flex: 0 0 28px;
                justify-content: center;
                width: 28px;
                height: 28px;
                border: 1px solid #c80a1e;
                border-radius: 50%;
                color: #c80a1e;
                font-size: 24px;
                font-weight: 400;
                line-height: 1;
                transition: transform .3s ease, background-color .3s ease, color .3s ease;
            }

            .novus-faq-list details[open] summary::after {
                transform: rotate(45deg);
                background: #c80a1e;
                color: #fff;
            }

            .novus-faq-list details p {
                margin: 14px 0 0;
                color: #4d5661;
                line-height: 1.7;
                animation: novus-faq-answer-in .3s ease both;
            }

            @keyframes novus-faq-answer-in {
                from {
                    opacity: 0;
                    transform: translateY(-6px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .novus-contact-cta {
                margin-top: 50px;
                margin-bottom: 50px;
                padding: 48px 30px;
                border-radius: 14px;
                background: #202b38;
                color: #fff;
                text-align: center;
            }

            .novus-contact-cta h3 {
                margin: 0 0 10px;
                color: #fff;
                font-size: 28px;
            }

            .novus-contact-cta p {
                margin: 0 0 24px;
                color: #e8edf1;
            }

            .novus-contact-button {
                display: inline-block;
                padding: 13px 26px;
                border-radius: 5px;
                background: #c80a1e;
                color: #fff;
                font-weight: 700;
            }

            .novus-contact-button:hover {
                color: #fff;
                background: #a50818;
            }

            @media (max-width: 991px) {
                .novus-partner-grid {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 575px) {
                .novus-addition-section {
                    padding-top: 50px;
                }

                .novus-partner-card,
                .novus-contact-cta {
                    padding: 22px 18px;
                }
            }
        </style>

        @include($footer . 'footer__default', ['class' => 'v__1'])
    @endsection
