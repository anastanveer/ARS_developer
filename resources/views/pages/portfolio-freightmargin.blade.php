@php
    $caseUrl = $canonicalBase . '/portfolio-details/' . $portfolio->slug;
    $seoOverride = [
        'title' => 'FreightMargin AI Prototype Case Study | ARS Developer',
        'title_exact' => true,
        'description' => 'Inside ARS Developer’s freight revenue assurance prototype: Python reconciliation, FastAPI, source-linked review and an honest synthetic demonstration.',
        'keywords' => 'FreightMargin AI development, freight revenue assurance prototype, custom logistics software development, Python FastAPI',
        'canonical' => $caseUrl,
        'type' => 'WebPage',
        'robots' => 'index, follow',
        'breadcrumb_name' => 'FreightMargin AI prototype',
        'og_title' => 'FreightMargin AI — Freight Revenue Assurance Prototype',
        'og_description' => 'An internal ARS product prototype. Explore the implementation, genuine synthetic-demo screens and the decisions behind the review workflow.',
        'og_image' => asset('assets/images/freightmargin/freight-evidence-hero-1600.webp'),
        'related_links' => ['/portfolio', '/software-development', '/ai-automation-uk', '/contact'],
    ];
    $caseSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        '@id' => $caseUrl . '#case-study',
        'name' => $portfolio->title,
        'url' => $caseUrl,
        'mainEntityOfPage' => $caseUrl,
        'description' => 'Development case study of an internal, early-stage freight revenue assurance prototype using synthetic demonstration documents.',
        'creator' => ['@type' => 'Organization', 'name' => config('company.legal_name', 'ARS Developer Ltd'), 'url' => $canonicalBase],
        'about' => [
            '@type' => 'SoftwareApplication',
            'name' => 'FreightMargin AI',
            'url' => 'https://freightmargin.arsdeveloper.com/',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web browser',
            'description' => 'Early-stage freight document review prototype. The public demonstration uses synthetic documents, accepts no uploads and makes no live AI-model calls.',
        ],
        'image' => asset('assets/images/freightmargin/freightmargin-review.webp'),
        'inLanguage' => 'en-GB',
    ];
@endphp
@include('layouts.header')
<style>
    .fm-case { --fm-ink:#102b3c; --fm-muted:#475d68; --fm-green:#11694f; --fm-paper:#f7f5ee; --fm-line:#d8e2de; color:var(--fm-ink); background:var(--fm-paper); font:18px/1.8 "DM Sans",sans-serif; }
    .fm-case::before { content:""; display:block; height:164px; background:#102a4d; }
    .fm-case * { box-sizing:border-box; }
    .fm-case h1,.fm-case h2,.fm-case h3 { font-family:"DM Sans",sans-serif; text-transform:none; color:var(--fm-ink); text-wrap:balance; letter-spacing:-.025em; }
    .fm-case h1 { font-size:clamp(34px,4.5vw,60px); line-height:1.1; margin:16px 0 22px; }
    .fm-case h2 { font-size:clamp(28px,3vw,38px); line-height:1.2; margin:0 0 20px; }
    .fm-case h3 { font-size:23px; line-height:1.35; margin:0 0 12px; }
    .fm-case p { margin:0 0 20px; }
    .fm-case a { color:#0b614a; text-decoration:underline; text-underline-offset:4px; }
    .fm-case a:focus-visible { outline:3px solid #0b75b9; outline-offset:5px; }
    .fm-case__wrap { max-width:1180px; padding:0 28px; margin:auto; }
    .fm-case__hero { padding:44px 0 68px; border-bottom:1px solid var(--fm-line); }
    .fm-case__crumbs { display:flex; flex-wrap:wrap; gap:10px; margin:0 0 42px; font-size:14px; }
    .fm-case__grid { display:grid; grid-template-columns:1.05fr 1fr; gap:48px; align-items:center; }
    .fm-case__eyebrow { color:var(--fm-green); font-size:13px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
    .fm-case__lead { font-size:20px; line-height:1.65; color:var(--fm-muted); }
    .fm-case__tags { display:flex; flex-wrap:wrap; gap:8px; padding:0; margin:24px 0; list-style:none; font-size:13px; }
    .fm-case__tags li { padding:5px 12px; border:1px solid #c4d5ce; border-radius:24px; background:#fff; }
    .fm-case__actions { display:flex; gap:12px; flex-wrap:wrap; margin-top:26px; }
    .fm-case .fm-case__button { display:inline-flex; align-items:center; justify-content:center; min-height:50px; padding:12px 20px; border:1px solid var(--fm-green); border-radius:9px; background:var(--fm-green); color:#fff; text-decoration:none; font-size:15px; font-weight:750; line-height:1.4; text-align:center; }
    .fm-case .fm-case__button--outline { color:var(--fm-green); background:transparent; }
    .fm-case figure { margin:0; }
    .fm-case figure img { display:block; width:100%; height:auto; border-radius:12px; }
    .fm-case figcaption { font-size:13px; line-height:1.6; color:var(--fm-muted); margin-top:12px; }
    .fm-case__notice { border-left:3px solid var(--fm-green); background:#edf3ed; padding:22px 26px; margin-top:40px; font-size:16px; }
    .fm-case__section { padding:68px 0; border-bottom:1px solid var(--fm-line); }
    .fm-case__copy { max-width:820px; }
    .fm-case__copy p,.fm-case__panel p { color:var(--fm-muted); }
    .fm-case__columns { display:grid; grid-template-columns:1fr 1fr; gap:30px; }
    .fm-case__panel { background:#fff; border:1px solid var(--fm-line); padding:28px; border-radius:14px; }
    .fm-case__panel ul { padding-left:22px; margin:0; }
    .fm-case__panel li { margin:8px 0; }
    .fm-case__steps { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; padding:0; margin:28px 0 0; list-style:none; counter-reset:steps; }
    .fm-case__steps li { counter-increment:steps; background:#fff; border:1px solid var(--fm-line); border-radius:12px; padding:24px; }
    .fm-case__steps li::before { content:"0" counter(steps); display:block; color:var(--fm-green); font-size:14px; font-weight:800; margin-bottom:18px; }
    .fm-case__steps p { font-size:16px; line-height:1.7; color:var(--fm-muted); margin:0; }
    .fm-case__screen { background:#fff; border:1px solid var(--fm-line); border-radius:14px; padding:16px; margin-top:30px!important; }
    .fm-case__screen a { display:block; }
    .fm-case__architecture { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin:30px 0; }
    .fm-case__architecture div { padding:24px; border-top:3px solid var(--fm-green); background:#fff; border-radius:0 0 10px 10px; }
    .fm-case__architecture dt { font-weight:800; margin-bottom:10px; }
    .fm-case__architecture dd { margin:0; font-size:16px; line-height:1.7; color:var(--fm-muted); }
    .fm-case__links { margin:24px 0 0; padding-left:22px; }
    .fm-case__links li { margin:10px 0; }
    @media(max-width:1199px) { .fm-case::before { height:104px; } }
    @media(max-width:900px) { .fm-case__grid { grid-template-columns:1fr; gap:30px; } .fm-case__steps { grid-template-columns:1fr 1fr; } .fm-case__architecture { grid-template-columns:1fr; } }
    @media(max-width:600px) { .fm-case { font-size:17px; } .fm-case__wrap { padding:0 20px; } .fm-case__hero,.fm-case__section { padding:36px 0; } .fm-case__crumbs { margin-bottom:28px; } .fm-case__columns,.fm-case__steps { grid-template-columns:1fr; } .fm-case__panel { padding:22px; } .fm-case__screen { padding:9px; } .fm-case__lead { font-size:18px; } .fm-case__actions a { width:100%; } }
</style>
<div class="fm-case">
    <section class="fm-case__hero">
        <div class="fm-case__wrap">
            <nav class="fm-case__crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/portfolio">Portfolio</a><span aria-hidden="true">/</span><span aria-current="page">FreightMargin AI</span></nav>
            <div class="fm-case__grid">
                <div>
                    <p class="fm-case__eyebrow">Internal product · Early-stage prototype</p>
                    <h1>FreightMargin AI — Freight Revenue Assurance Prototype</h1>
                    <p class="fm-case__lead">Connecting freight documents to reviewable decisions, with the evidence kept in view.</p>
                    <p>Built by ARS Developer to explore a practical question: how can a freight finance team review supplier costs against agreed terms and existing customer billing without losing the source of each finding?</p>
                    <ul class="fm-case__tags" aria-label="Implemented technologies"><li>Python</li><li>FastAPI</li><li>HTML / CSS / JavaScript</li><li>Document review</li></ul>
                    <div class="fm-case__actions"><a class="fm-case__button" href="https://freightmargin.arsdeveloper.com/demo">Explore the live demo</a><a class="fm-case__button fm-case__button--outline" href="/contact">Discuss a custom workflow</a></div>
                </div>
                <figure>
                    <img src="{{ asset('assets/images/freightmargin/freight-evidence-hero-800.webp') }}" srcset="{{ asset('assets/images/freightmargin/freight-evidence-hero-480.webp') }} 480w, {{ asset('assets/images/freightmargin/freight-evidence-hero-800.webp') }} 800w, {{ asset('assets/images/freightmargin/freight-evidence-hero-1280.webp') }} 1280w" sizes="(max-width:900px) calc(100vw - 40px), 550px" width="1280" height="720" alt="Conceptual freight documents joined by evidence lines beside a container port" fetchpriority="high" decoding="async">
                    <figcaption>Original editorial illustration. Genuine product screenshots appear below.</figcaption>
                </figure>
            </div>
            <div class="fm-case__notice"><strong>Product stage, stated clearly.</strong> This is an ARS internal prototype, not a paid client delivery or a proven commercial result. The public demonstration uses synthetic documents, accepts no uploads and makes no live AI-model calls. There are no customer results yet.</div>
        </div>
    </section>
    <section class="fm-case__section"><div class="fm-case__wrap">
        <div class="fm-case__copy"><p class="fm-case__eyebrow">01 / The problem</p><h2>The shipment closes. The evidence keeps arriving.</h2><p>A customer invoice can be issued before the final supplier costs arrive. A late charge then needs more than a total comparison: it must be connected to the right shipment, checked against the commercial terms and compared with what the customer has already been billed.</p><p>The intended users are freight finance reviewers, operations teams supplying shipment context, and finance leads deciding what action is justified. The prototype is designed around that handover, including the cases where a reference is missing or the terms remain unclear.</p></div>
        <div class="fm-case__columns"><div class="fm-case__panel"><h3>Questions the workflow keeps separate</h3><ul><li>Was this supplier cost incurred?</li><li>Do the agreed terms support a recharge?</li><li>Has the customer already been billed?</li><li>Is a similar supplier document a copy, a revision or another service?</li></ul></div><div class="fm-case__panel"><h3>What evidence must stay attached</h3><p>Shipment and document identifiers, supplier lines, quotation clauses, credits, comparable amounts and the reviewer’s decision. A discrepancy without its supporting context is not an instruction to invoice or reject a payment.</p></div></div>
    </div></section>
    <section class="fm-case__section"><div class="fm-case__wrap">
        <div class="fm-case__copy"><p class="fm-case__eyebrow">02 / Implemented review flow</p><h2>From source document to a human decision.</h2><p>The public workspace lets a visitor inspect an invented shipment and its document set. It demonstrates corrections, approvals and findings without accepting a real file.</p></div>
        <ol class="fm-case__steps"><li><h3>Connect the file</h3><p>Bring shipment records, quotations, supplier invoices and customer billing into the same review context.</p></li><li><h3>Inspect the source</h3><p>Read the extracted field beside its document. Missing or uncertain evidence remains visible for correction.</p></li><li><h3>Approve the inputs</h3><p>A named reviewer checks the source before the document supports a confirmed finding.</p></li><li><h3>Reconcile the records</h3><p>The Python engine compares costs, agreed terms and existing billing using deterministic calculations.</p></li><li><h3>Review the finding</h3><p>Finance examines the reason, arithmetic and cited documents, then accepts or dismisses the proposed action.</p></li><li><h3>Record later outcomes</h3><p>Accepted findings, invoicing and received payments remain distinct stages, with their own recorded references.</p></li></ol>
        <figure class="fm-case__screen"><a href="{{ asset('assets/images/freightmargin/freightmargin-review.webp') }}" target="_blank" rel="noopener" aria-label="Open full-size FreightMargin document-review screenshot"><img src="{{ asset('assets/images/freightmargin/freightmargin-review.webp') }}" alt="Actual FreightMargin document review showing source-linked fields beside a synthetic supplier invoice" width="1440" height="900" loading="lazy" decoding="async"></a><figcaption>Genuine product capture from the live demonstration’s published screen assets. The document, names and figures are synthetic examples, not customer data or results. Open the image for full-size detail.</figcaption></figure>
    </div></section>
    <section class="fm-case__section"><div class="fm-case__wrap">
        <div class="fm-case__copy"><p class="fm-case__eyebrow">03 / Architecture</p><h2>A clear boundary between reading, calculation and approval.</h2><p>The implemented stack is Python, FastAPI and plain HTML, CSS and JavaScript. The review interface exposes the evidence behind a value; the reconciliation engine handles the numerical comparison; the reviewer remains responsible for approval and the commercial decision.</p></div>
        <dl class="fm-case__architecture"><div><dt>Python reconciliation engine</dt><dd>Document and shipment relationships, charge comparisons and deterministic calculations. An AI model does not decide an amount owed.</dd></div><div><dt>FastAPI application</dt><dd>Application endpoints connect the review workspace and reconciliation workflow. The public demonstration is a restricted synthetic environment.</dd></div><div><dt>HTML, CSS and JavaScript</dt><dd>Overview, document review and findings screens. Source evidence, uncertainty and decision stages remain visible rather than being reduced to one headline total.</dd></div></dl>
        <div class="fm-case__notice"><strong>What “AI” means here:</strong> the product explores document intelligence, but the public demonstration reads its synthetic documents with pattern rules and calls no live AI model. It does not demonstrate validated extraction accuracy on real customer documents or a production integration with a freight or accounting system.</div>
    </div></section>
    <section class="fm-case__section"><div class="fm-case__wrap">
        <div class="fm-case__copy"><p class="fm-case__eyebrow">04 / Reviewer experience</p><h2>A finding should explain itself.</h2><p>The finding view connects a proposed discrepancy to its reason, calculation and relevant evidence. Possible amounts stay separate from findings supported by approved documents. A later acceptance, invoice or payment is recorded as a different event; those stages are not added together as if they were separate recoveries.</p></div>
        <figure class="fm-case__screen"><a href="{{ asset('assets/images/freightmargin/freightmargin-finding.webp') }}" target="_blank" rel="noopener" aria-label="Open full-size FreightMargin finding and evidence screenshot"><img src="{{ asset('assets/images/freightmargin/freightmargin-finding.webp') }}" alt="Actual FreightMargin finding view linking a synthetic discrepancy to its calculation and source evidence" width="1440" height="900" loading="lazy" decoding="async"></a><figcaption>Genuine product screenshot with invented demonstration documents and amounts. The screen illustrates reviewer evidence; it is not a recovered-revenue claim.</figcaption></figure>
    </div></section>
    <section class="fm-case__section"><div class="fm-case__wrap">
        <div class="fm-case__columns"><div class="fm-case__panel"><p class="fm-case__eyebrow">05 / Current stage</p><h2>Implemented prototype, open validation questions.</h2><p>The public site and demonstration are available to explore. They show the workflow and implementation, not proof that the product fits a particular forwarder’s documents or commercial terms.</p><ul><li>No customer savings, recovery or time-saving results are claimed.</li><li>Customer demand and real-document behaviour still need validation.</li><li>No certifications or unimplemented integrations are claimed.</li><li>The public demo must not receive confidential customer documents.</li></ul></div><div class="fm-case__panel"><p class="fm-case__eyebrow">Further reading</p><h3>Evaluate the review method</h3><ul class="fm-case__links"><li><a href="/blog/freight-invoice-reconciliation-evidence-based-review-workflow">ARS: an evidence-based freight review workflow</a></li><li><a href="https://freightmargin.arsdeveloper.com/guides/freight-invoice-reconciliation-uae">Freight invoice reconciliation for UAE forwarders</a></li><li><a href="https://freightmargin.arsdeveloper.com/guides/unbilled-freight-charges">Unbilled freight charge review</a></li><li><a href="https://freightmargin.arsdeveloper.com/guides/duplicate-freight-invoices">Duplicate supplier invoice evidence</a></li></ul></div></div>
    </div></section>
    <section class="fm-case__section"><div class="fm-case__wrap"><p class="fm-case__eyebrow">06 / Choose the right conversation</p><h2>Explore the prototype. Or discuss your own workflow.</h2><div class="fm-case__columns"><div class="fm-case__panel"><h3>Custom development with ARS</h3><p>Discuss your document sources, approval responsibilities and acceptance criteria with the agency. Explore <a href="/software-development">custom software development</a> and <a href="/ai-automation-uk">workflow automation</a> before scoping a logistics project.</p><a class="fm-case__button" href="/contact">ARS development consultation</a></div><div class="fm-case__panel"><h3>FreightMargin product enquiries</h3><p>Ask about this product demonstration and its current stage. This is a separate product enquiry path from ARS custom-development requests.</p><p><a href="https://wa.me/971542435418">FreightMargin WhatsApp: +971 54 243 5418</a><br><a href="mailto:info@freightmargin.arsdeveloper.com">info@freightmargin.arsdeveloper.com</a></p><a class="fm-case__button fm-case__button--outline" href="https://freightmargin.arsdeveloper.com/demo">Explore the live demo</a></div></div></div></section>
</div>
<script type="application/ld+json">{!! json_encode($caseSchema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@include('layouts.footer')
