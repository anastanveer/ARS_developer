(() => {
    'use strict';
    const root = document.getElementById('crm-handover-demo');
    if (!root || root.dataset.initialized) return;
    const field = (name) => root.querySelector(`[data-crm-${name}]`);
    const controls = field('controls');
    const quote = field('quote');
    const owner = field('owner');
    const accounting = field('accounting');
    const handover = field('handover');
    const invoice = field('invoice');
    const reset = field('reset');
    const status = field('status');
    const delivery = field('delivery');
    const count = field('count');
    if (![controls, quote, owner, accounting, handover, invoice, reset, status, delivery, count].every(Boolean)) return;
    root.dataset.initialized = 'true';
    let delivered = false;
    let prepared = false;
    const ready = () => quote.value === 'v2' && owner.value === 'operations';
    const blocker = () => {
        if (quote.value !== 'v2' && !owner.value) return 'Blocked: accept current quote v2 and assign a delivery owner.';
        if (quote.value !== 'v2') return 'Blocked: the accepted quote is outdated. Accept current quote v2 before handover.';
        if (!owner.value) return 'Blocked: assign a delivery owner before handover.';
        return 'Ready: current quote v2 is accepted and Operations owns delivery. Hand over the quote next.';
    };
    const render = (message) => {
        handover.disabled = !ready() || delivered;
        invoice.disabled = !delivered;
        delivery.textContent = delivered ? 'Q-DEMO-204 v2 → Operations' : 'Not completed';
        count.textContent = prepared ? '1 — INV-DEMO-204 (fictional)' : '0';
        status.textContent = message;
    };
    const invalidate = () => {
        const previous = delivered || prepared;
        delivered = false;
        prepared = false;
        render((previous ? 'Selection changed: previous demo handover and invoice cleared. ' : '') + blocker());
    };
    quote.addEventListener('change', invalidate);
    owner.addEventListener('change', invalidate);
    accounting.addEventListener('change', () => render(prepared
        ? 'Existing demo invoice INV-DEMO-204 is unchanged. No second invoice is created.'
        : delivered ? 'Quote handed over. Try preparing the demo invoice with the selected accounting availability.' : blocker()));
    handover.addEventListener('click', () => {
        if (!ready() || delivered) return;
        delivered = true;
        render('Handover complete: Operations received current quote Q-DEMO-204 v2. Prepare the demo invoice next.');
    });
    invoice.addEventListener('click', () => {
        if (!delivered) return;
        if (prepared) return render('Duplicate prevented: INV-DEMO-204 already exists for Q-DEMO-204 v2. Demo invoice count remains 1.');
        if (accounting.value !== 'available') return render('Handoff failed: accounting is unavailable. No invoice was created. Restore availability and retry.');
        prepared = true;
        render('Prepared one fictional invoice INV-DEMO-204 for Q-DEMO-204 v2, owned by Operations. No real invoice was issued.');
    });
    reset.addEventListener('click', () => {
        quote.value = 'v1'; owner.value = ''; accounting.value = 'available';
        delivered = false; prepared = false;
        render('Example reset. ' + blocker());
    });
    controls.disabled = false;
    reset.disabled = false;
    render(blocker());
})();
