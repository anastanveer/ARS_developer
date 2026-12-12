(function () {
  'use strict';
  var current = document.currentScript;
  var src = current && current.getAttribute('data-chat-src');
  var root = document.querySelector('[data-site-chat]');
  var toggle = root && root.querySelector('[data-chat-toggle]');
  var notice = root && root.querySelector('[data-chat-load-error]');
  if (!root || !toggle || !src) return;
  var loaded = false, loading = false, pendingOpen = false;

  function load() {
    if (loaded || loading) return;
    loading = true;
    if (notice) notice.hidden = true;
    var script = document.createElement('script');
    script.src = src;
    script.async = true;
    script.onload = function () {
      loaded = true;
      loading = false;
      toggle.removeAttribute('aria-busy');
      if (pendingOpen) {
        pendingOpen = false;
        toggle.click();
      }
    };
    script.onerror = function () {
      loading = false;
      toggle.removeAttribute('aria-busy');
      script.remove();
      if (notice) notice.hidden = false;
    };
    document.body.appendChild(script);
  }
  toggle.addEventListener('pointerenter', load, { passive: true });
  toggle.addEventListener('focus', load);
  toggle.addEventListener('click', function (event) {
    if (loaded) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    pendingOpen = true;
    toggle.setAttribute('aria-busy', 'true');
    load();
  }, true);
  var retry = root.querySelector('[data-chat-load-retry]');
  if (retry) retry.addEventListener('click', function () { pendingOpen = true; load(); });
})();
