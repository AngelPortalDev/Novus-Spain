@once
<!-- footer -->
<footer class="footer {{ $class ?? '' }}">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer__widget">
                    <div class="footer__widget--logo">
                        <h6 class="footer__widget--title">Novus Education</h6>
                        <p><b>Campus</b> : Carrer Enric Valor, 1, 46980 Paterna, Valencia, Spain</p>

                    </div>

                    <div class="footer__widget--social">
                        <ul class="social">
                            <li class="social__link"><a href="https://www.facebook.com/novuseducations"><i
                                        class="fa-brands fa-facebook"></i></a></li>
                            <li class="social__link"><a href="https://www.instagram.com/novus_education_spain"><i
                                        class="fa-brands fa-instagram"></i></a></li>
                            <li class="social__link"><a href="https://www.linkedin.com/company/novus-education-spain"><i
                                        class="fa-brands fa-linkedin"></i></a></li>
                            <!-- <li class="social__link"><a href="#"><i class="fa-brands fa-youtube"></i></a></li> -->
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer__widget">
                    <h6 class="footer__widget--title"><a class="text-white" href="{{ route('index') }}#language-courses">Language Courses</a></h6>
                    <div class="footer__widget--menu">
                        <ul>
                            <li><a href="{{ route('business-english-course') }}">Business English Course</a></li>
                            <li><a href="{{ route('general-english-course') }}">General English Course</a></li>
                            <li><a href="{{ route('diploma-in-spanish') }}">Diploma in Spanish</a></li>
                            <li><a href="{{ route('empresas') }}">Empresas</a></li>
                            <li><a href="{{ route('cursos-de-ingles-en-paterna') }}" lang="es">Cursos de inglés en Paterna</a></li>
                            <li><a href="{{ route('learn-spanish-in-paterna') }}">Learn Spanish in Paterna</a></li>
                            <li><a href="{{ route('spanish-year-packages') }}">Spanish Year Packages</a></li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer__widget">
                    <h6 class="footer__widget--title">Quick Links</h6>
                    <div class="footer__widget--menu">
                        <ul>

                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('visa-requirement') }}">Visa Requirements</a></li>
                            <li><a href="{{ route('our-team') }}">Our Team</a></li>
                            <li><a href="{{ route('student-life') }}">Student Life</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer__widget">
                    <!-- <h6 class="footer__widget--title">Quick Button</h6> -->
                    <div class="footer__widget--button">
                        <a href="https://one.novuseducation.es/crm/admission-form/" target="_blank"
                            class="cta__button active">Apply Now</a>

                    </div>
                </div>
            </div>
        </div>
        <section class="mt-5 text-center" aria-labelledby="footer-partners-title">
            <h6 id="footer-partners-title" class="footer__widget--title text-white mb-3">Our partners</h6>
            <ul class="list-unstyled d-flex flex-wrap justify-content-center gap-3 mb-0">
                @foreach ([
                    ['Micampus', 'https://micampusresidencias.com/', 'assets/images/partners/micampus-logo.png'],
                    ['Spotahome', 'https://www.spotahome.com/', 'assets/images/partners/Spotahome-logo.png'],
                    ['HousingAnywhere', 'https://housinganywhere.com/universities/novus-education/sign-up', 'assets/images/partners/housinganywhere-logo.svg'],
                    ['Wiselegal', 'https://www.wiselegal.es/', 'assets/images/wiselegal-logo.png'],
                ] as [$name, $url, $logo])
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                            class="d-flex align-items-center justify-content-center bg-white rounded p-2"
                            style="width: 140px; height: 76px;">
                            <img src="{{ asset($logo) }}" alt="{{ $name }}" width="124" height="60"
                                style="width: 124px; height: 60px; object-fit: contain;" loading="lazy">
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
    <!-- <p>tttttttt</p> -->
</footer>
<!-- footer end -->

<!-- footer copyright -->
<div class="copyright">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="copyright__wrapper">
                    <p>Copyright &copy; {{ date('Y') }} All Rights Reserved by <a
                            href="https://www.novuseducation.es/">Novus Education</a> | <a
                            href="{{ route('refund-policy') }}">Refund Policy</a> | <a
                            href="{{ route('terms-and-conditions') }}">Terms & Conditions</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- footer copyright end -->
@endonce
