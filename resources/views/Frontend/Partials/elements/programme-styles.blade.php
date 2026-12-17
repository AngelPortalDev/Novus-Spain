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
    .npw-page *, .npw-page *::before, .npw-page *::after { box-sizing: border-box; }
    .npw-page .npw-wrap { width: min(1240px, 100%); margin: 0 auto; padding: 0 28px; }
    .npw-page h1, .npw-page h2, .npw-page h3, .npw-page p, .npw-page ul, .npw-page ol, .npw-page dl, .npw-page figure { margin: 0; }
    .npw-page h1, .npw-page h2, .npw-page h3 { color: var(--npw-ink); text-transform: none; }
    .npw-page h1, .npw-page h2 { font-family: var(--font-secondary); font-weight: 400; letter-spacing: -.04em; }
    .npw-page h2 { font-size: clamp(34px, 3.4vw, 48px); line-height: 1.15; }
    .npw-page h3 { font-family: var(--font-primary); font-size: 22px; font-weight: 600; line-height: 1.35; letter-spacing: -.02em; }
    .npw-page p { color: inherit; font-size: 16px; line-height: 1.8; }
    .npw-page p + p { margin-top: 20px; }
    .npw-page strong { color: var(--npw-ink); font-weight: 650; }
    .npw-page a { color: #fff; text-decoration: none; }
    .npw-page a:focus-visible, .npw-page summary:focus-visible { outline: 3px solid var(--npw-accent); outline-offset: 5px; }
    .npw-page .npw-hero a:focus-visible, .npw-page .npw-closing a:focus-visible { outline-color: var(--npw-gold); }
    .npw-page .npw-section { padding: 96px 0; scroll-margin-top: 120px; }
    .npw-page .npw-eyebrow { display: block; margin-bottom: 20px; color: var(--npw-accent); font-size: 11px; font-weight: 700; line-height: 1.5; letter-spacing: .18em; text-transform: uppercase; }
    .npw-page .npw-section-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 32px; margin-bottom: 42px; }
    .npw-page .npw-section-head h2 { max-width: 770px; }
    .npw-page .npw-section-note { flex: 0 0 auto; color: #6a757c; font-size: 13px; letter-spacing: .03em; }
    .npw-page .npw-actions { display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-start; }
    .npw-page .npw-enquiry { width: min(100%, 390px); }
    .npw-page .npw-enquiry .npw-btn { width: 100%; }
    .npw-page .npw-enquiry .npw-enquiry-note { margin-top: 10px; color: #d4dfe5; font-size: 13px; line-height: 1.6; }
    .npw-page .npw-btn { display: inline-flex; align-items: center; justify-content: center; gap: 15px; min-height: 56px; padding: 16px 24px; border: 1px solid transparent; border-radius: 3px; font-size: 14px; font-weight: 650; line-height: 1.5; text-align: center; text-decoration: none; transition: background-color .2s, border-color .2s; }
    .npw-page .npw-btn-primary { background: var(--npw-accent); border-color: var(--npw-accent); color: #fff; }
    .npw-page .npw-btn-primary:hover { background: var(--npw-accent-dark); border-color: var(--npw-accent-dark); color: #fff; }
    .npw-page .npw-btn-outline { background: transparent; border-color: rgba(255,255,255,.65); color: #fff; }
    .npw-page .npw-btn-outline:hover { background: #fff; border-color: #fff; color: var(--npw-ink); }
    .npw-page .npw-btn-light { background: #fff; color: var(--npw-ink); }
    .npw-page .npw-btn-light:hover { background: #eee6d9; color: var(--npw-ink); }
    .npw-page .npw-arrow { width: 17px; height: 17px; flex: 0 0 17px; }
    .npw-page .npw-hero { position: relative; isolation: isolate; min-height: 680px; display: flex; align-items: center; overflow: hidden; background: var(--npw-deep); color: #fff; }
    .npw-page .npw-hero-media { position: absolute; inset: 0; z-index: -3; }
    .npw-page .npw-hero-media img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 73% center; }
    .npw-page .npw-hero::before { content: ""; position: absolute; inset: 0; z-index: -2; background: linear-gradient(90deg,rgba(8,25,38,.92) 0%,rgba(8,25,38,.77) 36%,rgba(8,25,38,.3) 70%,rgba(8,25,38,.12) 100%); }
    .npw-page .npw-hero::after { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(0deg,rgba(8,25,38,.34),transparent 50%); }
    .npw-page .npw-hero-inner { padding-top: 48px; padding-bottom: 58px; }
    .npw-page .npw-breadcrumbs { display: flex; gap: 12px; align-items: center; padding: 0; margin: 0 0 48px; list-style: none; color: #d6e0e6; font-size: 11px; letter-spacing: .07em; }
    .npw-page .npw-breadcrumbs li { list-style: none; }
    .npw-page .npw-breadcrumbs li + li::before { content: "/"; display: inline-block; margin-right: 12px; opacity: .55; }
    .npw-page .npw-breadcrumbs a:hover { text-decoration: underline; text-underline-offset: 4px; }
    .npw-page .npw-hero .npw-eyebrow { display: inline-flex; align-items: center; gap: 13px; color: #f0d7b4; margin-bottom: 23px; }
    .npw-page .npw-hero .npw-eyebrow::before { content: ""; width: 30px; height: 1px; background: var(--npw-gold); }
    .npw-page .npw-hero h1 { max-width: 760px; color: #fff; font-size: clamp(62px, 7.2vw, 102px); line-height: .98; letter-spacing: -.055em; margin-bottom: 27px; }
    .npw-page .npw-hero h1 span { display: block; }
    .npw-page .npw-hero-subtitle { max-width: 590px; color: #f0f3f5; font-size: 20px; line-height: 1.6; margin-bottom: 32px; }
    .npw-page .npw-hero-meta { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; margin-top: 44px; padding-top: 22px; border-top: 1px solid rgba(255,255,255,.25); width: fit-content; max-width: 100%; }
    .npw-page .npw-hero-meta span { color: #e2e8ec; font-size: 12px; letter-spacing: .04em; }
    .npw-page .npw-hero-meta span + span { padding-left: 22px; border-left: 1px solid rgba(255,255,255,.3); }
    .npw-page .npw-jump-bar { border-bottom: 1px solid var(--npw-line); background: #fff; }
    .npw-page .npw-jump-list { display: flex; gap: 34px; padding: 0; list-style: none; overflow-x: auto; scrollbar-width: thin; }
    .npw-page .npw-jump-list li { flex: 0 0 auto; list-style: none; }
    .npw-page .npw-jump-list a { display: block; padding: 22px 0 20px; border-bottom: 2px solid transparent; color: var(--npw-text); font-size: 13px; font-weight: 600; white-space: nowrap; }
    .npw-page .npw-jump-list a:hover, .npw-page .npw-jump-list a:focus-visible { border-bottom-color: var(--npw-accent); color: var(--npw-accent); }
    .npw-page .npw-facts-section, .npw-page .npw-after-section { background: var(--npw-paper); }
    .npw-page .npw-pathway-cards { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 20px; padding: 0; list-style: none; }
    .npw-page .npw-pathway-card { padding: 22px; border-top: 3px solid var(--npw-gold); background: #fff; list-style: none; }
    .npw-page .npw-pathway-card h3 { margin-bottom: 8px; }
    .npw-page .npw-pathway-card p { font-size: 15px; line-height: 1.65; }
    .npw-page .npw-highlights { margin-bottom: 26px; }
    .npw-page .npw-highlights h3 { color: var(--npw-accent); font-size: 18px; letter-spacing: .07em; text-transform: uppercase; }
    .npw-page .npw-highlights .npw-intake-date { color: var(--npw-ink); font-weight: 650; }
    .npw-page .npw-facts { border-top: 1px solid #d7d8d4; border-bottom: 1px solid #d7d8d4; }
    .npw-page .npw-facts-primary, .npw-page .npw-facts-secondary { display: grid; padding: 0; margin: 0; }
    .npw-page .npw-facts-primary { grid-template-columns: repeat(3,minmax(0,1fr)); border-bottom: 1px solid #d7d8d4; }
    .npw-page .npw-facts-secondary { grid-template-columns: repeat(var(--npw-secondary-columns, 3), minmax(0,1fr)); }
    .npw-page .npw-fact { min-width: 0; padding: 28px 25px; }
    .npw-page .npw-fact + .npw-fact { border-left: 1px solid #d7d8d4; }
    .npw-page .npw-fact dt { margin: 0 0 13px; color: #68747b; font-size: 11px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; }
    .npw-page .npw-fact dd { margin: 0; color: var(--npw-ink); font-size: 17px; line-height: 1.65; }
    .npw-page .npw-fact .npw-value { display: block; color: var(--npw-ink); font-size: 23px; font-weight: 600; letter-spacing: -.025em; line-height: 1.4; }
    .npw-page .npw-split { display: grid; grid-template-columns: .85fr 1.4fr; gap: 90px; align-items: start; }
    .npw-page .npw-overview-copy p { font-size: 17px; line-height: 1.9; }
    .npw-page .npw-overview-copy p:first-child { color: var(--npw-ink); font-size: 21px; line-height: 1.65; }
    .npw-page .npw-overview-mark { display: flex; gap: 24px; align-items: center; margin-top: 32px; padding-top: 25px; border-top: 1px solid var(--npw-line); color: var(--npw-ink); font-size: 12px; font-weight: 650; letter-spacing: .03em; }
    .npw-page .npw-overview-mark span + span { padding-left: 24px; border-left: 1px solid var(--npw-line); }
    .npw-page .npw-timeline-section { background: var(--npw-deep); color: #c8d3da; }
    .npw-page .npw-timeline-section h2, .npw-page .npw-timeline-section h3 { color: #fff; }
    .npw-page .npw-timeline-section .npw-eyebrow { color: var(--npw-gold); }
    .npw-page .npw-timeline-section .npw-section-note { color: #aabdc9; }
    .npw-page .npw-timeline { --npw-step-gap: 26px; position: relative; display: grid; grid-template-columns: repeat(5,minmax(0,1fr)); gap: var(--npw-step-gap); padding: 20px 0 0; list-style: none; }
    .npw-page .npw-timeline > li { position: relative; min-width: 0; list-style: none; }
    .npw-page .npw-timeline > li:not(:last-child)::before { content: ""; position: absolute; top: 30px; left: 31px; width: calc(100% + var(--npw-step-gap)); height: 1px; background: rgba(213,181,138,.4); }
    .npw-page .npw-step-number { position: relative; z-index: 1; display: grid; place-items: center; width: 62px; height: 62px; margin-bottom: 28px; border: 1px solid rgba(213,181,138,.75); border-radius: 50%; background: var(--npw-deep); color: var(--npw-gold); font-family: var(--font-secondary); font-size: 25px; }
    .npw-page .npw-step-label { display: block; margin-bottom: 12px; color: var(--npw-gold); font-size: 10px; letter-spacing: .1em; text-transform: uppercase; }
    .npw-page .npw-timeline h3 { margin-bottom: 13px; font-size: 22px; }
    .npw-page .npw-timeline p { color: #c8d3da; font-size: 15px; line-height: 1.8; }
    .npw-page .npw-inclusions { display: grid; grid-template-columns: 1.35fr 1fr; gap: 60px; align-items: start; }
    .npw-page .npw-inclusions h2 { margin-bottom: 28px; }
    .npw-page .npw-check-list, .npw-page .npw-exclusion-list { padding: 0; list-style: none; }
    .npw-page .npw-check-list li { display: grid; grid-template-columns: 22px minmax(0,1fr); gap: 15px; padding: 19px 0; border-bottom: 1px solid var(--npw-line); color: var(--npw-ink); font-size: 16px; line-height: 1.7; list-style: none; }
    .npw-page .npw-check-list li:first-child { padding-top: 0; }
    .npw-page .npw-check { width: 20px; height: 20px; margin-top: 3px; color: var(--npw-accent); }
    .npw-page .npw-exclusions { padding: 32px; background: var(--npw-paper); border-top: 3px solid #bdab93; }
    .npw-page .npw-exclusions h3 { margin-bottom: 24px; font-size: 23px; }
    .npw-page .npw-exclusion-list li { position: relative; padding-left: 20px; list-style: none; color: var(--npw-text); font-size: 15px; line-height: 1.75; }
    .npw-page .npw-exclusion-list li + li { margin-top: 19px; }
    .npw-page .npw-exclusion-list li::before { content: ""; position: absolute; top: 12px; left: 0; width: 7px; height: 1px; background: #8f7e68; }
    .npw-page .npw-why-section { background: var(--npw-paper); }
    .npw-page .npw-why-title { max-width: 390px; }
    .npw-page .npw-reasons { padding: 0; list-style: none; border-top: 1px solid #d8d9d5; }
    .npw-page .npw-reasons li { display: grid; grid-template-columns: 38px minmax(0,1fr); gap: 22px; align-items: start; padding: 23px 0; border-bottom: 1px solid #d8d9d5; list-style: none; }
    .npw-page .npw-reason-number { color: #8e7455; font-size: 12px; line-height: 2; }
    .npw-page .npw-reasons p { color: var(--npw-ink); font-size: 18px; line-height: 1.6; }
    .npw-page .npw-faq-heading { max-width: 330px; }
    .npw-page .npw-faqs { border-top: 1px solid var(--npw-line); }
    .npw-page .npw-faqs details { border-bottom: 1px solid var(--npw-line); }
    .npw-page .npw-faqs summary { display: flex; align-items: center; justify-content: space-between; gap: 25px; padding: 25px 0; color: var(--npw-ink); font-size: 17px; line-height: 1.5; font-weight: 600; cursor: pointer; list-style: none; }
    .npw-page .npw-faqs summary::-webkit-details-marker { display: none; }
    .npw-page .npw-faqs summary::after { content: "+"; flex: 0 0 26px; color: var(--npw-accent); font-size: 24px; font-weight: 400; line-height: 1; text-align: center; }
    .npw-page .npw-faqs details[open] summary::after { content: "−"; }
    .npw-page .npw-faqs details[open] summary { color: var(--npw-accent); }
    .npw-page .npw-faq-answer { padding: 0 44px 26px 0; }
    .npw-page .npw-faq-answer p { font-size: 15px; line-height: 1.85; }
    .npw-page .npw-closing { padding: 85px 0 90px; background: var(--npw-deep); color: #fff; }
    .npw-page .npw-closing-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,390px); align-items: end; gap: 60px; }
    .npw-page .npw-closing .npw-eyebrow { color: var(--npw-gold); }
    .npw-page .npw-closing h2 { max-width: 700px; color: #fff; font-size: clamp(38px,4.3vw,58px); }
    .npw-page .npw-closing p { margin-top: 24px; max-width: 580px; color: #d4dfe5; font-size: 17px; }
    .npw-page .npw-closing-actions { display: grid; gap: 12px; min-width: 225px; }
    .npw-page .npw-visually-hidden { position: absolute !important; width: 1px !important; height: 1px !important; padding: 0 !important; margin: -1px !important; overflow: hidden !important; clip: rect(0,0,0,0) !important; white-space: nowrap !important; border: 0 !important; }
    @media (max-width:1100px) {
        .npw-page .npw-split { gap: 50px; grid-template-columns: .8fr 1.3fr; }
        .npw-page .npw-inclusions { gap: 35px; }
        .npw-page .npw-fact { padding: 25px 19px; }
        .npw-page .npw-timeline { --npw-step-gap: 18px; }
        .npw-page .npw-timeline h3 { font-size: 20px; }
        .npw-page .npw-timeline p { font-size: 14px; }
        .npw-page .npw-closing-inner { gap: 36px; }
    }
    @media (max-width:900px) {
        .npw-page .npw-section { padding: 72px 0; }
        .npw-page .npw-hero { min-height: 660px; }
        .npw-page .npw-hero::before { background: linear-gradient(90deg,rgba(8,25,38,.88),rgba(8,25,38,.62) 65%,rgba(8,25,38,.3)); }
        .npw-page .npw-hero-subtitle { max-width: 570px; font-size: 19px; }
        .npw-page .npw-split { grid-template-columns: 1fr; gap: 32px; }
        .npw-page .npw-why-title, .npw-page .npw-faq-heading { max-width: 680px; }
        .npw-page .npw-facts-secondary { grid-template-columns: 1fr; }
        .npw-page .npw-facts-secondary .npw-fact { display: grid; grid-template-columns: 150px minmax(0,1fr); gap: 20px; align-items: baseline; padding: 22px 19px; }
        .npw-page .npw-facts-secondary .npw-fact + .npw-fact { border-left: 0; border-top: 1px solid #d7d8d4; }
        .npw-page .npw-facts-secondary dt { margin: 0; }
        .npw-page .npw-timeline { grid-template-columns: 1fr; padding-top: 0; gap: 32px; }
        .npw-page .npw-timeline > li:not(:last-child)::before { top: 30px; left: 30px; width: 1px; height: calc(100% + 32px); }
        .npw-page .npw-timeline > li { display: grid; grid-template-columns: 62px minmax(0,1fr); gap: 26px; }
        .npw-page .npw-step-number { margin: 0; }
        .npw-page .npw-step-content { padding-top: 3px; }
        .npw-page .npw-step-label { margin-bottom: 8px; }
        .npw-page .npw-timeline h3 { font-size: 24px; margin-bottom: 9px; }
        .npw-page .npw-timeline p { font-size: 16px; max-width: 600px; }
        .npw-page .npw-closing-inner { grid-template-columns: 1fr; align-items: start; }
        .npw-page .npw-closing-actions { display: flex; flex-wrap: wrap; }
        .npw-page .npw-closing { padding: 70px 0; }
    }
    @media (max-width:640px) {
        .npw-page .npw-wrap { padding: 0 22px; }
        .npw-page .npw-section { padding: 58px 0; scroll-margin-top: 100px; }
        .npw-page h2 { font-size: 36px; }
        .npw-page .npw-section-head { display: block; margin-bottom: 30px; }
        .npw-page .npw-section-note { display: block; margin-top: 17px; }
        .npw-page .npw-eyebrow { margin-bottom: 17px; font-size: 10px; }
        .npw-page .npw-hero { min-height: 690px; }
        .npw-page .npw-hero-inner { padding-top: 32px; padding-bottom: 36px; }
        .npw-page .npw-hero-media img { object-position: 62% center; }
        .npw-page .npw-hero::before { background: linear-gradient(90deg,rgba(8,25,38,.88),rgba(8,25,38,.55)); }
        .npw-page .npw-breadcrumbs { margin-bottom: 38px; }
        .npw-page .npw-hero h1 { font-size: clamp(48px,13vw,74px); line-height: 1.04; margin-bottom: 24px; }
        .npw-page .npw-hero-subtitle { font-size: 17px; line-height: 1.7; margin-bottom: 27px; }
        .npw-page .npw-actions { align-items: stretch; gap: 12px; }
        .npw-page .npw-hero .npw-actions { flex-direction: column; }
        .npw-page .npw-enquiry { width: 100%; }
        .npw-page .npw-btn { min-height: 54px; font-size: 14px; }
        .npw-page .npw-hero-meta { gap: 13px; margin-top: 32px; padding-top: 19px; }
        .npw-page .npw-hero-meta span { font-size: 11px; }
        .npw-page .npw-hero-meta span + span { padding-left: 13px; }
        .npw-page .npw-jump-list { gap: 26px; }
        .npw-page .npw-jump-list a { padding: 18px 0 16px; font-size: 12px; }
        .npw-page .npw-pathway-cards, .npw-page .npw-facts-primary { grid-template-columns: 1fr; }
        .npw-page .npw-pathway-cards { gap: 12px; }
        .npw-page .npw-facts-primary .npw-fact + .npw-fact { border-left: 0; border-top: 1px solid #d7d8d4; }
        .npw-page .npw-fact { padding: 22px 14px; }
        .npw-page .npw-fact dt { font-size: 10px; margin-bottom: 10px; }
        .npw-page .npw-fact dd { font-size: 14px; line-height: 1.65; }
        .npw-page .npw-fact .npw-value { font-size: 19px; }
        .npw-page .npw-facts-secondary .npw-fact { grid-template-columns: 1fr; gap: 6px; padding: 21px 14px; }
        .npw-page .npw-facts-secondary dt { margin-bottom: 3px; }
        .npw-page .npw-overview-copy p { font-size: 16px; line-height: 1.85; }
        .npw-page .npw-overview-copy p:first-child { font-size: 20px; line-height: 1.65; }
        .npw-page .npw-overview-mark { gap: 15px; font-size: 11px; }
        .npw-page .npw-overview-mark span + span { padding-left: 15px; }
        .npw-page .npw-timeline > li { grid-template-columns: 50px minmax(0,1fr); gap: 20px; }
        .npw-page .npw-step-number { width: 50px; height: 50px; font-size: 22px; }
        .npw-page .npw-timeline > li:not(:last-child)::before { top: 24px; left: 24px; }
        .npw-page .npw-timeline p { font-size: 15px; }
        .npw-page .npw-inclusions { grid-template-columns: 1fr; gap: 36px; }
        .npw-page .npw-check-list li { font-size: 15px; gap: 12px; }
        .npw-page .npw-exclusions { padding: 26px 24px; }
        .npw-page .npw-reasons li { grid-template-columns: 25px minmax(0,1fr); gap: 18px; padding: 21px 0; }
        .npw-page .npw-reasons p { font-size: 17px; }
        .npw-page .npw-faqs summary { padding: 22px 0; gap: 15px; font-size: 16px; }
        .npw-page .npw-faq-answer { padding-right: 15px; }
        .npw-page .npw-closing { padding: 60px 0; }
        .npw-page .npw-closing h2 { font-size: 41px; }
        .npw-page .npw-closing p { font-size: 16px; }
        .npw-page .npw-closing-actions { display: grid; width: 100%; }
    }
    @media (prefers-reduced-motion:reduce) { .npw-page .npw-btn { transition: none; } }
    @media print {
        .npw-page .npw-hero { min-height: auto; padding: 30px 0; background: #fff; color: #122b3c; }
        .npw-page .npw-hero-media, .npw-page .npw-hero::before, .npw-page .npw-hero::after, .npw-page .npw-jump-bar, .npw-page .npw-actions, .npw-page .npw-closing-actions { display: none; }
        .npw-page .npw-hero h1, .npw-page .npw-hero-subtitle { color: #122b3c; }
        .npw-page .npw-section { padding: 30px 0; }
    }
</style>
