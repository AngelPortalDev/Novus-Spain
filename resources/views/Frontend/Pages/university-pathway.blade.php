@extends($layout)

{{--
    NOVUS Foundation Programme — standalone flagship programme page.
    Use /foundation-programme as a top-level page, outside the Courses menu.
    Uses the same $layout, $header and $footer variables as the supplied page.
    Copy public/assets/images/pathway from the package into your Laravel public directory.
    Optional overrides: $pathwayApplyUrl and $pathwayEnquiryUrl.
    All component styles are scoped to .npw-page. No new JavaScript dependency is required.
--}}

@section('content')
    @include($header . 'header-two')

    @php
        $npwApplyUrl = $pathwayApplyUrl ?? 'https://one.novuseducation.es/crm/admission-form/';
        $npwEnquiryUrl =
            $pathwayEnquiryUrl ?? 'mailto:info@novuseducation.es?subject=Foundation%20Programme%20-%20fees%20and%20dates';
    @endphp

    <style>
        .npw-page {
            --font-primary: "Inter", sans-serif;
            --font-secondary: "Canela trial";
            --font-hind: "Hind", sans-serif;
            --fontawesome: "fontawesome", sans-serif;
            --rufina: "Rufina", serif;
            --npw-ink: #122b3c;
            --npw-deep: #102735;
            --npw-text: #4b5c67;
            --npw-accent: #c9002b;
            --npw-accent-dark: #a60024;
            --npw-gold: #d5b58a;
            --npw-paper: #f6f3ed;
            --npw-line: #dedfdc;
            background: #fff;
            color: var(--npw-text);
            font-family: var(--font-primary);
            font-size: 16px;
            line-height: 1.75;
            text-align: left;
            overflow-wrap: break-word;
        }

        .npw-page *,
        .npw-page *::before,
        .npw-page *::after {
            box-sizing: border-box;
        }

        .npw-page .npw-wrap {
            width: min(1240px, 100%);
            margin: 0 auto;
            padding: 0 28px;
        }

        .npw-page h1,
        .npw-page h2,
        .npw-page h3,
        .npw-page p,
        .npw-page ul,
        .npw-page ol,
        .npw-page dl,
        .npw-page figure {
            margin: 0;
        }

        .npw-page h1,
        .npw-page h2,
        .npw-page h3 {
            color: var(--npw-ink);
            text-transform: none;
        }

        .npw-page h1,
        .npw-page h2 {
            font-family: var(--font-secondary);
            font-weight: 400;
            letter-spacing: -.04em;
        }

        .npw-page h2 {
            font-size: clamp(34px, 3.4vw, 48px);
            line-height: 1.15;
        }

        .npw-page h3 {
            font-family: var(--font-primary);
            font-size: 22px;
            font-weight: 600;
            line-height: 1.35;
            letter-spacing: -.02em;
        }

        .npw-page p {
            color: inherit;
            font-size: 16px;
            line-height: 1.8;
        }

        .npw-page p+p {
            margin-top: 20px;
        }

        .npw-page strong {
            color: var(--npw-ink);
            font-weight: 650;
        }

        .npw-page a {
            color: #fff;
            text-decoration: none;
        }

        .npw-page a:focus-visible,
        .npw-page summary:focus-visible {
            outline: 3px solid var(--npw-accent);
            outline-offset: 5px;
        }

        .npw-page .npw-hero a:focus-visible,
        .npw-page .npw-closing a:focus-visible {
            outline-color: var(--npw-gold);
        }

        .npw-page .npw-section {
            padding: 96px 0;
            scroll-margin-top: 120px;
        }

        .npw-page .npw-eyebrow {
            display: block;
            margin-bottom: 20px;
            color: var(--npw-accent);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.5;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .npw-page .npw-section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 32px;
            margin-bottom: 42px;
        }

        .npw-page .npw-section-head h2 {
            max-width: 770px;
        }

        .npw-page .npw-section-note {
            flex: 0 0 auto;
            color: #6a757c;
            font-size: 13px;
            letter-spacing: .03em;
        }

        .npw-page .npw-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: flex-start;
        }

        .npw-page .npw-enquiry {
            width: min(100%, 460px);
        }

        .npw-page .npw-enquiry .npw-btn {
            width: 100%;
        }

        .npw-page .npw-enquiry .npw-enquiry-note {
            margin-top: 10px;
            color: #d4dfe5;
            font-size: 13px;
            line-height: 1.6;
        }

        .npw-page .npw-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            min-height: 56px;
            padding: 16px 21px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 650;
            line-height: 1.5;
            text-align: center;
            text-decoration: none;
            transition: background-color .2s, border-color .2s;
        }

        .npw-page .npw-btn-primary {
            background: var(--npw-accent);
            border-color: var(--npw-accent);
            color: #fff;
        }

        .npw-page .npw-btn-primary:hover {
            background: var(--npw-accent-dark);
            border-color: var(--npw-accent-dark);
            color: #fff;
        }

        .npw-page .npw-btn-outline {
            background: transparent;
            border-color: rgba(255, 255, 255, .65);
            color: #fff;
        }

        .npw-page .npw-btn-outline:hover {
            background: #fff;
            border-color: #fff;
            color: var(--npw-ink);
        }

        .npw-page .npw-btn-light {
            background: #fff;
            color: var(--npw-ink);
        }

        .npw-page .npw-btn-light:hover {
            background: #eee6d9;
            color: var(--npw-ink);
        }

        .npw-page .npw-arrow {
            width: 17px;
            height: 17px;
            flex: 0 0 17px;
        }

        .npw-page .npw-hero {
            position: relative;
            isolation: isolate;
            min-height: 680px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: var(--npw-deep);
            color: #fff;
        }

        .npw-page .npw-hero-media {
            position: absolute;
            inset: 0;
            z-index: -3;
        }

        .npw-page .npw-hero-media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 73% center;
        }

        .npw-page .npw-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background: linear-gradient(90deg, rgba(8, 25, 38, .92) 0%, rgba(8, 25, 38, .77) 36%, rgba(8, 25, 38, .3) 70%, rgba(8, 25, 38, .12) 100%);
        }

        .npw-page .npw-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(0deg, rgba(8, 25, 38, .34), transparent 50%);
        }

        .npw-page .npw-hero-inner {
            padding-top: 48px;
            padding-bottom: 58px;
        }

        .npw-page .npw-degree-teaser {
            padding: 20px 0 14px;
            background: var(--npw-accent);
            color: #fff;
        }

        .npw-page .npw-degree-teaser p {
            color: #fff;
            font-size: clamp(15px, 3vw, 26px);
            font-weight: 750;
            line-height: 1.25;
            letter-spacing: -.025em;
        }

        .npw-page .npw-degree-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            padding: 0;
            margin-top: 16px;
            list-style: none;
        }

        .npw-page .npw-degree-tags li {
            padding: 4px 12px;
            border: 1px solid rgba(255, 255, 255, .65);
            border-radius: 999px;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.5;
            list-style: none;
        }

        .npw-page .npw-steps-strip {
            padding: 36px 0;
            background: var(--npw-paper);
            border-bottom: 1px solid var(--npw-line);
        }

        .npw-page .npw-steps-strip ol {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            padding: 0;
            list-style: none;
        }

        .npw-page .npw-steps-strip li {
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--npw-ink);
            font-size: 15px;
            font-weight: 650;
            line-height: 1.45;
            list-style: none;
        }

        .npw-page .npw-steps-strip svg {
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            padding: 9px;
            border-radius: 50%;
            background: #fff;
            color: var(--npw-accent);
        }

        .npw-page .npw-breadcrumbs {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 0;
            margin: 0 0 48px;
            list-style: none;
            color: #d6e0e6;
            font-size: 11px;
            letter-spacing: .07em;
        }

        .npw-page .npw-breadcrumbs li {
            list-style: none;
        }

        .npw-page .npw-breadcrumbs li+li::before {
            content: "/";
            display: inline-block;
            margin-right: 12px;
            opacity: .55;
        }

        .npw-page .npw-breadcrumbs a:hover {
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .npw-page .npw-hero .npw-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 13px;
            color: #f0d7b4;
            margin-bottom: 23px;
        }

        .npw-page .npw-hero .npw-eyebrow::before {
            content: "";
            width: 30px;
            height: 1px;
            background: var(--npw-gold);
        }

        .npw-page .npw-hero h1 {
            color: #fff;
            font-size: clamp(62px, 7.2vw, 102px);
            line-height: .98;
            letter-spacing: -.055em;
            margin-bottom: 27px;
        }

        .npw-page .npw-hero h1 span {
            display: block;
        }

        .npw-page .npw-hero-subtitle {
            max-width: 590px;
            color: #f0f3f5;
            font-size: 20px;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .npw-page .npw-hero-meta {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
            margin-top: 44px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .25);
            width: fit-content;
            max-width: 100%;
        }

        .npw-page .npw-hero-meta span {
            color: #e2e8ec;
            font-size: 12px;
            letter-spacing: .04em;
        }

        .npw-page .npw-hero-meta span+span {
            padding-left: 22px;
            border-left: 1px solid rgba(255, 255, 255, .3);
        }

        .npw-page .npw-jump-bar {
            border-bottom: 1px solid var(--npw-line);
            background: #fff;
        }

        .npw-page .npw-jump-list {
            display: flex;
            gap: 34px;
            padding: 0;
            list-style: none;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .npw-page .npw-jump-list li {
            flex: 0 0 auto;
            list-style: none;
        }

        .npw-page .npw-jump-list a {
            display: block;
            padding: 22px 0 20px;
            border-bottom: 2px solid transparent;
            color: var(--npw-text);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .npw-page .npw-jump-list a:hover,
        .npw-page .npw-jump-list a:focus-visible {
            border-bottom-color: var(--npw-accent);
            color: var(--npw-accent);
        }

        .npw-page .npw-facts-section,
        .npw-page .npw-after-section {
            background: var(--npw-paper);
        }

        .npw-page .npw-pathway-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            padding: 0;
            list-style: none;
        }

        .npw-page .npw-pathway-card {
            padding: 22px;
            border-top: 3px solid var(--npw-gold);
            background: #fff;
            list-style: none;
        }

        .npw-page .npw-pathway-card h3 {
            margin-bottom: 8px;
        }

        .npw-page .npw-pathway-card p {
            font-size: 15px;
            line-height: 1.65;
        }

        .npw-page .npw-highlights {
            margin-bottom: 26px;
        }

        .npw-page .npw-highlights h3 {
            color: var(--npw-accent);
            font-size: 18px;
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .npw-page .npw-highlights .npw-intake-date {
            color: var(--npw-ink);
            font-weight: 650;
        }

        .npw-page .npw-facts {
            border-top: 1px solid #d7d8d4;
            border-bottom: 1px solid #d7d8d4;
        }

        .npw-page .npw-facts-primary,
        .npw-page .npw-facts-secondary {
            display: grid;
            padding: 0;
            margin: 0;
        }

        .npw-page .npw-facts-primary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            border-bottom: 1px solid #d7d8d4;
        }

        .npw-page .npw-facts-secondary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .npw-page .npw-fact {
            min-width: 0;
            padding: 28px 25px;
        }

        .npw-page .npw-fact+.npw-fact {
            border-left: 1px solid #d7d8d4;
        }

        .npw-page .npw-fact dt {
            margin: 0 0 13px;
            color: #68747b;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .npw-page .npw-fact dd {
            margin: 0;
            color: var(--npw-ink);
            font-size: 17px;
            line-height: 1.65;
        }

        .npw-page .npw-fact .npw-value {
            display: block;
            color: var(--npw-ink);
            font-size: 23px;
            font-weight: 600;
            letter-spacing: -.025em;
            line-height: 1.4;
        }

        .npw-page .npw-split {
            display: grid;
            grid-template-columns: .85fr 1.4fr;
            gap: 90px;
            align-items: start;
        }

        .npw-page .npw-overview-copy p {
            font-size: 17px;
            line-height: 1.9;
        }

        .npw-page .npw-overview-copy p:first-child {
            color: var(--npw-ink);
            font-size: 21px;
            line-height: 1.65;
        }

        .npw-page .npw-overview-mark {
            display: flex;
            gap: 24px;
            align-items: center;
            margin-top: 32px;
            padding-top: 25px;
            border-top: 1px solid var(--npw-line);
            color: var(--npw-ink);
            font-size: 12px;
            font-weight: 650;
            letter-spacing: .03em;
        }

        .npw-page .npw-overview-mark span+span {
            padding-left: 24px;
            border-left: 1px solid var(--npw-line);
        }

        .npw-page .npw-timeline-section {
            background: var(--npw-deep);
            color: #c8d3da;
        }

        .npw-page .npw-timeline-section h2,
        .npw-page .npw-timeline-section h3 {
            color: #fff;
        }

        .npw-page .npw-timeline-section .npw-eyebrow {
            color: var(--npw-gold);
        }

        .npw-page .npw-timeline-section .npw-section-note {
            color: #aabdc9;
        }

        .npw-page .npw-timeline {
            --npw-step-gap: 26px;
            position: relative;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: var(--npw-step-gap);
            padding: 20px 0 0;
            list-style: none;
        }

        .npw-page .npw-timeline>li {
            position: relative;
            min-width: 0;
            list-style: none;
        }

        .npw-page .npw-timeline>li:not(:last-child)::before {
            content: "";
            position: absolute;
            top: 30px;
            left: 31px;
            width: calc(100% + var(--npw-step-gap));
            height: 1px;
            background: rgba(213, 181, 138, .4);
        }

        .npw-page .npw-step-number {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            width: 62px;
            height: 62px;
            margin-bottom: 28px;
            border: 1px solid rgba(213, 181, 138, .75);
            border-radius: 50%;
            background: var(--npw-deep);
            color: var(--npw-gold);
            font-family: var(--font-secondary);
            font-size: 25px;
        }

        .npw-page .npw-step-label {
            display: block;
            margin-bottom: 12px;
            color: var(--npw-gold);
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .npw-page .npw-timeline h3 {
            margin-bottom: 13px;
            font-size: 22px;
        }

        .npw-page .npw-timeline p {
            color: #c8d3da;
            font-size: 15px;
            line-height: 1.8;
        }

        .npw-page .npw-inclusions {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 60px;
            align-items: start;
        }

        .npw-page .npw-inclusions h2 {
            margin-bottom: 28px;
        }

        .npw-page .npw-check-list,
        .npw-page .npw-exclusion-list {
            padding: 0;
            list-style: none;
        }

        .npw-page .npw-check-list li {
            display: grid;
            grid-template-columns: 22px minmax(0, 1fr);
            gap: 15px;
            padding: 19px 0;
            border-bottom: 1px solid var(--npw-line);
            color: var(--npw-ink);
            font-size: 16px;
            line-height: 1.7;
            list-style: none;
        }

        .npw-page .npw-check-list li:first-child {
            padding-top: 0;
        }

        .npw-page .npw-check {
            width: 20px;
            height: 20px;
            margin-top: 3px;
            color: var(--npw-accent);
        }

        .npw-page .npw-exclusions {
            padding: 32px;
            background: var(--npw-paper);
            border-top: 3px solid #bdab93;
        }

        .npw-page .npw-exclusions h3 {
            margin-bottom: 24px;
            font-size: 23px;
        }

        .npw-page .npw-exclusion-list li {
            position: relative;
            padding-left: 20px;
            list-style: none;
            color: var(--npw-text);
            font-size: 15px;
            line-height: 1.75;
        }

        .npw-page .npw-exclusion-list li+li {
            margin-top: 19px;
        }

        .npw-page .npw-exclusion-list li::before {
            content: "";
            position: absolute;
            top: 12px;
            left: 0;
            width: 7px;
            height: 1px;
            background: #8f7e68;
        }

        .npw-page .npw-why-section {
            background: var(--npw-paper);
        }

        .npw-page .npw-why-title {
            max-width: 390px;
        }

        .npw-page .npw-reasons {
            padding: 0;
            list-style: none;
            border-top: 1px solid #d8d9d5;
        }

        .npw-page .npw-reasons li {
            display: grid;
            grid-template-columns: 38px minmax(0, 1fr);
            gap: 22px;
            align-items: start;
            padding: 23px 0;
            border-bottom: 1px solid #d8d9d5;
            list-style: none;
        }

        .npw-page .npw-reason-number {
            color: #8e7455;
            font-size: 12px;
            line-height: 2;
        }

        .npw-page .npw-reasons p {
            color: var(--npw-ink);
            font-size: 18px;
            line-height: 1.6;
        }

        .npw-page .npw-faq-heading {
            max-width: 330px;
        }

        .npw-page .npw-faqs {
            border-top: 1px solid var(--npw-line);
        }

        .npw-page .npw-faqs details {
            border-bottom: 1px solid var(--npw-line);
        }

        .npw-page .npw-faqs summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 25px 0;
            color: var(--npw-ink);
            font-size: 17px;
            line-height: 1.5;
            font-weight: 600;
            cursor: pointer;
            list-style: none;
        }

        .npw-page .npw-faqs summary::-webkit-details-marker {
            display: none;
        }

        .npw-page .npw-faqs summary::after {
            content: "+";
            flex: 0 0 26px;
            color: var(--npw-accent);
            font-size: 24px;
            font-weight: 400;
            line-height: 1;
            text-align: center;
        }

        .npw-page .npw-faqs details[open] summary::after {
            content: "−";
        }

        .npw-page .npw-faqs details[open] summary {
            color: var(--npw-accent);
        }

        .npw-page .npw-faq-answer {
            padding: 0 44px 26px 0;
        }

        .npw-page .npw-faq-answer p {
            font-size: 15px;
            line-height: 1.85;
        }

        .npw-page .npw-closing {
            padding: 85px 0 90px;
            background: var(--npw-deep);
            color: #fff;
        }

        .npw-page .npw-closing-inner {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 390px);
            align-items: end;
            gap: 60px;
        }

        .npw-page .npw-closing .npw-eyebrow {
            color: var(--npw-gold);
        }

        .npw-page .npw-closing h2 {
            max-width: 700px;
            color: #fff;
            font-size: clamp(38px, 4.3vw, 58px);
        }

        .npw-page .npw-closing p {
            margin-top: 24px;
            max-width: 580px;
            color: #d4dfe5;
            font-size: 17px;
        }

        .npw-page .npw-closing-actions {
            display: grid;
            gap: 12px;
            min-width: 225px;
        }

        .npw-page .npw-visually-hidden {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            padding: 0 !important;
            margin: -1px !important;
            overflow: hidden !important;
            clip: rect(0, 0, 0, 0) !important;
            white-space: nowrap !important;
            border: 0 !important;
        }

        @media (max-width:1100px) {
            .npw-page .npw-split {
                gap: 50px;
                grid-template-columns: .8fr 1.3fr;
            }

            .npw-page .npw-inclusions {
                gap: 35px;
            }

            .npw-page .npw-fact {
                padding: 25px 19px;
            }

            .npw-page .npw-timeline {
                --npw-step-gap: 18px;
            }

            .npw-page .npw-timeline h3 {
                font-size: 20px;
            }

            .npw-page .npw-timeline p {
                font-size: 14px;
            }

            .npw-page .npw-closing-inner {
                gap: 36px;
            }
        }

        @media (max-width:900px) {
            .npw-page .npw-section {
                padding: 72px 0;
            }

            .npw-page .npw-hero {
                min-height: 660px;
            }

            .npw-page .npw-hero::before {
                background: linear-gradient(90deg, rgba(8, 25, 38, .88), rgba(8, 25, 38, .62) 65%, rgba(8, 25, 38, .3));
            }

            .npw-page .npw-hero-subtitle {
                max-width: 570px;
                font-size: 19px;
            }

            .npw-page .npw-split {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .npw-page .npw-why-title,
            .npw-page .npw-faq-heading {
                max-width: 680px;
            }

            .npw-page .npw-facts-secondary {
                grid-template-columns: 1fr;
            }

            .npw-page .npw-facts-secondary .npw-fact {
                display: grid;
                grid-template-columns: 150px minmax(0, 1fr);
                gap: 20px;
                align-items: baseline;
                padding: 22px 19px;
            }

            .npw-page .npw-facts-secondary .npw-fact+.npw-fact {
                border-left: 0;
                border-top: 1px solid #d7d8d4;
            }

            .npw-page .npw-facts-secondary dt {
                margin: 0;
            }

            .npw-page .npw-timeline {
                grid-template-columns: 1fr;
                padding-top: 0;
                gap: 32px;
            }

            .npw-page .npw-timeline>li:not(:last-child)::before {
                top: 30px;
                left: 30px;
                width: 1px;
                height: calc(100% + 32px);
            }

            .npw-page .npw-timeline>li {
                display: grid;
                grid-template-columns: 62px minmax(0, 1fr);
                gap: 26px;
            }

            .npw-page .npw-step-number {
                margin: 0;
            }

            .npw-page .npw-step-content {
                padding-top: 3px;
            }

            .npw-page .npw-step-label {
                margin-bottom: 8px;
            }

            .npw-page .npw-timeline h3 {
                font-size: 24px;
                margin-bottom: 9px;
            }

            .npw-page .npw-timeline p {
                font-size: 16px;
                max-width: 600px;
            }

            .npw-page .npw-closing-inner {
                grid-template-columns: 1fr;
                align-items: start;
            }

            .npw-page .npw-closing-actions {
                display: flex;
                flex-wrap: wrap;
            }

            .npw-page .npw-closing {
                padding: 70px 0;
            }
        }

        @media (max-width:640px) {
            .npw-page .npw-degree-tags li { font-size: 7px; }
            .npw-page .npw-steps-strip ol {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .npw-page .npw-wrap {
                padding: 0 22px;
            }

            .npw-page .npw-section {
                padding: 58px 0;
                scroll-margin-top: 100px;
            }

            .npw-page h2 {
                font-size: 36px;
            }

            .npw-page .npw-section-head {
                display: block;
                margin-bottom: 30px;
            }

            .npw-page .npw-section-note {
                display: block;
                margin-top: 17px;
            }

            .npw-page .npw-eyebrow {
                margin-bottom: 17px;
                font-size: 10px;
            }

            .npw-page .npw-hero {
                min-height: 690px;
            }

            .npw-page .npw-hero-inner {
                padding-top: 32px;
                padding-bottom: 36px;
            }

            .npw-page .npw-hero-media img {
                object-position: 62% center;
            }

            .npw-page .npw-hero::before {
                background: linear-gradient(90deg, rgba(8, 25, 38, .88), rgba(8, 25, 38, .55));
            }

            .npw-page .npw-breadcrumbs {
                margin-bottom: 38px;
            }

            .npw-page .npw-hero h1 {
                font-size: clamp(48px, 13vw, 74px);
                line-height: 1.04;
                margin-bottom: 24px;
            }

            .npw-page .npw-hero-subtitle {
                font-size: 17px;
                line-height: 1.7;
                margin-bottom: 27px;
            }

            .npw-page .npw-actions {
                align-items: stretch;
                gap: 12px;
            }

            .npw-page .npw-hero .npw-actions {
                flex-direction: column;
            }

            .npw-page .npw-enquiry {
                width: 100%;
            }

            .npw-page .npw-btn {
                min-height: 54px;
                font-size: 10px;
            }

            .npw-page .npw-hero-meta {
                gap: 13px;
                margin-top: 32px;
                padding-top: 19px;
            }

            .npw-page .npw-hero-meta span {
                font-size: 11px;
            }

            .npw-page .npw-hero-meta span+span {
                padding-left: 13px;
            }

            .npw-page .npw-jump-list {
                gap: 26px;
            }

            .npw-page .npw-jump-list a {
                padding: 18px 0 16px;
                font-size: 12px;
            }

            .npw-page .npw-pathway-cards,
            .npw-page .npw-facts-primary {
                grid-template-columns: 1fr;
            }

            .npw-page .npw-pathway-cards {
                gap: 12px;
            }

            .npw-page .npw-facts-primary .npw-fact+.npw-fact {
                border-left: 0;
                border-top: 1px solid #d7d8d4;
            }

            .npw-page .npw-fact {
                padding: 22px 14px;
            }

            .npw-page .npw-fact dt {
                font-size: 10px;
                margin-bottom: 10px;
            }

            .npw-page .npw-fact dd {
                font-size: 14px;
                line-height: 1.65;
            }

            .npw-page .npw-fact .npw-value {
                font-size: 19px;
            }

            .npw-page .npw-facts-secondary .npw-fact {
                grid-template-columns: 1fr;
                gap: 6px;
                padding: 21px 14px;
            }

            .npw-page .npw-facts-secondary dt {
                margin-bottom: 3px;
            }

            .npw-page .npw-overview-copy p {
                font-size: 16px;
                line-height: 1.85;
            }

            .npw-page .npw-overview-copy p:first-child {
                font-size: 20px;
                line-height: 1.65;
            }

            .npw-page .npw-overview-mark {
                gap: 15px;
                font-size: 11px;
            }

            .npw-page .npw-overview-mark span+span {
                padding-left: 15px;
            }

            .npw-page .npw-timeline>li {
                grid-template-columns: 50px minmax(0, 1fr);
                gap: 20px;
            }

            .npw-page .npw-step-number {
                width: 50px;
                height: 50px;
                font-size: 22px;
            }

            .npw-page .npw-timeline>li:not(:last-child)::before {
                top: 24px;
                left: 24px;
            }

            .npw-page .npw-timeline p {
                font-size: 15px;
            }

            .npw-page .npw-inclusions {
                grid-template-columns: 1fr;
                gap: 36px;
            }

            .npw-page .npw-check-list li {
                font-size: 15px;
                gap: 12px;
            }

            .npw-page .npw-exclusions {
                padding: 26px 24px;
            }

            .npw-page .npw-reasons li {
                grid-template-columns: 25px minmax(0, 1fr);
                gap: 18px;
                padding: 21px 0;
            }

            .npw-page .npw-reasons p {
                font-size: 17px;
            }

            .npw-page .npw-faqs summary {
                padding: 22px 0;
                gap: 15px;
                font-size: 16px;
            }

            .npw-page .npw-faq-answer {
                padding-right: 15px;
            }

            .npw-page .npw-closing {
                padding: 60px 0;
            }

            .npw-page .npw-closing h2 {
                font-size: 41px;
            }

            .npw-page .npw-closing p {
                font-size: 16px;
            }

            .npw-page .npw-closing-actions {
                display: grid;
                width: 100%;
            }
        }

        @media (prefers-reduced-motion:reduce) {
            .npw-page .npw-btn {
                transition: none;
            }
        }

        @media print {
            .npw-page .npw-hero {
                min-height: auto;
                padding: 30px 0;
                background: #fff;
                color: #122b3c;
            }

            .npw-page .npw-hero-media,
            .npw-page .npw-hero::before,
            .npw-page .npw-hero::after,
            .npw-page .npw-jump-bar,
            .npw-page .npw-actions,
            .npw-page .npw-closing-actions {
                display: none;
            }

            .npw-page .npw-hero h1,
            .npw-page .npw-hero-subtitle {
                color: #122b3c;
            }

            .npw-page .npw-section {
                padding: 30px 0;
            }
        }
    </style>

    <div class="npw-page">
        {{-- HERO: the Pathway page has its own hero rather than a course breadcrumb or course-intro partial. --}}
        <div class="npw-degree-teaser">
            <div class="npw-wrap">
                <p>Dreaming of a degree in Business, Tourism, Engineering, Health Sciences or Design in Spain?</p>
                <ul class="npw-degree-tags" aria-label="Degree subject areas">
                    <li>Business</li>
                    <li>Tourism</li>
                    <li>Engineering</li>
                    <li>Health Sciences</li>
                    <li>Design</li>
                </ul>
            </div>
        </div>
        <section class="npw-hero" aria-labelledby="npw-title">
            <picture class="npw-hero-media">
                <source srcset="{{ asset('assets/images/banner/breadcrumb.jpg') }}" type="image/webp">
                <img src="{{ asset('assets/images/banner/breadcrumb.jpg') }}" width="3840" height="1000"
                    alt="Valencia's City of Arts and Sciences reflected in the water at dusk" fetchpriority="high"
                    decoding="async">
            </picture>
            <div class="npw-wrap npw-hero-inner">
                <nav aria-label="Breadcrumb">
                    <ol class="npw-breadcrumbs">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li aria-current="page" style="color: #fff;">Foundation Programme</li>
                    </ol>
                </nav>
                <h1 id="npw-title">Foundation Programme</h1>
                <p class="npw-hero-subtitle">Your route to a bachelor's degree at a Spanish university. Learn Spanish,
                    prepare for university study and apply for a degree programme in Spain.</p>
                <div class="npw-actions">
                    <div class="npw-enquiry">
                        <a class="npw-btn npw-btn-primary"
                            href="{{ route('contact', ['subject' => 'Foundation Programme - fees and dates']) }}#contact-form"
                            aria-describedby="npw-hero-enquiry-note">
                            Free consultation + your fees within 24 hours (Mon&ndash;Fri)
                            <svg class="npw-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <path d="M4 12h15M13 5l7 7-7 7" />
                            </svg>
                        </a>
                        <p class="npw-enquiry-note" id="npw-hero-enquiry-note">All-inclusive: Spanish course, SIELE
                            preparation, PCE preparation and arrival support.</p>
                    </div>
                    <a class="npw-btn npw-btn-outline" href="{{ $npwApplyUrl }}">Apply now</a>
                </div>
                <div class="npw-hero-meta"><span>Valencia, Spain</span><span>June &amp; October 2027</span><span>One
                        academic year</span></div>
            </div>
        </section>

        <section class="npw-steps-strip" aria-label="How the pathway works">
            <div class="npw-wrap">
                <ol>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path
                                d="M3 5.5A2.5 2.5 0 0 1 5.5 3H12v17H5.5A2.5 2.5 0 0 0 3 22.5zM21 5.5A2.5 2.5 0 0 0 18.5 3H12v17h6.5a2.5 2.5 0 0 1 2.5 2.5z" />
                        </svg><span>Spanish and study skills at NOVUS</span></li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path
                                d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                            <path d="M8 7h8M8 11h8" />
                        </svg><span>University preparation programme</span></li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-7h6v7M8 10h.01M16 10h.01" />
                        </svg><span>Apply for your bachelor's degree in Spain</span></li>
                </ol>
            </div>
        </section>

        <nav class="npw-jump-bar" aria-label="Foundation Programme page sections">
            <div class="npw-wrap">
                <ul class="npw-jump-list">
                    <li><a href="#npw-facts">Programme includes</a></li>
                    <li><a href="#npw-overview">Overview</a></li>
                    <li><a href="#npw-how-it-works">How it works</a></li>
                    <li><a href="#npw-after-pathway">After the Foundation Programme</a></li>
                    <li><a href="#where-it-can-take-you">Where it can take you</a></li>
                    <li><a href="#npw-included">What's included</a></li>
                    <li><a href="#npw-why">Why NOVUS</a></li>
                    <li><a href="#npw-faq">FAQs</a></li>
                </ul>
            </div>
        </nav>

        {{-- KEY FACTS --}}
        <section class="npw-section npw-facts-section" id="npw-facts" aria-labelledby="npw-facts-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <div>
                        <p class="npw-eyebrow">Your academic year at a glance</p>
                        <h2 id="npw-facts-title">Enrolment letter for your student visa application</h2>
                    </div>
                    <span class="npw-section-note">Fixed intakes · 2027</span>
                </div>
                <div class="npw-pathway-cards npw-highlights">
                    <div class="npw-pathway-card">
                        <h3>Intakes</h3>
                        <p class="npw-intake-date">June and October 2027</p>
                    </div>
                    <div class="npw-pathway-card">
                        <h3>Study &amp; Work</h3>
                        <p>Work up to 30 hours a week once you start university.</p>
                    </div>
                    <div class="npw-pathway-card">
                        <h3>Your Future in Spain</h3>
                        <p>Options to stay and look for work after graduating.</p>
                    </div>
                </div>
                <div class="npw-facts">
                    <dl class="npw-facts-primary">
                        <div class="npw-fact">
                            <dt>Duration</dt>
                            <dd><span class="npw-value">One academic year</span></dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Mode</dt>
                            <dd>Face to face in Valencia, with online PCE preparation</dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Language</dt>
                            <dd><span class="npw-value">Spanish</span></dd>
                        </div>
                    </dl>
                    <dl class="npw-facts-secondary" style="--npw-secondary-columns: 2">
                        <div class="npw-fact">
                            <dt>Spanish classes</dt>
                            <dd>20 hours a week at an Instituto Cervantes-accredited school</dd>
                        </div>
                        <div class="npw-fact">
                            <dt>Exams</dt>
                            <dd>SIELE (Spanish certificate) and PCE (university entrance exams)</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        {{-- PROGRAMME OVERVIEW --}}
        <section class="npw-section" id="npw-overview" aria-labelledby="npw-overview-title">
            <div class="npw-wrap npw-split">
                <div>
                    <p class="npw-eyebrow">A clear direction</p>
                    <h2 id="npw-overview-title">Programme overview</h2>
                </div>
                <div class="npw-overview-copy">
                    <p>The Foundation Programme is for international students who want to study an undergraduate degree at a
                        Spanish public university.</p>
                    <p>To be admitted, international students need two things: a recognised Spanish certificate (public
                        universities in Valencia ask for B2) and the PCE, the entrance exams for international students
                        organised by UNEDasiss.</p>
                    <p>In this programme, students learn Spanish in Valencia, prepare for the SIELE, the official Instituto
                        Cervantes Spanish certificate, and prepare for the PCE. NOVUS guides each student through every
                        step: the visa, the Spanish course, registration for the exams and their preparation.</p>
                    <div class="npw-overview-mark" aria-label="Programme focus"><span>Spanish
                            language</span><span>SIELE</span><span>PCE</span></div>
                </div>
            </div>
        </section>

        {{-- VISUAL TIMELINE --}}
        <section class="npw-section npw-timeline-section" id="npw-how-it-works" aria-labelledby="npw-timeline-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <div>
                        <p class="npw-eyebrow">Your pathway, step by step</p>
                        <h2 id="npw-timeline-title">Your year, step by step</h2>
                    </div>
                    <span class="npw-section-note">From arrival to the entrance exams</span>
                </div>
                <ol class="npw-timeline" role="list">
                    <li><span class="npw-step-number" aria-hidden="true">01</span>
                        <div class="npw-step-content"><span class="npw-step-label">Arrival in Valencia</span>
                            <h3>Arrive</h3>
                            <p>Settle in Valencia with our arrival and orientation support.</p>
                        </div>
                    </li>
                    <li><span class="npw-step-number" aria-hidden="true">02</span>
                        <div class="npw-step-content"><span class="npw-step-label">20 hours a week</span>
                            <h3>Learn</h3>
                            <p>A full year of Spanish, 20 hours a week, in small groups.</p>
                        </div>
                    </li>
                    <li><span class="npw-step-number" aria-hidden="true">03</span>
                        <div class="npw-step-content"><span class="npw-step-label">The SIELE certificate</span>
                            <h3>Certify</h3>
                            <p>Prepare for and sit the SIELE to certify your Spanish level.</p>
                        </div>
                    </li>
                    <li><span class="npw-step-number" aria-hidden="true">04</span>
                        <div class="npw-step-content"><span class="npw-step-label">January to May</span>
                            <h3>Prepare</h3>
                            <p>Online PCE course plus a weekly consultation with NOVUS (January to May).</p>
                        </div>
                    </li>
                    <li><span class="npw-step-number" aria-hidden="true">05</span>
                        <div class="npw-step-content"><span class="npw-step-label">May–June</span>
                            <h3>Sit the PCE</h3>
                            <p>University entrance exams in May–June.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="npw-section npw-after-section" id="npw-after-pathway" aria-labelledby="npw-after-title">
            <div class="npw-wrap">
                <div class="npw-section-head">
                    <h2 id="npw-after-title">After the Foundation Programme</h2>
                </div>
                <ol class="npw-pathway-cards" role="list">
                    <li class="npw-pathway-card">
                        <h3>Start university</h3>
                        <p>With your PCE results and your B2 SIELE certificate, you apply to a Spanish public university and
                            for your university student visa.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Study and work</h3>
                        <p>As a university student, you can work up to 30 hours a week.</p>
                    </li>
                    <li class="npw-pathway-card">
                        <h3>Build your future</h3>
                        <p>After graduating, you can apply to stay in Spain to look for work.</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- WHAT'S INCLUDED / NOT INCLUDED --}}
        <section class="npw-section npw-after-section" id="where-it-can-take-you" aria-labelledby="npw-destinations-title">
            <div class="npw-wrap npw-split">
                <h2 class="npw-faq-heading" id="npw-destinations-title">Where it can take you</h2>
                <div class="npw-faqs">
                    <details>
                        <summary>Fields of study</summary>
                        <div class="npw-faq-answer">
                            <p>Explore the PCE subjects you can prepare for each field of study.</p>
                            <dl class="mt-3 mb-0">
                                <dt>Health Sciences (Medicine, Nursing, Pharmacy and more)</dt>
                                <dd>Biology, Chemistry, Physics, Mathematics II</dd>
                                <dt>Engineering &amp; Architecture</dt>
                                <dd>Mathematics II, Physics, Technical Drawing</dd>
                                <dt>Business, Economics &amp; Law</dt>
                                <dd>Mathematics applied to Social Sciences, Business &amp; Business Model Design, Geography of Spain</dd>
                                <dt>Arts &amp; Humanities</dt>
                                <dd>History of Art, History of Philosophy, History of Spain</dd>
                                <dt>For all fields</dt>
                                <dd>Spanish Language and English</dd>
                            </dl>
                        </div>
                    </details>
                    <details>
                        <summary>Study in Spain</summary>
                        <div class="npw-faq-answer">
                            <p>Valencia, Madrid, Barcelona, Andalusia and other regions with public universities that accept UNEDasiss / PCE results.</p>
                        </div>
                    </details>
                </div>
            </div>
            <div class="npw-wrap mt-4">
                <p class="small mb-0">Subjects shown are examples; we help each student choose the right ones for their degree. Admission depends on each university's requirements and available places. NOVUS does not guarantee admission.</p>
            </div>
        </section>

        <section class="npw-section" id="npw-included" aria-labelledby="npw-included-title">
            <div class="npw-wrap npw-inclusions">
                <div>
                    <p class="npw-eyebrow">Your programme, clearly defined</p>
                    <h2 id="npw-included-title">What's included</h2>
                    <ul class="npw-check-list" role="list">
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m4 12 5 5L20 6" />
                            </svg><span>One-year Spanish course at an Instituto Cervantes-accredited school (20
                                h/week)</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m4 12 5 5L20 6" />
                            </svg><span>Enrolment letter for your student visa application</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m4 12 5 5L20 6" />
                            </svg><span>SIELE preparation and registration support</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m4 12 5 5L20 6" />
                            </svg><span>UNEDasiss and PCE registration by NOVUS</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m4 12 5 5L20 6" />
                            </svg><span>Online PCE preparation course</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m4 12 5 5L20 6" />
                            </svg><span>Weekly consultation at NOVUS from January to May</span></li>
                        <li><svg class="npw-check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m4 12 5 5L20 6" />
                            </svg><span>Arrival, orientation and paperwork support</span></li>
                    </ul>
                </div>
                <aside class="npw-exclusions" aria-labelledby="npw-excluded-title">
                    <h3 id="npw-excluded-title">Not included</h3>
                    <ul class="npw-exclusion-list">
                        <li>SIELE exam fee</li>
                        <li>PCE exam and UNEDasiss fees (paid by the student directly to UNED)</li>
                        <li>University admission (passing the exams and getting a place are not guaranteed)</li>
                        <li>The university student visa after the programme (a new application made by the student)</li>
                    </ul>
                </aside>
            </div>
        </section>

        {{-- WHY CHOOSE NOVUS --}}
        <section class="npw-section npw-why-section" id="npw-why" aria-labelledby="npw-why-title">
            <div class="npw-wrap npw-split">
                <div>
                    <p class="npw-eyebrow">Guidance that stays with you</p>
                    <h2 class="npw-why-title" id="npw-why-title">Why choose the NOVUS Foundation Programme</h2>
                </div>
                <ul class="npw-reasons" role="list">
                    <li><span class="npw-reason-number" aria-hidden="true">01</span>
                        <p>One clear plan from arrival to the university entrance exams</p>
                    </li>
                    <li><span class="npw-reason-number" aria-hidden="true">02</span>
                        <p>Spanish taught at an Instituto Cervantes-accredited school</p>
                    </li>
                    <li><span class="npw-reason-number" aria-hidden="true">03</span>
                        <p>Both requirements covered: the Spanish certificate and the entrance exams</p>
                    </li>
                    <li><span class="npw-reason-number" aria-hidden="true">04</span>
                        <p>Personal guidance from the NOVUS team all year</p>
                    </li>
                    <li><span class="npw-reason-number" aria-hidden="true">05</span>
                        <p>Help with every step of the paperwork: visa, SIELE, UNEDasiss and PCE</p>
                    </li>
                    <li><span class="npw-reason-number" aria-hidden="true">06</span>
                        <p>Free first orientation with our partner immigration law firm, Wiselegal</p>
                    </li>
                    <li><span class="npw-reason-number" aria-hidden="true">07</span>
                        <p>Free, up-to-date student visa guide</p>
                    </li>
                    <li><span class="npw-reason-number" aria-hidden="true">08</span>
                        <p>Student housing partners in Valencia</p>
                    </li>
                </ul>
            </div>
        </section>

        {{-- FAQS: native accessible disclosure controls work without Bootstrap or custom JavaScript. --}}
        <section class="npw-section" id="npw-faq" aria-labelledby="npw-faq-title">
            <div class="npw-wrap npw-split">
                <div>
                    <p class="npw-eyebrow">Before you apply</p>
                    <h2 class="npw-faq-heading" id="npw-faq-title">Frequently asked questions</h2>
                </div>
                <div class="npw-faqs">
                    <details open><summary>Who is this programme for?</summary><div class="npw-faq-answer"><p>Students who have finished secondary school and want to study a degree at a Spanish public university.</p></div></details>
                    <details><summary>What is the SIELE?</summary><div class="npw-faq-answer"><p>The SIELE is the international Spanish certificate of the Instituto Cervantes. It certifies your Spanish level, which Spanish public universities require from international students (B2 in Valencia).</p></div></details>
                    <details><summary>What is the PCE?</summary><div class="npw-faq-answer"><p>The Specific Competence Tests (PCE) are the university entrance exams for international students, organised by UNEDasiss. Students sit them in May–June.</p></div></details>
                    <details><summary>Do I need to speak Spanish before I start?</summary><div class="npw-faq-answer"><p>We assess each student's level when they apply and advise on the best plan to reach the level required.</p></div></details>
                    <details><summary>Can I stay in Spain after the programme?</summary><div class="npw-faq-answer"><p>The Foundation Programme covers one year. To study at university afterwards, students apply for a new student visa.</p></div></details>
                    <details><summary>Can I work during the programme?</summary><div class="npw-faq-answer"><p>Yes. During the Spanish year, you can work part-time once you have a work authorisation, and we'll show you how to apply. When you start university, you can work up to 30 hours a week, with no extra permit needed.</p></div></details>
                    <details><summary>Do you help with the visa?</summary><div class="npw-faq-answer"><p>Yes. Our partner immigration law firm, Wiselegal, offers you a free first consultation on your visa and the documents you need. If you then want them to handle your application, their fees are separate. You can also download their free guide for international students, always updated with the latest immigration rules <a href="https://drive.google.com/file/d/1wQz1FP-CFEwZlmLD4umbQjEhpuOb4z5_/view" target="_blank" rel="noopener noreferrer" style="color:blue;text-decoration:underline;">Download the student visa guide</a>.</p></div></details>
                    <details>
                        <summary>Does the Foundation Programme guarantee a place on a degree?</summary>
                        <div class="npw-faq-answer">
                            <p>No. The Foundation Programme prepares you to apply. Admission depends on each university's requirements
                                and your results.</p>
                        </div>
                    </details>
                </div>
            </div>
        </section>

        {{-- CLOSING CALL TO ACTION --}}
        <section class="npw-closing" aria-labelledby="npw-closing-title">
            <div class="npw-wrap npw-closing-inner">
                <div>
                    <p class="npw-eyebrow">Your next chapter starts here</p>
                    <h2 id="npw-closing-title">Start your path to a Spanish university</h2>
                    <p>Places are limited for each intake.</p>
                </div>
                <div class="npw-closing-actions">
                    <div class="npw-enquiry">
                        <a class="npw-btn npw-btn-primary"
                            href="{{ route('contact', ['subject' => 'Foundation Programme - fees and dates']) }}#contact-form"
                            aria-describedby="npw-closing-enquiry-note">
                            Free consultation + your fees within 24 hours (Mon&ndash;Fri)
                            <svg class="npw-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <path d="M4 12h15M13 5l7 7-7 7" />
                            </svg>
                        </a>
                        <p class="npw-enquiry-note" id="npw-closing-enquiry-note">All-inclusive: Spanish course, SIELE
                            preparation, PCE preparation and arrival support.</p>
                    </div>
                    <a class="npw-btn npw-btn-outline" href="{{ $npwApplyUrl }}">Apply now</a>
                </div>
            </div>
        </section>
    </div>

    @include($footer . 'footer__default', ['class' => 'v__1'])
@endsection
