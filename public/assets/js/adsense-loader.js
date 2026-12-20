/* Preserve the existing publisher; start non-critical ads after the document finishes loading. */
(function () {
  'use strict';
  var loader = document.currentScript;
  var client = loader && loader.getAttribute('data-adsense-client');
  if (!client || window.arsAdsenseScheduled) return;
  window.arsAdsenseScheduled = true;
  function insert() {
    if (document.querySelector('script[src*="pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"]')) return;
    var script = document.createElement('script');
    script.async = true;
    script.crossOrigin = 'anonymous';
    script.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' + encodeURIComponent(client);
    document.head.appendChild(script);
  }
  function ready() {
    if (window.requestIdleCallback) window.requestIdleCallback(insert, { timeout: 2000 });
    else insert();
  }
  if (document.readyState === 'complete') ready();
  else window.addEventListener('load', ready, { once: true });
})();
