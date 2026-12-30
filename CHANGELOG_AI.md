## 2026-12-30 — Correct payment test CAPTCHA fixtures

- The two existing direct-order tests were returning 422 at CAPTCHA before reaching their checkout assertions. Supply a fictional verification token and an explicit successful RecaptchaService dependency mock in those two payment tests; leave the production security and payment implementations unchanged.
- Prevent stray HTTP requests for the payment suite. All Stripe requests remain mocked; mail is faked and the database is SQLite in memory.
- Validation: eight payment tests / 46 assertions and the full 98-test suite / 2495 assertions pass. No production deployment, real CAPTCHA, payment, email or customer-data operation is part of this source-only correction. Evidence: owner audit outputs/conversion-friction-2026-12-30.

## 2026-12-30 — Direct project CTAs to the existing enquiry form

- Keep the established design and business/SEO content; remove measured contact-entry scrolling by targeting the existing/new native project-enquiry fragment. Preserve general contact navigation and alternate booking/hiring journeys.
- Anas changes only the homepage and shared-header project CTA hrefs. ARS changes only the homepage primary CTA label/href, existing solution enquiry href fragments, and the contact shell id/scroll margin. Existing audit form, fields, actions, recipients, security fixes and patched dependencies are preserved.
- Hide the two decorative project-button arrows from accessible names; keep visible labels and appearance unchanged.
- Validate baseline/candidate/public entry points at responsive sizes with JavaScript on/off, keyboard access, rendered SEO/form preservation and no real submissions or tracking events. Release completion requires independent live proof; local/source changes alone are not live evidence. Private scoped originals and hash-guarded rollback are required.
- Hypothesis: visitors can reach the first enquiry input in one click. Browser usability results do not prove organic CTR, client or revenue improvement. Owner audit: outputs/conversion-friction-2026-12-30.

## 2026-12-30 — Compatible PHP dependency security updates

- Update locked PHP packages within the existing composer.json constraints, including Laravel 12.78.0, EmailValidator 4.0.7 and Guzzle 7.19.2. Root requirements, business logic, secrets, data and frontend assets are unchanged.
- Validation: updated locked production audit reports zero known advisories; 90 non-payment tests / 2449 assertions pass. The same two PaymentFlowTest failures also occur on the unchanged baseline (six payment tests pass); no actual checkout, payment, email or customer write is performed.
- Publication uses an exact-lock production-only vendor archive, private isolated staging, route/bootstrap/platform checks, atomic directory exchange and guarded rollback. No migrations, seeds, key generation, broad deployment or application-cache clear. The release receipt must confirm actual installed versions before marking this live. Evidence: owner audit outputs/security-hardening-2026-12-30.

## 2026-12-30 — Authenticate incoming WhatsApp API events

- Reject incoming webhook events before payload logging or database processing unless the raw body has a valid Meta SHA-256 signature. Missing signing configuration fails closed; an empty verification token cannot pass the handshake.
- Owner confirms only WhatsApp button/phone is used. Existing wa.me links, recipients and outbound behavior are preserved; no secret or external account setting is changed. Future API activation requires a configured signing secret.
- Explicitly map the webhook-log model to its existing migration table; no migration or data rewrite.
- Validation: six isolated webhook tests / 21 assertions; full non-payment suite with compatible security patches passes 90 tests / 2449 assertions. No real messages. Guarded live publication verifies source hashes, missing-secret 503 through a private direct controller check, five public routes and unchanged phone links. Private originals/rollback retained.

## 2026-12-30 — Bound admin login attempts and renew authenticated sessions

- Per-client/identity failed-login budget plus a separate IP budget using the existing persistent Laravel limiter. Clear the identity failure budget after successful login; preserve role redirects and renew the session ID.
- Remove implicit legacy credential defaults, preserve explicitly configured legacy plaintext/hash compatibility, return generic errors, and prevent an inactive matching database account from falling through to legacy login. No stored password, account, role, database or UI change.
- Validation: 12 new fictional-user security tests and 13 existing regressions pass (25 / 424 assertions); staged PHP syntax and passive live routes/source guard. No real owner sign-in or password rotation. Private scoped backup and rollback retained.

## 2026-12-30 — Service-specific CRM and ERP enquiry briefs

- Replace the final generic scoping paragraph only on CRM and ERP with concrete information to include in an enquiry; retain original paragraph on every other solution page. Existing forms, contact URLs, worksheet/demo, metadata, schema and legacy ERP consolidation preserved.
- Record actual CRM/ERP modification dates in the existing sitemap controller; no URL inventory or canonical change.
- Validation: 13 relevant PHP tests / 324 assertions, Vite build, PHP syntax, 11 rendered routes, 12 isolated phone/tablet/desktop JS-on/off service-to-contact scenarios. No production form, customer data or real tracking event.
- Release: guarded two-file publication with exact source hashes, private originals/rollback and compiled-view clear only; broad deploy/database commands are outside this scope. Rollback the same files only after checking source drift. Owner audit evidence: outputs/buyer-intent-release-2026-12-30.

## 2026-12-18 — Audited contact, metadata and render fixes

- Use the owner's UAE WhatsApp number in both shared chat handoffs; retain the UK telephone contact.
- Guard optional title animation when GSAP/ScrollTrigger/SplitText are absent. Preserve current deployed form validation and duplicate-submission safeguards.
- Render the complete article H1 and preserve complete authored title/description metadata instead of adding filler or cutting sentences.
- Apply the existing content-visibility pattern to below-fold homepage sections; exclude the hero. Invalidate the changed script with seo-20261218-1.
- Live validation: four Blade compilations/PHP lint, six exact file read-back hashes, public WhatsApp/metadata/H1 checks, no console errors on sampled pages, and 375/768/1280 layout checks. Two-run mobile performance 86/87 versus prior 77/80; median TBT 221 ms versus 430.5 ms, CLS 0. Lab evidence does not establish field CWV or rankings.
- Applied using the private dated backup and atomic file replacement. This source sync deliberately skips the broad deployment workflow; no database/content cleanup jobs, credentials, form backend or tracking changes are part of this release.
- Rollback: restore the six private release-originals files and clear compiled views; revert this focused source commit before a later deployment. Reduce the legacy CSS bundle only after a separate page-family coverage review.

## 2026-12-14 — Showcase FreightMargin as an internal logistics prototype

- Add one original freight invoice reconciliation article and one detailed, indexable internal-product case, with distinct metadata, canonical URLs, factual structured data, contextual service links and separate ARS/product enquiry paths. Existing legacy portfolio indexing stays unchanged.
- Use an original navy/emerald/paper editorial illustration with responsive WebP sizes and an intentional catalogue crop. Keep genuine synthetic-demo screen captures separate; screenshot WebP conversions preserve every decoded pixel. No customer, savings, integration, certification or ranking claim.
- Publish only these two records through a duplicate-checked command. Back up matching originals privately before a transaction; fail without writes on ambiguous existing slugs or unavailable backup. A private release marker preserves later owner edits. No migration, broad seeder, dependency, authentication, form or hosting changes.
- The existing split-host deployment invokes this one-time command. The substantive case joins the sitemap; the portfolio listing date follows its actual published record. No runtime filemtime dependency on unsynchronised app-public assets.
- Validation: 44 non-payment PHP tests / 1,795 assertions; 22 mocked measurement and 19 delivery regressions; isolated preview exports; seven neighbouring pages preserve metadata, structured data, visible copy and links. Browser review at 1440, 820 and 390 CSS pixels identified and fixed case-header overlap and an oversized article mobile heading. Existing PaymentFlowTest failures are outside this release.
- Risk: targeted publication of two content rows. Private originals are in storage/app/private/content-backups; the release receipt is in content-releases. To reverse, unpublish the two new rows (or restore their backed-up original fields if improved), then revert this focused commit and deploy. Do not restore the whole database or delete unrelated entries. Later owner edits must be reviewed before restoring content.

## 2026-12-12 — Keep animated greeting text readable throughout its entrance

- Live Lighthouse caught the chat greeting during its opacity fade, which temporarily reduced text contrast. Toggle its visibility at full text opacity while retaining the same transform entrance, greeting and robot motion. Update served bundle and source module together; bump bundle version for split hosting. No chat API or behavior change.

## 2026-12-12 — Correct split-host asset versioning

- Production verification caught missing public-path files in the application half of split hosting. Version new delivery assets, modified script and stylesheet with a release constant, avoiding a runtime stat of unsynchronised application-public files and refreshing browser caches. No hosting, data or security changes.
- Validation: a dedicated split-public-folder regression and all 36 non-payment PHP tests / 1726 assertions pass, alongside mocked loader/measurement regressions. Corrected deployment and HTTP response checks pass. Rollback with the focused health release.

## 2026-12-12 — Deliver protected forms and chat on demand; fix accessibility

- Share one reCAPTCHA API request across forms, loading near the form or on focus. Keep tokens inside their own forms, support narrow screens, and provide retry on failure. Server validation, CSRF, request latches and affirmative-success measurement remain unchanged; pending/failed verification cannot submit.
- Load the unchanged chat engine on its own launcher intent. First click opens once; a failed download exposes contact/retry. Keep normal GA4 and AdSense startup; begin supplementary ContentSquare/Clarity replay on interaction.
- Self-host the exact existing Google font families with OFL notices. Add lossless WebP alternatives with original PNG fallback; decoded pixels remain identical. Make the hero H1 immediately visible while retaining its transform entrance and reduced-motion support.
- Name icon controls, booking date/time fields and the contact map, align visible link labels, improve small-text/button contrast, retain the correct image aspect ratio and use the already-styled native audit selects for keyboard access.
- Validation: 35 non-payment PHP tests / 1717 assertions, 19 mocked delivery regressions and 22 measurement regressions pass. Protected-page comparison preserves metadata, schemas, visible copy, links and form payloads; backend/configuration/routes/redirects/payment code untouched. Isolated browser QA covers mobile/desktop, chat first activation, menu and failed/accepted mock verification. No real enquiry or production test analytics sent.
- Risk: medium, shared delivery scheduling. Existing two PaymentFlowTest failures are outside this change. Passive visitors no longer start supplementary session replay until interaction; regular GA4 stays immediate.
- Rollback: revert this focused task commit and deploy through the unchanged workflow. Existing originals remain available. Upstream HTTP-www redirect consolidation is tracked separately with hosting support.

# AI change log

## 2026-12-12 — Buyer evidence and reliable enquiry measurement

- ERP-only first-release checkpoints explain records, acceptance, migration and handover, with existing portfolio and comparison-guide links. Replace generic SEO trust-card copy with practical audit, change-log and comparable-report deliverables. No new client or result claim.
- Existing successful-form handlers require affirmative JSON success, reject repeat processing of one response and latch in-flight requests. Completion allows retry after failure. Keep the current endpoint, validation, CSRF, reCAPTCHA, server-side mail/storage and checkout classification.
- Existing GA4 partial routes successful-form/WhatsApp events to the current measurement ID using fixed labels and sanitised public page context. Custom enquiry events exclude free text, quote values and private URL tokens. Add separate intentional WhatsApp-click measurement with double-click suppression; it is not a confirmed message or qualified lead.
- Local hosts and analytics_qa sessions skip measurement initialisation in this template. Other automatic/generic events and account-level privacy settings are outside this scoped custom-event contract. No key-event/account setting changed; ARS account admin verification remains unavailable in the connected Opus account.
- Files: resources/views/pages/solution-page.blade.php (ERP-only checkpoints); resources/views/pages/search-engine-optimization.blade.php (specific deliverables); resources/views/partials/ga4-tracking.blade.php (custom measurement contract); public/assets/js/script.js (existing handler guards); tests/measurement.cjs (offline real-function regressions); docs/enquiry-measurement.txt (definitions and limits).
- Risk: high for shared form/measurement integrity, mitigated with offline failure/retry/duplicate/checkout tests. Security: no new recipients, identity payloads, routes, auth or permissions. Performance/scalability: existing handlers and lightweight weak collections, no new package, network service or DB query. Maintainability: current event names and producer retained. Production: no migrations, live data edits, .env or deployment-rule changes.
- Validation: 22 offline JS regression checks, 32 non-payment PHP tests/1,681 assertions, isolated route snapshots/16 assertions, neighbouring-page metadata/schema/copy and 24-URL sitemap preservation, six phone/tablet/desktop content checks pass. Existing PaymentFlowTest failures are outside the release; no production payment, email, message or analytics test performed.
- Rollback: revert this focused task commit and deploy through the unchanged workflow, which syncs source/assets and clears caches. No database restore required.

## 2026-12-12 — Focus commercial ERP and SEO service journeys

- Refine only the ERP entry in database/content/solution-pages.php around custom ERP/bespoke business systems, staged discovery, quote inputs and real existing work. Preserve the retired ERP article redirect.
- resources/views/pages/solution-page.blade.php adds an early existing-contact CTA only for ERP; other solution output stays unchanged.
- resources/views/pages/search-engine-optimization.blade.php reduces synonym-heavy metadata, focuses the introductory copy and adds a clear review CTA. Existing visible FAQs and shared schema remain enabled.
- resources/views/pages/services.blade.php exposes existing ERP, integration, website and SEO routes near the service introduction. SitemapController.php changes dates only for these three edited pages; XML inventory must remain unchanged.
- Risk: medium SEO impact; no changes to auth, stored data, forms, redirects, canonical rules, images, client scripts, styles or dependencies. No market search-volume/CPC or ranking claims.
- Validation: 32 non-payment PHP tests pass (1,681 assertions); the unchanged PaymentFlowTest is outside this task's scope. In-memory route exports preserve neighbouring pages, canonical/indexing rules, article redirects and all 24 static sitemap URLs. Updated pages checked at 375px, 768px and 1280px.
- Rollback: revert this task commit and run the unchanged deployment workflow, which clears Blade/route/config caches. No task-specific live database edits to reverse.

## 2026-12-08 — Independent SEO audit fixes and commercial service targeting

- Correct the page/Service identity, legacy Blade context encoding and unsupported FAQ markup; verified solution, SEO and article FAQ data remains enabled.
- Load form validation on services, guard optional jQuery plugins, restore noindex blog search/category filters, deduplicate sitemap entries and correct the SEO lastmod.
- Retopicing clears a canonical only when it still names the same article's known old URL; external/custom canonicals are preserved. Original canonical fields are backed up before repair.
- Add a dry-run, backup-first British spelling command for public blog copy; URL slugs, HTML attributes, URLs and code samples are preserved. Deployment runs it after the existing editorial commands.
- Align seven service titles and headings with distinct UK commercial intents. Remove unverified numeric test/schedule counts and absolute migration-ranking wording.
- Add direct retired-article rules to .htaccess; a backup-first deployment sync maintains those two rules on the .com alias. Its public_html root was verified in cPanel. Hosting upgrades HTTP before these per-directory rules, so some HTTP variants still have an extra safe HTTPS hop.
- Validation: 38 tests passed; only the two documented PaymentFlowTest failures remain. Six new SEO regression tests cover identity/context, FAQ scope, filters, canonical repair, sitemap uniqueness and British copy safety. Local preview checks cover 390px and 1440px.
- Risk: shared SEO output and redirects; production text-only database changes are idempotent and backed up in storage/app. No schema/auth/payment logic changes.
- Keyword metrics: both Ahrefs connections returned Insufficient plan; no verified CPC, volume, difficulty or reach guarantee is claimed.
- Rollback: git revert this commit and deploy; restore any changed editorial fields from the named storage backups if required.

### 2026-12-15 — Connect verified product and project evidence to buyer journeys
- **Type**: Content and portfolio navigation.
- **Scope**: Show PackSlip in the portfolio without CMS writes; improve only generic imported project labels while preserving admin edits; connect the software service to factual product examples and update the two changed sitemap dates.
- **Risk**: Content is reversible; no auth, contact delivery, tracking or payment changes. No new package.
- **Validation**: 17 targeted PHP tests / 314 assertions, including duplicate suppression, unchanged CMS records and later owner titles. Isolated in-memory render and browser review recorded in the local audit.
- **Limits**: Public demo records are synthetic; no live AI-model calls or uploads. No new client results or ranking guarantees claimed.

### 2026-12-15 — Preserve actual portfolio template modification dates
- **Files**: SitemapController.php; PortfolioEvidenceTest.php.
- **Fix**: Use the latest of the portfolio template date and the published FreightMargin record update, so an older record cannot replace a newer template date. Individual case dates remain their record dates.
- **Validation**: 18 targeted PHP tests / 319 assertions, including older-record and later-record cases. No URL or database change.

### 2026-12-16 — Homepage rebuild and shared visual refresh
- **Type**: Design, content structure and front-end delivery. No route, redirect, schema, form endpoint, database or tracking change.
- **Homepage** (`resources/views/pages/index.blade.php`): rebuilt as hero, selected work, services, process, founder, audit form, guides, FAQs and enquiry routes. Title, description, canonical, H1 text, FAQ schema and every internal link the page had are unchanged. The audit form keeps its action, field names, CSRF, validation classes and `data-ga4-form-name`; fields gained visible labels.
- **Removed from the homepage**: "50+" launches, "5.0" rating, two anonymous client quotes, the default testimonial block (named people and companies nobody can verify) and the scrolling top-bar ticker that repeated the same figures. Nothing was put in their place except facts the site already states (company number, address, founder).
- **Shared layer** (`public/assets/css/ars-2026.css`, new, loaded after bundle.css): headings use DM Sans instead of the all-caps display face; content no longer waits for AOS, WOW or the GSAP title split to become visible; shorter inner-page banner on phones; chat greeting bubble and back-to-top label hidden on phones so they stop covering text and form fields. bundle.css and module-css are untouched.
- **Delivery**: GSAP, ScrollTrigger, SplitText, WOW and AOS are no longer loaded on any page; Swiper, Owl Carousel and nice-select are no longer loaded on the homepage. `script.js` now checks that AOS and WOW exist before calling them. Removed two preloads that fetched files the page did not show (one of them a 404). The founder photo on the homepage is a 2 KB / 20 KB WebP instead of the 1.2 MB PNG.
- **Validation**: 53 PHP tests pass; the same three fail with and without this change (two PaymentFlowTest, one PortfolioIntegrityTest lastmod). 19 delivery and 22 measurement JS checks pass. Title, description, canonical, robots, H1, schema types and internal links compared before and after on 20 routes: identical. Homepage checked at 360, 390, 430, 768 and 1440 px: no horizontal overflow, mobile menu, FAQ, anchor link and form validation work, no form POST sent. Local Lighthouse (3 runs each, uncompressed dev server): transfer 5.1 MB to 3.1 MB; scores not comparable to production.
- **Not done**: bundle.css is still ~1 MB uncompressed and almost entirely unused on the homepage; purging it safely needs every interactive state covered. Other pages still show "50+ projects" style figures (about page).
- **Rollback**: `git revert` this commit and deploy. No data to restore.
