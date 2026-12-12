(function () {
  'use strict';
  if (!window.arsRecaptchaEnabled || !window.arsRecaptchaSiteKey) return;
  window.arsRecaptchaManaged = true;
  var registered = new WeakSet();
  var preparing = new WeakMap();
  var apiPromise = null;

  function loadApi() {
    if (window.grecaptcha && typeof window.grecaptcha.render === 'function') return Promise.resolve(window.grecaptcha);
    if (apiPromise) return apiPromise;
    apiPromise = new Promise(function (resolve, reject) {
      var script = document.createElement('script');
      var timer;
      function fail() {
        clearTimeout(timer);
        script.remove();
        apiPromise = null;
        reject(new Error('Verification unavailable'));
      }
      window.arsRecaptchaApiReady = function () {
        if (!window.grecaptcha || typeof window.grecaptcha.render !== 'function') return fail();
        clearTimeout(timer);
        resolve(window.grecaptcha);
      };
      script.src = 'https://www.google.com/recaptcha/api.js?onload=arsRecaptchaApiReady&render=explicit';
      script.async = true;
      script.onerror = fail;
      timer = setTimeout(fail, 20000);
      document.head.appendChild(script);
    });
    return apiPromise;
  }

  function boxFor(form) {
    var box = form.querySelector('.ars-recaptcha-box');
    if (box) return box;
    box = document.createElement('div');
    box.className = 'ars-recaptcha-box';
    box.style.minHeight = '78px';
    var node = document.createElement('div');
    node.className = 'g-recaptcha';
    box.appendChild(node);
    var button = form.querySelector('button[type="submit"], input[type="submit"]');
    // Keep the response textarea inside its owning form, including newsletters.
    if (button && button.parentNode) button.parentNode.insertBefore(box, button);
    else form.appendChild(box);
    return box;
  }

  function prepare(form) {
    var box = boxFor(form);
    if (box.getAttribute('data-widget-rendered') === '1') return Promise.resolve();
    if (preparing.has(form)) return preparing.get(form);
    var oldError = box.querySelector('.ars-recaptcha-box__error');
    if (oldError) oldError.remove();
    box.setAttribute('aria-busy', 'true');
    var promise = loadApi().then(function (api) {
      if (box.getAttribute('data-widget-rendered') === '1') return;
      var node = box.querySelector('.g-recaptcha');
      var compact = box.clientWidth > 0 && box.clientWidth < 304;
      box.style.minHeight = compact ? '144px' : '78px';
      var id = api.render(node, { sitekey: window.arsRecaptchaSiteKey, size: compact ? 'compact' : 'normal' });
      box.setAttribute('data-widget-id', String(id));
      box.setAttribute('data-widget-rendered', '1');
      node.setAttribute('data-widget-id', String(id));
      node.setAttribute('data-widget-rendered', '1');
    }).catch(function () {
      // Keep server verification enabled; offer retry instead of submitting unverified.
      var error = document.createElement('div');
      error.className = 'ars-recaptcha-box__error';
      error.setAttribute('role', 'alert');
      error.appendChild(document.createTextNode('Verification could not load. Check your connection. '));
      var retry = document.createElement('button');
      retry.type = 'button';
      retry.textContent = 'Try verification again';
      retry.addEventListener('click', function () { prepare(form); });
      error.appendChild(retry);
      box.appendChild(error);
    }).then(function () {
      box.setAttribute('aria-busy', 'false');
      preparing.delete(form);
    });
    preparing.set(form, promise);
    return promise;
  }

  function observeForms() {
    var observer = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { if (entry.isIntersecting) prepare(entry.target); });
    }, { rootMargin: '450px 0px' }) : null;
    document.querySelectorAll('.contact-form-validated, .newsletter-form-validated, .meeting-form-validated').forEach(function (form) {
      if (registered.has(form)) return;
      registered.add(form);
      boxFor(form);
      form.addEventListener('focusin', function () { prepare(form); });
      if (observer) observer.observe(form);
      else prepare(form);
    });
  }
  window.arsObserveRecaptchaForms = observeForms;
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', observeForms, { once: true });
  else observeForms();
})();
