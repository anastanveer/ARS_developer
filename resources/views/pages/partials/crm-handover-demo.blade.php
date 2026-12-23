<section id="crm-handover-demo" class="crm-handover-demo" aria-labelledby="crm-demo-title">
    <style>
        .crm-handover-demo{margin:28px 0;padding:24px;border:1px solid #c8d7e9;border-radius:16px;background:#f3f7fc;color:#24354b}
        .crm-handover-demo h3{font-size:24px;line-height:1.35;color:#152d4d;margin-bottom:12px}
        .crm-handover-demo p{margin:12px 0;line-height:1.75}
        .crm-handover-demo fieldset{border:0;padding:0;min-width:0;margin:20px 0}
        .crm-handover-demo legend{font-size:17px;font-weight:700;color:#152d4d}
        .crm-handover-demo__controls{display:grid;gap:16px;margin-top:12px}
        .crm-handover-demo label{display:block;font-size:15px;font-weight:600}
        .crm-handover-demo select{display:block;width:100%;min-height:46px;margin-top:6px;padding:10px;border:1px solid #72859c;border-radius:8px;background:#fff;color:#152d4d;font-size:16px}
        .crm-handover-demo__actions{display:flex;flex-wrap:wrap;gap:12px;margin:18px 0}
        .crm-handover-demo button{min-height:46px;padding:10px 16px;border:1px solid #153963;border-radius:8px;background:#153963;color:#fff;font-size:15px;font-weight:600;line-height:1.5}
        .crm-handover-demo button:disabled{background:#e1e7ef;border-color:#8b9bb0;color:#47596e;cursor:not-allowed}
        .crm-handover-demo button:focus-visible,.crm-handover-demo select:focus-visible,.crm-handover-demo a:focus-visible{outline:3px solid #0868bb;outline-offset:3px}
        .crm-handover-demo__status{padding:14px;background:#fff;border-left:4px solid #2666a6;overflow-wrap:anywhere}
        .crm-handover-demo dl{display:grid;gap:12px;margin:16px 0}
        .crm-handover-demo dl div{padding:12px;border:1px solid #c8d7e9;border-radius:8px;background:#fff}
        .crm-handover-demo dt{font-size:13px;font-weight:600}.crm-handover-demo dd{margin:4px 0 0;font-weight:700;overflow-wrap:anywhere}
        .crm-handover-demo a{color:#144f8f;text-decoration:underline;text-underline-offset:3px}
        @media(min-width:768px){.crm-handover-demo__controls{grid-template-columns:1fr 1fr}.crm-handover-demo dl{grid-template-columns:1fr 1fr}}
        @media(max-width:400px){.crm-handover-demo{padding:16px}}
    </style>
    <p><strong>Working workflow example · fictional data</strong></p>
    <h3 id="crm-demo-title">Try a quote-to-delivery handover</h3>
    <p id="crm-demo-context">Enquiry INQ-DEMO-204 has two quote versions: v1 covers one work item; the current v2 covers two agreed work items. See how an outdated acceptance, a missing owner or an unavailable accounting system should be handled before preparing an invoice.</p>
    <fieldset disabled aria-describedby="crm-demo-context" data-crm-controls>
        <legend>Set the handover conditions</legend>
        <div class="crm-handover-demo__controls">
            <label>Accepted quote version<select data-crm-quote><option value="v1">v1 — outdated scope</option><option value="v2">v2 — current scope</option></select></label>
            <label>Delivery owner<select data-crm-owner><option value="">Not assigned</option><option value="operations">Operations</option></select></label>
            <label>Accounting system<select data-crm-accounting><option value="available">Available</option><option value="unavailable">Unavailable — test a failed handoff</option></select></label>
        </div>
    </fieldset>
    <noscript><p>This static example describes the default blocked handover: an outdated quote is accepted and no delivery owner is assigned. JavaScript enables the interactive controls. The worksheet and consultation links work without it.</p></noscript>
    <div class="crm-handover-demo__actions">
        <button type="button" data-crm-handover disabled>Hand over accepted quote</button>
        <button type="button" data-crm-invoice disabled>Prepare demo invoice</button>
        <button type="button" data-crm-reset disabled>Reset example</button>
    </div>
    <p class="crm-handover-demo__status" role="status" aria-live="polite" aria-atomic="true" data-crm-status>Blocked: accept current quote v2 and assign a delivery owner.</p>
    <dl>
        <div><dt>Delivery handover</dt><dd data-crm-delivery>Not completed</dd></div>
        <div><dt>Demo invoice count</dt><dd data-crm-count>0</dd></div>
    </dl>
    <p>Try this: select v2 and Operations, then hand over the quote. Set accounting to unavailable and try the invoice action; restore availability and retry. Repeated invoice actions should keep one demo invoice, not create duplicates. Changing the accepted scope or owner requires a fresh handover.</p>
    <p>This browser-only demonstration uses fictional records. It does not issue an invoice, take a payment, connect to an accounting account or represent a client result. A production integration needs server-side permissions, durable records, provider-specific retry handling and agreed financial controls.</p>
    <p><a href="/resources/crm-workflow-worksheet.csv" download>Use the six-step CRM worksheet</a> to map your own handovers, then <a href="/contact">discuss one workflow with ARS Developer</a>. Share the current tools and failing step; keep private customer records out of the initial enquiry.</p>
</section>
<script src="{{ asset('assets/js/crm-handover-demo.js') }}?v=20261223-1" defer></script>
