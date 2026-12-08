@extends($layout)
@section('content')
    @include($header . 'header-two')
    @include($elements . 'breadcrumb', [
        'class' => 'breadcrumb-height breadcumb-bg',
        'image' => 'breadcrumb.jpg',
        'title' => 'Contact Us',
        'page' => 'contact',
    ])
    <style>
        .contact-columns {
            display: grid;
            width: min(1170px, calc(100% - 40px));
            margin-inline: auto;
            gap: 36px;
            padding-block: clamp(40px, 6vw, 80px);
        }

        .contact-columns>section {
            min-width: 0;
        }

        .contact-intro h2 {
            max-width: 17ch;
            margin: 0 0 16px;
            font-size: clamp(30px, 3vw, 46px);
            line-height: 1.12;
        }

        .contact-intro p {
            max-width: 44ch;
            margin: 0;
            color: #596373;
            font-size: clamp(15px, 1.25vw, 17px);
        }

        .contact-reference-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 28px;
        }

        .contact-reference-grid strong {
            color: #17243a;
        }

        .contact-reference-grid p {
            margin: 6px 0 0;
            color: #596373;
            font-size: clamp(14px, 1.2vw, 16px);
            overflow-wrap: anywhere;
        }

        .contact-reference-grid a {
            color: #596373;
        }

        .contact-detail-icon,
        .contact-reference-grid .contact-social a {
            display: inline-grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 50%;
            background: #fff0f3;
            color: #c9002b;
            font-size: 16px;
        }

        .contact-detail-icon {
            margin-right: 8px;
            vertical-align: middle;
        }

        .contact-social {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .contact-reference-grid .contact-social a:hover,
        .contact-reference-grid .contact-social a:focus-visible {
            background: #c9002b;
            color: #fff;
        }

        .novus-contact-form {
            position: relative;
            padding: clamp(20px, 3vw, 38px);
            border-radius: 10px;
            background: #f1f2f4;
        }

        .novus-contact-form h2 {
            margin: 0 0 8px;
            color: #17243a;
            font-size: clamp(23px, 2.2vw, 30px);
        }

        .novus-contact-form p {
            margin: 0 0 22px;
            color: #596373;
            font-size: 15px;
        }

        .novus-contact-fields {
            display: grid;
            gap: 18px;
        }

        .novus-contact-field {
            min-width: 0;
        }

        .novus-contact-field-wide {
            grid-column: 1 / -1;
        }

        .novus-contact-field label {
            display: block;
            color: #596373;
            font-size: 14px;
        }

        .novus-contact-field input,
        .novus-contact-field textarea {
            display: block;
            width: 100%;
            min-height: 36px;
            padding: 5px 0;
            border: 0;
            border-bottom: 1px solid #aeb6c2;
            border-radius: 0;
            background: transparent;
            color: #17243a;
            font-size: 16px;
        }

        .novus-contact-field textarea {
            min-height: 90px;
            resize: vertical;
        }

        .novus-contact-submit {
            margin-top: 22px;
            /* border-radius: 24px; */
            font-size: 14px;
        }

        .novus-contact-form.is-loading::after { position: absolute; inset: 0; z-index: 2; border-radius: 10px; background: rgba(241,242,244,.94); content: ''; }
        .novus-contact-loader { position: absolute; top: 50%; left: 50%; z-index: 3; display: flex; flex-direction: column; align-items: center; gap: 10px; color: #17243a; font-size: 12px; font-weight: 600; opacity: 0; pointer-events: none; transform: translate(-50%, -50%); white-space: nowrap; }
        .novus-contact-form.is-loading .novus-contact-loader { opacity: 1; }
        .novus-contact-loader::before { width: 52px; height: 52px; border: 3px solid rgba(201,0,43,.18); border-top-color: #c9002b; border-radius: 50%; animation: contact-spinner .8s linear infinite; content: ''; }
        .novus-contact-loader img { position: absolute; top: 26px; left: 50%; width: 26px; height: 26px; object-fit: contain; transform: translate(-50%, -50%); animation: contact-logo-pulse 1.3s ease-in-out infinite; }
        @keyframes contact-spinner { to { transform: rotate(360deg); } }
        @keyframes contact-logo-pulse { 50% { transform: translate(-50%, -50%) scale(1.1); } }

        @media (min-width: 520px) {
            .novus-contact-fields {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 768px) {
            .contact-columns {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
                gap: clamp(28px, 5vw, 72px);
            }
        }
    </style>
    <main class="contact-page">
        <!-- rts contact info -->
        <div class="contact-columns">
            <section>
                <div class="contact-intro">
                    {{-- <span>/ get in touch /</span> --}}
                    <h2>We are always ready to help you and answer your questions</h2>
                    <p>Whether you have questions about our courses, admissions or studying at Novus Education, our team is
                        here to guide you every step of the way.</p>
                </div>
                <div class="contact-reference-grid">
                    {{-- <div><strong>Call Center</strong><p>800 100 975 20 34<br>+1 123 1800 234-5678</p></div> --}}
                    <div>
                        <strong><span class="contact-detail-icon" aria-hidden="true"><i
                                    class="fa-solid fa-location-dot"></i></span>Our Location</strong>
                        <p>Carrer Enric Valor, 1<br>46980 Paterna, Valencia</p>
                    </div>
                    <div>
                        <strong><span class="contact-detail-icon" aria-hidden="true"><i
                                    class="fa-regular fa-envelope"></i></span>Email</strong>
                        <p><a href="mailto:info@novuseducation.es">info@novuseducation.es</a></p>
                    </div>
                    <div>
                        <strong>Follow us</strong>
                        <p class="contact-social">
                            <a href="https://www.facebook.com/novuseducations" aria-label="Facebook"><i
                                    class="fa-brands fa-facebook" aria-hidden="true"></i></a>
                            <a href="https://www.instagram.com/novus_education_spain" aria-label="Instagram"><i
                                    class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                        </p>
                    </div>
                </div>
            </section>
            <!-- rts contact info end -->

            <section>
                @if (session('contact_status'))
                    <div class="alert alert-success">{{ session('contact_status') }}</div>
                @endif
                @error('envio')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <form id="contact-form" method="post" action="{{ route('contact.submit') }}" class="novus-contact-form">
                    @csrf
                    <span class="novus-contact-loader" role="status" aria-live="polite"><img src="{{ asset('assets/images/logo/novus-favicon.png') }}" alt=""><span>Sending your message...</span></span>
                    <h2>Get in touch</h2>
                    <p>Define your goals and identify areas where we can add value to your learning.</p>
                    <div class="novus-contact-fields">
                        <div class="novus-contact-field"><label for="contact-name">Name</label><input id="contact-name"
                                name="name" value="{{ old('name') }}" required></div>
                        <div class="novus-contact-field"><label for="contact-email">Email</label><input id="contact-email"
                                name="email" type="email" value="{{ old('email') }}" required></div>
                        <div class="novus-contact-field"><label for="contact-phone">Phone (optional)</label><input
                                id="contact-phone" name="phone" type="tel" value="{{ old('phone') }}"></div>
                        <div class="novus-contact-field"><label for="contact-subject">Subject</label><input
                                id="contact-subject" name="subject" value="{{ old('subject', is_string(request('subject')) ? request('subject') : '') }}" required></div>
                        <div class="novus-contact-field novus-contact-field-wide"><label
                                for="contact-message">Message</label>
                            <textarea id="contact-message" name="message" required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="rts-theme-btn primary novus-contact-submit">Send message</button>
                </form>
            </section>
        </div>


        <!-- other contact method -->
        <div class="rts-campus-contact pb--120">
            <div class="container">
                <!-- <div class="row">
                    <div class="rts-seciton rt-center mb--40">
                        <h2 class="rts__section--title text-capitalize">Other Campus Contacts</h2>
                    </div>
                </div> -->
                <!-- <div class="contact-method">
                    <div class="row justify-content-md-start justify-content-sm-center g-5">
                        <div class="col-lg-4 col-md-6 col-sm-10">
                            <div class="contact-method__single">
                                <div class="contact-img-bg">
                                    <img src="{{ asset('assets/images/contact/01.jpg') }}" alt="">
                                </div>
                                <div class="contact-text">
                                    <h3 class="contact-title">London</h3>
                                    <p class="description">University of London, 15 Talbot Square, Tyburnia, London W2 1TT, UK</p>
                                    <div class="contact-link">
                                        <a href="callto:+442078628360">+44 20 7862 8360</a>
                                        <a href="mailto:Novus Education.info@edu">Novus Education.info@edu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-10">
                            <div class="contact-method__single">
                                <div class="contact-img-bg">
                                    <img src="{{ asset('assets/images/contact/02.jpg') }}" alt="">
                                </div>
                                <div class="contact-text">
                                    <h3 class="contact-title">New York</h3>
                                    <p class="description">80 Washington Square E, New York, NY 10003, USA</p>
                                    <div class="contact-link">
                                        <a href="callto:+442078628360">+44 20 7862 8360</a>
                                        <a href="mailto:Novus Education.info@edu">Novus Education.info@edu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-10">
                            <div class="contact-method__single">
                                <div class="contact-img-bg">
                                    <img src="{{ asset('assets/images/contact/03.jpg') }}" alt="">
                                </div>
                                <div class="contact-text">
                                    <h3 class="contact-title">Boston</h3>
                                    <p class="description">Center for Computing & Data Sciences, 665 Commonwealth Ave, Boston, MA 02215, USA</p>
                                    <div class="contact-link">
                                        <a href="callto:+442078628360">+44 20 7862 8360</a>
                                        <a href="mailto:Novus Education.info@edu">Novus Education.info@edu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="contact-map">
                    <iframe class="contact-map"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3078.23820779009!2d-0.45163102352613466!3d39.509113110378266!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd604534de15b5c5%3A0xe0d99e4209549bd3!2sCarrer%20Enric%20Valor%2C%201%2C%2046980%20Paterna%2C%20Val%C3%A8ncia%2C%20Spain!5e0!3m2!1sen!2sin!4v1793862617218!5m2!1sen!2sin"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <!-- <iframe class="contact-map" src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d6160.669667968647!2d-0.35678395280162095!3d39.461763769640584!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s19%20Menorca%20Street%2C%207%2C%20Valencia%2046023-Valencia%2CSpain!5e0!3m2!1sen!2sin!4v1791366411328!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                </div>
            </div>
        </div>
        <!-- other contact method end -->
    </main>
    <script>
        document.querySelectorAll('.novus-contact-form').forEach(function (form) {
            form.addEventListener('submit', function () {
                if (!form.checkValidity()) return;
                var button = form.querySelector('.novus-contact-submit');
                form.classList.add('is-loading');
                button.disabled = true;
                button.textContent = 'Sending...';
            });
        });
    </script>

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
