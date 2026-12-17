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
