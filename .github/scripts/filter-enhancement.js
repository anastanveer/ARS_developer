
/* FAQ/category filters are groups of native toggle buttons, not ARIA tab panels. */
(function () {
  function setup() {
    var group = document.getElementById('tbf-tabs');
    if (!group) return;
    function sync() {
      group.querySelectorAll('button.tbf-tab').forEach(function (button) {
        button.setAttribute('aria-pressed', String(button.classList.contains('is-active')));
      });
    }
    sync();
    new MutationObserver(sync).observe(group, { childList: true, subtree: true, attributes: true, attributeFilter: ['class'] });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', setup, { once: true });
  else setup();
})();
