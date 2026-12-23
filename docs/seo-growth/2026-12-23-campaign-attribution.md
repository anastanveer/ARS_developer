# Preserve campaign attribution with canonical consistency

ARS campaign arrivals previously redirected away UTM labels before the page and analytics could execute. This two-production-file fix preserves nine recognised UTM keys only when their values are 1–80 character public codes (letters/digits/underscore/dot/hyphen). Arrays, email/URL-shaped values and overlong labels are removed. Labels must never contain customer data; format validation alone is not a personal-data detector.

Campaign-only URLs render with the clean canonical and normal indexing policy. Blog searches remain noindex, real blog pagination keeps its page canonical, private/payment handling and existing click-ID cleanup stay in place. QA markers survive blog cleanup and both QA marker conventions suppress the existing GA4 configuration/events. No measurement ID, consent/storage behaviour, form endpoint, key-event setting or new cookie/pixel is changed.

Commercial use: distribute the existing original CRM handover demonstration and workflow worksheet to a relevant audience with consistent campaign labels. Evaluate qualified enquiries and paid milestones, not link or demo-click counts. Existing ERP article consolidation is preserved. No additional competing page is created.

Verification: CampaignAttributionTest covers rendered canonical tags and headers, campaign arrivals, blog filtering/pagination, malformed labels, legacy middleware redirects, private routes and HTTP methods. Existing measurement checks verify production event suppression and form-event behaviour offline. The workspace release record documents executed build, browser and public checks; a commit alone does not prove deployment or recorded GA4 attribution.

The initial two-source release replaces app/Http/Middleware/ForcePrimaryDomain.php and resources/views/partials/ga4-tracking.blade.php. A subsequent review found that the existing blog paginator copied the newly preserved campaign labels into internal links. A bounded BlogPageController.php follow-up retains only the search filter and explicit QA marker in pagination, so internal navigation does not reapply the external campaign. The integration test creates thirteen fictional posts in memory and checks the rendered links.

Deployment must match original/candidate hashes, keep private backups and lint PHP. Preserve the environment, routes, public .htaccess, other websites and database. Clear only compiled views. Keep a guarded rollback. No production asset build or database migration is required for these source changes.

References: https://support.google.com/analytics/answer/10917952 and https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls .
