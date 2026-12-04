@extends($layout)
@section('content')
@include($header . 'header-two')
@include($elements . 'breadcrumb', [
'class' => 'breadcrumb-height breadcumb-bg',
'image' => 'breadcrumb.jpg',
'title' => 'Visa Requirements for International Students',
'page' => 'Visa Requirements for International Students'
])

<!-- Visa requirements content -->
<div class="rts-scholarship rts-section-padding">
    <div class="container">
        <div class="rts-scholarship-description">
            <div class="row sticky-coloum-wrap justify-content-md-center justify-content-start">
                <div class="col-lg-12 col-md-11">
                    <div class="programme-description-area">
                        <div class="programme-about">
                            <h4 class="title">Student Visa & Study Authorisation</h4>
                            <p>This guide provides general information for international students planning to study in
                                Spain.
                                Visa and immigration requirements depend on your nationality, the type and duration of
                                your programme and your individual circumstances.
                                You should always check the latest requirements issued by the competent Spanish
                                authorities and the Spanish Consulate responsible for your place of residence.
                            </p>
                            <p>We provide the documents and guidance you need for your study visa application. Send the
                                full set of visa documents within two weeks of paying your fees. Visa decisions rest
                                entirely with the Spanish authorities and cannot be guaranteed.</p>
                        </div>
                        <!-- faq -->
                        <div class="programme-credit-area faq mt--50">
                            <!-- <h4 class="title">Frequently Asked Questions (FAQ)</h4> -->
                            <div class="programme-accordion">
                                <div class="accordion" id="rts-accordion">
                                    <div class="accordion-item">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            When should I start my visa process?
                                        </button>
                                        <div id="collapseOne" class="accordion-collapse collapse show"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">If you require a long-term study visa or study authorisation, you
                                                    should begin preparing your application as soon as you receive the
                                                    appropriate admission documentation.
                                                </p>
                                                <p class="fs-3">Under current Spanish rules, applications for long-term study
                                                    authorisation should generally be submitted at least two months
                                                    before the start of the studies, unless justified circumstances
                                                    prevent this.</p>
                                                <p class="fs-3">Applying early also gives you more time to prepare translations,
                                                    legalisations, insurance and other supporting documents.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                            aria-expanded="false" aria-controls="collapseTwo">
                                            Who may need a student visa?
                                        </button>
                                        <div id="collapseTwo" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Students who are not citizens of the European Union, European
                                                    Economic Area or Switzerland may require immigration permission
                                                    depending on the duration and type of their studies. </p>
                                                <p class="fs-3">For studies lasting more than 90 days, a long-term study visa or
                                                    study authorisation may be required.</p>
                                                <p class="fs-3">For shorter stays, visa requirements depend on nationality and
                                                    individual circumstances</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            What documents may be required?
                                        </button>
                                        <div id="collapseThree" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Requirements vary according to the applicant and the relevant Spanish
                                                    Consulate.</p>
                                                <p class="fs-3">Documents commonly required for qualifying long-term study
                                                    applications can include:</p>
                                                <ul>
                                                    <li class="fs-3">A valid passport.</li>
                                                    <li class="fs-3">Completed visa/application forms.</li>
                                                    <li class="fs-3">Admission documentation from the educational institution.</li>
                                                    <li class="fs-3">Evidence that applicable enrolment or registration fees have
                                                        been paid.</li>
                                                    <li>Proof of sufficient financial means.</li>
                                                    <li class="fs-3">Appropriate health insurance valid in Spain.</li>
                                                    <li class="fs-3">Medical documentation where required.</li>
                                                    <li class="fs-3">Criminal record documentation for qualifying longer stays and
                                                        applicants of the applicable age.</li>
                                                    <li class="fs-3">Supporting documentation relating to the applicant's
                                                        circumstances.</li>
                                                    <li class="fs-3">Foreign documents may need to be legalised or apostilled and
                                                        officially translated into Spanish where required.</li>
                                                </ul>
                                                <p class="fs-3">Always follow the specific checklist issued by the Spanish Consulate
                                                    or immigration authority handling your application.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapsefour"
                                            aria-expanded="false" aria-controls="collapsefour">
                                            How long does the visa process take?
                                        </button>
                                        <div id="collapsefour" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Processing times can vary according to the Consulate, application
                                                    volume, your circumstances and whether additional documents or an
                                                    interview are required.</p>
                                                <p class="fs-3">Students should therefore apply within the required timeframe and as
                                                    early as reasonably possible.</p>
                                                <p class="fs-3">Avoid making non-refundable travel arrangements until the appropriate
                                                    immigration permission has been issued.</p>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFive"
                                            aria-expanded="false" aria-controls="collapseFive">
                                            Will I need to attend an appointment?
                                        </button>
                                        <div id="collapseFive" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Depending on where you apply, you may need to attend an appointment
                                                    at a Spanish Consulate or authorised visa application centre.</p>
                                                <p class="fs-3">The authorities may also request original documents, additional
                                                    information or a personal interview.</p>
                                                <p class="fs-3">Follow the instructions provided by the Spanish authority responsible
                                                    for your application.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseSix"
                                            aria-expanded="false" aria-controls="collapseSix">
                                            What should I do when my visa is approved?
                                        </button>
                                        <div id="collapseSix" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Once you receive your visa or study authorisation:</p>
                                                <ul>
                                                    <li class="fs-3">Check that your personal information is correct.</li>
                                                    <li class="fs-3">Confirm your programme start date.</li>
                                                    <li class="fs-3">Arrange suitable accommodation.</li>
                                                    <li class="fs-3">Prepare your original documents for travel.</li>
                                                    <li class="fs-3">Confirm your travel arrangements.</li>
                                                    <li class="fs-3">Inform Novus Education of your expected arrival where requested.
                                                    </li>
                                                    <li class="fs-3">Check whether you need to complete any post-arrival immigration
                                                        procedures.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseSeven"
                                            aria-expanded="false" aria-controls="collapseSeven">
                                            Do I need a TIE after arriving in Spain?
                                        </button>
                                        <div id="collapseSeven" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">If your authorised study stay exceeds six months, you will generally
                                                    need to apply personally for a Tarjeta de Identidad de Extranjero
                                                    (TIE) within one month of entering Spain.</p>
                                                <p class="fs-3">The TIE is the physical foreigner identity card documenting your
                                                    authorised status in Spain.</p>
                                                <p class="fs-3">You should check the current appointment and documentation
                                                    requirements with the competent Spanish authorities after arrival.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseEight"
                                            aria-expanded="false" aria-controls="collapseEight">
                                            Can I work while studying in Spain?
                                        </button>
                                        <div id="collapseEight" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Work rights depend on the type of study authorisation you hold.</p>
                                                <p class="fs-3">Under current Spanish rules, a qualifying long-term authorisation for
                                                    higher education can automatically permit employment or
                                                    self-employment where the work is compatible with the studies.</p>
                                                <p class="fs-3">The general maximum is 30 hours per week.</p>
                                                <p class="fs-3">Students must confirm that their individual authorisation permits the
                                                    proposed work before starting employment.</p>
                                                <p class="fs-3">Novus Education does not guarantee employment or individual work
                                                    rights.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseNine"
                                            aria-expanded="false" aria-controls="collapseNine">
                                            What if my visa is delayed?
                                        </button>
                                        <div id="collapseNine" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Contact Novus Education as soon as possible.</p>
                                                <p class="fs-3">Depending on your programme, available intake and applicable academic
                                                    policies, it may be possible to discuss alternative arrangements or
                                                    a later intake.</p>
                                                <p class="fs-3">A deferral should not be considered automatic unless it has been
                                                    confirmed in writing by Novus Education.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTen"
                                            aria-expanded="false" aria-controls="collapseTen">
                                            What if my visa is refused?
                                        </button>
                                        <div id="collapseTen" class="accordion-collapse collapse"
                                            data-bs-parent="#rts-accordion">
                                            <div class="accordion-body">
                                                <p class="fs-3">Visa refusals are issued by the competent Spanish authority.</p>
                                                <p class="fs-3">If your visa application is refused by the Spanish authorities,
                                                    <b>your tuition fees will be refunded</b> upon submission of an
                                                    <b>official visa refusal notice.</b> However, the <b>registration
                                                        fee is non-refundable and the amount varies by course and
                                                        nationality.</b>
                                                </p>
                                                <p class="fs-3">Depending on the circumstances and applicable rules, you may have
                                                    options to appeal the decision or submit a new application.</p>
                                                <p class="fs-3">Any tuition refund, cancellation or deferral will be handled
                                                    according to the applicable Novus Education policy and your
                                                    enrolment terms.</p>
                                                <p class="fs-3">Novus Education cannot guarantee the success of a visa application,
                                                    appeal or reapplication.</p>
                                                <p class="fs-3">For complete details, please refer to our <a href="/refund-policy"
                                                        target="_blank" class="text-decoration-underline">Refund
                                                        Policy</a>.</p>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- sidebar -->
            </div>
        </div>
    </div>
</div>
<!-- programme content end -->

<section class="wiselegal-partner-section" aria-labelledby="wiselegal-title">
    <div class="container">
        <div class="wiselegal-partner-box">
            <div class="wiselegal-brand" aria-label="Wiselegal Abogados">
                <img src="{{ asset('assets/images/wiselegal-logo.png') }}" alt="Wiselegal Abogados"
                    class="wiselegal-brand__logo">
            </div>
            <div class="wiselegal-partner-content">
                <span class="wiselegal-eyebrow">Legal partner for international students</span>
                <h3 id="wiselegal-title">Wiselegal Abogados</h3>
                <p>Wiselegal is a Valencia-based law firm specialising in immigration and international mobility. Their
                    team can advise students on Spanish student visas, study stays and related immigration procedures.
                </p>
                <div class="wiselegal-contact-details">
                    <a href="tel:+34608235361"><i class="fa-solid fa-phone" aria-hidden="true"></i> +34 608 23 53 61</a>
                    <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> C/ Gran Vía Marqués del Túria 69,
                        46005 Valencia</span>
                </div>
                <div class="wiselegal-actions">
                    <a class="wiselegal-guide-button"
                        href="https://drive.google.com/file/d/1wQz1FP-CFEwZlmLD4umbQjEhpuOb4z5_/view" target="_blank"
                        rel="noopener">Download the student visa guide (PDF, English)</a>
                    <a class="wiselegal-spanish-link"
                        href="https://drive.google.com/file/d/1A7rkVVMWDylDdoBBodiLAYktNfOGLZAB/view" target="_blank"
                        rel="noopener">Also available in Spanish</a>
                    <a class="wiselegal-visa-link" href="https://www.wiselegal.es/study-visa-spain/" target="_blank"
                        rel="noopener">Visit Wiselegal’s student visa page in English</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.wiselegal-partner-section {
    padding: 58px 0 100px;
    background: #f8f9fb;
}

.wiselegal-partner-box {
    display: grid;
    grid-template-columns: 250px minmax(0, 1fr);
    gap: 52px;
    align-items: stretch;
    padding: 38px 42px;
    border: 1px solid #e1e5e9;
    border-top: 4px solid #c80a1e;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 12px 34px rgba(24, 35, 48, .08);
}

.wiselegal-brand {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 190px;
    padding: 24px;
    border-radius: 12px;
    background: #f2f3f4;
    color: #2b2b25;
    text-align: center;
}

.wiselegal-brand__name {
    font-size: 30px;
    font-weight: 800;
    letter-spacing: .08em;
}

.wiselegal-brand__descriptor {
    margin-top: 5px;
    color: #e9b7bd;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .28em;
}

.wiselegal-eyebrow {
    display: block;
    margin-bottom: 8px;
    color: #c80a1e;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
}

.wiselegal-partner-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
}

.wiselegal-partner-content h3 {
    margin: 0 0 12px;
    font-size: 30px;
}

.wiselegal-partner-content>p {
    margin-bottom: 20px;
    color: #4d5661;
    line-height: 1.8;
}

.wiselegal-contact-details {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 24px;
    margin-bottom: 26px;
    color: #4d5661;
    font-size: 14px;
}

.wiselegal-contact-details a {
    color: #c80a1e;
    font-weight: 700;
}

.wiselegal-contact-details i {
    margin-right: 6px;
    color: #c80a1e;
}

.wiselegal-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 11px;
}

.wiselegal-guide-button {
    display: inline-block;
    padding: 14px 20px;
    border-radius: 5px;
    background: #c80a1e;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 6px 14px rgba(200, 10, 30, .18);
}

.wiselegal-guide-button:hover {
    background: #a50818;
    color: #fff;
}

.wiselegal-spanish-link,
.wiselegal-visa-link {
    color: #c80a1e;
    font-size: 14px;
    font-weight: 700;
    text-decoration: underline;
    text-underline-offset: 3px;
}

.wiselegal-spanish-link {
    margin-top: 0;
}

@media (max-width: 767px) {
    .wiselegal-partner-section {
        padding: 38px 0 70px;
    }

    .wiselegal-partner-box {
        grid-template-columns: 1fr;
        gap: 26px;
        padding: 26px 20px;
    }

    .wiselegal-brand {
        min-height: 120px;
    }
}
</style>

@include($footer . 'footer__default', ['class' => 'v__1'])
@endsection