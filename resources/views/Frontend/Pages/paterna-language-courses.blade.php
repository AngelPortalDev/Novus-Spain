@extends($layout)

@section('content')
    @include($header . 'header-two')
    <main class="paterna-landing">
        <section class="rts-breadcrumb breadcrumb-height paterna-landing-hero"
            style="background-image: url('{{ asset('assets/images/valencia/areas/paterna.webp') }}')">
            <div class="container breadcrumb-content">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">{{ $page['home'] }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page['title'] }}</li>
                </ol>
                <h1 class="section-title">{{ $page['title'] }}</h1>
            </div>
        </section>

        <section class="container paterna-landing-intro">
            <div class="paterna-intro-copy">
                <span class="paterna-eyebrow">
                    <i class="fa-regular fa-location-dot" aria-hidden="true"></i>
                    Novus · Parc Central, Paterna
                </span>
                <h2>{{ $page['heading'] }}</h2>
                <p class="paterna-lead">{{ $page['intro'] }}</p>
                <ul class="paterna-highlights">
                    <li>
                        <i class="fa-regular fa-users" aria-hidden="true"></i>
                        <span>{{ $audience === 'english' ? 'Grupos reducidos' : 'Small groups' }}</span>
                    </li>
                    <li>
                        <i class="fa-regular fa-comments" aria-hidden="true"></i>
                        <span>{{ $audience === 'english' ? 'Enfoque práctico y oral' : 'Practical everyday speaking' }}</span>
                    </li>
                    <li>
                        <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
                        <span>{{ $audience === 'english' ? 'Sin compromiso' : 'No obligation' }}</span>
                    </li>
                </ul>
            </div>
            <aside class="paterna-landing-test">
                <span class="paterna-test-badge">
                    {{ $audience === 'english' ? '100% Gratuita' : '100% Free' }}
                </span>
                <h3>{{ $page['test'] }}</h3>
                <p class="paterna-test-dates">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                    <span>{{ $page['dates'] }}</span>
                </p>
                <a class="rts-theme-btn primary paterna-test-btn" href="#paterna-courses-heading">
                    <span>{{ $page['cta'] }}</span>
                    <i class="fa-regular fa-arrow-right" aria-hidden="true"></i>
                </a>
            </aside>
        </section>

        <section class="paterna-landing-courses" aria-labelledby="paterna-courses-heading">
            <div class="container">
                <div class="paterna-courses-header">
                    <h2 id="paterna-courses-heading">{{ $page['courses_heading'] }}</h2>
                </div>
                <div class="paterna-course-grid {{ count($page['courses']) === 1 ? 'paterna-course-grid--single' : '' }}">
                    @foreach ($page['courses'] as $slug => $course)
                        <article class="paterna-course">
                            <div class="paterna-course-media">
                                <img src="{{ asset('assets/images/paterna/'.$course['image']) }}" alt="{{ $course['name'] }}" loading="lazy">
                            </div>
                            <div class="paterna-course-body">
                                <h3>{{ $course['name'] }}</h3>
                                <p class="paterna-course-desc">{{ $course['description'] }}</p>
                                <div class="paterna-course-audience">
                                    <i class="fa-regular fa-user-check" aria-hidden="true"></i>
                                    <p><strong>{{ $page['for'] }}:</strong> {{ $course['audience'] }}</p>
                                </div>
                                <a class="rts-theme-btn primary paterna-course-cta" href="{{ route('campaign-signup', [
                                    'course' => $slug,
                                    'campaign_audience' => $audience,
                                ] + $tracking) }}">
                                    <span>{{ $page['cta'] }}</span>
                                    <i class="fa-regular fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
