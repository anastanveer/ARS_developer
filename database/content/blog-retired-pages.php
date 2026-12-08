<?php

/**
 * Withdrawn posts whose subject now has a full service page.
 *
 * blog-retired.php sends each withdrawn post to another post. For these, a service
 * page covers the subject far more closely than any remaining post does, so the old
 * URL redirects there instead. Checked before blog-retired.php.
 *
 * Search Console, 7 Sep - 6 Dec 2026: /blog/custom-erp-development-uk had 4,839
 * impressions at an average position of 11.2 ("custom erp development", "erp
 * software development", "bespoke erp development"). It was redirecting to a post
 * about which manual processes to automate first, which answers none of those.
 *
 * Keyed by retired slug => site path of the page that replaces it.
 */

return [
    'custom-erp-development-uk' => '/erp-software-development',
    'api-development-services-uk' => '/system-integration-services',
];
