@extends('layouts.master')

@section('title', 'Moving Companies Directory by State & City | Move Smoth')
@section('meta_description', 'Browse licensed local and long-distance moving companies by state and city. Read verified customer reviews and request free moving quotes today.')
@section('og_title', 'Moving Companies Directory by State & City | Move Smoth')
@section('og_description', 'Find licensed local and interstate movers across U.S. states and major cities on Move Smoth.')
@section('og_image', asset('images/movers-directory-vector.jpg'))

@section('schema_breadcrumb')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "{{ url('/') }}"
        },
        {
            "@@type": "ListItem",
            "position": 2,
            "name": "Movers Directory",
            "item": "{{ url()->current() }}"
        }
    ]
}
</script>
@endsection

@section('schema')
@php
    $dirSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => url()->current() . '#collectionpage',
        'url' => url()->current(),
        'name' => 'Moving Companies Directory by State & City | Move Smoth',
        'description' => 'Browse licensed local and long-distance moving companies by state and city. Read verified customer reviews and request free moving quotes today.',
        'isPartOf' => ['@id' => 'https://movesmoth.com/#website'],
        'about' => ['@id' => 'https://movesmoth.com/#organization'],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($dirSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/movers_directory.css') }}?v=md11" rel="stylesheet">
@endsection

@section('content')
@php
    $groupedStates = $states->groupBy(fn($s) => strtoupper(substr($s->name, 0, 1)));
    $availableLetters = $groupedStates->keys();
    $alphabet = range('A', 'Z');
    $totalMovers = $states->sum('companies_count');
    $totalCities = $cities->flatten()->filter(fn($c) => filled(optional($c->content)->slug))->count();
    $popularStates = $states->sortByDesc('companies_count')->take(8);
    $resourceLinks = [
        ['route' => 'front.service.local', 'icon' => 'fa-truck-fast', 'title' => 'Local Moving', 'desc' => 'Same-city apartments, condos & short-haul crews'],
        ['route' => 'front.service.long', 'icon' => 'fa-route', 'title' => 'Long Distance', 'desc' => 'FMCSA-licensed interstate & cross-country carriers'],
        ['route' => 'front.service.residential', 'icon' => 'fa-house', 'title' => 'Residential Moving', 'desc' => 'Full-service family home & townhouse relocations'],
        ['route' => 'front.service.commercial', 'icon' => 'fa-building', 'title' => 'Commercial & Office', 'desc' => 'Minimal-downtime office & business equipment moves'],
        ['route' => 'front.service.packing', 'icon' => 'fa-box-open', 'title' => 'Packing Services', 'desc' => 'Fragile-only or full-home packing & crating teams'],
        ['route' => 'front.service.storage', 'icon' => 'fa-warehouse', 'title' => 'Storage Units', 'desc' => 'Climate-controlled short & long-term storage'],
    ];
@endphp

<div class="ms-md">

    {{-- ========== FULL-WIDTH PHOTO-SPLIT DIRECTORY HERO ========== --}}
    <section class="md-hero">
        <div class="container">
            <div class="md-hero-split">
                <div class="md-hero-left">
                    <div class="md-hero-top">
                        <nav class="md-bc" aria-label="Breadcrumb">
                            <a href="{{ route('front.home') }}">Home</a>
                            <span aria-hidden="true">/</span>
                            <span aria-current="page">Movers Directory</span>
                        </nav>
                        <span class="md-hero-badge">
                            <i class="fas fa-shield-halved" aria-hidden="true"></i> FMCSA Verified Network
                        </span>
                    </div>

                    <h1>Find Verified Movers by <span>State &amp; City</span></h1>
                    <p class="md-hero-sub">Search licensed local and interstate moving companies across the United States. Filter by state, two-letter code, or city to compare ratings and request free quotes.</p>

                    {{-- Full-Width Search Bar --}}
                    <div class="md-search-box">
                        <i class="fas fa-magnifying-glass md-search-ico" aria-hidden="true"></i>
                        <input type="text" id="mdStateSearch" placeholder="Search by state, code, or city (e.g. Texas, Miami, NY)..." autocomplete="off" aria-label="Filter states and cities">
                        <button type="button" id="mdSearchClear" class="md-search-clear" aria-label="Clear search" hidden>
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>

                    {{-- Quick Click Search Chips --}}
                    @if($popularStates->count() > 0)
                    <div class="md-quick-chips">
                        <span>Try:</span>
                        @foreach($popularStates->take(5) as $qState)
                            <button type="button" class="md-qchip" data-quick="{{ $qState->name }}">{{ $qState->name }}</button>
                        @endforeach
                    </div>
                    @endif

                    {{-- Compact 1-Line Stats Strip --}}
                    <div class="md-inline-stats">
                        <span><strong>{{ $states->count() }}</strong> States</span>
                        <span class="md-stat-sep" aria-hidden="true">&middot;</span>
                        <span><strong>{{ number_format($totalMovers) }}</strong> Movers</span>
                        <span class="md-stat-sep" aria-hidden="true">&middot;</span>
                        <span><strong>{{ number_format($totalCities) }}</strong> Cities</span>
                        <span class="md-stat-sep" aria-hidden="true">&middot;</span>
                        <span class="md-stat-ok"><i class="fas fa-circle-check" aria-hidden="true"></i> <strong>100%</strong> FMCSA</span>
                    </div>
                </div>

                <div class="md-hero-right">
                    <div class="md-photo-card">
                        <img width="1200" height="675" title="Verified moving professionals across the United States" src="{{ asset('images/about-story.jpg') }}" alt="Verified moving professionals across the United States" loading="eager">
                        <div class="md-photo-scrim" aria-hidden="true"></div>

                        <div class="md-photo-top">
                            <span class="md-photo-live">
                                <span class="md-live-dot"></span> 50-State Coverage
                            </span>
                        </div>

                        <div class="md-photo-foot">
                            <div class="md-photo-meta">
                                <span class="md-photo-kicker">Top Moving Corridors</span>
                                <strong>Compare licensed carriers in seconds</strong>
                            </div>
                            <a href="{{ route('front.calculator') }}" class="md-photo-cta">
                                Free Estimate <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== POPULAR / TOP MOVING STATES STRIP ========== --}}
    @if($popularStates->count() > 0)
    <section class="md-popular">
        <div class="container">
            <div class="md-pop-head">
                <span class="md-pop-label"><i class="fas fa-fire" aria-hidden="true"></i> Popular Moving States</span>
                <a href="{{ route('front.compare-movers') }}" class="md-pop-link">Compare Movers Side-by-Side <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="md-pop-grid">
                @foreach($popularStates as $pState)
                    <a href="{{ route('front.state.movers', $pState->slug ?: \Illuminate\Support\Str::slug($pState->name)) }}" class="md-pop-chip">
                        <span class="md-pop-code">{{ $pState->code }}</span>
                        <div class="md-pop-info">
                            <strong>{{ $pState->name }}</strong>
                            <small>{{ $pState->companies_count }} {{ $pState->companies_count === 1 ? 'mover' : 'movers' }}</small>
                        </div>
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ========== INTERACTIVE A-Z JUMP & FILTER TOOLBAR ========== --}}
    <div class="md-toolbar-wrap">
        <div class="container">
            <div class="md-toolbar">
                <nav class="md-az" aria-label="Jump to state by letter">
                    <span class="md-az-label">A–Z</span>
                    @foreach($alphabet as $letter)
                        @if($availableLetters->contains($letter))
                            <a href="#letter-{{ $letter }}" class="md-az-link" data-letter="{{ $letter }}">{{ $letter }}</a>
                        @else
                            <span class="md-az-off">{{ $letter }}</span>
                        @endif
                    @endforeach
                </nav>

                <div class="md-filter-controls">
                    <div class="md-seg" role="group" aria-label="Filter state coverage">
                        <button type="button" class="md-seg-btn is-active" data-filter="all">All States</button>
                        <button type="button" class="md-seg-btn" data-filter="live">Active Movers</button>
                    </div>
                    <span class="md-count" id="mdResultCount">{{ $states->count() }} states</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== 3-COLUMN STATE & CITY DIRECTORY GRID ========== --}}
    <section class="md-directory" id="ms-dir-list">
        <div class="container">
            @forelse($groupedStates as $letter => $letterStates)
                <div class="md-letter-group" id="letter-{{ $letter }}" data-letter-group="{{ $letter }}">
                    <div class="md-letter-head">
                        <span class="md-letter-badge">{{ $letter }}</span>
                        <h2>States Starting with {{ $letter }}</h2>
                        <span class="md-letter-line" aria-hidden="true"></span>
                    </div>

                    <div class="md-state-grid">
                        @foreach($letterStates as $state)
                            @php
                                $stateSlug = $state->slug ?: \Illuminate\Support\Str::slug($state->name);
                                $stateUrl = route('front.state.movers', $stateSlug);
                                $stateCities = isset($cities[$state->id])
                                    ? $cities[$state->id]->filter(fn ($city) => filled(optional($city->content)->slug))->values()
                                    : collect();
                                $live = (int) $state->companies_count > 0;
                                $searchHaystack = strtolower($state->name . ' ' . $state->code . ' ' . $stateCities->pluck('name')->implode(' '));
                            @endphp
                            <article class="md-state-card {{ $live ? 'is-live' : '' }}" data-search="{{ $searchHaystack }}" data-live="{{ $live ? '1' : '0' }}">
                                <div class="md-sc-top">
                                    <div class="md-sc-id">
                                        <span class="md-sc-code">{{ $state->code }}</span>
                                        <div>
                                            <h3><a href="{{ $stateUrl }}">{{ $state->name }}</a></h3>
                                            <span class="md-sc-sub">
                                                <i class="fas fa-location-dot" aria-hidden="true"></i>
                                                {{ $stateCities->count() > 0 ? $stateCities->count() . ' ' . ($stateCities->count() === 1 ? 'city guide' : 'city guides') : 'Statewide directory' }}
                                            </span>
                                        </div>
                                    </div>

                                    @if($live)
                                        <span class="md-sc-pill is-live">
                                            <i class="fas fa-circle-check" aria-hidden="true"></i> {{ $state->companies_count }} {{ $state->companies_count === 1 ? 'mover' : 'movers' }}
                                        </span>
                                    @else
                                        <span class="md-sc-pill">Coming soon</span>
                                    @endif
                                </div>

                                <div class="md-sc-cities">
                                    @if($stateCities->count() > 0)
                                        @foreach($stateCities->take(6) as $city)
                                            <a href="{{ route('front.city.movers', ['state' => $stateSlug, 'city' => $city->content->slug]) }}">
                                                {{ $city->name }}
                                            </a>
                                        @endforeach
                                        @if($stateCities->count() > 6)
                                            <a href="{{ $stateUrl }}" class="md-sc-more">+{{ $stateCities->count() - 6 }} more</a>
                                        @endif
                                    @else
                                        <span class="md-sc-empty">Browse licensed carriers serving {{ $state->name }}</span>
                                    @endif
                                </div>

                                <a href="{{ $stateUrl }}" class="md-sc-foot">
                                    <span>View {{ $state->name }} Movers</span>
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="md-empty-box">
                    <span class="md-empty-ico"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></span>
                    <p class="md-empty-title">No States Listed Yet</p>
                    <p>Coverage will appear here once states are activated in the directory.</p>
                </div>
            @endforelse

            <div class="md-empty-box" id="mdNoResults" hidden>
                <span class="md-empty-ico"><i class="fas fa-magnifying-glass" aria-hidden="true"></i></span>
                <h3>No matching states or cities found</h3>
                <p>Try searching a different state name, two-letter code, or city.</p>
                <button type="button" id="mdResetFilters" class="md-btn-primary">Reset Filters</button>
            </div>
        </div>
    </section>

    {{-- ========== BROWSE BY MOVING SERVICE (RESOURCE GUIDES) ========== --}}
    <section class="md-services">
        <div class="container">
            <div class="md-sec-head">
                <div>
                    <span class="md-kicker">Browse by Category</span>
                    <h2>Explore Movers by Service Type</h2>
                </div>
                <a href="{{ route('front.calculator') }}" class="md-text-link">Estimate Moving Cost <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="md-srv-grid">
                @foreach($resourceLinks as $srv)
                    <a href="{{ route($srv['route']) }}" class="md-srv-card">
                        <span class="md-srv-ico"><i class="fas {{ $srv['icon'] }}" aria-hidden="true"></i></span>
                        <div class="md-srv-body">
                            <h3>{{ $srv['title'] }}</h3>
                            <p>{{ $srv['desc'] }}</p>
                        </div>
                        <i class="fas fa-arrow-right md-srv-arr" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========== HOW TO CHOOSE A LICENSED MOVER ========== --}}
    <section class="md-guide">
        <div class="container">
            <div class="md-sec-center">
                <span class="md-kicker">Before You Book</span>
                <h2>How to Choose a Licensed Mover</h2>
                <p>Use FMCSA credentials, verified customer reviews, and written quotes together before locking in your moving date.</p>
            </div>

            <div class="md-tips-grid">
                <article class="md-tip-card">
                    <span class="md-tip-num">01</span>
                    <div class="md-tip-ico"><i class="fas fa-id-card" aria-hidden="true"></i></div>
                    <h3>Verify USDOT &amp; FMCSA</h3>
                    <p>Every interstate mover must carry active USDOT and MC registration. Always confirm the license number on their Move Smoth profile.</p>
                </article>
                <article class="md-tip-card">
                    <span class="md-tip-num">02</span>
                    <div class="md-tip-ico"><i class="fas fa-file-signature" aria-hidden="true"></i></div>
                    <h3>Compare Written Quotes</h3>
                    <p>Request at least 3 binding or not-to-exceed written estimates that clearly itemize stairs, long-carry, and packing fees.</p>
                </article>
                <article class="md-tip-card">
                    <span class="md-tip-num">03</span>
                    <div class="md-tip-ico"><i class="fas fa-shield-halved" aria-hidden="true"></i></div>
                    <h3>Confirm Valuation Coverage</h3>
                    <p>Understand the difference between basic released-value protection ($0.60/lb) and full-value protection before moving day.</p>
                </article>
            </div>

            <div class="md-mini-cta">
                <div>
                    <span class="md-mc-eyebrow">Free Planning Tool</span>
                    <h3>Want an instant price range for your route?</h3>
                    <p>Enter your origin, destination, and home size in our Moving Cost Calculator.</p>
                </div>
                <div class="md-mc-btns">
                    <a href="{{ route('front.calculator') }}" class="md-btn-orange">Open Cost Calculator <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="{{ route('front.compare-movers') }}" class="md-btn-ghost-dark">Compare Movers</a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@section('custom_scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('mdStateSearch');
    const clearBtn = document.getElementById('mdSearchClear');
    const filterBtns = document.querySelectorAll('.md-seg-btn');
    const cards = document.querySelectorAll('.md-state-card');
    const groups = document.querySelectorAll('.md-letter-group');
    const countEl = document.getElementById('mdResultCount');
    const noResults = document.getElementById('mdNoResults');
    const resetBtn = document.getElementById('mdResetFilters');

    let activeFilter = 'all';

    function applyFilters() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        if (clearBtn) clearBtn.hidden = q.length === 0;

        let visibleTotal = 0;

        groups.forEach(group => {
            const groupCards = group.querySelectorAll('.md-state-card');
            let groupVisible = 0;

            groupCards.forEach(card => {
                const hay = card.dataset.search || '';
                const isLive = card.dataset.live === '1';
                const matchSearch = !q || hay.includes(q);
                const matchFilter = activeFilter === 'all' || isLive;
                const show = matchSearch && matchFilter;

                card.hidden = !show;
                if (show) {
                    groupVisible++;
                    visibleTotal++;
                }
            });

            group.hidden = groupVisible === 0;
        });

        if (countEl) {
            countEl.textContent = visibleTotal + (visibleTotal === 1 ? ' state' : ' states');
        }
        if (noResults) {
            noResults.hidden = visibleTotal > 0;
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            searchInput.focus();
            applyFilters();
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeFilter = btn.dataset.filter || 'all';
            filterBtns.forEach(b => b.classList.toggle('is-active', b === btn));
            applyFilters();
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            activeFilter = 'all';
            filterBtns.forEach(b => b.classList.toggle('is-active', b.dataset.filter === 'all'));
            applyFilters();
        });
    }

    document.querySelectorAll('.md-qchip').forEach(chip => {
        chip.addEventListener('click', () => {
            if (!searchInput) return;
            searchInput.value = chip.dataset.quick || '';
            applyFilters();
            const listEl = document.getElementById('ms-dir-list');
            if (listEl) listEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
});
</script>
@endsection
