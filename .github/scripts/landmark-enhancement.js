
/* Name the existing supplemental menus and quick-contact landmark. */
(function () {
  function label() {
    [['edit-sidebar', 'Supplementary navigation'], ['sidebar', 'Site menu']].forEach(function (entry) {
      var panel = document.getElementById(entry[0]);
      var landmark = panel && panel.closest('aside');
      if (landmark) landmark.setAttribute('aria-label', entry[1]);
    });
    var contact = document.querySelector('.wa-float-wrap');
    if (contact) {
      contact.setAttribute('role', 'complementary');
      contact.setAttribute('aria-label', 'Quick contact');
    }
  }
  function start() {
    label();
    if (document.querySelector('.wa-float-wrap')) return;
    var observer = new MutationObserver(function () {
      label();
      if (document.querySelector('.wa-float-wrap')) observer.disconnect();
    });
    observer.observe(document.body, { childList: true, subtree: true });
    window.setTimeout(function () { observer.disconnect(); }, 10000);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
})();
