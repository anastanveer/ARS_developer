# ARS primary UAE contact correction

Owner confirmed +971 54 243 5418 for public calls and WhatsApp. The old purchased UK number is voice-only and must not be presented as WhatsApp. The business remains UK registered, with its UAE contact explicitly labelled.

The shared company.phone setting now defaults to the owner UAE number. Header, footer, mobile navigation, contact and refund-policy phone anchors follow the same configuration as Organization/LocalBusiness JSON-LD. The contact page includes an explicit WhatsApp handoff to wa.me/971542435418. Contact sitemap lastmod reflects the change.

Validation executed: 27 feature tests / 448 assertions, PHP syntax checks, Vite production build and five local browser scenarios (home/contact at 375 and 1280 px, plus no-JavaScript contact). Mobile navigation, phone targets, WhatsApp URL, no horizontal overflow, one H1 and no page errors passed. Browser tests blocked third-party traffic and all non-GET writes. No calls, messages or live contact submissions were made.

Local preview initially lacked its fixture database and used an invalid preview-only app key; both environment problems were corrected before the five scenarios passed. The mobile menu check waits for visibility after its transition.

Production scope: seven source files plus the single COMPANY_PHONE environment key. .env.example, this note and the regression tests stay in the repository. Guard source hashes, keep private backups and compare all other runtime settings before/after. Deployment and public verification must be recorded separately in the workspace release report; this commit alone is not proof of a live change.
