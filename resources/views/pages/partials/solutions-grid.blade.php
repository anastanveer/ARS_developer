@php
    // Links to the automation / business-system pages. Copy comes from
    // database/content/solution-pages.php so the grid can never drift from the pages.
    $solutionGrid = require database_path('content/solution-pages.php');
@endphp
<style>
    .solutions-grid { position: relative; padding: 90px 0 60px; background: #f6f9fc; }
    .solutions-grid__intro { max-width: 760px; margin: 0 auto 40px; text-align: center; color: var(--finris-gray, #5D6B81); }
    .solutions-grid__card { display: flex; flex-direction: column; height: 100%; padding: 28px 26px; background: var(--finris-white, #fff); border: 1px solid var(--finris-bdr-color, #E7E7E8); border-radius: 10px; transition: transform .3s ease, box-shadow .3s ease; }
    .solutions-grid__card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(16, 42, 77, .10); }
    .solutions-grid__card h3 { font-size: 21px; line-height: 1.3; margin-bottom: 10px; }
    .solutions-grid__card h3 a { color: var(--finris-black, #102A4D); }
    .solutions-grid__card h3 a:hover { color: var(--finris-base, #1182D8); }
    .solutions-grid__card p { flex: 1; margin: 0 0 16px; color: var(--finris-gray, #5D6B81); }
    .solutions-grid__more { font-weight: 600; color: #0b6bb7; }
    .solutions-grid__more:hover, .solutions-grid__more:focus { color: #084e86; }
    .solutions-grid .row > div { margin-bottom: 30px; }
    @media (max-width: 767px) { .solutions-grid { padding: 60px 0 30px; } }
</style>
<section class="solutions-grid" id="automation-business-systems">
    <div class="container">
        <div class="section-title text-center">
            <div class="section-title__tagline-box justify-content-center">
                <div class="section-title__tagline-icon-box">
                    <div class="section-title__tagline-icon-1"></div>
                    <div class="section-title__tagline-icon-2"></div>
                </div>
                <span class="section-title__tagline">Automation &amp; Business Systems</span>
            </div>
            <h2 class="section-title__title">Software that runs the routine work, <span>so your team does not have to</span></h2>
        </div>
        <p class="solutions-grid__intro">Most of what we are asked for now is not a website. It is a system that captures the enquiry, raises the quote, sends the invoice, updates the stock and tells the customer, without anyone copying data between tools.</p>
        <div class="row justify-content-center">
@foreach ($solutionGrid as $gridSlug => $gridItem)
            <div class="col-xl-4 col-md-6">
                <div class="solutions-grid__card">
                    <h3><a href="/{{ $gridSlug }}">{{ $gridItem['nav'] }}</a></h3>
                    <p>{{ $gridItem['summary'] }}</p>
                    <a class="solutions-grid__more" href="/{{ $gridSlug }}" aria-label="Read more: {{ $gridItem['nav'] }}">Read more &rarr;</a>
                </div>
            </div>
@endforeach
        </div>
    </div>
</section>
