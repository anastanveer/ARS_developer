<?php

/**
 * Posts withdrawn from the blog, and the post each one now redirects to.
 *
 * A crawl on 16 November 2026 found 63 of 83 posts ran to 415-665 words with no
 * outside source, most of them a short general overview of a service the company
 * sells ("Laravel development company UK", "hire a full-stack developer") closing
 * on a prompt to get in touch. AdSense had refused the site three times for low
 * value content, and these were most of what it was looking at.
 *
 * Each post here covered ground a longer post already covers properly, so it is
 * unpublished and its URL redirects there. Nothing is deleted: `blog:retire` only
 * clears is_published, and removing a line from this file and republishing the
 * post from the admin brings it back.
 *
 * Keyed by retired slug => slug of the live post that replaces it.
 */

return [
    'subscription-software-development-uk-how-saas-products-are-planned-priced-and-built'
        => 'custom-software-vs-off-the-shelf-uk-cost-reality-check',
    'ai-website-development-uk-how-service-businesses-build-faster-and-convert-better'
        => 'website-redesign-roi-uk-service-businesses',
    'crm-automation-uk-how-custom-portals-reduce-admin-and-speed-up-sales'
        => 'customer-portal-development-uk-service-firms-cost',
    'laravel-saas-development-uk'
        => 'replace-saas-tools-custom-laravel-system',
    'shopify-vs-custom-laravel-ecommerce-uk'
        => 'custom-software-vs-off-the-shelf-uk-cost-reality-check',
    'website-development-company-stoke-on-trent-what-businesses-should-expect'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'custom-software-development-pricing-uk-what-businesses-should-budget-for-in-2026'
        => 'custom-software-vs-off-the-shelf-uk-cost-reality-check',
    'saas-mvp-development-uk-what-to-build-first-and-what-to-delay'
        => 'custom-software-vs-off-the-shelf-uk-cost-reality-check',
    'custom-erp-development-uk'
        => 'manual-processes-uk-smes-automate-first',
    'managed-it-services-uk-what-growing-businesses-should-expect-in-2026'
        => 'uk-sme-cyber-resilience-ransomware-backup-plan-2026',
    'mvp-development-cost-uk-how-founders-budget-for-version-one'
        => 'custom-software-vs-off-the-shelf-uk-cost-reality-check',
    'custom-crm-development-cost-uk-what-affects-budget-and-timeline'
        => 'custom-crm-development-uk-features-cost-roi',
    'answer-engine-optimization-for-uk-service-pages-how-to-rank-in-chatgpt-google-ai-and-ai-mode'
        => 'ai-search-optimisation-uk-businesses-2026',
    'ai-laravel-mvp-development-uk'
        => 'replace-saas-tools-custom-laravel-system',
    'how-to-hire-software-development-company-founders-guide'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'ecommerce-website-development-uk-what-makes-a-store-ready-for-growth'
        => 'abandoned-checkout-fixes-uk-ecommerce',
    'custom-software-development-uk-discovery-scope-and-budget-without-guesswork'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'small-business-website-development-uk-features-that-actually-generate-enquiries'
        => 'website-redesign-roi-uk-service-businesses',
    'custom-web-application-development-uk-what-businesses-should-build-first'
        => 'custom-software-vs-off-the-shelf-uk-cost-reality-check',
    'programmatic-seo-uk-when-service-businesses-should-and-should-not-scale-location-pages'
        => 'local-seo-staffordshire-guide-2026',
    'laravel-development-company-uk'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'seo-company-stoke-on-trent-for-small-businesses-what-actually-drives-enquiries'
        => 'local-seo-staffordshire-guide-2026',
    'hire-a-full-stack-developer-uk-what-to-check-before-you-commit'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'website-cost-uk-2026-pricing-guide'
        => 'website-maintenance-cost-uk-2026',
    'wordpress-vs-shopify-for-uk-businesses-which-platform-fits-your-growth-stage'
        => 'wordpress-vs-shopify-uk-small-business',
    'ai-overviews-seo-uk-how-service-businesses-win-ai-search-visibility'
        => 'ai-search-optimisation-uk-businesses-2026',
    'why-growing-teams-in-the-uk-move-from-spreadsheets-to-custom-crm'
        => 'custom-crm-development-uk-features-cost-roi',
    'software-development-company-stoke-on-trent-how-to-choose-the-right-uk-partner'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'shopify-custom-theme-development-when-you-need-it'
        => 'abandoned-checkout-fixes-uk-ecommerce',
    'shopify-custom-theme-development-revenue-leaks'
        => 'abandoned-checkout-fixes-uk-ecommerce',
    'shopify-revenue-leaks-7-point-audit-uk-store-2026'
        => 'abandoned-checkout-fixes-uk-ecommerce',
    'business-website-redesign-uk-9-signs-your-current-site-is-costing-you-leads'
        => 'website-redesign-roi-uk-service-businesses',
    'hire-a-laravel-developer-in-the-uk-freelancer-agency-or-in-house'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'hire-laravel-developer-uk-2026-guide'
        => 'how-to-choose-software-development-agency-uk-12-questions',
    'laravel-migration-services-uk-when-to-refactor-rebuild-or-replace-legacy-php'
        => 'wordpress-to-laravel-migration-uk',
    'why-your-laravel-app-is-slow-revenue-fixes-stoke-on-trent'
        => 'laravel-performance-7-bottlenecks-costing-orders',
    'how-uk-service-businesses-generate-more-leads-with-conversion-focused-websites'
        => 'landing-page-cro-for-uk-campaigns-7-fixes-that-increase-enquiries',
    'ai-web-development-services-uk-2026'
        => 'website-redesign-roi-uk-service-businesses',
    'ai-business-automation-uk-2026'
        => 'business-process-automation-uk-ai-saves-money',
    'api-development-services-uk'
        => 'custom-software-vs-off-the-shelf-uk-cost-reality-check',
];
