@php
    $page_title = 'Home';
    $seoOverride = [
        'title' => 'Software Development Company Stoke-on-Trent | ARS Developer',
        'description' => 'ARS Developer — software development company in Stoke-on-Trent, Staffordshire. Custom websites, Laravel apps, CRM systems, ecommerce & SEO. Free consultation. UK registered.',
        'keywords' => 'software development company stoke on trent, software development company staffordshire, uk software development company, web development company stoke on trent, laravel development company uk, custom software development uk, crm software uk, seo services stoke on trent, web design staffordshire, software development agency uk',
        // The hero is text first; there is no hero image to preload.
        'preload_image' => '',
        'og_image' => url('/assets/images/resources/banner-one-img-1.png'),
        'og_image_alt' => 'ARS Developer — UK software development company Stoke-on-Trent',
        'related_links' => [
            '/software-development',
            '/web-design-development',
            '/search-engine-optimization',
            '/portfolio',
            '/pricing',
            '/contact',
        ],
        'faq_items' => [
            [
                'question' => 'How long does a UK business website usually take?',
                'answer' => 'Most conversion-focused UK business websites are delivered in 2 to 6 weeks based on scope, page count, and integrations.',
            ],
            [
                'question' => 'Do you handle technical SEO and Core Web Vitals fixes?',
                'answer' => 'Yes. We improve crawl structure, indexation, Core Web Vitals, and on-page technical signals to support stable ranking growth.',
            ],
            [
                'question' => 'Can CRM be connected with website leads?',
                'answer' => 'Yes. We connect forms and lead pipelines so enquiries move from website submission into structured team workflows.',
            ],
            [
                'question' => 'Do you build Shopify and WooCommerce stores?',
                'answer' => 'Yes. We deliver Shopify and WooCommerce builds with conversion-ready product architecture, checkout flow, and analytics tracking.',
            ],
            [
                'question' => 'Can you build AI-ready website structure for better conversion and visibility?',
                'answer' => 'Yes. We design page flow, trust sections, answer-first sections, and call-to-action structure to improve lead quality, AI search visibility, and conversion intent.',
            ],
            [
                'question' => 'How quickly can rankings improve?',
                'answer' => 'Initial improvements are often visible in 6 to 12 weeks when technical fixes and search-intent content are aligned.',
            ],
            [
                'question' => 'Who is ARSDeveloper?',
                'answer' => 'ARS Developer is a UK software development company based in Stoke-on-Trent, Staffordshire. Founded by Anas Tanveer, we deliver business websites, custom CRM systems, Laravel applications, ecommerce builds, workflow automation, and technical SEO for UK businesses.',
            ],
            [
                'question' => 'What does a software agency in the UK do?',
                'answer' => 'A software agency plans, designs, builds, and supports digital systems such as websites, web applications, CRM platforms, and operational tools for businesses.',
            ],
            [
                'question' => 'How do you choose a reliable web development company in the UK?',
                'answer' => 'Look for clear scope planning, technical capability, delivery milestones, post-launch support, and evidence of commercial project experience.',
            ],
            [
                'question' => 'Can ARSDeveloper build custom CRM systems for UK businesses?',
                'answer' => 'Yes. ARSDeveloper builds custom CRM systems, portals, and internal tools that improve lead handling, reporting, and operational efficiency.',
            ],
            [
                'question' => 'Do you provide support after launch?',
                'answer' => 'Yes. Ongoing support covers fixes, updates, performance improvements, and future development after the initial launch.',
            ],
        ],
    ];
@endphp
@include('layouts.header')

@php
    $homeSolutions = require database_path('content/solution-pages.php');

    $homePortfolioItems = \App\Models\Portfolio::query()
        ->where('is_published', true)
        ->orderByRaw('CASE WHEN sort_order = 0 THEN 1 ELSE 0 END')
        ->orderBy('sort_order')
        ->orderByDesc('id')
        ->limit(10)
        ->get();

    $freightMarginCase = $homePortfolioItems->firstWhere('slug', 'freightmargin-ai-revenue-assurance-prototype')
        ?? \App\Models\Portfolio::query()
            ->where('is_published', true)
            ->where('slug', 'freightmargin-ai-revenue-assurance-prototype')
            ->first();
    $freightMarginUrl = $freightMarginCase
        ? route('portfolio.show', ['slug' => $freightMarginCase->slug])
        : url('/portfolio');

    $homeWorkItems = $homePortfolioItems
        ->reject(fn ($item) => $freightMarginCase && $item->id === $freightMarginCase->id)
        ->values();
    $homeWorkTiles = $homeWorkItems->take(6);
    $homeWorkMore = $homeWorkItems->slice(6);

    $homeBlogPosts = \App\Models\BlogPost::query()
        ->live()
        ->orderByRaw('COALESCE(published_at, created_at) DESC')
        ->orderByDesc('published_at')
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->limit(8)
        ->get();
    $homeBlogCards = $homeBlogPosts->take(3);
    $homeBlogMore = $homeBlogPosts->slice(3);

    // Questions shown on the page that are not in the FAQ schema list above.
    $homeExtraFaqs = [
        ['Can my team update content after launch?', 'Yes. Admin-friendly content management is included so internal teams can update text, media and pages easily.'],
        ['Do you provide content guidance for UK keywords?', 'Yes. We map keyword intent, heading hierarchy and page clusters so content supports commercial search demand.'],
        ['Will team roles and permissions be included in a CRM?', 'Yes. Role-based access is configured so sales, operations and admin teams have clear workflow ownership.'],
        ['Can we see milestones and delivery progress?', 'Yes. Milestone planning and status tracking are included for transparent project execution.'],
        ['Can you improve cart and checkout conversion?', 'Yes. We optimise the checkout journey, trust blocks and friction points to improve completion rates.'],
        ['Will analytics and tracking be set up properly?', 'Yes. We configure event tracking and reporting so campaign decisions are based on measurable data.'],
    ];
@endphp

<div class="hm">

    {{-- 1. Who we help, what we build, next action --}}
    <section class="hm-hero">
        <div class="hm-wrap hm-hero__grid">
            <div class="hm-hero__copy">
                <p class="hm-eyebrow">UK software partner</p>
                <h1 class="hm-hero__title">Custom <span>Software Development</span> Company in <span>Stoke-on-Trent</span></h1>
                <p class="hm-hero__lead">We help UK businesses launch conversion-focused websites, custom CRM systems, ecommerce builds, workflow automation, and technical SEO improvements with practical project planning and direct support.</p>
                <div class="hm-hero__cta">
                    <a href="/contact#project-enquiry" class="hm-btn hm-btn--primary">Discuss your project</a>
                    <a href="/book" class="hm-btn hm-btn--ghost">Book a free 30-min call</a>
                </div>
                <ul class="hm-facts">
                    <li>UK Ltd · Co. No. 17039150</li>
                    <li>Founder-led, clear milestones</li>
                    <li>Reply within 1 working day</li>
                </ul>
            </div>
            <figure class="hm-shot">
                <div class="hm-shot__frame">
                    <img src="{{ asset('assets/images/freightmargin/freightmargin-overview-960.webp') }}" alt="FreightMargin overview screen showing recoverable freight charges from a synthetic demonstration" width="960" height="600" decoding="async">
                </div>
                <figcaption><strong>FreightMargin</strong>, our internal freight-invoice review prototype. The screen shows synthetic demonstration data.</figcaption>
            </figure>
        </div>
    </section>

    {{-- 2 + 4. Relevant work and proof --}}
    <section class="hm-section" id="work">
        <div class="hm-wrap">
            <div class="hm-head hm-head--split">
                <div>
                    <p class="hm-eyebrow">Selected work</p>
                    <h2 class="hm-h2">Recent web, CRM and software delivery work for UK businesses.</h2>
                    <p class="hm-lead">Two products we built and run ourselves, followed by client websites and stores. Each one links to what was built and how.</p>
                </div>
                <a href="/portfolio" class="hm-btn hm-btn--line">View all work</a>
            </div>

            <div class="hm-feature">
                <article class="hm-case">
                    <a class="hm-case__img" href="/shopify-app-development" aria-label="PackSlip Shopify app">
                        <img src="{{ asset('assets/images/packslip/dispatch-synthetic.webp') }}" alt="PackSlip dispatch interface with fictional sample orders" width="640" height="318" loading="lazy" decoding="async">
                    </a>
                    <div class="hm-case__body">
                        <span class="hm-case__kind">Our product · Shopify app</span>
                        <h3><a href="/shopify-app-development">PackSlip: packing slips and fulfilment for Shopify stores</a></h3>
                        <p>A published Shopify app for packing slips, invoices and a dispatch desk. We designed it, built it and keep it running, so we know what a public app has to survive.</p>
                        <ul class="hm-case__meta">
                            <li>Published on the Shopify App Store</li>
                            <li>Sample orders shown are fictional</li>
                        </ul>
                        <div class="hm-case__links">
                            <a class="hm-link" href="/shopify-app-development">How we build Shopify apps</a>
                            <a class="hm-link" href="https://apps.shopify.com/packslip-dev" target="_blank" rel="noopener noreferrer">Shopify App Store</a>
                        </div>
                    </div>
                </article>
                <article class="hm-case">
                    <a class="hm-case__img" href="{{ $freightMarginUrl }}" aria-label="FreightMargin prototype case study">
                        <img src="{{ asset('assets/images/freightmargin/freight-evidence-hero-800.webp') }}" alt="Editorial illustration of freight documents connected by evidence lines beside a container port" width="800" height="450" loading="lazy" decoding="async">
                    </a>
                    <div class="hm-case__body">
                        <span class="hm-case__kind">Internal prototype · Logistics</span>
                        <h3><a href="{{ $freightMarginUrl }}">FreightMargin: checking freight invoices against their source documents</a></h3>
                        <p>A review tool that connects quotations, supplier costs and customer billing, then shows a person the evidence before anything is approved.</p>
                        <ul class="hm-case__meta">
                            <li>Internal prototype, not a client project</li>
                            <li>Demonstration uses synthetic data</li>
                        </ul>
                        <div class="hm-case__links">
                            <a class="hm-link" href="{{ $freightMarginUrl }}">Read the case study</a>
                        </div>
                    </div>
                </article>
            </div>

            @if($homeWorkTiles->isNotEmpty())
                <ul class="hm-grid">
                    @foreach($homeWorkTiles as $item)
                        @php $portfolioDetailUrl = route('portfolio.show', ['slug' => $item->slug]); @endphp
                        <li>
                            <article class="hm-tile">
                                <a class="hm-tile__img" href="{{ $portfolioDetailUrl }}" tabindex="-1" aria-hidden="true">
                                    @php
                                        $portfolioVariants = class_exists(\App\Support\PortfolioThumbnails::class) ? \App\Support\PortfolioThumbnails::forImage($item->image_path) : null;
                                        $portfolioImage = $portfolioVariants ? asset($portfolioVariants[count($portfolioVariants)-1]['path']) : ($item->image_path ? asset($item->image_path) : asset('assets/images/project/portfolio-two-1-1.jpg'));
                                    @endphp
                                    <img src="{{ $portfolioImage }}" @if($portfolioVariants) srcset="{{ collect($portfolioVariants)->map(fn ($image) => asset($image['path']).' '.$image['width'].'w')->implode(', ') }}" sizes="(min-width: 1280px) 377px, (min-width: 992px) calc((100vw - 112px) / 3), calc((100vw - 54px) / 2)" @endif alt="" width="640" height="400" loading="lazy" decoding="async">
                                </a>
                                <div class="hm-tile__body">
                                    <span class="hm-tile__kind">{{ \Illuminate\Support\Str::limit($item->category ?: 'Project', 26) }}</span>
                                    <h3><a href="{{ $portfolioDetailUrl }}">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</a></h3>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if($homeWorkMore->isNotEmpty())
                <ul class="hm-more" aria-label="More projects">
                    @foreach($homeWorkMore as $item)
                        <li><a href="{{ route('portfolio.show', ['slug' => $item->slug]) }}">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- 3. Business problems and services --}}
    <section class="hm-section hm-section--soft" id="automation-business-systems">
        <div class="hm-wrap hm-services">
            <div class="hm-services__intro">
                <p class="hm-eyebrow">Automation &amp; business systems</p>
                <h2 class="hm-h2">Software that runs the routine work, so your team does not have to</h2>
                <p class="hm-lead">Most of what we are asked for now is not a website. It is a system that captures the enquiry, raises the quote, sends the invoice, updates the stock and tells the customer, without anyone copying data between tools.</p>
                <p class="hm-also">Also on offer: <a href="/software-development">custom software</a>, <a href="/web-design-development">web design and development</a>, <a href="/app-development">web apps</a>, <a href="/search-engine-optimization">SEO</a>, <a href="/design-and-branding">design and branding</a> and <a href="/digital-marketing">digital marketing</a>. <a href="/services">See all services</a>.</p>
            </div>
            <ul class="hm-rows">
@foreach ($homeSolutions as $gridSlug => $gridItem)
                <li>
                    <a href="/{{ $gridSlug }}">
                        <span>
                            <h3>{{ $gridItem['nav'] }}</h3>
                            <p>{{ $gridItem['summary'] }}</p>
                        </span>
                    </a>
                </li>
@endforeach
            </ul>
        </div>
    </section>

    {{-- 5. Delivery process --}}
    <section class="hm-section hm-section--dark">
        <div class="hm-wrap">
            <div class="hm-head">
                <p class="hm-eyebrow">Working process</p>
                <h2 class="hm-h2">A proven process for launching and scaling UK digital products</h2>
                <p class="hm-lead">Four stages, each with something you can review before the next one starts.</p>
            </div>
            <ol class="hm-steps">
                <li>
                    <h3>Discovery &amp; scope mapping</h3>
                    <p>We define business goals, required features, and success metrics before development starts.</p>
                </li>
                <li>
                    <h3>UI/UX and architecture</h3>
                    <p>Journey flows, interface planning, and technical architecture built for maintainability and growth.</p>
                </li>
                <li>
                    <h3>Build, integrate, and test</h3>
                    <p>Development, API integration, QA, speed checks, and SEO foundations for a reliable launch.</p>
                </li>
                <li>
                    <h3>Go live and grow</h3>
                    <p>Launch with analytics, refine conversion paths, and run continuous improvements month by month.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- 6. Founder and company credibility --}}
    <section class="hm-section">
        <div class="hm-wrap hm-founder">
            <div class="hm-founder__photo">
                <img src="{{ asset('assets/images/my/anas-560.webp') }}" alt="Anas Tanveer, founder of ARS Developer" width="560" height="599" loading="lazy" decoding="async">
            </div>
            <div>
                <p class="hm-eyebrow">Why choose us</p>
                <h2 class="hm-h2">Why UK businesses choose us for software delivery</h2>
                <p class="hm-lead">From brochure websites to custom CRM platforms, we align delivery decisions with your sales process, reporting requirements, SEO goals, and operational priorities. You deal with the founder, Anas Tanveer, from the first call to handover.</p>
                <ul class="hm-points">
                    <li>
                        <h3><a href="/about">Built around your sales process</a></h3>
                        <p>We map your lead flow, operations, and team handover requirements before implementation.</p>
                    </li>
                    <li>
                        <h3><a href="/about">Transparent delivery and support</a></h3>
                        <p>Clear milestones, weekly updates, and post-launch support to keep momentum after go-live.</p>
                    </li>
                </ul>
                <ul class="hm-company">
                    <li><strong>ARS Developer Ltd</strong> · Co. No. 17039150 · England &amp; Wales</li>
                    <li>38 Elm Street, Stoke-on-Trent, ST6 2HN</li>
                    <li><a class="hm-link" href="/about">About the company</a></li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Free audit form: same endpoint, field names and validation hooks as before --}}
    <section class="hm-section hm-section--soft" id="free-audit">
        <div class="hm-wrap hm-audit">
            <div>
                <p class="hm-eyebrow">Free growth audit</p>
                <h2 class="hm-h2">Get a free growth audit in 24 hours</h2>
                <p class="hm-lead">Share your website and main goal. We send a short action plan with UX, SEO, speed, and conversion fixes your team can apply quickly.</p>
                <ul class="hm-ticks">
                    <li>Homepage conversion review</li>
                    <li>SEO and Core Web Vitals checklist</li>
                    <li>Priority roadmap with effort estimate</li>
                </ul>
                <p class="hm-audit__meta"><strong>Response time:</strong> within 1 business day. <strong>Format:</strong> email summary and an optional call.</p>
            </div>
            <div class="hm-audit__form">
                <form class="contact-form-validated audit-lead__form hm-form" action="{{ route('contact.submit') }}" method="post" novalidate="novalidate" data-ga4-form-name="free_audit">
                    @csrf
                    <input type="hidden" name="form_type" value="audit">
                    <input type="hidden" name="subject" value="Free Audit Request">
                    <div class="hm-form__grid">
                        <div class="hm-field">
                            <label for="audit-name">Your name</label>
                            <input id="audit-name" type="text" name="name" autocomplete="name" required>
                        </div>
                        <div class="hm-field">
                            <label for="audit-email">Business email</label>
                            <input id="audit-email" type="email" name="email" autocomplete="email" required>
                        </div>
                        <div class="hm-field">
                            <label for="audit-company">Company <span>(optional)</span></label>
                            <input id="audit-company" type="text" name="company" autocomplete="organization">
                        </div>
                        <div class="hm-field">
                            <label for="audit-phone">Phone or WhatsApp <span>(optional)</span></label>
                            <input id="audit-phone" type="text" name="phone" autocomplete="tel" inputmode="tel">
                        </div>
                        <div class="hm-field">
                            <label for="audit-goal">Main goal</label>
                            <select id="audit-goal" name="project_type" class="ignore">
                                <option value="">Choose one</option>
                                <option value="More Leads">More Leads</option>
                                <option value="More Sales">More Sales</option>
                                <option value="Better SEO Ranking">Better SEO Ranking</option>
                                <option value="Website Redesign">Website Redesign</option>
                                <option value="Speed Improvement">Speed Improvement</option>
                            </select>
                        </div>
                        <div class="hm-field">
                            <label for="audit-budget">Project budget <span>(optional)</span></label>
                            <select id="audit-budget" name="budget_range" class="ignore">
                                <option value="">Choose one</option>
                                <option value="Below GBP 2,000">Below GBP 2,000</option>
                                <option value="GBP 2,000 - GBP 5,000">GBP 2,000 - GBP 5,000</option>
                                <option value="GBP 5,000 - GBP 10,000">GBP 5,000 - GBP 10,000</option>
                                <option value="GBP 10,000+">GBP 10,000+</option>
                            </select>
                        </div>
                        <div class="hm-field hm-field--wide">
                            <label for="audit-message">Your website and current challenge</label>
                            <textarea id="audit-message" name="message" placeholder="Website URL, who you sell to, and what is not working" required></textarea>
                        </div>
                        <div class="hm-form__actions cost-estimator__form-actions">
                            <button type="submit" class="audit-lead__btn hm-btn hm-btn--dark">Request your free growth audit</button>
                            <span class="hm-form__privacy">Used only to reply to this request.</span>
                        </div>
                    </div>
                </form>
                <div class="result"></div>
            </div>
        </div>
    </section>

    {{-- Guides --}}
    @if($homeBlogPosts->isNotEmpty())
    <section class="hm-section">
        <div class="hm-wrap">
            <div class="hm-head hm-head--split">
                <div>
                    <p class="hm-eyebrow">Articles</p>
                    <h2 class="hm-h2">Guides on software delivery, SEO growth, and commercial website decisions.</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="hm-btn hm-btn--line">Explore more UK guides</a>
            </div>
            <ul class="hm-posts">
                @foreach($homeBlogCards as $post)
                    @php
                        $image = $post->featured_image
                            ? (str_starts_with($post->featured_image, 'http') ? $post->featured_image : asset(ltrim($post->featured_image, '/')))
                            : asset('assets/images/blog/blog-2-1.jpg');
                    @endphp
                    <li>
                        <article class="hm-post">
                            <a class="hm-post__img" href="{{ route('blog.show', $post->slug) }}" tabindex="-1" aria-hidden="true">
                                <img src="{{ $image }}" alt="" width="640" height="360" loading="lazy" decoding="async">
                            </a>
                            <div class="hm-post__body">
                                <span class="hm-post__date">{{ $post->category ?: 'Business Growth' }} · {{ optional($post->published_at)->format('j F Y') ?: $post->created_at->format('j F Y') }}</span>
                                <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                                <p>{{ \Illuminate\Support\Str::limit($post->excerpt ?: strip_tags((string) $post->content), 120, '...') }}</p>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>
            @if($homeBlogMore->isNotEmpty())
                <ul class="hm-more" aria-label="More guides">
                    @foreach($homeBlogMore as $post)
                        <li><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
    @endif

    {{-- 7. FAQs: the first group is the same list the FAQ schema uses --}}
    <section class="hm-section hm-section--soft">
        <div class="hm-wrap hm-faq">
            <div>
                <p class="hm-eyebrow">Popular FAQs</p>
                <h2 class="hm-h2">Questions clients ask before choosing a software development partner</h2>
                <p class="hm-lead">Key business questions answered clearly before starting website, ecommerce, CRM, or SEO work.</p>
                <p style="margin-top:22px;"><a href="/faq" class="hm-btn hm-btn--line">View all FAQs</a></p>
            </div>
            <div class="hm-faq__list">
                @foreach($seoOverride['faq_items'] as $faqIndex => $faq)
                    <details @if($faqIndex === 0) open @endif>
                        <summary><h3>{{ $faq['question'] }}</h3></summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
                @foreach($homeExtraFaqs as $faq)
                    <details>
                        <summary><h3>{{ $faq[0] }}</h3></summary>
                        <p>{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Enquiry routes --}}
    <section class="hm-section hm-section--dark" id="book-meeting">
        <div class="hm-wrap">
            <div class="hm-head">
                <p class="hm-eyebrow">Start a project</p>
                <h2 class="hm-h2">Got a project in mind? Let's talk.</h2>
                <p class="hm-lead">No account managers and no handoffs. Scope, build and support sit with the same person from day one.</p>
            </div>
            <div class="hm-routes">
                <div class="hm-route">
                    <h3>Book a free call</h3>
                    <p>A 30-minute call, direct with the founder. No commitment, just clear direction for your project.</p>
                    <a href="{{ route('book.call') }}" class="hm-btn hm-btn--primary">Book a free call</a>
                </div>
                <div class="hm-route">
                    <h3>Free growth audit</h3>
                    <p>A short SEO, UX and conversion action plan for your current website, by email.</p>
                    <a href="#free-audit" class="hm-btn hm-btn--ghost">Request audit</a>
                </div>
                <div class="hm-route">
                    <h3>Choose a package</h3>
                    <p>Pick a package and receive a formal invoice. No payment until you approve the scope.</p>
                    <a href="/pricing#pricing-start-flow" class="hm-btn hm-btn--ghost">See pricing</a>
                </div>
            </div>
            <div class="hm-contactline">
                <span class="hm-by"><img src="{{ asset('assets/images/my/anas-96.webp') }}" alt="" width="40" height="40" loading="lazy" decoding="async"> Anas Tanveer, founder</span>
                <span><a href="https://wa.me/971542435418" target="_blank" rel="noopener noreferrer">WhatsApp · UAE +971 54 243 5418</a></span>
                <span><a href="/contact">Contact form</a></span>
            </div>
        </div>
    </section>

</div>

@include('layouts.footer')
