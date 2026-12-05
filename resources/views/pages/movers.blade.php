@extends('layouts.master')

@section('title', 'Find Verified Moving Companies Near You | Move Smoth')
@section('meta_description', 'Explore verified moving companies across all 50 states. Compare ratings, real reviews, and USDOT numbers in one place on Move Smoth.')
@section('og_title', 'Find Verified Moving Companies | Move Smoth')
@section('og_description', 'Compare ratings, real reviews, and USDOT records for U.S. movers in one place.')
@section('og_image', asset('images/movers-directory-vector.jpg'))

@section('schema_breadcrumb')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "Find Movers", "item": "{{ url()->current() }}"}
    ]
}
</script>
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/movers.css') }}?v=find7" rel="stylesheet">
@endsection

@section('content')
<div class="ms-find-page">
    <div class="w">
        <header class="head">
            <span class="ey">Verified movers</span>
            <h1>Find a mover you can <span>trust</span></h1>
            <p class="lead">See where movers are, pick a state, and compare ratings, reviews and USDOT numbers in one place.</p>
        </header>

        <section class="ms-fmap" aria-label="Movers by state">
            <div class="ms-fmap-head">
                <div>
                    <p class="ms-fmap-kicker">Coverage map</p>
                    <h2 class="ms-fmap-title">Explore movers by state</h2>
                </div>
                <div class="leg">
                    <span>Fewer</span>
                    <span class="ramp" aria-hidden="true"></span>
                    <span>More</span>
                    <i aria-hidden="true"></i>
                    <span>Bubbles = city movers</span>
                </div>
            </div>

            <div class="ms-fmap-stage card0">
                <div class="mapc">
                    <svg id="map" viewBox="0 0 959 593" role="img" aria-label="US map shaded by number of movers">
                        <g id="gs"></g>
                        <g id="gb"></g>
                    </svg>
                    <div class="tip" id="tip"></div>
                </div>
            </div>

            <div class="ms-fmap-strip">
                <div class="stats" id="stats"></div>
                <div class="ms-fmap-states">
                    <span class="ms-fmap-states-label">Top states</span>
                    <div id="top" class="ms-fmap-state-list"></div>
                </div>
            </div>
        </section>

        <div class="tb" id="results">
            <label class="sr">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                <input id="q" type="search" placeholder="Search by company, city or state" aria-label="Search movers" autocomplete="off">
            </label>
            <div class="sort">
                <select id="sort" aria-label="Sort">
                    <option value="top">Highest rated</option>
                    <option value="rev">Most reviews</option>
                    <option value="az">Company A–Z</option>
                    <option value="late">Recently reviewed</option>
                </select>
            </div>
        </div>
        <div class="grid" id="grid"></div>
        <button type="button" class="lm" id="lm" hidden></button>
    </div>
</div>
@endsection

@section('custom_scripts')
<script>
window.MS_FIND_MOVERS = @json($moversJson);
</script>
<script src="{{ asset('js/find-movers-map-data.js') }}?v=find1"></script>
<script src="{{ asset('js/find-movers.js') }}?v=find7"></script>
@endsection
