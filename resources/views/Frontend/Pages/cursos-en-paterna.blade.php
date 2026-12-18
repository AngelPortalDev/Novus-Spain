@extends($layout)

@section('content')
    @include($header . 'header-two')

    <main class="paterna-landing">
        <section class="rts-breadcrumb breadcrumb-height paterna-landing-hero"
            style="background-image: url('{{ asset('assets/images/valencia/areas/paterna.webp') }}')">
            <div class="container breadcrumb-content">
                <nav aria-label="Ruta de navegación">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Todos los cursos</li>
                    </ol>
                </nav>
                <h1 class="section-title">Cursos de idiomas en Paterna</h1>
                <p class="text-white mt-3 mb-0">Grupos reducidos en Novus, junto a Parc Central. Prueba de nivel gratuita los días 14, 16 y 19 de enero.</p>
            </div>
        </section>

        <section class="paterna-landing-courses" aria-label="Cursos disponibles">
            <div class="container paterna-course-grid">
                <article class="paterna-course">
                    <div class="paterna-course-media">
                        <img src="{{ asset('assets/images/paterna/course-01.jpg') }}" alt="Cursos de inglés" loading="lazy">
                    </div>
                    <div class="paterna-course-body">
                        <h2>Cursos de inglés</h2>
                        <p class="paterna-course-desc">Inglés por niveles, conversación o ambos.</p>
                        <a class="rts-theme-btn primary" href="{{ route('cursos-de-ingles-en-paterna') }}">Ver cursos de inglés</a>
                    </div>
                </article>
                <article class="paterna-course" lang="en">
                    <div class="paterna-course-media">
                        <img src="{{ asset('assets/images/paterna/course-02.jpg') }}" alt="Spanish courses" loading="lazy">
                    </div>
                    <div class="paterna-course-body">
                        <h2>Spanish courses</h2>
                        <p class="paterna-course-desc">Spanish for international residents.</p>
                        <a class="rts-theme-btn primary" href="{{ route('learn-spanish-in-paterna') }}">View Spanish courses</a>
                    </div>
                </article>
                <article class="paterna-course">
                    <div class="paterna-course-media">
                        <img src="{{ asset('assets/images/event/empresas-hero.jpg') }}" alt="Empresas language training" loading="lazy">
                    </div>
                    <div class="paterna-course-body">
                        <h2>Empresas</h2>
                        <p class="paterna-course-desc">Formación de idiomas para tu equipo.</p>
                        <a class="rts-theme-btn primary" href="{{ route('empresas') }}">Ver formación para empresas</a>
                    </div>
                </article>
            </div>
        </section>
    </main>

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
