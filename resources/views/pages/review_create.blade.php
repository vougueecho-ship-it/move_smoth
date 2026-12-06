@extends('layouts.master')

@section('title', 'Write a Moving Review | Find Movers by Location | Move Smoth')
@section('meta_description', 'Explore verified moving companies on our interactive U.S. map, filter by city or state, and share an honest review of your move.')
@section('og_description', 'Find movers on the U.S. map and leave an honest review of your move.')
@section('meta_robots', request()->hasAny(['q', 'state', 'page']) ? 'noindex, follow' : 'index, follow')

@section('custom_styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link href="{{ asset('css/pages/review_create.css') }}?v=rc23" rel="stylesheet">
@endsection

@section('content')
@php
    $totalMovers = $companies->total();
    $stateFilter = $stateFilter ?? '';
    $mapPoints = $mapPoints ?? [];
    $mapLocationCount = $mapLocationCount ?? 0;
@endphp

<div class="ms-wr">

    {{-- ========== 1. POLISHED LIGHT ARCHITECTURAL HERO + FRAMED INTERACTIVE MAP ========== --}}
    <section class="wr-hero-sec">
        <div class="container">
            <div class="wr-hero-split">
                {{-- LEFT: CLEAN EDITORIAL LIVE SEARCH & STATE FILTERS --}}
                <div class="wr-cmd-panel">
                    <div class="wr-cmd-top">
                        <nav class="wr-bc" aria-label="Breadcrumb">
                            <a href="{{ route('front.home') }}">Home</a>
                            <span aria-hidden="true">/</span>
                            <span aria-current="page">Write a Review</span>
                        </nav>
                        <span class="wr-cmd-pill">
                            <i class="fas fa-location-dot" aria-hidden="true"></i> Interactive Mover Locator
                        </span>
                    </div>

                    <h1>Find Your Mover by <span>Location</span> &amp; Rate @if(request()->integer('page') > 1)— Page {{ request()->integer('page') }}@endif</h1>
                    <p class="wr-cmd-sub">
                        Start typing a company name, city, or USDOT number — or click any pin on the map to filter movers instantly.
                    </p>

                    <form action="{{ route('front.review.create') }}" method="GET" class="wr-search-form" id="wrSearchForm" role="search">
                        <label class="visually-hidden" for="wrSearch">Search movers</label>
                        <div class="wr-search-box">
                            <i class="fas fa-magnifying-glass wr-search-ico" aria-hidden="true"></i>
                            <input
                                id="wrSearch"
                                type="text"
                                name="q"
                                value="{{ $q }}"
                                placeholder="Type company name, city, or USDOT #..."
                                autocomplete="off"
                            >
                            <button type="button" id="wrClearBtn" class="wr-search-clear" title="Clear search" aria-label="Clear search" {{ $q === '' ? 'hidden' : '' }}>
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </button>
                        </div>
                        <button type="submit" class="wr-search-btn">
                            Find <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </button>
                    </form>

                    @if($popularStates->count() > 0)
                        <div class="wr-state-pills" id="wrStatePills">
                            <span class="wr-spill-lbl">Top states:</span>
                            <a href="{{ route('front.review.create', $q ? ['q' => $q] : []) }}"
                               data-state=""
                               class="wr-spill {{ $stateFilter === '' ? 'is-active' : '' }}">All</a>
                            @foreach($popularStates as $st)
                                <a href="{{ route('front.review.create', array_filter(['q' => $q, 'state' => $st->code])) }}"
                                   data-state="{{ $st->code }}"
                                   class="wr-spill {{ strtoupper($stateFilter) === strtoupper($st->code) ? 'is-active' : '' }}">
                                    {{ $st->code }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- RIGHT: FRAMED MODERN U.S. COVERAGE MAP CARD --}}
                <div class="wr-map-card">
                    <div class="wr-map-head">
                        <div class="wr-map-title">
                            <i class="fas fa-earth-americas" aria-hidden="true"></i>
                            <span>Live U.S. Mover Map</span>
                        </div>
                        <span class="wr-map-badge" id="wrMapBadge">
                            <strong>{{ number_format($mapLocationCount) }}</strong> {{ $mapLocationCount === 1 ? 'city' : 'cities' }}
                        </span>
                    </div>
                    <div class="wr-map-stage">
                        <div id="msWrMap" class="wr-map" role="application" aria-label="Interactive U.S. movers map"></div>
                    </div>
                    <div class="wr-map-foot">
                        <span class="wr-pin-dot" aria-hidden="true"></span>
                        <span>Click any orange pin to filter movers in that city.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== 2. 3-COLUMN LOCATION-FIRST MOVER CARDS GRID ========== --}}
    <section class="wr-grid-sec">
        <div class="container">
            <div class="wr-bar">
                <div>
                    <h2 id="wrResultsHeading">
                        @if($q !== '' || $stateFilter !== '')
                            Showing {{ number_format($totalMovers) }} {{ $totalMovers === 1 ? 'mover' : 'movers' }}
                            @if($stateFilter !== '') in {{ strtoupper($stateFilter) }} @endif
                            @if($q !== '') for “{{ $q }}” @endif
                        @else
                            Select a Moving Company to Review
                        @endif
                    </h2>
                </div>

                <div class="wr-bar-right">
                    <button type="button" id="wrResetAllBtn" class="wr-reset-btn" {{ ($q === '' && $stateFilter === '') ? 'hidden' : '' }}>
                        <i class="fas fa-rotate-left" aria-hidden="true"></i> Show All Movers
                    </button>
                    <span class="wr-count-chip" id="wrCountChip" {{ ($q !== '' || $stateFilter !== '') ? 'hidden' : '' }}>
                        {{ number_format($totalMovers) }} Verified Movers
                    </span>
                </div>
            </div>

            <div id="wrResultsContainer" class="wr-results-wrap">
                @include('pages.partials.review_create_grid', ['companies' => $companies])
            </div>
        </div>
    </section>

    {{-- ========== 3. SUGGEST A COMPANY STRIP ========== --}}
    <section class="wr-suggest" id="msWrSuggest">
        <div class="container">
            <div class="wr-suggest-box">
                <div>
                    <span class="wr-eyebrow">Missing Mover?</span>
                    <h2>Can’t find the moving company you used?</h2>
                    <p>Tell us their name and city — we’ll verify their USDOT details and add them so you can leave your review.</p>
                </div>
                <a href="{{ route('front.contact') }}" class="wr-btn-rate">
                    Suggest a Company <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

@section('custom_scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var baseUrl = "{{ route('front.review.create') }}";
    var searchForm = document.getElementById('wrSearchForm');
    var searchInput = document.getElementById('wrSearch');
    var clearBtn = document.getElementById('wrClearBtn');
    var resetAllBtn = document.getElementById('wrResetAllBtn');
    var resultsWrap = document.getElementById('wrResultsContainer');
    var resultsHeading = document.getElementById('wrResultsHeading');
    var countChip = document.getElementById('wrCountChip');
    var mapBadge = document.getElementById('wrMapBadge');
    var statePillsWrap = document.getElementById('wrStatePills');

    var activeState = @json($stateFilter);
    var activeQ = @json($q);
    var debounceTimer = null;
    var activeController = null;

    // 1. Interactive Map Setup
    var mapEl = document.getElementById('msWrMap');
    var map = null;
    var markersLayer = null;

    if (mapEl && typeof L !== 'undefined') {
        map = L.map(mapEl, { scrollWheelZoom: false, zoomControl: false }).setView([39.5, -98.35], 4);
        L.control.zoom({ position: 'topright' }).addTo(map);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap',
            maxZoom: 18
        }).addTo(map);
        markersLayer = L.layerGroup().addTo(map);
    }

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function renderMapPins(points) {
        if (!map || !markersLayer) return;
        markersLayer.clearLayers();
        var bounds = [];

        (points || []).forEach(function (p) {
            if (!p.lat || !p.lng) return;
            var size = p.count > 20 ? 38 : (p.count > 8 ? 32 : (p.count > 1 ? 26 : 18));
            var html = '<div class="ms-wr-pin" style="--s:' + size + 'px">' +
                (p.count > 1 ? p.count : '') + '</div>';
            var icon = L.divIcon({
                className: 'ms-wr-pin-wrap',
                html: html,
                iconSize: [size, size],
                iconAnchor: [size / 2, size / 2]
            });

            var marker = L.marker([p.lat, p.lng], { icon: icon });
            var popupHtml = '<strong>' + escapeHtml(p.label || 'Location') + '</strong><br>' +
                p.count + (p.count === 1 ? ' mover' : ' movers') +
                '<br><a href="#" class="wr-map-filter-link" data-city="' + escapeHtml(p.city || '') + '">Show movers here &rarr;</a>';
            marker.bindPopup(popupHtml);
            markersLayer.addLayer(marker);
            bounds.push([p.lat, p.lng]);
        });

        if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [26, 26], maxZoom: 6 });
        } else if (bounds.length === 1) {
            map.setView(bounds[0], 5);
        } else {
            map.setView([39.5, -98.35], 4);
        }
    }

    renderMapPins(@json($mapPoints));
    if (map) setTimeout(function () { map.invalidateSize(); }, 100);

    // 2. Smooth Live AJAX Fetch (No Page Reload)
    function updateHeaderUI(total, qVal, stateVal, mapLocCount) {
        if (clearBtn) clearBtn.hidden = (qVal === '');
        var hasFilter = (qVal !== '' || stateVal !== '');
        if (resetAllBtn) resetAllBtn.hidden = !hasFilter;
        if (countChip) {
            countChip.hidden = hasFilter;
            countChip.textContent = Number(total).toLocaleString() + ' Verified ' + (total === 1 ? 'Mover' : 'Movers');
        }
        if (resultsHeading) {
            if (hasFilter) {
                var txt = 'Showing ' + Number(total).toLocaleString() + ' ' + (total === 1 ? 'mover' : 'movers');
                if (stateVal !== '') txt += ' in ' + stateVal.toUpperCase();
                if (qVal !== '') txt += ' for “' + qVal + '”';
                resultsHeading.textContent = txt;
            } else {
                resultsHeading.textContent = 'Select a Moving Company to Review';
            }
        }
        if (mapBadge) {
            mapBadge.innerHTML = '<strong>' + Number(mapLocCount).toLocaleString() + '</strong> ' + (mapLocCount === 1 ? 'city' : 'cities');
        }
        if (statePillsWrap) {
            statePillsWrap.querySelectorAll('.wr-spill').forEach(function (pill) {
                var ps = (pill.getAttribute('data-state') || '').toUpperCase();
                pill.classList.toggle('is-active', ps === stateVal.toUpperCase());
            });
        }
    }

    function fetchMovers(qVal, stateVal, pageUrl) {
        activeQ = qVal;
        activeState = stateVal;

        if (activeController) activeController.abort();
        activeController = new AbortController();

        var url;
        if (pageUrl) {
            url = new URL(pageUrl, window.location.origin);
        } else {
            url = new URL(baseUrl, window.location.origin);
            if (qVal !== '') url.searchParams.set('q', qVal);
            if (stateVal !== '') url.searchParams.set('state', stateVal);
        }

        var cleanUrl = url.toString();
        url.searchParams.set('ajax', '1');

        if (resultsWrap) resultsWrap.classList.add('is-loading');

        fetch(url.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            signal: activeController.signal
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (resultsWrap) {
                resultsWrap.innerHTML = data.html || '';
                resultsWrap.classList.remove('is-loading');
            }
            updateHeaderUI(data.total || 0, qVal, stateVal, data.mapLocationCount || 0);
            renderMapPins(data.mapPoints || []);
            if (window.history && window.history.replaceState) {
                window.history.replaceState({}, '', cleanUrl);
            }
        })
        .catch(function (err) {
            if (err.name !== 'AbortError' && resultsWrap) {
                resultsWrap.classList.remove('is-loading');
            }
        });
    }

    // Live typing without clicking Find
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var val = searchInput.value.trim();
            if (clearBtn) clearBtn.hidden = (val === '');
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                fetchMovers(val, activeState);
            }, 220);
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault();
            clearTimeout(debounceTimer);
            fetchMovers(searchInput ? searchInput.value.trim() : '', activeState);
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            fetchMovers('', activeState);
            if (searchInput) searchInput.focus();
        });
    }

    if (resetAllBtn) {
        resetAllBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            fetchMovers('', '');
        });
    }

    if (statePillsWrap) {
        statePillsWrap.addEventListener('click', function (e) {
            var pill = e.target.closest('.wr-spill');
            if (!pill) return;
            e.preventDefault();
            var st = pill.getAttribute('data-state') || '';
            fetchMovers(searchInput ? searchInput.value.trim() : '', st);
        });
    }

    // Delegated clicks: empty-state reset, pagination links, and map popup filter links
    document.addEventListener('click', function (e) {
        var resetBtn = e.target.closest('.wr-js-reset');
        if (resetBtn) {
            e.preventDefault();
            if (searchInput) searchInput.value = '';
            fetchMovers('', '');
            return;
        }

        var mapFilterLink = e.target.closest('.wr-map-filter-link');
        if (mapFilterLink) {
            e.preventDefault();
            var city = mapFilterLink.getAttribute('data-city') || '';
            if (searchInput) searchInput.value = city;
            fetchMovers(city, activeState);
            return;
        }

        var pageLink = e.target.closest('#wrResultsContainer .pagination a');
        if (pageLink) {
            e.preventDefault();
            fetchMovers(activeQ, activeState, pageLink.href);
            var gridSec = document.querySelector('.wr-grid-sec');
            if (gridSec) gridSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>
@endsection
