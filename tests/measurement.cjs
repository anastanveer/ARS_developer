/* Offline regression checks: execute the actual tracking and form functions.
 * No network, mail, database or production analytics calls are available here. */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
let checks = 0;
function check(label, fn) { fn(); checks++; console.log('PASS ' + label); }

const blade = fs.readFileSync('resources/views/partials/ga4-tracking.blade.php', 'utf8');
const inline = blade.match(/<script>([\s\S]*?)<\/script>/)[1]
  .replace('@json($ga4MeasurementId)', JSON.stringify('G-S9CN4PVV3B'))
  .replace('@json($ga4DebugMode)', 'false').replace('@json($ga4FlashEvent)', 'null');
class Element {
  constructor(link = null) { this.link = link; }
  closest(selector) { return selector === 'a[href]' ? this.link : null; }
}
function tracking(url = 'https://arsdeveloper.co.uk/contact?email=private@example.test', canonical = 'https://arsdeveloper.co.uk/contact') {
  const listeners = {}, window = { location: new URL(url) };
  let now = 10000;
  const document = {
    querySelector: () => canonical ? { href: canonical } : null,
    addEventListener: (name, fn) => (listeners[name] ||= []).push(fn), readyState: 'complete'
  };
  const context = { window, document, URL, URLSearchParams, Element, HTMLFormElement: class {}, Date: class extends Date { static now() { return now; } } };
  vm.runInNewContext(inline, context);
  return { window, listeners, advance: ms => now += ms,
    events: () => (window.dataLayer || []).filter(x => x[0] === 'event'),
    click: (link, type = 'click', button = 0) => (listeners[type] || []).forEach(fn => fn({ target: new Element(link), type, button })) };
}
check('one GA4 configuration retains the existing measurement ID', () => {
  const t = tracking(); assert.equal(t.window.dataLayer.filter(x => x[0] === 'config').length, 1);
  assert.equal(t.window.dataLayer.find(x => x[0] === 'config')[1], 'G-S9CN4PVV3B');
});
check('successful enquiry payload excludes free text, quoted value and URL parameters', () => {
  const t = tracking(); t.window.arsTrackGa4Event('generate_lead', {
    form_name: 'contact_page', form_type: 'contact', project_type: 'private@example.test', budget_range: 'secret',
    value: 5000, currency: 'GBP', page_location: 'https://arsdeveloper.co.uk/contact?email=private@example.test', invoice_id: 'secret'
  });
  const [event] = t.events(); assert.equal(event[1], 'generate_lead');
  assert.deepEqual(JSON.parse(JSON.stringify(event[2])), {
    send_to: 'G-S9CN4PVV3B', measurement_version: '2026_12_12', page_path: '/contact',
    page_location: 'https://arsdeveloper.co.uk/contact', page_referrer: '', form_type: 'contact', form_name: 'contact_page', method: 'website_form'
  });
});
check('unknown form labels cannot carry identity data', () => {
  const t = tracking(); t.window.arsTrackGa4Event('generate_lead', { form_name: 'private@example.test', form_type: 'private@example.test' });
  assert.equal(t.events()[0][2].form_name, 'website_form'); assert.equal(t.events()[0][2].form_type, 'contact');
});
check('private token pages fall back to public root context', () => {
  const t = tracking('https://arsdeveloper.co.uk/client-portal/secret', 'https://arsdeveloper.co.uk/client-portal/secret');
  t.window.arsTrackGa4Event('whatsapp_click', {}); assert.equal(t.events()[0][2].page_location, 'https://arsdeveloper.co.uk/');
});
check('malformed or foreign canonicals do not leak context', () => {
  for (const canonical of ['broken', 'https://foreign.example/private']) {
    const t = tracking(undefined, canonical); t.window.arsTrackGa4Event('generate_lead', {});
    assert.equal(t.events()[0][2].page_location, 'https://arsdeveloper.co.uk/');
  }
});
check('localhost, lookalike hosts and explicit QA sessions do not initialise production measurement', () => {
  for (const url of ['http://127.0.0.1:8353/contact', 'https://arsdeveloper.co.uk.evil.test/contact', 'https://arsdeveloper.co.uk/contact?analytics_qa=1', 'https://arsdeveloper.co.uk/contact?utm_source=analytics_qa']) {
    const t = tracking(url); t.window.arsTrackGa4Event('generate_lead', {}); assert.equal(t.events().length, 0); assert.equal(t.window.dataLayer, undefined);
  }
});
check('WhatsApp nested-element activation is separate contact intent with a minimal payload', () => {
  const t = tracking(); t.click({ href: 'https://wa.me/441234567?text=private' });
  assert.equal(t.events().length, 1); assert.equal(t.events()[0][1], 'whatsapp_click');
  const data = t.events()[0][2]; assert.equal(data.contact_method, 'whatsapp'); assert.equal(data.form_name, undefined);
  assert.ok(!JSON.stringify(data).includes('private')); assert.equal(data.send_to, 'G-S9CN4PVV3B');
});
check('a double click counts once; a later deliberate activation counts again', () => {
  const t = tracking(), link = { href: 'https://api.whatsapp.com/send?text=private' };
  t.click(link); t.click(link); assert.equal(t.events().length, 1); t.advance(1600); t.click(link); assert.equal(t.events().length, 2);
});
check('middle-click counts, right-click and lookalikes do not', () => {
  const t = tracking(); t.click({ href: 'https://web.whatsapp.com/send' }, 'auxclick', 1);
  for (const href of ['https://wa.me.evil.test/a', 'http://wa.me/a', 'mailto:private@example.test']) t.click({ href });
  t.click({ href: 'https://wa.me/a' }, 'auxclick', 2); assert.equal(t.events().length, 1);
});
check('existing checkout and unrelated event parameters are retained', () => {
  const t = tracking(); t.window.arsTrackGa4Event('begin_checkout', { value: 123, currency: 'GBP' });
  assert.equal(t.events()[0][2].value, 123); assert.equal(t.events()[0][2].currency, 'GBP');
});
check('missing or throwing analytics transport does not throw into the enquiry flow', () => {
  const t = tracking(); t.window.gtag = () => { throw Error('blocked'); };
  assert.doesNotThrow(() => t.window.arsTrackGa4Event('generate_lead', {}));
  delete t.window.gtag;
  assert.doesNotThrow(() => t.window.arsTrackGa4Event('generate_lead', {}));
  assert.ok(t.window.dataLayer.some(x => x.event === 'generate_lead'));
});

const source = fs.readFileSync('public/assets/js/script.js', 'utf8');
function segment(start, end) { return source.slice(source.indexOf(start), source.indexOf(end, source.indexOf(start))); }
const helpers = segment('  function toFloatOrNull(', '  function ensureRecaptchaBox(');
const request = segment('  var submittingForms = ', '  if ($.fn.validate && $(".contact-form-validated")');
const meeting = segment('  function initMeetingMultiStepForm(', '  if ($.fn.validate && $(".meeting-form-validated")');
function forms(type = 'contact') {
  const pending = [], events = [], popups = [], listeners = {}, fields = {
    form_type: type, project_type: 'Business website', subject: 'private@example.test', budget_range: 'private',
    meeting_date: '2026-12-20', meeting_slot: '10:00 AM - 10:30 AM', name: 'Offline QA', email: 'qa@example.test', phone: '123'
  };
  const button = { disabled: false, innerHTML: 'Submit' }, result = { innerHTML: '' };
  const form = { resets: 0, parentNode: { querySelector: () => result },
    getAttribute: n => n === 'data-ga4-form-name' ? 'contact_page' : null,
    querySelector: s => {
      if (s === 'button[type="submit"]') return button;
      const name = s.match(/^\[name="([^"]+)"\]$/)?.[1];
      return name && name in fields ? { value: fields[name], disabled: false, focus() {} } : null;
    }, querySelectorAll: () => [], addEventListener: (name, fn) => listeners[name] = fn,
    reset() { this.resets++; }
  };
  const jq = () => ({ attr: () => '/contact/submit', serialize: () => '_token=preserved&form_type=' + fields.form_type,
    parent: () => ({ find: () => ({ length: 0 }) }) });
  jq.ajax = options => { pending.push(options); return {}; };
  const window = { location: { pathname: '/contact', href: 'https://arsdeveloper.co.uk/contact' },
    arsTrackGa4Event: (name, params) => events.push({ name, params }) };
  const ctx = { window, $, WeakSet, validateRecaptcha: () => ctx.recaptchaOK,
    resetRecaptcha: () => {}, showSubmissionPopup: (...args) => popups.push(args),
    escapeHtml: x => String(x || ''), setTimeout: () => {}, document: {}, recaptchaOK: true };
  function $(...args) { return jq(...args); } $.ajax = jq.ajax;
  vm.createContext(ctx); vm.runInContext(helpers + request + meeting, ctx);
  return { ctx, form, fields, pending, events, popups, button, result,
    submit: () => ctx.submitAjaxForm(form),
    mountMeeting: () => { ctx.initMeetingMultiStepForm(form); return () => listeners.submit({ preventDefault() {} }); }
  };
}
check('reCAPTCHA failure sends no request or lead', () => {
  const t = forms(); t.ctx.recaptchaOK = false; t.submit(); assert.equal(t.pending.length, 0); assert.equal(t.events.length, 0);
});
check('in-flight contact submission is latched and original endpoint/body retained', () => {
  const t = forms(); t.submit(); t.submit(); assert.equal(t.pending.length, 1);
  assert.equal(t.pending[0].url, '/contact/submit'); assert.equal(t.pending[0].type, 'POST'); assert.ok(t.pending[0].data.includes('_token=preserved'));
});
check('false, missing or non-boolean success is never a lead or form reset', () => {
  for (const response of [undefined, {}, { success: false }, { success: 'true' }]) {
    const t = forms(); t.submit(); t.pending[0].success(response); assert.equal(t.events.length, 0); assert.equal(t.form.resets, 0);
    t.pending[0].complete(); t.submit(); assert.equal(t.pending.length, 2);
  }
});
check('acknowledged response is counted once and another accepted submission can count', () => {
  const t = forms(), response = { success: true }; t.submit(); const a = t.pending[0];
  a.success(response); a.success(response); assert.equal(t.events.length, 1); assert.equal(t.form.resets, 1);
  a.complete(); t.submit(); t.pending[1].success({ success: true }); assert.equal(t.events.length, 2);
});
check('failed HTTP request has no lead and permits retry', () => {
  const t = forms(); t.submit(); t.pending[0].error({ responseJSON: { message: 'Try again' } }); t.pending[0].complete();
  assert.equal(t.events.length, 0); assert.equal(t.form.resets, 0); t.submit(); assert.equal(t.pending.length, 2);
});
check('newsletter and meeting stay separate from enquiry leads', () => {
  for (const [type, expected] of [['newsletter', 'sign_up'], ['meeting', 'schedule_meeting']]) {
    const t = forms(type); t.submit(); t.pending[0].success({ success: true }); assert.equal(t.events[0].name, expected);
  }
});
check('checkout classification remains outside generate_lead', () => {
  const t = forms('pricing_order'); t.fields.start_order_payment = '1'; t.fields.selected_plan_price = '123'; t.submit();
  t.pending[0].success({ success: true, redirect_url: 'https://checkout.stripe.com/c/test' });
  assert.equal(t.events[0].name, 'begin_checkout'); assert.equal(t.events[0].params.value, 123); assert.equal(t.events[0].params.currency, 'GBP');
});
check('a duplicate multistep booking request is latched', () => {
  const t = forms('meeting'), submit = t.mountMeeting(); submit(); submit(); assert.equal(t.pending.length, 1); assert.equal(t.button.disabled, true);
});
check('a rejected booking records nothing and restores retry controls', () => {
  const t = forms('meeting'), submit = t.mountMeeting(); submit(); t.pending[0].success({ success: false }); t.pending[0].complete();
  assert.equal(t.events.length, 0); assert.equal(t.button.disabled, false); assert.equal(t.form.resets, 0); submit(); assert.equal(t.pending.length, 2);
});
check('accepted multistep booking is counted once as a meeting', () => {
  const t = forms('meeting'), submit = t.mountMeeting(); submit(); const response = { success: true };
  t.pending[0].success(response); t.pending[0].success(response); t.pending[0].complete();
  assert.equal(t.events.length, 1); assert.equal(t.events[0].name, 'schedule_meeting'); assert.equal(t.form.resets, 1);
});
check('booking HTTP failure restores controls without an event', () => {
  const t = forms('meeting'), submit = t.mountMeeting(); submit(); t.pending[0].error({}); t.pending[0].complete();
  assert.equal(t.events.length, 0); assert.equal(t.button.disabled, false); submit(); assert.equal(t.pending.length, 2);
});
console.log(`${checks} measurement regression checks passed; no real requests or analytics events sent.`);
