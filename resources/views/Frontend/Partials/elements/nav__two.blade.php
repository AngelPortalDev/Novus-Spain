<div class="navigation">
    <nav class="navigation__menu navigation__menu--novus">
        <ul>
            <li class="navigation__menu--item has-child has-arrow">
                <a href="javascript:void(0);" class="navigation__menu--item__link">Language Courses</a>
                <ul class="submenu sub__style">
                    <li><a href="{{ route('general-english-course') }}">General English Course</a></li>
                    <li><a href="{{ route('business-english-course') }}">Business English Course</a></li>
                    <li><a href="{{ route('diploma-in-spanish') }}">NOVUS Diploma in Spanish</a></li>
                    <li><a href="{{ route('spanish-year-packages') }}">Spanish Year Packages</a></li>
                    <li><a href="{{ route('spanish-career-programme') }}">Spanish &amp; Career Programme</a></li>
                </ul>
            </li>
            <li class="navigation__menu--item has-child has-arrow">
                <a href="javascript:void(0);" class="navigation__menu--item__link">Higher Education</a>
                <ul class="submenu sub__style">
                    <li><a href="{{ route('bachelors-degree-pathway') }}">Bachelor's Degree Pathway</a></li>
                    <li><a href="{{ route('novus-diplomas') }}">Novus Diplomas</a></li>
                </ul>
            </li>
            <li class="navigation__menu--item has-child has-arrow">
                <a href="javascript:void(0);" class="navigation__menu--item__link">Courses in Paterna</a>
                <ul class="submenu sub__style">
                    <li><a href="{{ route('cursos-en-paterna') }}" lang="es">Todos los cursos</a></li>
                    <li><a href="{{ route('cursos-de-ingles-en-paterna') }}" lang="es">Cursos de inglés en Paterna</a></li>
                    <li><a href="{{ route('learn-spanish-in-paterna') }}">Learn Spanish in Paterna</a></li>
                    <li><a href="{{ route('empresas') }}" lang="es">Empresas</a></li>
                </ul>
            </li>
            <li class="navigation__menu--item has-child has-arrow">
                <a href="javascript:void(0);" class="navigation__menu--item__link">Living in Valencia</a>
                <ul class="submenu sub__style">
                     <li> <a href="{{ route('student-life') }}">Student Life</a></li>
                    <li><a href="{{ route('accommodation') }}">Accommodation</a></li>
                    <li><a href="{{ route('your-first-weeks-in-valencia') }}">Your First Weeks in Valencia</a></li>
                    <li><a href="{{ route('visa-requirement') }}">Visa Requirements</a></li>
                </ul>
            </li>
            {{-- <li class="navigation__menu--item">
                <a href="{{ route('visa-requirement') }}" class="navigation__menu--item__link">Visa Requirements</a>
            </li> --}}

          <li class="navigation__menu--item has-child has-arrow">
                <a href="#" class="navigation__menu--item__link">About us</a>
                <ul class="submenu sub__style">
                    <li><a href="{{ route('about') }}">NOVUS Education</a></li>
                    <li><a href="{{ route('our-team') }}">Our Team</a></li>
                </ul>
            </li>
            <!-- <li class="navigation__menu--item has-child has-arrow">
                <a href="#" class="navigation__menu--item__link">Blog</a>
                <ul class="submenu sub__style">
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                    <li><a href="{{ route('blog-grid') }}">Blog Grid</a></li>
                    <li><a href="{{ route('blog-list') }}">Blog List</a></li>
                    <li><a href="{{ route('blog-details') }}">Blog Details</a></li>
                </ul>
            </li> -->
            <li class="navigation__menu--item">
                <a href="{{ route('contact') }}" class="navigation__menu--item__link">Contact</a>
            </li>
        </ul>
    </nav>
</div>
