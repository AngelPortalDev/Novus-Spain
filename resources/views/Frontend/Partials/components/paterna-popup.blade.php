<dialog id="paterna-popup" class="paterna-popup" aria-labelledby="paterna-popup-title">
    <form method="dialog">
        <button class="paterna-popup-close" type="submit" aria-label="Close / Cerrar" autofocus>×</button>
    </form>
    <div class="paterna-popup-header">
        <div class="paterna-popup-eyebrow"><span lang="es">Solo en Paterna</span><span aria-hidden="true"> · </span><span>Local launch</span></div>
        <h2 id="paterna-popup-title"><span lang="es">Prueba de nivel gratuita</span><span class="paterna-popup-slash"> / </span><br>Free level test – Paterna</h2>
        <p class="paterna-popup-subtitle"><span lang="es">Grupos reducidos · plazas limitadas</span><span class="paterna-popup-slash"> / </span><span>Small groups · limited places</span></p>
    </div>
    <div class="paterna-popup-options">
        <a class="paterna-popup-option paterna-popup-english" lang="es"
            href="{{ route('cursos-de-ingles-en-paterna', ['utm_source' => 'novus-website', 'utm_medium' => 'popup', 'utm_campaign' => 'paterna-english']) }}">
            <span class="paterna-popup-option-copy"><strong>Cursos de inglés</strong><span class="paterna-popup-option-meta"><small>Para adultos · hasta 8 por grupo</small><span class="paterna-popup-option-cta">Ver cursos <b aria-hidden="true">↗</b></span></span></span>
        </a>
        <a class="paterna-popup-option paterna-popup-spanish" lang="en"
            href="{{ route('learn-spanish-in-paterna', ['utm_source' => 'novus-website', 'utm_medium' => 'popup', 'utm_campaign' => 'paterna-spanish']) }}">
            <span class="paterna-popup-option-copy"><strong>Spanish courses</strong><span class="paterna-popup-option-meta"><small>Adults · groups of up to 8</small><span class="paterna-popup-option-cta">See courses <b aria-hidden="true">↗</b></span></span></span>
        </a>
    </div>
    <div class="paterna-popup-footer">
        <div>
            <p class="paterna-popup-date-label"><span lang="es">Fechas de la prueba</span> / Test dates</p>
            <ul class="paterna-popup-dates" aria-label="Test dates / Fechas de la prueba">
                @foreach ([14, 16, 19] as $day)
                    <li><time datetime="2027-01-{{ $day }}"><strong>{{ $day }}</strong><span>Ene / Jan</span></time></li>
                @endforeach
            </ul>
        </div>
        <p class="paterna-popup-start"><span lang="es">Inicio de clases: 25 de enero</span><span>Classes start 25 January</span></p>
    </div>
</dialog>
<script>
    (() => {
        const popup = document.getElementById('paterna-popup');
        if (typeof popup.showModal !== 'function') return;

        const seenKey = 'novus:paterna-launch-2027:popup-seen';
        try {
            if (window.localStorage.getItem(seenKey) === '1') return;
            window.localStorage.setItem(seenKey, '1');
        } catch {
            // The campaign links identify visitors arriving from the popup when storage is blocked.
            const query = new URLSearchParams(window.location.search);
            if (query.get('utm_source') === 'novus-website' && query.get('utm_medium') === 'popup') return;
        }

        popup.showModal();

        let navigationTimer;

        popup.addEventListener('click', (event) => {
            const option = event.target.closest('.paterna-popup-option');
            if (!option || event.defaultPrevented || event.button !== 0 ||
                event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ||
                window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            event.preventDefault();
            if (navigationTimer !== undefined) return;

            option.classList.add('is-selected');
            popup.classList.add('is-navigating');
            navigationTimer = window.setTimeout(() => window.location.assign(option.href), 360);
        });

        const resetSelection = () => {
            window.clearTimeout(navigationTimer);
            navigationTimer = undefined;
            popup.classList.remove('is-navigating');
            popup.querySelector('.is-selected')?.classList.remove('is-selected');
        };

        popup.addEventListener('close', resetSelection);
        window.addEventListener('pageshow', (event) => {
            if (event.persisted && popup.open) popup.close();
            resetSelection();
        });

        popup.addEventListener('click', (event) => {
            if (event.target !== popup) return;
            const bounds = popup.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right ||
                event.clientY < bounds.top || event.clientY > bounds.bottom) popup.close();
        });
    })();
</script>
