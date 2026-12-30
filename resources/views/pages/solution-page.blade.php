@php
    /** @var array $solution  One entry from database/content/solution-pages.php plus 'slug'. */
    /** @var array $allSolutions  Every entry, keyed by slug, for the sidebar. */
    $servicePageImage = \App\Support\ServicePageImages::get('software-development');
    $page_title = $solution['nav'];
    $solutionUrl = url('/' . $solution['slug']);
    $seoOverride = [
        'title' => $solution['title'],
        'title_exact' => true,
        'description' => $solution['description'],
        'keywords' => $solution['keywords'],
        'related_links' => array_merge(['/services', '/pricing', '/contact'], array_column($solution['related'], 0)),
        'faq_schema_visible' => true,
        'page_service_id' => $solutionUrl . '#service',
        'faq_items' => array_map(
            static fn (array $faq) => ['question' => $faq[0], 'answer' => $faq[1]],
            $solution['faqs']
        ),
    ];
    $solutionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        '@id' => $solutionUrl . '#service',
        'name' => $solution['nav'],
        'serviceType' => $solution['nav'],
        'description' => $solution['description'],
        'url' => $solutionUrl,
        'provider' => ['@type' => 'Organization', 'name' => 'ARS Developer', 'url' => url('/')],
        'areaServed' => ['@type' => 'Country', 'name' => 'United Kingdom'],
    ];
    $otherSolutions = array_diff_key($allSolutions, [$solution['slug'] => true]);
    $itemColumns = array_chunk($solution['items'], (int) ceil(count($solution['items']) / 2));
@endphp
@include('layouts.header')
<script type="application/ld+json">{!! json_encode($solutionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
<style>
    .service-trust-panel {
        margin: 26px 0 28px;
        border: 1px solid #d9e7fb;
        border-radius: 20px;
        background: linear-gradient(180deg, #fbfdff 0%, #f3f8ff 100%);
        padding: 24px;
        box-shadow: 0 16px 30px rgba(16, 42, 77, 0.06);
    }

    .service-trust-panel__grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-top: 16px;
    }

    .service-trust-panel__item {
        padding: 18px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid #dce8fb;
    }

    .service-trust-panel__item h4 {
        margin: 0 0 8px;
        color: #123561;
        font-size: 18px;
    }

    .service-trust-panel__item p {
        margin: 0;
        color: #5a7091;
        line-height: 1.7;
    }

    @media (max-width: 991px) {
        .service-trust-panel__grid {
            grid-template-columns: 1fr;
        }
    }
    .seo-problem-block { margin:28px 0; padding:26px 28px; background:linear-gradient(135deg,#fff8f8 0%,#fff 100%); border-left:4px solid #e03737; border-radius:0 14px 14px 0; box-shadow:0 4px 18px rgba(224,55,55,0.06); }
    .seo-problem-block__title { color:#1a2940; font-size:19px; font-weight:700; margin:0 0 12px; }
    .seo-problem-block__lead { color:#3a5270; margin-bottom:14px; line-height:1.75; }
    .seo-problem-block__list { padding:0; list-style:none; margin:0; }
    .seo-problem-block__list li { padding:11px 0 11px 22px; position:relative; border-bottom:1px solid #f5e8e8; color:#3a5270; line-height:1.75; }
    .seo-problem-block__list li:last-child { border-bottom:none; }
    .seo-problem-block__list li::before { content:"→"; position:absolute; left:0; color:#e03737; font-weight:700; }
    .seo-process-block { margin:28px 0; padding:26px 28px; background:#f8fbff; border:1px solid #d0e4fb; border-radius:14px; }
    .seo-process-block__title { color:#0f2749; font-size:19px; font-weight:700; margin:0 0 18px; }
    .seo-process-block ol { padding:0; counter-reset:seo-steps; list-style:none; margin:0; }
    .seo-process-block ol li { counter-increment:seo-steps; padding:14px 14px 14px 56px; position:relative; border-bottom:1px solid #e4eefb; color:#3a5270; line-height:1.75; }
    .seo-process-block ol li:last-child { border-bottom:none; }
    .seo-process-block ol li::before { content:counter(seo-steps); position:absolute; left:12px; top:12px; width:30px; height:30px; background:#1d6bf3; color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; }
    .seo-process-block ol li strong { color:#0f2749; }
    .seo-audit-cta { margin:28px 0; padding:34px 32px; background:linear-gradient(135deg,#0f2749 0%,#1652b8 100%); border-radius:20px; text-align:center; }
    .seo-audit-cta__eyebrow { display:inline-block; padding:5px 14px; background:rgba(255,255,255,0.15); color:#a8d4ff; font-size:13px; border-radius:20px; margin-bottom:14px; font-weight:600; }
    .seo-audit-cta h3 { color:#fff; font-size:22px; margin:0 0 12px; }
    .seo-audit-cta p { color:rgba(255,255,255,0.82); margin:0 0 22px; line-height:1.75; }
    .seo-audit-cta__list { display:flex; flex-wrap:wrap; gap:10px; justify-content:center; margin:0 0 22px; padding:0; list-style:none; }
    .seo-audit-cta__list li { padding:6px 14px; background:rgba(255,255,255,0.12); color:#e0f0ff; border-radius:20px; font-size:13px; }
    .seo-audit-cta__btn { display:inline-block; padding:14px 34px; background:#fff; color:#0f2749; font-weight:700; border-radius:8px; text-decoration:none; font-size:15px; transition:background 0.2s; }
    .seo-audit-cta__btn:hover { background:#d6e8ff; color:#0f2749; text-decoration:none; }
    .seo-audit-cta__note { display:block; margin-top:12px; color:rgba(255,255,255,0.55); font-size:13px; }
    .seo-topical-links { margin:24px 0; padding:22px 24px; background:#f8fbff; border:1px solid #d0e4fb; border-radius:14px; }
    .seo-topical-links__title { color:#0f2749; font-size:15px; font-weight:700; margin:0 0 14px; }
    .seo-topical-links ul { list-style:none; padding:0; margin:0; display:grid; grid-template-columns:1fr 1fr; gap:8px; }
    .seo-topical-links ul li a { color:#1d6bf3; text-decoration:none; font-size:14px; display:flex; align-items:flex-start; gap:6px; line-height:1.5; }
    .seo-topical-links ul li a::before { content:"→"; flex-shrink:0; }
    .seo-topical-links ul li a:hover { color:#0a4ab5; text-decoration:underline; }
    @media (max-width:767px) { .seo-topical-links ul { grid-template-columns:1fr; } .seo-audit-cta { padding:24px 18px; } }
</style>
<style>
    .services-details__content > p { margin-bottom: 16px; }
    @media (max-width: 575px) { .page-header__inner h1 { font-size: 32px; line-height: 1.25; } }
    .solution-proof { margin: 34px 0; padding: 26px 28px; border-left: 4px solid var(--finris-base, #1182D8); background: rgba(17, 130, 216, .06); border-radius: 0 12px 12px 0; }
    .solution-proof h3 { margin-bottom: 12px; }
    .solution-proof p { margin-bottom: 12px; }
    .solution-proof p:last-child { margin-bottom: 0; }
    .solution-items { margin: 8px 0 30px; }
    .solution-items__item { margin-bottom: 22px; }
    .solution-items__item h4 { font-size: 19px; margin-bottom: 6px; }
    .solution-items__item p { margin: 0; }
    .solution-faq { margin: 34px 0; }
    .solution-faq__item { padding: 18px 0; border-bottom: 1px solid rgba(127, 127, 127, .25); }
    .solution-faq__item h4 { font-size: 19px; margin-bottom: 8px; }
    .solution-faq__item p { margin: 0; }
</style>

        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/shapes/page-header-bg-shape.png);"></div>
            <div class="page-header__shape-1">
                <img src="assets/images/shapes/page-header-shape-1.png" alt="" width="1920" height="450">
            </div>
            <div class="container">
                <div class="page-header__inner">
                    <h1>{{ $solution['h1'] }} <span>{{ $solution['h1_tail'] }}</span></h1><div class="thm-breadcrumb__inner">
                        <ul class="thm-breadcrumb list-unstyled">
                            <li><i class="icon-home"></i><a href="/">Home</a></li>
                            <li><span></span></li>
                            <li><a href="/services">Services</a></li>
                            <li><span></span></li>
                            <li>{{ $solution['nav'] }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="services-details">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-7">
                        <div class="services-details__left">
                            <div class="services-details__content">
                                <h2 class="services-details__title-1">{{ $solution['heading'] }}</h2>
                                <div class="services-details__shape-1"></div>
@foreach ($solution['intro'] as $paragraph)
                                <p class="services-details__text-1">{{ $paragraph }}</p>
@endforeach
@if ($solution['slug'] === 'custom-crm-development')
                                <section id="crm-workflow-worksheet" aria-labelledby="crm-workflow-title" class="seo-process-block">
                                    <h3 id="crm-workflow-title" class="seo-process-block__title">Map One Enquiry Before Choosing Your CRM</h3>
                                    <p>Trace a fictional enquiry from first contact to payment. For each handover, name the owner, the system that holds the authoritative record and the check that proves the step is complete. This can reveal whether your existing CRM needs configuration, a focused integration or a custom build.</p>
                                    <ol>
                                        <li><strong>Enquiry to qualification:</strong> Record the source, responsible person and next action. Check that another authorised team member can identify the owner.</li>
                                        <li><strong>Quote to delivery:</strong> Identify the accepted quote version, approval and job owner. Test that a scope change reaches the people doing the work.</li>
                                        <li><strong>Invoice to follow-up:</strong> Agree which system owns the financial record, how payment status returns and who handles a failed update.</li>
                                    </ol>
                                    <p><a href="/resources/crm-workflow-worksheet.csv" download>Download the CRM workflow worksheet (CSV)</a> — six editable steps, with suggested acceptance checks. No email required. Use fictional or approved anonymised examples; keep customer data and credentials out of a shared planning file.</p>
                                    <p>Before migration, agree duplicate-handling rules, a representative test import, record-count reconciliation, role checks and a rollback owner. A custom application still has hosting, integration and maintenance costs: include those when comparing it with an existing platform.</p>
                                    <p>For independent background, the <a href="https://www.business.gov.uk/support/digital-technology-cyber-security/getting-started-digital-tools/?lang=en-gb">UK government's digital tools guide</a> covers reviewing current workflows, evaluating existing tools and assessing adoption costs. Then compare our <a href="/blog/custom-crm-development-uk-features-cost-roi">CRM features and cost guide</a>, <a href="/system-integration-services">system integration services</a> and <a href="/pricing">project pricing</a>.</p>
                                    <p><a href="/contact#project-enquiry">Discuss the workflow you want to improve</a>. Start with the failing handover, your current tools and the result the first release must achieve.</p>
                                </section>
                                @include('pages.partials.crm-handover-demo')
@endif
@if ($solution['slug'] === 'erp-software-development')
                                <div class="services-details__contact-btn-box">
                                    <a href="/contact#project-enquiry" class="services-details__contact-btn thm-btn"><i class="icon-right" aria-hidden="true"></i>Discuss Your ERP Project</a>
                                </div>
@endif

                                <div class="seo-problem-block">
                                    <h3 class="seo-problem-block__title">{{ $solution['problems_title'] }}</h3>
                                    <p class="seo-problem-block__lead">{{ $solution['problems_lead'] }}</p>
                                    <ul class="seo-problem-block__list">
@foreach ($solution['problems'] as $problem)
                                        <li><strong>{{ $problem[0] }}:</strong> {{ $problem[1] }}</li>
@endforeach
                                    </ul>
                                </div>

                                <h3 class="services-details__title-2">{{ $solution['items_title'] }}</h3>
                                <div class="row solution-items">
@foreach ($itemColumns as $column)
                                    <div class="col-md-6">
@foreach ($column as $item)
                                        <div class="solution-items__item">
                                            <h4>{{ $item[0] }}</h4>
                                            <p>{{ $item[1] }}</p>
                                        </div>
@endforeach
                                    </div>
@endforeach
                                </div>

@if ($solution['slug'] === 'erp-software-development')
                                <div class="seo-process-block">
                                    <h3 class="seo-process-block__title">Agree the First Release Before Comparing Quotes</h3>
                                    <ol>
                                        <li><strong>One complete workflow:</strong> Name its users, source records, approvals and exceptions.</li>
                                        <li><strong>Acceptance checks:</strong> Agree reconciled opening balances, role permissions, duplicate-import handling and visible failed updates.</li>
                                        <li><strong>A controlled handover:</strong> Include migration sign-off, restore instructions, account ownership and support responsibilities.</li>
                                    </ol>
                                    <p>These are scope checkpoints to agree for your project. Review our <a href="/portfolio">existing project work</a> and the <a href="/blog/custom-software-vs-off-the-shelf-uk-cost-reality-check">custom versus off-the-shelf guide</a> before choosing a delivery approach.</p>
                                </div>
@endif

                                <div class="solution-proof">
                                    <h3 class="services-details__title-2">{{ $solution['proof_title'] }}</h3>
@foreach ($solution['proof'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
@endforeach
                                </div>

                                <div class="seo-process-block">
                                    <h3 class="seo-process-block__title">{{ $solution['steps_title'] }}</h3>
                                    <ol>
@foreach ($solution['steps'] as $step)
                                        <li><strong>{{ $step[0] }}:</strong> {{ $step[1] }}</li>
@endforeach
                                    </ol>
                                </div>

                                <h3 class="services-details__title-2">{{ $solution['fit_title'] }}</h3>
                                <p class="services-details__text-5">{{ $solution['fit'] }}</p>

                                <h3 class="services-details__title-2">{{ $solution['detail_title'] }}</h3>
@foreach ($solution['detail'] as $paragraph)
                                <p class="services-details__text-2">{{ $paragraph }}</p>
@endforeach

                                <div class="solution-faq">
                                    <h3 class="services-details__title-2">{{ $solution['nav'] }}: Common Questions</h3>
@foreach ($solution['faqs'] as $faq)
                                    <div class="solution-faq__item">
                                        <h4>{{ $faq[0] }}</h4>
                                        <p>{{ $faq[1] }}</p>
                                    </div>
@endforeach
                                </div>

                                <div class="seo-topical-links">
                                    <p class="seo-topical-links__title">Related Guides and Services</p>
                                    <ul>
@foreach ($solution['related'] as $link)
                                        <li><a href="{{ $link[0] }}">{{ $link[1] }}</a></li>
@endforeach
                                        <li><a href="/pricing">Project Pricing and Packages</a></li>
                                    </ul>
                                </div>

                                <div class="seo-audit-cta">
                                    <span class="seo-audit-cta__eyebrow">Free Scoping Call — No Obligation</span>
                                    <h3>{{ $solution['cta'] }}</h3>
@if ($solution['slug'] === 'custom-crm-development')
                                    <p>Share the current enquiry source, the CRM or spreadsheet you use, who needs to receive it and the handover that fails. We can assess a focused connection, configuration change or custom build, then agree a fixed quote for the first milestone and its acceptance checks. Leave out customer records and passwords.</p>
@elseif ($solution['slug'] === 'erp-software-development')
                                    <p>Describe one order, stock or invoicing handover that needs attention, the systems involved and the records you use to check it. We will assess configuration, integration or a custom first phase, then agree a fixed quote, acceptance checks and rollout plan. Keep private financial records out of the initial enquiry.</p>
@else
                                    <p>Tell us what you are trying to fix and which systems you use today. We will come back with a plain recommendation: what to build, what to connect, what to leave alone, and a fixed quote for the first stage.</p>
@endif
                                    <a href="/contact#project-enquiry" class="seo-audit-cta__btn">{{ $solution['cta'] }}</a>
                                    <span class="seo-audit-cta__note">Response within 1 business day. No commitment required.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="services-details__right">
                            <div class="services-details__more-services">
                                <h3>Automation &amp; Business Systems</h3>
                                <span></span>
                                <ul class="services-details__more-services-list list-unstyled">
@foreach ($otherSolutions as $slug => $other)
                                    <li><div class="icon"><img src="assets/images/icon/services-details-more-services-icon.png" alt="" width="19" height="18"></div><p><a href="/{{ $slug }}">{{ $other['nav'] }}</a></p></li>
@endforeach
                                    <li><div class="icon"><img src="assets/images/icon/services-details-more-services-icon.png" alt="" width="19" height="18"></div><p><a href="/software-development">Bespoke Software Development</a></p></li>
                                </ul>
                            </div>
                            <div class="services-details__contact-box">
                                <h3>Not Sure Where to Start?</h3>
                                <span></span>
                                <p class="services-details__contact-text">
                                    Describe the process that is costing you the most time. We will tell you honestly whether it needs software, an integration, or just a better setup of what you already have.
                                </p>
                                <div class="services-details__contact-btn-box">
                                    <a href="/contact#project-enquiry" class="services-details__contact-btn thm-btn"><i class="icon-right" aria-hidden="true"></i>Talk to Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-one cta-two">
            <div class="container">
                <div class="cta-one__inner">
                    <div class="cta-one__img">
                        <img src="assets/images/resources/cta-one-img-1.png" alt="" width="250" height="330">
                    </div>
                    <div class="cta-one__inner-content">
                        <div class="cta-one__shape-bg" style="background-image: url(assets/images/shapes/cta-one-shape-bg.png);"></div>
                        <h3 class="cta-one__title">One accountable team for the systems <br> your business runs on.</h3>
                        <div class="cta-one__btn">
                            <a href="/contact#project-enquiry">Book a Project Planning Call <span class="icon-right-arrow-1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

@include('layouts.footer')
