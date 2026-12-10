<style>
    .english-highlight-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin: 18px 0 24px;
    }

    .english-highlight {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 20px;
        border: 1px solid #e6e6e6;
        border-radius: 14px;
        background: #fff;
        color: #263042;
    }

    .english-highlight i { color: #C80A1E; font-size: 25px; }
    .english-highlight h3 { margin: 0 0 6px; font-size: 20px; }
    .english-highlight p { margin: 0; }

    @media (max-width: 991px) {
        .english-highlight-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 767px) {
        .english-highlight-grid { grid-template-columns: minmax(0, 1fr); }
        .english-highlight { min-width: 0; }
        .english-highlight p { min-width: 0; overflow-wrap: anywhere; }
    }

    .diploma-payment {
        position: relative;
        overflow: hidden;
        min-height: 170px;
        padding: 24px;
        border-radius: 10px;
        border: 0;
        border-top: 5px solid #C80A1E;
        background: linear-gradient(135deg, #fff5f7, #fff 72%);
        box-shadow: 0 14px 30px rgba(201, 0, 43, .12);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .diploma-payment::after {
        content: '';
        position: absolute;
        right: -24px;
        bottom: -34px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(201, 0, 43, .08);
    }

    .diploma-payments {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    .diploma-payment:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 38px rgba(201, 0, 43, .2);
    }

    .diploma-payment h3 {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 0 10px;
        font-size: 24px;
    }

    .diploma-payment h3 > i {
        display: inline-grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 50%;
        background: #c9002b;
        color: #fff;
        font-size: 19px;
    }

    .diploma-payment p {
        position: relative;
        z-index: 1;
        font-size: 17px;
    }
    .diploma-offer { display: inline-block; margin-right: 4px; color: #c9002b; font-size: 26px; font-weight: 700; }
    .diploma-offer-label { color: #17243a; font-weight: 600; }
    .diploma-visa-note { margin: 14px 0 0 !important; font-size: 13px !important; color: #596373 !important; }

    @media (max-width: 767px) {
        .diploma-payments { grid-template-columns: 1fr; }
    }
</style>

<section class="diploma-selling-points section-white" aria-labelledby="payment-options-heading">
    <h4 id="payment-options-heading">Payment options for the one-year course</h4>
    <div class="diploma-payments">
        <article class="diploma-payment">
            <h3><i class="fas fa-graduation-cap"></i> Scholarship</h3>
            <p><span class="diploma-offer">35%</span> <span class="diploma-offer-label">scholarship</span>
                when you pay in full.</p>
        </article>
        <article class="diploma-payment">
            <h3><i class="fas fa-money-bill"></i> Monthly instalments</h3>
            <p><span class="diploma-offer">12</span> <span class="diploma-offer-label">monthly
                    instalments</span> available.</p>
        </article>
    </div>
    <a class="rts-theme-btn primary" href="{{ route('contact') }}">Request fees and dates</a>
    <p class="diploma-visa-note">Visa decisions are made by the Spanish authorities. Admission does not
        guarantee a visa.</p>
</section>
