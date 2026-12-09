<style>
    .spanish-next-step {
        padding: 64px 0;
        background: #f7f7f8;
        color: #17243a;
    }
    .spanish-next-step h2 {
        margin-bottom: 32px;
        font-size: clamp(28px, 3vw, 42px);
    }
    .spanish-next-step-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }
    .spanish-next-step-card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: clamp(24px, 3vw, 36px);
        background: #fff;
        border: 1px solid #e4e1e3;
        border-top: 3px solid #c9002b;
        border-radius: 12px;
        box-shadow: 0 12px 30px #17243a08;
    }
    .spanish-next-step-card h3 {
        font-size: 26px;
        margin: 0 0 18px;
    }
    .spanish-next-step-card p {
        margin: 0 0 28px;
        line-height: 1.8;
        color: #596373;
    }
    .spanish-next-step-label {
        display: inline-block;
        padding: 5px 12px;
        margin-bottom: 16px;
        border-radius: 20px;
        background: #fff0f3;
        color: #a80026;
        font-size: 13px;
        font-weight: 700;
    }
    .spanish-next-step-card a {
        margin-top: auto;
        padding: 13px 22px;
        border-radius: 5px;
        background: #c9002b;
        color: #fff;
        font-weight: 600;
    }
    .spanish-next-step-card a:hover {
        background: #a80026;
    }
    .spanish-next-step-card a:focus-visible {
        outline: 3px solid #17243a;
        outline-offset: 4px;
    }
    @media (max-width: 767px) {
        .spanish-next-step-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<section class="spanish-next-step" aria-labelledby="spanish-next-step-title">
    <div class="container">
        <h2 id="spanish-next-step-title">Your next step after your Spanish year</h2>
        <div class="spanish-next-step-grid">
            <article class="spanish-next-step-card">
                <h3>University entrance (optional)</h3>
                <p>Planning a degree at a Spanish public university? Add preparation for the PCE university entrance exams to your Spanish year. It's optional: choose it only if it fits your plans.</p>
                <a href="{{ route('contact', ['subject' => 'PCE university entrance preparation']) }}#contact-form">Ask us about PCE</a>
            </article>
            <article class="spanish-next-step-card">
                <span class="spanish-next-step-label">Coming soon</span>
                <h3>More routes after your Spanish year</h3>
                <p>We're preparing new routes with partners in Valencia: university master's programmes and official professional certificates. Leave us your details and we'll let you know as soon as they open.</p>
                <a href="{{ route('contact', ['subject' => 'Keep me informed about new routes in Valencia']) }}#contact-form">Keep me informed</a>
            </article>
        </div>
    </div>
</section>
