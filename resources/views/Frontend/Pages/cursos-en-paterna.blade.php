@extends($layout)
@section('content')
    @include($header . 'header-two')
    @include($elements . 'breadcrumb', [
        'class' => 'breadcrumb-height breadcumb-bg',
        'image' => '../valencia/areas/paterna.webp',
        'title' => 'Aprende idiomas en Paterna, junto a Parc Central',
        'page' => 'Cursos en Paterna'    
    ])
    <style>
        .paterna-page {
            --red: #c9002b;
            --ink: #17243a;
            color: var(--ink)
        }

        .paterna-hero {
            padding: 110px 0;
            background: var(--ink);
            color: #fff
        }

        .paterna-hero h1 {
            max-width: 800px;
            margin: 0;
            font-size: clamp(36px, 5vw, 64px);
            line-height: 1.1;
            color: #fff
        }

        .paterna-section {
            padding: 80px 0
        }

        .paterna-intro {
            display: grid;
            grid-template-columns: 1fr 390px;
            gap: 48px;
            align-items: center
        }

        .paterna-intro h2 {
            font-size: 42px;
            line-height: 1.2
        }

        .paterna-classroom {
            height: 480px;
            overflow: hidden;
            border-radius: 10px
        }

        .paterna-classroom img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .paterna-courses {
            background: #f5f6f8
        }

        .paterna-courses h2 {
            text-align: center;
            margin-bottom: 35px
        }

        .paterna-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px
        }

        .paterna-card {
            display: flex;
            flex-direction: column;
            padding: 28px;
            border-top: 4px solid var(--red);
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 8px 25px #17243a14
        }

        .paterna-card { padding: 20px; overflow: hidden; border: 1px solid #c9c9c9; border-top: 0; box-shadow: none; }
        .paterna-card-image { display:block; width:100%; aspect-ratio:16/9; object-fit:cover; border-radius:10px; margin-bottom: 10px }
        .paterna-card h3 { margin: 26px 0 12px; font-family: Georgia, serif; font-weight:400; }
        .paterna-card .rts-theme-btn { align-self:flex-start; width:52px; height:52px; padding:0; margin-top:18px; border:1px solid #17243a; border-radius:50%; font-size:0; }
        .paterna-card .rts-theme-btn::after { content:'↗'; display:grid; place-items:center; width:100%; height:100%; color:#17243a; font-size:22px; }
        .paterna-card .rts-theme-btn { width:auto; height:auto; padding:14px 24px; border:0; border-radius:4px; font-size:16px; color:#fff; background:var(--red); }
        .paterna-card .rts-theme-btn::after { content:none; }

        .paterna-card h3 {
            margin: 0 0 12px
        }

        .paterna-card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            margin-bottom: 22px;
            border-radius: 50%;
            background: #fff1f4;
            color: var(--red);
            font-size: 23px;
        }

        .paterna-card-number {
            display: block;
            margin-bottom: 18px;
            color: var(--red);
            font-size: 46px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -2px;
        }

        .paterna-card p {
            flex: 1;
            color: #596373;
            text-align: left !important;
        }

        .paterna-card .rts-theme-btn {
            align-self: flex-start;
            margin-top: 18px
        }

        .paterna-note {
            text-align: center;
            margin-top: 30px;
            font-weight: 600
        }

        .paterna-contact {
            text-align: center
        }

        .paterna-contact a {
            color: var(--red);
            font-weight: 600
        }

        @media(max-width:767px) {

            .paterna-intro,
            .paterna-grid {
                grid-template-columns: 1fr
            }

            .paterna-section {
                padding: 55px 0
            }

            .paterna-classroom {
                height: 360px
            }
        }
    </style>
    <main class="paterna-page" lang="es">
        {{-- <section class="paterna-hero">
            <div class="container">
                <h1>Aprende idiomas en Paterna, junto a Parc Central</h1>
            </div>
        </section> --}}
        <section class="paterna-section">
            <div class="container paterna-intro">
                <div>
                    <h2>Un espacio cercano para aprender y practicar idiomas</h2>
                    <p class="fs-3">Mejora tu comunicación en grupos reducidos, con clases prácticas y un ambiente cercano en Novus,
                        junto a Parc Central.</p>
                    <p class="fs-3">Elige el curso que más encaja contigo y déjanos tus datos para avisarte cuando abramos los grupos.
                    </p>
                </div>
                <div class="paterna-classroom"><img src="{{ asset('assets/images/paterna/novus-classroom.jpg') }}"
                        alt="Adultos aprendiendo en un aula de idiomas"></div>
            </div>
        </section>
        <section class="paterna-section paterna-courses">
            <div class="container">
                <h2>Cursos para adultos</h2>
                <div class="paterna-grid">
                    <article class="paterna-card">
                        <img class="paterna-card-image" src="{{ asset('assets/images/paterna/course-01.jpg') }}" alt="Inglés desde cero" loading="lazy">
                        <h4>Inglés desde cero</h4>
                        <p>Para empezar desde el principio, en grupo reducido.</p><a class="rts-theme-btn primary"
                            href="https://docs.google.com/forms/d/1Ku5BEbgfU3qpV6Qhs-4F2lSllcFfvhSCWZ3-6RkuxlM/viewform"
                            target="_blank" rel="noopener noreferrer">Me interesa</a>
                    </article>
                    <article class="paterna-card">
                        <img class="paterna-card-image" src="{{ asset('assets/images/paterna/course-02.jpg') }}" alt="English Conversation" loading="lazy">
                        <h4>English Conversation</h4>
                        <p style="text-align: left !important; margin-left: 0 !important; margin-right: 0 !important;">Para ganar fluidez y confianza hablando.</p><a class="rts-theme-btn primary"
                            href="https://docs.google.com/forms/d/1Ku5BEbgfU3qpV6Qhs-4F2lSllcFfvhSCWZ3-6RkuxlM/viewform"
                            target="_blank" rel="noopener noreferrer">Me interesa</a>
                    </article>
                    <article class="paterna-card">
                        <img class="paterna-card-image" src="{{ asset('assets/images/paterna/course-03.jpg') }}" alt="Español para residentes" loading="lazy">
                        <h4>Español para residentes internacionales</h4>
                        <p>Para desenvolverte en el día a día en Valencia.</p><a class="rts-theme-btn primary"
                            href="https://docs.google.com/forms/d/1weFBLlHeB8AecBis8yTPCnPcIL2_L5q_EndenkRRYbE/viewform"
                            target="_blank" rel="noopener noreferrer">Me interesa</a>
                    </article>
                </div>
                <p class="paterna-note">Déjanos tus datos y te avisaremos cuando abramos los grupos.</p>
            </div>
        </section>
        <section class="paterna-section paterna-contact">
            <div class="container">
                <h2>¿Quieres más información?</h2>
                <p>Mireille Morejón, directora académica – <a
                        href="mailto:mireille@novuseducation.es">mireille@novuseducation.es</a> · <a
                        href="tel:+34680393753">+34 680 39 37 53</a></p>
            </div>
        </section>
    </main>
    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
