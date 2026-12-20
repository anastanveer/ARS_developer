@php
    $servicePageImage = \App\Support\ServicePageImages::get('search-engine-optimization');
    $page_title = 'Search Engine Optimisation Services';
    $seoFaqs = [
        [
            'question' => 'What are search engine optimisation services?',
            'answer' => 'Search engine optimisation services are the ongoing technical, content and authority work that helps a website appear higher in Google, and in AI answers, for the searches its customers make. A typical SEO service covers a technical SEO audit, on-page optimisation, local SEO, keyword and content planning, internal linking, structured data and monthly reporting.',
        ],
        [
            'question' => 'What is included in your SEO service?',
            'answer' => 'Our SEO service includes a full technical audit, Search Console analysis, keyword and search intent mapping, rewritten titles, descriptions and headings, page speed and Core Web Vitals fixes, structured data, internal linking, local SEO, AI search optimisation and a monthly report. We implement the changes ourselves, not just list them.',
        ],
        [
            'question' => 'What are technical SEO services?',
            'answer' => 'Technical SEO services fix the parts of a website that decide whether search engines can crawl, render, index and trust it. That means crawl errors, redirects, canonical tags, XML sitemaps, robots rules, duplicate URLs, JavaScript rendering, page speed, Core Web Vitals, mobile usability, HTTPS and structured data.',
        ],
        [
            'question' => 'How long do SEO services take to work?',
            'answer' => 'Technical fixes and title changes on pages that already earn impressions can show movement within a few weeks of Google recrawling them. Competitive service keywords usually need three to six months of steady work, and a new website takes longer. Nobody can promise a position, because Google controls the ranking.',
        ],
        [
            'question' => 'How much do search engine optimisation services cost in the UK?',
            'answer' => 'The cost depends on the size of the website, how competitive the keywords are, and how much technical and content work is needed. We scope the work after a free audit, so the quote reflects the real job and not a fixed package. Monthly support options are listed on our pricing page.',
        ],
        [
            'question' => 'What is the difference between SEO, AEO and GEO?',
            'answer' => 'SEO earns rankings in the classic Google results. Answer engine optimisation (AEO) structures a page so Google AI Overviews and featured snippets can lift a direct answer from it. Generative engine optimisation (GEO) builds the brand mentions, consistent facts and structured data that make ChatGPT, Gemini, Perplexity and Copilot name a business in their answers. All three rest on the same foundation: crawlable pages that answer real questions clearly.',
        ],
        [
            'question' => 'Which AI visibility service suits a UK small business?',
            'answer' => 'Choose one that fixes the basics before it sells AI extras: crawlable pages, clear answers to buyer questions, accurate structured data, the same business name, address and service description everywhere online, and reviews or mentions on sites AI assistants read. For most small businesses that is good SEO written answer-first, plus regular checks of how ChatGPT, Gemini, Perplexity and Google AI Overviews describe the business.',
        ],
        [
            'question' => 'Do you guarantee first-page rankings?',
            'answer' => 'No. No agency can honestly guarantee a Google position. What we commit to is the work: a prioritised plan, the fixes implemented on your site, and a monthly report showing what changed in impressions, clicks, positions and enquiries.',
        ],
        [
            'question' => 'Can you implement the SEO fixes on our website yourselves?',
            'answer' => 'Yes. We are a software development agency, so the team that audits your site also changes the code: templates, redirects, structured data, page speed and Core Web Vitals. We work on Laravel, WordPress, Shopify and Next.js websites.',
        ],
        [
            'question' => 'Do you offer local SEO as well as national SEO?',
            'answer' => 'Yes. Local SEO covers your Google Business Profile, location pages, consistent name, address and phone details, and reviews. National SEO covers service pages and supporting guides for UK-wide searches. Most service businesses need both, planned together so the pages do not compete with each other.',
        ],
    ];
    $seoOverride = [
        'title' => 'Search Engine Optimisation Services UK',
        'description' => 'Search engine optimisation services for UK businesses. Technical SEO audits, on-page fixes and local SEO implemented by developers. Request a website review.',
        'keywords' => 'search engine optimisation services, search engine optimisation services uk, technical seo services, local seo services uk',
        'related_links' => [
            '/pricing',
            '/contact',
            '/uk-growth-hub',
            '/web-design-development',
            '/blog/uk-seo-growth-system-2026-aeo-geo-eeat-guide',
            '/blog/technical-seo-checklist-for-uk-websites-before-launch',
            '/blog/ai-search-optimisation-uk-businesses-2026',
            '/blog/google-search-console-insights-uk-how-to-find-easy-seo-wins-faster',
            '/blog/local-seo-staffordshire-guide-2026',
        ],
        'faq_schema_visible' => true,
        'faq_items' => $seoFaqs,
    ];
@endphp
@include('layouts.header')
<style>
    .service-trust-panel {
        margin: 28px 0;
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

    /* --- 2026 Advanced SEO Content Blocks --- */
    .seo-problem-block {
        margin: 28px 0;
        padding: 26px 28px;
        background: linear-gradient(135deg, #fff8f8 0%, #fff 100%);
        border-left: 4px solid #e03737;
        border-radius: 0 14px 14px 0;
        box-shadow: 0 4px 18px rgba(224,55,55,0.06);
    }
    .seo-problem-block__title {
        color: #1a2940;
        font-size: 19px;
        font-weight: 700;
        margin: 0 0 12px;
    }
    .seo-problem-block__lead { color: #3a5270; margin-bottom: 14px; line-height: 1.75; }
    .seo-problem-block__list { padding: 0; list-style: none; margin: 0; }
    .seo-problem-block__list li {
        padding: 11px 0 11px 22px;
        position: relative;
        border-bottom: 1px solid #f5e8e8;
        color: #3a5270;
        line-height: 1.75;
    }
    .seo-problem-block__list li:last-child { border-bottom: none; }
    .seo-problem-block__list li::before { content: "→"; position: absolute; left: 0; color: #e03737; font-weight: 700; }
    .seo-aeo-block {
        margin: 28px 0;
        padding: 26px 28px;
        background: linear-gradient(135deg, #f0f7ff 0%, #fff 100%);
        border-left: 4px solid #1d6bf3;
        border-radius: 0 14px 14px 0;
        box-shadow: 0 4px 18px rgba(29,107,243,0.06);
    }
    .seo-aeo-block__title { color: #0f2749; font-size: 19px; font-weight: 700; margin: 0 0 12px; }
    .seo-aeo-block__grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 16px; }
    .seo-aeo-block__item { padding: 16px; background: #fff; border: 1px solid #d0e4fb; border-radius: 10px; }
    .seo-aeo-block__item strong { display: block; color: #0f2749; margin-bottom: 6px; font-size: 15px; }
    .seo-aeo-block__item p { margin: 0; color: #4a6585; font-size: 14px; line-height: 1.65; }
    .seo-process-block {
        margin: 28px 0;
        padding: 26px 28px;
        background: #f8fbff;
        border: 1px solid #d0e4fb;
        border-radius: 14px;
    }
    .seo-process-block__title { color: #0f2749; font-size: 19px; font-weight: 700; margin: 0 0 18px; }
    .seo-process-block ol { padding: 0; counter-reset: seo-steps; list-style: none; margin: 0; }
    .seo-process-block ol li {
        counter-increment: seo-steps;
        padding: 14px 14px 14px 56px;
        position: relative;
        border-bottom: 1px solid #e4eefb;
        color: #3a5270;
        line-height: 1.75;
    }
    .seo-process-block ol li:last-child { border-bottom: none; }
    .seo-process-block ol li::before {
        content: counter(seo-steps);
        position: absolute; left: 12px; top: 12px;
        width: 30px; height: 30px;
        background: #1d6bf3; color: #fff;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700;
    }
    .seo-process-block ol li strong { color: #0f2749; }
    .seo-audit-cta {
        margin: 28px 0;
        padding: 34px 32px;
        background: linear-gradient(135deg, #0f2749 0%, #1652b8 100%);
        border-radius: 20px;
        text-align: center;
    }
    .seo-audit-cta__eyebrow {
        display: inline-block; padding: 5px 14px;
        background: rgba(255,255,255,0.15);
        color: #a8d4ff; font-size: 13px;
        border-radius: 20px; margin-bottom: 14px; font-weight: 600;
    }
    .seo-audit-cta h3 { color: #fff; font-size: 22px; margin: 0 0 12px; }
    .seo-audit-cta p { color: rgba(255,255,255,0.82); margin: 0 0 22px; line-height: 1.75; }
    .seo-audit-cta__list {
        display: flex; flex-wrap: wrap; gap: 10px;
        justify-content: center; margin: 0 0 22px; padding: 0; list-style: none;
    }
    .seo-audit-cta__list li {
        padding: 6px 14px;
        background: rgba(255,255,255,0.12);
        color: #e0f0ff;
        border-radius: 20px; font-size: 13px;
    }
    .seo-audit-cta__btn {
        display: inline-block; padding: 14px 34px;
        background: #fff; color: #0f2749;
        font-weight: 700; border-radius: 8px;
        text-decoration: none; font-size: 15px;
        transition: background 0.2s, color 0.2s;
        margin-right: 12px;
    }
    .seo-audit-cta__btn:hover { background: #d6e8ff; color: #0f2749; text-decoration: none; }
    .seo-audit-cta__note { display: block; margin-top: 12px; color: rgba(255,255,255,0.55); font-size: 13px; }
    .seo-topical-links {
        margin: 24px 0;
        padding: 22px 24px;
        background: #f8fbff;
        border: 1px solid #d0e4fb;
        border-radius: 14px;
    }
    .seo-topical-links__title { color: #0f2749; font-size: 15px; font-weight: 700; margin: 0 0 14px; }
    .seo-topical-links ul {
        list-style: none; padding: 0; margin: 0;
        display: grid; grid-template-columns: 1fr 1fr; gap: 8px;
    }
    .seo-topical-links ul li a {
        color: #1d6bf3; text-decoration: none; font-size: 14px;
        display: flex; align-items: flex-start; gap: 6px; line-height: 1.5;
    }
    .seo-topical-links ul li a::before { content: "→"; flex-shrink: 0; }
    .seo-topical-links ul li a:hover { color: #0a4ab5; text-decoration: underline; }
    @media (max-width: 767px) {
        .seo-aeo-block__grid,
        .seo-topical-links ul { grid-template-columns: 1fr; }
        .seo-audit-cta { padding: 24px 18px; }
    }
    /* --- Scope table and visible FAQ --- */
    .seo-scope { margin: 28px 0; overflow-x: auto; }
    .seo-scope table { width: 100%; min-width: 560px; border-collapse: collapse; background: #fff; border: 1px solid #d0e4fb; border-radius: 14px; overflow: hidden; }
    .seo-scope th { background: #0f2749; color: #fff; text-align: left; padding: 13px 16px; font-size: 15px; font-weight: 700; }
    .seo-scope td { padding: 14px 16px; border-top: 1px solid #e4eefb; color: #3a5270; line-height: 1.65; vertical-align: top; font-size: 15px; }
    .seo-scope td:first-child { color: #0f2749; font-weight: 700; width: 26%; }
    .seo-plain-list { margin: 0 0 22px; padding-left: 20px; color: #3a5270; line-height: 1.8; }
    .seo-plain-list li { margin-bottom: 6px; }
    .seo-faq { margin: 34px 0; }
    .seo-faq__item { padding: 18px 0; border-bottom: 1px solid #e4eefb; }
    .seo-faq__item h3 { font-size: 19px; color: #0f2749; margin: 0 0 8px; }
    .seo-faq__item p { margin: 0; color: #3a5270; line-height: 1.75; }
</style>



        <!--Page Header Start-->
        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/shapes/page-header-bg-shape.png);">
            </div>
            <div class="page-header__shape-1">
                <img src="assets/images/shapes/page-header-shape-1.png" alt="" width="1920" height="450">
            </div>
            <div class="container">
                <div class="page-header__inner">
                    <h1>Search Engine Optimisation Services UK — <span>Technical Fixes and Local Search</span></h1><div class="thm-breadcrumb__inner">
                        <ul class="thm-breadcrumb list-unstyled">
                            <li><i class="icon-home"></i><a href="/">Home</a></li>
                            <li><span></span></li>
                            <li><a href="/services">Services</a></li>
                            <li><span></span></li>
                            <li>Search Engine Optimisation</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--Page Header End-->

        <!--Services Details Start-->
        <section class="services-details">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-7">
                        <div class="services-details__left">
                            <div class="services-details__img">
                                <img src="{{ \App\Support\ServicePageImages::toUrl($servicePageImage['image']) }}" alt="Search engine optimisation services for UK businesses" @if(isset($servicePageImage['width'], $servicePageImage['height'])) width="{{ $servicePageImage['width'] }}" height="{{ $servicePageImage['height'] }}" @endif>
                            </div>
                            <div class="services-details__content">
                                <h2 class="services-details__title-1">Search Engine Optimisation Services for UK Businesses</h2>
                                <div class="services-details__shape-1"></div>
                                <p class="services-details__text-1">Need search engine optimisation services for a UK business website? We review the pages your customers need, the searches already showing your site and the technical issues that limit discovery. The work can cover a focused technical SEO audit, on-page improvements or local search, with implementation and release checks agreed in the scope.</p>
                                <p class="services-details__text-1">Our developers work on Laravel, WordPress, Shopify and Next.js websites. Send your URL, target customers and the enquiry journey that matters. We prioritise useful existing pages and specific fixes, then report on the changes, search visibility, clicks and recorded enquiries.</p>
                                <div class="services-details__contact-btn-box">
                                    <a href="/contact" class="services-details__contact-btn thm-btn"><i class="icon-right"></i>Request an SEO Review</a>
                                </div>

                                <h2 class="services-details__title-2">What Our SEO Services Include</h2>
                                <p class="services-details__text-2">Every engagement starts with an audit and a prioritised plan. The work then falls into seven areas, done in order of commercial impact.</p>
                                <div class="seo-scope" tabindex="0" role="region" aria-label="SEO service scope comparison">
                                    <table>
                                        <thead>
                                            <tr><th>SEO service</th><th>What we do</th><th>What it fixes</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr><td>Technical SEO</td><td>Crawl and index audit, redirects, canonical tags, XML sitemaps, robots rules, JavaScript rendering, HTTPS.</td><td>Pages that Google cannot find, render or trust.</td></tr>
                                            <tr><td>Page speed and Core Web Vitals</td><td>Image, script and server changes made in the code, measured on real mobile data.</td><td>Slow pages that lose visitors and rank below faster competitors.</td></tr>
                                            <tr><td>On-page optimisation</td><td>Titles, meta descriptions, headings and copy rewritten around what buyers actually search.</td><td>Pages that earn impressions but few clicks.</td></tr>
                                            <tr><td>Keyword and content strategy</td><td>Search Console analysis, keyword clusters, competitor gap review, a content plan for service pages and guides.</td><td>Missing pages for searches you should rank for.</td></tr>
                                            <tr><td>Local SEO</td><td>Google Business Profile, location pages, consistent name, address and phone details, review process.</td><td>Low visibility in map results and "near me" searches.</td></tr>
                                            <tr><td>AI search optimisation (AEO and GEO)</td><td>Answer-first content, FAQ and organisation schema, consistent brand facts across the web.</td><td>Being left out of Google AI Overviews, ChatGPT, Gemini and Perplexity answers.</td></tr>
                                            <tr><td>Reporting</td><td>Monthly report on impressions, clicks, positions and enquiries, with the next month's priorities.</td><td>SEO spend with no clear record of what was done.</td></tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- PROBLEM BLOCK -->
                                <div class="seo-problem-block">
                                    <h2 class="seo-problem-block__title">Why a Website Earns Impressions But Not Enquiries</h2>
                                    <p class="seo-problem-block__lead">Many UK service businesses see impressions rising in Search Console while enquiries stay flat. The gap usually comes from four fixable problems:</p>
                                    <ul class="seo-problem-block__list">
                                        <li><strong>Intent mismatch:</strong> The page targets a keyword but does not answer the question the buyer typed. Google and AI assistants favour pages that answer the question directly, not pages that repeat the service name in every heading.</li>
                                        <li><strong>Technical blockers:</strong> Crawl errors, slow pages, weak canonical tags and orphaned service pages stop Google understanding the site. They rarely show an error message, but they hold back the most commercial URLs.</li>
                                        <li><strong>Thin proof:</strong> Google's quality guidelines look for experience, expertise, authoritativeness and trust (E-E-A-T). A service page with no evidence of real delivery ranks below one that shows how the work is done and who does it.</li>
                                        <li><strong>Poor internal linking:</strong> When the most valuable service pages are not linked from related content, Google crawls them less often and treats them as less important, even when the content is strong.</li>
                                    </ul>
                                </div>

                                <h2 class="services-details__title-2">Technical SEO Services, Implemented by Developers</h2>
                                <p class="services-details__text-2">Technical SEO is where most audits stall, because the fixes need a developer. We make the changes ourselves and test them before they go live.</p>
                                <div class="services-details__points-box">
                                    <ul class="services-details__points-list list-unstyled">
                                        <li>
                                            <div class="icon">
                                                <span class="icon-check"></span>
                                            </div>
                                            <p>Full crawl and indexation audit</p>
                                        </li>
                                        <li>
                                            <div class="icon">
                                                <span class="icon-check"></span>
                                            </div>
                                            <p>Core Web Vitals and page speed fixes</p>
                                        </li>
                                        <li>
                                            <div class="icon">
                                                <span class="icon-check"></span>
                                            </div>
                                            <p>Redirects, canonicals and duplicate URLs</p>
                                        </li>
                                    </ul>
                                    <ul class="services-details__points-list list-unstyled">
                                        <li>
                                            <div class="icon">
                                                <span class="icon-check"></span>
                                            </div>
                                            <p>Structured data and rich result checks</p>
                                        </li>
                                        <li>
                                            <div class="icon">
                                                <span class="icon-check"></span>
                                            </div>
                                            <p>XML sitemaps and Search Console clean-up</p>
                                        </li>
                                        <li>
                                            <div class="icon">
                                                <span class="icon-check"></span>
                                            </div>
                                            <p>Site migrations with redirect planning and post-launch monitoring</p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="services-details__single-service-box">
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-6 col-md-6">
                                            <div class="services-details__single-service">
                                                <div class="services-details__single-icon">
                                                    <img src="assets/images/icon/services-details-icon-1.png" alt="" width="41" height="40">
                                                </div>
                                                <p>Keyword Cluster<br> Strategy</p>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-6">
                                            <div class="services-details__single-service">
                                                <div class="services-details__single-icon">
                                                    <img src="assets/images/icon/services-details-icon-2.png" alt="" width="41" height="40">
                                                </div>
                                                <p>Competitor SEO<br> Gap Analysis </p>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-6">
                                            <div class="services-details__single-service">
                                                <div class="services-details__single-icon">
                                                    <img src="assets/images/icon/services-details-icon-3.png" alt="" width="41" height="40">
                                                </div>
                                                <p>Search Console<br> Optimisation</p>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-6">
                                            <div class="services-details__single-service">
                                                <div class="services-details__single-icon">
                                                    <img src="assets/images/icon/services-details-icon-4.png" alt="" width="41" height="40">
                                                </div>
                                                <p>Schema and Indexing<br> Control</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- AEO / GEO BLOCK -->
                                <div class="seo-aeo-block">
                                    <h2 class="seo-aeo-block__title">AI Search Optimisation: Getting Named by ChatGPT, Gemini and Google AI Overviews</h2>
                                    <p style="color:#3a5270;line-height:1.75;margin-bottom:14px;">AI search optimisation is the work that gets a business cited in AI-generated answers. It has two parts. Answer engine optimisation (AEO) structures a page so Google AI Overviews and featured snippets can lift a direct answer from it. Generative engine optimisation (GEO) builds the mentions and consistent facts that make ChatGPT, Gemini, Perplexity and Copilot name your business when someone asks who to use.</p>
                                    <div class="seo-aeo-block__grid">
                                        <div class="seo-aeo-block__item">
                                            <strong>AEO: answer engine optimisation</strong>
                                            <p>Direct answer paragraphs, question headings, comparison tables and FAQ schema, so an AI summary can quote your page instead of a competitor's.</p>
                                        </div>
                                        <div class="seo-aeo-block__item">
                                            <strong>GEO: generative engine optimisation</strong>
                                            <p>The same business name, services and location on your site, your Google Business Profile, directories and review sites, so assistants describe you correctly.</p>
                                        </div>
                                        <div class="seo-aeo-block__item">
                                            <strong>AI visibility check</strong>
                                            <p>We ask the main AI assistants your buyers' questions, record whether and how your business is mentioned, and turn the gaps into a prioritised plan.</p>
                                        </div>
                                        <div class="seo-aeo-block__item">
                                            <strong>Topical authority</strong>
                                            <p>Service pages supported by guides that answer the follow-up questions, linked together so search engines can see depth on the subject.</p>
                                        </div>
                                    </div>
                                    <p style="margin:14px 0 0;color:#4a6585;font-size:14px;">This work sits on top of technical SEO, not in place of it: a page an AI crawler cannot read will not be cited. More detail is in our guide to <a href="/blog/ai-search-optimisation-uk-businesses-2026" style="color:#1d6bf3;">AI search optimisation for UK businesses</a>.</p>
                                </div>

                                <!-- PROCESS BLOCK -->
                                <div class="seo-process-block">
                                    <h2 class="seo-process-block__title">How Our SEO Service Works: 6 Steps</h2>
                                    <ol>
                                        <li><strong>Technical audit:</strong> A full crawl to find indexation blockers, Core Web Vitals failures, canonical errors, duplicate content and internal link gaps.</li>
                                        <li><strong>Search Console analysis:</strong> We find the pages already earning impressions but few clicks. These are the quickest wins, so they go first.</li>
                                        <li><strong>Search intent mapping:</strong> Each service page is matched to the questions UK buyers type into Google and AI assistants, not only to keyword volume.</li>
                                        <li><strong>On-page and AEO upgrades:</strong> Titles, descriptions, headings and copy are rewritten answer-first, with FAQ schema and structured data added.</li>
                                        <li><strong>Internal linking:</strong> Service pages, guides and sector pages are connected with descriptive links so authority reaches the pages that bring enquiries.</li>
                                        <li><strong>Monthly report and next plan:</strong> You see what changed in impressions, clicks, positions and enquiries, and what we will do next month.</li>
                                    </ol>
                                </div>

                                <h2 class="services-details__title-3">Local SEO and National SEO, Planned Together</h2>
                                <p class="services-details__text-3">Local SEO puts a business in front of people searching nearby: Google Business Profile, location pages, consistent contact details and reviews. National SEO targets UK-wide searches with service pages and supporting guides. Most service businesses need both, and they need to be planned together so a location page and a service page do not compete for the same search.</p>
                                <ul class="seo-plain-list">
                                    <li>Keyword priorities set by which services are most profitable for you</li>
                                    <li>One clear page for each search intent, so pages do not cannibalise each other</li>
                                    <li>Recommendations written so your own team can follow them</li>
                                    <li>No lock-in: the audit, the plan and every change stay with you</li>
                                </ul>

                                <div class="service-trust-panel">
                                    <h2 class="services-details__title-2" style="margin-bottom:8px;">How We Keep SEO Tied to Enquiries</h2>
                                    <p class="services-details__text-2" style="margin-bottom:0;">We start with the pages and fixes that affect commercial visibility, so the work stays tied to enquiries and not to reporting noise.</p>
                                    <div class="service-trust-panel__grid">
                                        <div class="service-trust-panel__item">
                                            <h4>A prioritised audit</h4>
                                            <p>A query-to-page map, crawl findings and a backlog ordered by customer relevance, impact and effort.</p>
                                        </div>
                                        <div class="service-trust-panel__item">
                                            <h4>Inspectable changes</h4>
                                            <p>A record of the pages, titles, links and technical fixes changed, with release checks and the reason for each.</p>
                                        </div>
                                        <div class="service-trust-panel__item">
                                            <h4>Comparable reporting</h4>
                                            <p>Clicks, impressions and page/query trends over equal periods. Successful forms stay separate from contact clicks and test events.</p>
                                        </div>
                                    </div>
                                    <p class="services-details__text-2">For delivery evidence, <a href="/portfolio">review our existing web and software projects</a>. That portfolio shows implementation work; it is not a claim of a particular SEO ranking or traffic result.</p>
                                </div>

                                <!-- VISIBLE FAQ: same items as the FAQPage schema -->
                                <div class="seo-faq">
                                    <h2 class="services-details__title-2">Search Engine Optimisation Services: Common Questions</h2>
@foreach ($seoFaqs as $seoFaq)
                                    <div class="seo-faq__item">
                                        <h3>{{ $seoFaq['question'] }}</h3>
                                        <p>{{ $seoFaq['answer'] }}</p>
                                    </div>
@endforeach
                                </div>

                                <!-- TOPICAL CLUSTER LINKS -->
                                <div class="seo-topical-links">
                                    <p class="seo-topical-links__title">Related SEO Guides and Services</p>
                                    <ul>
                                        <li><a href="/blog/technical-seo-checklist-for-uk-websites-before-launch">Technical SEO Checklist for UK Websites Before Launch</a></li>
                                        <li><a href="/blog/ai-search-optimisation-uk-businesses-2026">AI Search Optimisation for UK Businesses</a></li>
                                        <li><a href="/blog/google-search-console-insights-uk-how-to-find-easy-seo-wins-faster">Find Easy SEO Wins Faster Using Search Console Data</a></li>
                                        <li><a href="/blog/local-seo-staffordshire-guide-2026">Local SEO in Staffordshire: A Practical Guide</a></li>
                                        <li><a href="/uk-growth-hub">UK SEO Growth System: AEO, GEO and E-E-A-T Playbook</a></li>
                                        <li><a href="/sectors/law-firms">SEO for Law Firms and Solicitors</a></li>
                                        <li><a href="/sectors/ecommerce">Ecommerce SEO for Shopify and WooCommerce</a></li>
                                        <li><a href="/pricing">Pricing and Monthly Support Options</a></li>
                                    </ul>
                                </div>

                                <!-- FREE AUDIT CTA -->
                                <div class="seo-audit-cta">
                                    <span class="seo-audit-cta__eyebrow">Free SEO Audit — No Obligation</span>
                                    <h3>Get a Prioritised SEO Action Plan for Your UK Website</h3>
                                    <p>Send your website address and your three main services. We review the technical foundations, keyword positions, content gaps and AI search visibility, then send back a prioritised plan: what to fix first, what to improve, and what is likely to move rankings soonest.</p>
                                    <ul class="seo-audit-cta__list">
                                        <li>Technical SEO audit</li>
                                        <li>Search Console gap analysis</li>
                                        <li>Content intent review</li>
                                        <li>AI visibility check</li>
                                    </ul>
                                    <a href="/contact" class="seo-audit-cta__btn">Request Your Free SEO Audit</a>
                                    <span class="seo-audit-cta__note">Delivered within 2–3 business days. No sales calls required.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="services-details__right">
                            <div class="services-details__more-services">
                                <h3>More Services</h3>
                                <span></span>
                                <ul class="services-details__more-services-list list-unstyled">
                                    <li>
                                        <div class="icon">
                                            <img src="assets/images/icon/services-details-more-services-icon.png"
                                                alt="" width="19" height="18">
                                        </div>
                                        <p><a href="/digital-marketing">Digital Marketing </a></p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <img src="assets/images/icon/services-details-more-services-icon.png"
                                                alt="" width="19" height="18">
                                        </div>
                                        <p><a href="/web-design-development">Web Design & Development</a></p>
                                    </li>
                                    <li class="active">
                                        <div class="icon">
                                            <img src="assets/images/icon/services-details-more-services-icon.png"
                                                alt="" width="19" height="18">
                                        </div>
                                        <p><a href="/search-engine-optimization">Search Engine Optimisation</a></p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <img src="assets/images/icon/services-details-more-services-icon.png"
                                                alt="" width="19" height="18">
                                        </div>
                                        <p><a href="/design-and-branding">Design & Branding</a></p>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <img src="assets/images/icon/services-details-more-services-icon.png"
                                                alt="" width="19" height="18">
                                        </div>
                                        <p><a href="/app-development">App Development</a></p>
                                    </li>
                                </ul>
                            </div>
                            <div class="services-details__contact-box">
                                <h3>Plan Your SEO Growth Strategy</h3>
                                <span></span>
                                <p class="services-details__contact-text">Need a technical SEO and speed audit for your
                                    website? Message us and get a clear action plan.</p>
                                <div class="services-details__contact-btn-box">
                                    <a href="/contact" class="services-details__contact-btn thm-btn"><i
                                            class="icon-right"></i>Send
                                        Message</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Services Details End-->



        <!--CTA One Start -->
        <section class="cta-one cta-two">
            <div class="container">
                <div class="cta-one__inner">
                    <div class="cta-one__img">
                        <img src="assets/images/resources/cta-one-img-1.png" alt="" width="250" height="330">
                    </div>
                    <div class="cta-one__inner-content">
                        <div class="cta-one__shape-bg"
                            style="background-image: url(assets/images/shapes/cta-one-shape-bg.png);"></div>
                        <h3 class="cta-one__title">Start your journey with our <br> search engine optimisation services.</h3>
                        <div class="cta-one__btn">
                            <a href="/contact">Book an SEO Strategy Call <span class=" icon-right-arrow-1"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--CTA One End -->
@include('layouts.footer')
