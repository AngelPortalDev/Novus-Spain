@extends($layout)
@section('content')
    @include($header . 'header-two')
    @include($elements . 'breadcrumb', [
        'class' => 'breadcrumb-height breadcumb-bg',
        'image' => '../event/empresas-hero.jpg',
        'title' => 'Formación en idiomas para tu equipo, bonificable a través de FUNDAE',
        'page' => 'Empresas',
        'cta_url' => '#prueba-de-nivel',
        'cta_label' => 'Solicita una prueba de nivel gratuita',
    ])
    <style>
        .empresas-page {
            --empresas-accent: #c9002b;
            --empresas-ink: #17243a;
            color: var(--empresas-ink);
        }

        .empresas-page h1,
        .empresas-page h2,
        .empresas-page h3 {
            color: inherit;
        }

        .empresas-hero {
            padding: clamp(64px, 9vw, 140px) 0;
            background: var(--empresas-ink);
            color: #fff;
        }

        .empresas-hero h1 {
            max-width: 900px;
            margin-bottom: 28px;
            font-size: clamp(34px, 5vw, 64px);
            line-height: 1.12;
        }

        .empresas-section {
            padding: clamp(44px, 6vw, 84px) 0;
        }

        .empresas-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .empresas-card,
        .empresas-form {
            padding: clamp(20px, 4vw, 36px);
            border: 1px solid #dce1e8;
            border-radius: 10px;
            background: #fff;
        }

        .empresas-card {
            display: grid;
            grid-template-rows: subgrid;
            grid-row: span 4;
            row-gap: 0;
            overflow: hidden;
            padding: 0 0 28px;
            border-top: 4px solid var(--empresas-accent);
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(23, 36, 58, .08);
        }

        .empresas-card-image {
            display: block;
            width: 100%;
            height: 300px;
            object-fit: cover;
        }



        .empresas-card h3,
        .empresas-card p {
            margin-right: 30px;
            margin-left: 30px;
        }

        .empresas-card h3 {
            margin-top: 26px;
        }

        .empresas-card p:last-child {
            margin-bottom: 0;
        }

        .empresas-hours,
        .empresas-direct a {
            color: var(--empresas-accent);
            font-weight: 700;
        }

        .empresas-details {
            margin: 24px 0 0;
        }

        .empresas-alt {
            background: #f5f6f8;
        }

        .empresas-steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin: 0;
            padding: 0;
            list-style: none;
            counter-reset: empresas-step;
        }

        .empresas-steps li {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: clamp(22px, 3vw, 30px);
            border: 1px solid #dce1e8;
            border-top: 4px solid var(--empresas-accent);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(23, 36, 58, .08);
            counter-increment: empresas-step;
        }

        .empresas-steps li::before {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            margin-bottom: 14px;
            border-radius: 50%;
            background: var(--empresas-accent);
            color: #fff;
            font-family: Arial, sans-serif;
            color: var(--empresas-accent);
            color: #fff;
            font-size: 22px;
            font-weight: 700;
            content: '✓';
        }

        .empresas-steps li:nth-child(1)::before {
            content: '₿';
        }

        .empresas-steps li:nth-child(2)::before {
            content: '◆';
        }

        .empresas-steps li:nth-child(3)::before {
            content: '↗';
        }

        .empresas-steps li::before {
            content: none !important;
        }

        .empresas-step-icon {
            display: inline-grid;
            place-items: center;
            width: 48px;
            height: 48px;
            margin: 0 0 16px;
            border-radius: 50%;
            color: #fff;
            font-size: 20px;
        }

        .empresas-level-intro {
            grid-column: 1;
            display: flex;
            flex-direction: column;
            gap: 22px;
            align-self: start;
        }

        .empresas-level-intro img {
            height: 740px;
            width: 100%;
            object-fit: cover;
            border-radius: 12px;
        }

        #prueba-de-nivel {
            scroll-margin-top: 120px;
        }

        .empresas-form-wrap {
            display: grid;
            grid-template-columns: minmax(240px, .8fr) minmax(0, 1.4fr);
            align-items: start;
            gap: 34px;
            max-width: 1100px;
            margin-inline: auto;
        }

        .empresas-form-column {
            min-width: 0;
        }

        .empresas-form-column>.alert {
            margin: 0 0 16px;
        }

        .empresas-field label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .empresas-field input,
        .empresas-field select,
        .empresas-field textarea {
            width: 100%;
            min-height: 46px;
            padding: 10px 12px;
            border: 1px solid #8792a2;
            border-radius: 5px;
            background: #fff;
            color: var(--empresas-ink);
        }

        .empresas-field select {
            appearance: none;
            padding-right: 42px;
            background-color: #fff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2317243a' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 14px;
        }

        .empresas-field textarea {
            resize: vertical;
        }

        .empresas-field-wide {
            grid-column: 1 / -1;
        }

        .empresas-action {
            display: inline-block;
            padding: 13px 22px;
            border: 0;
            border-radius: 5px;
            background: var(--empresas-accent);
            color: #fff;
            font-weight: 700;
        }

        .empresas-action:hover,
        .empresas-action:focus-visible {
            background: #a30023;
            color: #fff;
        }

        .empresas-submit.is-loading {
            cursor: wait;
            opacity: .8;
        }

        .empresas-submit.is-loading::before {
            display: inline-block;
            width: 1em;
            height: 1em;
            margin-right: 8px;
            border: 2px solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            vertical-align: -2px;
            animation: empresas-spinner .7s linear infinite;
            content: '';
        }

        @keyframes empresas-spinner {
            to {
                transform: rotate(360deg);
            }
        }

        .empresas-form {
            position: relative;
        }

        .empresas-form.is-loading::after {
            position: absolute;
            inset: 0;
            z-index: 2;
            border-radius: 10px;
            background: rgba(255, 255, 255, .92);
            content: '';
        }

        .empresas-form-loader {
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            color: #17243a;
            font-size: 14px;
            font-weight: 600;
            opacity: 0;
            pointer-events: none;
            transform: translate(-50%, -50%);
        }

        .empresas-form.is-loading .empresas-form-loader {
            opacity: 1;
        }

        .empresas-form-loader::before {
            width: 66px;
            height: 66px;
            border: 3px solid rgba(201, 0, 43, .18);
            border-top-color: #c9002b;
            border-radius: 50%;
            animation: empresas-spinner .9s linear infinite;
            content: '';
        }

        .empresas-form-loader img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            animation: empresas-logo-pulse 1.4s ease-in-out infinite;
        }

        .empresas-form-loader-logo {
            position: absolute;
            top: 33px;
            left: 50%;
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            transform: translate(-50%, -50%);
        }

        @keyframes empresas-logo-pulse {
            50% {
                transform: scale(1.12);
            }
        }

        .empresas-form .empresas-action,
        .empresas-direct {
            margin-top: 24px;
        }

        .empresas-field-error {
            margin: 4px 0 0;
            color: #a30023;
        }

        @media (max-width: 767px) {

            .empresas-grid,
            .empresas-steps {
                grid-template-columns: 1fr;
            }

            .empresas-level-intro {
                display: flex;
            }

            .empresas-form-wrap {
                display: block;
            }

            .empresas-level-intro img {
                display: none;
            }
        }
    </style>

    <main class="empresas-page" lang="es">
        {{-- <section class="empresas-hero">
            <div class="container">
                <h1>Formación en idiomas para tu equipo, bonificable a través de FUNDAE</h1>
                <a class="empresas-action" href="#prueba-de-nivel">Solicita una prueba de nivel gratuita</a>
            </div>
        </section> --}}

        <section class="empresas-section">
            <div class="container">
                <h2>Nuestros programas</h2>
                <div class="empresas-grid">
                    <article class="empresas-card">
                        <img class="empresas-card-image" src="{{ asset('assets/images/FUNDAE/business-english.jpg') }}"
                            alt="Equipo realizando formación en inglés" loading="lazy">
                        <h3>Business English</h3>
                        <p class="empresas-hours">60 horas</p>
                        <p>Reuniones, emails, presentaciones y llamadas con clientes internacionales, más un módulo
                            intensivo de habilidades.</p>
                    </article>
                    <article class="empresas-card">
                        <img class="empresas-card-image" src="{{ asset('assets/images/FUNDAE/spanish.jpg') }}"
                            alt="Español para personal internacional" loading="lazy">
                        <h3>Español para personal internacional</h3>
                        <p class="empresas-hours">60 horas</p>
                        <p>Para que vuestro equipo extranjero se desenvuelva en el trabajo y en el día a día, más un módulo
                            intensivo de habilidades.</p>
                    </article>
                </div>
                <p class="empresas-details text-center">Grupos reducidos, 2 sesiones por semana, en Novus (Paterna) o en
                    vuestra
                    empresa.</p>
            </div>
        </section>

        <section class="empresas-section empresas-alt">
            <div class="container">
                <h2>¿Cómo funciona la bonificación?</h2>
                <ol class="empresas-steps">
                    <li><span class="empresas-step-icon" style="background:#C80A1E" aria-hidden="true"><i
                                class="fas fa-wallet"></i></span><span>Tu empresa tiene un crédito anual de formación según
                            sus cotizaciones.</span></li>
                    <li><span class="empresas-step-icon" style="background:#C80A1E" aria-hidden="true"><i
                                class="fas fa-users"></i></span><span>Organizamos el curso a medida de tu equipo.</span>
                    </li>
                    <li><span class="empresas-step-icon" style="background:#C80A1E" aria-hidden="true"><i
                                class="fas fa-hand-holding-usd"></i></span><span>El coste se recupera mediante
                            bonificaciones en los seguros sociales.</span></li>
                </ol>
            </div>
        </section>

        <section class="empresas-section" id="prueba-de-nivel" tabindex="-1" aria-labelledby="prueba-de-nivel-titulo">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 id="prueba-de-nivel-titulo">Primer paso: prueba de nivel gratuita</h2>
                    <p>Sin compromiso. Evaluamos el nivel de tu equipo y te proponemos el grupo adecuado.</p>
                </div>
                <div class="empresas-form-wrap">
                    <div class="empresas-level-intro">
                        <img src="{{ asset('assets/images/paterna/novus-classroom.jpg') }}" alt="Aula de Novus en Paterna"
                            loading="lazy">
                    </div>

                    <div class="empresas-form-column">
                        @if (session('empresas_status'))
                            <p class="alert alert-success" role="status">{{ session('empresas_status') }}</p>
                        @endif

                        @error('envio')
                            <p class="alert alert-danger" role="alert">{{ $message }}</p>
                        @enderror
                        @if ($errors->any() && !$errors->has('envio'))
                            <p class="alert alert-danger" role="alert">Revisa los campos indicados e inténtalo de nuevo.
                            </p>
                        @endif

                        <form class="empresas-form" method="post" action="{{ route('empresas.enquire') }}">
                            @csrf
                            <span class="empresas-form-loader" role="status" aria-live="polite">
                                <span class="empresas-form-loader-logo"><img
                                        src="{{ asset('assets/images/logo/novus-favicon.png') }}" alt=""></span>
                                <span>Enviando tu solicitud...</span>
                            </span>

                            <div class="empresas-grid">
                                @foreach ([
            'empresa' => ['Empresa', 'text', 'organization', 150],
            'nombre' => ['Nombre', 'text', 'name', 150],
            'cargo' => ['Cargo', 'text', 'organization-title', 150],
            'email' => ['Email', 'email', 'email', 254],
            'telefono' => ['Teléfono', 'tel', 'tel', 40],
            'empleados' => ['Nº de empleados', 'number', 'off', null],
        ] as $field => [$label, $type, $autocomplete, $maxLength])
                                    <div class="empresas-field">
                                        <label for="empresas-{{ $field }}">{{ $label }}</label>
                                        <input id="empresas-{{ $field }}" name="{{ $field }}"
                                            type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                                            value="{{ is_scalar(old($field)) ? old($field) : '' }}" required
                                            @if ($maxLength) maxlength="{{ $maxLength }}" @endif
                                            @if ($type === 'number') min="1" max="2147483647" @endif
                                            @error($field) aria-invalid="true" aria-describedby="empresas-{{ $field }}-error" @enderror>
                                        @error($field)
                                            <p class="empresas-field-error" id="empresas-{{ $field }}-error">
                                                {{ $message }}</p>
                                        @enderror
                                    </div>
                                @endforeach

                                <div class="empresas-field empresas-field-wide">
                                    <label for="empresas-programa">Programa de interés</label>
                                    <select id="empresas-programa" name="programa" required
                                        @error('programa') aria-invalid="true" aria-describedby="empresas-programa-error" @enderror>
                                        <option value="">Selecciona un programa</option>
                                        @foreach ($empresasProgrammes as $programme)
                                            <option value="{{ $programme }}" @selected(old('programa') === $programme)>
                                                {{ $programme }}</option>
                                        @endforeach
                                    </select>
                                    @error('programa')
                                        <p class="empresas-field-error" id="empresas-programa-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="empresas-field empresas-field-wide">
                                    <label for="empresas-mensaje">Mensaje (opcional)</label>
                                    <textarea id="empresas-mensaje" name="mensaje" rows="5" maxlength="2000" data-max-words="200"
                                        @error('mensaje') aria-invalid="true" aria-describedby="empresas-mensaje-error" @enderror>{{ is_scalar(old('mensaje')) ? old('mensaje') : '' }}</textarea>
                                    @error('mensaje')
                                        <p class="empresas-field-error" id="empresas-mensaje-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <button class="empresas-action empresas-submit" type="submit">Enviar solicitud</button>
                        </form>
                    </div>

                </div>
                <p class="empresas-direct text-center">¿Prefieres hablar directamente? Llama a Mireille Morejón, directora
                    académica: <a href="tel:+34680393753">+34 680 39 37 53</a></p>
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('#empresas-mensaje[data-max-words]').forEach(function(field) {
            field.addEventListener('input', function() {
                var words = field.value.trim().split(/\s+/).filter(Boolean);
                if (words.length > 200) field.value = words.slice(0, 200).join(' ');
            });
        });

        document.querySelectorAll('.empresas-form').forEach(function(form) {
            form.addEventListener('submit', function() {
                var button = form.querySelector('.empresas-submit');
                if (!button) return;

                form.classList.add('is-loading');
                button.classList.add('is-loading');
                button.disabled = true;
                button.textContent = 'Enviando...';
            });
        });
    </script>

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
