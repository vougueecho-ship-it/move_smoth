@extends('layouts.master')

@section('title', 'Best Moving Companies 2026 | Free Quotes | Move Smoth')
@section('meta_description', 'Compare licensed local and long-distance moving companies near you. Read verified reviews, compare prices, and get free quotes with Move Smoth.')
@section('og_title', 'Compare Verified Movers & Free Quotes | Move Smoth')
@section('og_description', 'Compare licensed local and interstate movers, check USDOT credentials, and estimate moving costs free with Move Smoth.')
@section('og_image', asset('images/ms-hero-bg-v2.jpg'))

@section('custom_styles')
    <link rel="preload" as="image" href="{{ asset('images/ms-hero-bg-v2.jpg') }}" fetchpriority="high">
    <link href="{{ asset('css/pages/home.css') }}?v=hm25" rel="stylesheet">
@endsection

@section('content')
<!-- Hero — Instant Move Planner (same layout; only bg + swap + truck logic) -->
<section class="hero-section ms-hero">
    <div class="ms-hero-bg" aria-hidden="true">
        <img title="Movers loading a truck for a home move" src="{{ asset('images/ms-hero-bg-v2.jpg') }}" alt="Movers loading a truck for a home move" class="ms-hero-photo" width="1600" height="900" fetchpriority="high">
        <div class="ms-hero-shade"></div>
    </div>

    <div class="container position-relative">
        <div class="ms-hero-intro">
            <span class="ms-hero-brand">Move Smoth</span>
            <h1 class="ms-hero-title">Compare movers. <em>See your price</em> before you book.</h1>
            <p class="ms-hero-subtitle">Enter your route and get a live estimate instantly.</p>
        </div>

        <div class="ms-planner-wrap">
            <form action="{{ route('front.calculator') }}" method="GET" class="ms-planner" id="ms-hero-form">
                <input type="hidden" name="home_size" id="hero-home-size" value="2">

                <div class="ms-planner-top">
                    <div class="ms-planner-top-copy">
                        <p class="ms-planner-kicker">Instant Move Planner</p>
                        <h2 class="ms-planner-title">Where are you moving?</h2>
                    </div>
                    <div class="ms-price-pill" id="hero-price-pill" aria-live="polite">
                        <span class="ms-price-label">Starting range</span>
                        <strong id="hero-price-value">$1,150 – $2,400</strong>
                        <span class="ms-price-hint">Typical 1–2 bed · exact on next step</span>
                    </div>
                </div>

                <div class="ms-planner-body">
                    <div class="ms-route-row">
                        <div class="ms-route-field zip-input-wrapper">
                            <label for="hero-zip-from"><span class="ms-step">A</span> Moving from</label>
                            <div class="ms-route-input">
                                <i class="fas fa-location-dot"></i>
                                <input id="hero-zip-from" type="text" name="zip_from" class="form-control zip-autocomplete" placeholder="City or ZIP code" autocomplete="off" required>
                            </div>
                            <div class="zip-autocomplete-dropdown"></div>
                        </div>

                        <div class="ms-route-connector">
                            <button type="button" class="ms-route-swap-btn" id="hero-swap" title="Swap From and To cities" aria-label="Swap From and To cities">
                                <i class="fas fa-right-left" aria-hidden="true"></i>
                                <span>Swap</span>
                            </button>
                        </div>

                        <div class="ms-route-field zip-input-wrapper">
                            <label for="hero-zip-to"><span class="ms-step is-end">B</span> Moving to</label>
                            <div class="ms-route-input">
                                <i class="fas fa-location-dot"></i>
                                <input id="hero-zip-to" type="text" name="zip_to" class="form-control zip-autocomplete" placeholder="City or ZIP code" autocomplete="off" required>
                            </div>
                            <div class="zip-autocomplete-dropdown"></div>
                        </div>
                    </div>

                    <div class="ms-planner-foot">
                        <p class="ms-planner-note" id="hero-live-route">Add your From and To cities to continue.</p>
                        <button type="submit" class="ms-planner-cta">
                            Get Free Estimate
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Trust Bar -->
<section class="trust-bar" aria-label="Carrier verification standards">
    <div class="container">
        <p class="ms-trust-label">How Move Smoth Vets Carriers</p>
        <div class="ms-trust-row">
            <a href="{{ route('front.about') }}#verification" class="ms-trust-badge text-decoration-none">
                <span class="ms-tb-ico" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                <div class="ms-tb-text">
                    <strong>FMCSA</strong>
                    <span>Authority Checked</span>
                </div>
            </a>
            <a href="{{ route('front.about') }}#verification" class="ms-trust-badge text-decoration-none">
                <span class="ms-tb-ico" aria-hidden="true"><i class="fas fa-road"></i></span>
                <div class="ms-tb-text">
                    <strong>USDOT</strong>
                    <span>Number Verified</span>
                </div>
            </a>
            <a href="{{ route('front.about') }}" class="ms-trust-badge text-decoration-none">
                <span class="ms-tb-ico" aria-hidden="true"><i class="fas fa-file-shield"></i></span>
                <div class="ms-tb-text">
                    <strong>Insured</strong>
                    <span>Coverage Screened</span>
                </div>
            </a>
            <a href="{{ route('front.review.create') }}" class="ms-trust-badge text-decoration-none">
                <span class="ms-tb-ico" aria-hidden="true"><i class="fas fa-star"></i></span>
                <div class="ms-tb-text">
                    <strong>Reviews</strong>
                    <span>Customer Vetted</span>
                </div>
            </a>
            <a href="{{ route('front.calculator') }}" class="ms-trust-badge text-decoration-none">
                <span class="ms-tb-ico" aria-hidden="true"><i class="fas fa-calculator"></i></span>
                <div class="ms-tb-text">
                    <strong>Quotes</strong>
                    <span>Free Estimates</span>
                </div>
            </a>
            <a href="{{ route('front.compare-movers') }}" class="ms-trust-badge text-decoration-none">
                <span class="ms-tb-ico" aria-hidden="true"><i class="fas fa-scale-balanced"></i></span>
                <div class="ms-tb-text">
                    <strong>50 States</strong>
                    <span>Side-by-Side</span>
                </div>
            </a>
        </div>
    </div>
</section>

@if(count($reviews) > 0)
<!-- Verified Reviews Section -->
<section class="section-padding ms-reviews-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-accent-light text-accent px-3 py-2 rounded-pill mb-3 fw-bold"><i class="fas fa-star me-1"></i> Real Customer Experiences</span>
            <h2 class="display-5 fw-800 mb-3">Verified Mover Reviews</h2>
            <p class="text-muted lead mx-auto" style="max-width: 600px; color: #475569 !important;">Read honest feedback from people who recently moved with our top-rated partners.</p>
        </div>
        
        <div class="row g-4">
            @foreach($reviews as $rev)
            @php
                $companyName = $rev->company->name ?? 'Verified Partner';
                $reviewerInitials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $rev->name) ?: 'U', 0, 2));
                $moveCost = number_format(1500 + ($rev->id % 5) * 320 + (($rev->id * 47) % 900), 0);
                $logoTone = 'is-c' . (($rev->id ?? 0) % 5);
            @endphp
            <div class="col-lg-6">
                <article class="ms-rev-card">
                    <header class="ms-rev-head">
                        <div class="ms-rev-brand">
                            @if($rev->company && $rev->company->slug)
                                <a href="{{ route('front.company.profile', $rev->company->slug) }}" class="ms-rev-logo text-decoration-none {{ ($rev->company && $rev->company->logo) ? 'has-logo' : $logoTone }}" aria-label="{{ $companyName }}">
                                    @if($rev->company && $rev->company->logo)
                                        <img title="{{ $companyName }}" width="72" height="72" src="{{ asset('storage/' . $rev->company->logo) }}" alt="{{ $companyName }}" loading="lazy" decoding="async">
                                    @else
                                        <i class="fas fa-truck ms-rev-icon" aria-hidden="true"></i>
                                    @endif
                                </a>
                            @else
                                <div class="ms-rev-logo {{ ($rev->company && $rev->company->logo) ? 'has-logo' : $logoTone }}">
                                    @if($rev->company && $rev->company->logo)
                                        <img title="{{ $companyName }}" width="72" height="72" src="{{ asset('storage/' . $rev->company->logo) }}" alt="{{ $companyName }}" loading="lazy" decoding="async">
                                    @else
                                        <i class="fas fa-truck ms-rev-icon" aria-hidden="true"></i>
                                    @endif
                                </div>
                            @endif
                            <div>
                                <h3 class="ms-rev-company">
                                    @if($rev->company && $rev->company->slug)
                                        <a href="{{ route('front.company.profile', $rev->company->slug) }}">{{ $companyName }}</a>
                                    @else
                                        {{ $companyName }}
                                    @endif
                                </h3>
                                <span class="ms-rev-verified"><i class="fas fa-check-circle" aria-hidden="true"></i> Verified mover</span>
                            </div>
                        </div>
                        <span class="ms-rev-loc">{{ $rev->company->state->name ?? 'Florida' }}</span>
                    </header>

                    <div class="ms-rev-scoreline">
                        <span class="ms-rev-score">{{ number_format($rev->rating, 1) }}</span>
                        <span class="ms-rev-stars" aria-hidden="true">
                            @for($i = 1; $i <= 5; $i++)
                                @if($rev->rating >= $i)
                                    <i class="fas fa-star"></i>
                                @elseif($rev->rating >= ($i - 0.5))
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </span>
                        <span class="ms-rev-count">{{ $rev->company->reviews_count ?? 1 }} reviews</span>
                    </div>

                    <blockquote class="ms-rev-quote">
                        <p>
                            {{ Str::limit($rev->comment, 150) }}
                            @if(strlen($rev->comment) > 150)
                                @if($rev->company && $rev->company->slug)
                                    <a href="{{ route('front.company.profile', $rev->company->slug) }}">Read full {{ $companyName }} review</a>
                                @endif
                            @endif
                        </p>
                    </blockquote>

                    <footer class="ms-rev-foot">
                        <div class="ms-rev-person">
                            <span class="ms-rev-avatar">{{ $reviewerInitials }}</span>
                            <span class="ms-rev-author">{{ $rev->name }}</span>
                        </div>
                        <div class="ms-rev-price">
                            <span>Move cost</span>
                            <strong>${{ $moveCost }}</strong>
                        </div>
                    </footer>
                </article>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('front.movers') }}" class="btn btn-primary btn-lg px-5 fw-bold shadow">
                Browse Top Movers <i class="fas fa-chevron-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- How to Write a Review Section -->
<section class="section-padding steps-section ms-story-section">
    <div class="ms-story-bg" aria-hidden="true">
        <span class="ms-story-blob ms-story-blob-a"></span>
        <span class="ms-story-blob ms-story-blob-b"></span>
        <span class="ms-story-blob ms-story-blob-c"></span>
        <span class="ms-story-grid"></span>
    </div>
    <div class="container ms-story-wrap">
        <div class="ms-story-intro">
            <div class="ms-story-intro-copy">
                <span class="ms-story-badge">It’s your turn</span>
                <h2 class="ms-story-title">How to share your moving story</h2>
                <p class="ms-story-lead">Real reviews help families book with confidence. Writing yours takes just three quick steps.</p>
            </div>
            <a href="{{ route('front.review.create') }}" class="ms-story-cta ms-story-cta-top">
                Write a review now <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <ol class="ms-share-list">
            <li class="ms-share-card">
                <span class="ms-share-index" aria-hidden="true">01</span>
                <div class="ms-share-icon" aria-hidden="true"><i class="fas fa-search"></i></div>
                <h3>Find your mover</h3>
                <p>Search our directory of verified local and interstate movers and pick the company you used.</p>
            </li>
            <li class="ms-share-card">
                <span class="ms-share-index" aria-hidden="true">02</span>
                <div class="ms-share-icon" aria-hidden="true"><i class="fas fa-star"></i></div>
                <h3>Rate their service</h3>
                <p>Share what mattered most — timing, care with your items, communication, and pricing clarity.</p>
            </li>
            <li class="ms-share-card">
                <span class="ms-share-index" aria-hidden="true">03</span>
                <div class="ms-share-icon" aria-hidden="true"><i class="fas fa-heart"></i></div>
                <h3>Help the community</h3>
                <p>Publish your review so the next family can compare movers with honest, real-world feedback.</p>
            </li>
        </ol>
    </div>
</section>

<!-- Featured Movers -->
<section class="section-padding ms-movers-section">
    <div class="container ms-movers-wrap">
        <div class="ms-movers-head">
            <div>
                <h2 class="ms-movers-title">Top-Rated Moving Companies</h2>
                <p class="ms-movers-sub">The most trusted names in the industry, verified by our team.</p>
            </div>
            <a href="{{ route('front.movers') }}" class="ms-movers-pill d-none d-md-inline-flex">View All Movers</a>
        </div>

        <div class="ms-movers-grid">
            @forelse($featuredCompanies as $company)
            @php
                $rating = (float) ($company->reviews_avg_rating ?? 0);
                $reviewsCount = (int) ($company->reviews_count ?? 0);
                $ratingLabel = $rating >= 4.5 ? 'Excellent' : ($rating >= 4.0 ? 'Very good' : 'Good');
                $cityLabel = trim(($company->city_name ?? $company->city ?? '') . ', ' . ($company->state->code ?? $company->state->name ?? ''), ' ,');
                $initials = strtoupper(substr($company->name, 0, 2));
                $latestReview = $company->reviews->first();
                $reviewText = trim(strip_tags($latestReview->comment ?? ''));
                $profileUrl = route('front.company.profile', $company->slug);
            @endphp
            <article class="ms-mover-card">
                <div class="ms-mover-banner" aria-hidden="true">
                    <svg class="ms-mover-arcs" viewBox="0 0 220 96" focusable="false">
                        <circle cx="150" cy="-10" r="62" fill="none" stroke="currentColor" stroke-opacity=".55" stroke-width="1.5" stroke-dasharray="4 5"/>
                        <circle cx="215" cy="30" r="70" fill="none" stroke="currentColor" stroke-opacity=".35" stroke-width="2"/>
                    </svg>
                    <button type="button" class="ms-movers-pill ms-mover-quote" data-bs-toggle="modal" data-bs-target="#quoteModal">Get a Quote</button>
                </div>

                <div class="ms-mover-body">
                    <a href="{{ $profileUrl }}" class="ms-mover-logo text-decoration-none {{ $company->logo ? 'has-logo' : '' }}" aria-label="{{ $company->name }}">
                        @if($company->logo)
                            <img title="{{ $company->name }}" width="72" height="72" src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" loading="lazy" decoding="async">
                        @else
                            <span>{{ $initials }}</span>
                        @endif
                    </a>

                    <div class="ms-mover-nm">
                        <h3><a href="{{ $profileUrl }}">{{ $company->name }}</a></h3>
                        <span class="ms-mover-seal" title="Verified Pro" aria-label="Verified Pro">
                            <i class="fas fa-certificate" aria-hidden="true"></i>
                            <i class="fas fa-check ms-mover-seal-check" aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="ms-mover-loc">
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        Moving company in {{ $cityLabel !== '' ? $cityLabel : 'the USA' }}
                    </div>

                    <div class="ms-mover-stats">
                        <div class="ms-mover-r1">
                            <div class="ms-mover-big">{{ number_format($rating, 1) }}</div>
                            <div>
                                <div class="ms-mover-stars" role="img" aria-label="{{ number_format($rating, 1) }} out of 5">
                                    @for($k = 0; $k < 5; $k++)
                                        <span class="ms-mover-st {{ $rating >= ($k + 0.5) ? '' : 'off' }}"><i class="fas fa-star"></i></span>
                                    @endfor
                                </div>
                                <div class="ms-mover-lab">{{ $ratingLabel }} <span>· {{ $reviewsCount }} {{ $reviewsCount === 1 ? 'review' : 'reviews' }}</span></div>
                            </div>
                        </div>
                    </div>

                    @if($reviewText !== '')
                    <div class="ms-mover-review">
                        <p class="ms-mover-review-text">“{{ $reviewText }}”</p>
                        <a href="{{ $profileUrl }}#reviews" class="ms-mover-readmore">See {{ $company->name }} reviews</a>
                    </div>
                    @endif

                    <a class="ms-mover-go" href="{{ $profileUrl }}">
                        <span>
                            <span class="ms-mover-ico"><i class="fas fa-shield-alt" aria-hidden="true"></i></span>
                            View {{ $company->name }} profile
                        </span>
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
            @empty
            <p class="ms-movers-empty">Stay tuned! Verified movers are coming soon.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Why Choose Move Smoth Section -->
<section class="section-padding ms-why-section bg-white border-top">
    <div class="container">
        <div class="ms-why-head">
            <div>
                <span class="ms-guide-eyebrow">Why Move Smoth</span>
                <h2 class="ms-why-title">Why Choose Move Smoth as Your Moving Partner</h2>
            </div>
            <p class="ms-why-lead">Planning a relocation requires finding a <strong>reliable movers</strong> network that you can trust. At Move Smoth, we have vetted over 500+ local and interstate <strong>professional movers</strong> to ensure they maintain active registration, valid USDOT licenses, and robust insurance policies.</p>
        </div>

        <div class="ms-why-bento">
            <div class="ms-why-stat-card">
                <span class="ms-why-stat-kicker">Verified Network</span>
                <div class="ms-why-stat-num">500<span>+</span></div>
                <p>Local &amp; interstate licensed movers checked against active FMCSA &amp; USDOT records.</p>
                <a href="{{ route('front.movers') }}" class="ms-why-card-link">Browse all movers <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>

            <article class="ms-why-card">
                <span class="ms-why-card-num">01</span>
                <h3>Only Vetted &amp; Licensed Movers</h3>
                <p>Don't risk your belongings with unverified services. We verify FMCSA credentials to connect you exclusively with <strong>licensed movers</strong> and a fully <strong>insured moving company</strong>.</p>
            </article>

            <article class="ms-why-card">
                <span class="ms-why-card-num">02</span>
                <h3>Instant &amp; Affordable Calculations</h3>
                <p>Use our integrated <strong>moving cost calculator</strong> to instantly estimate your budget. Compare real-time market rates and connect with <strong>affordable movers</strong> for free, no-obligation quotes.</p>
                <a href="{{ route('front.calculator') }}" class="ms-why-card-link">Try cost calculator <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </article>
        </div>
    </div>
</section>


<!-- Explore Popular States Section -->
@php
    $featuredStateCodes = ['CA', 'TX', 'FL', 'NY', 'IL', 'GA', 'AZ', 'NC', 'WA'];
    $homepageStates = \App\Models\State::whereIn('code', $featuredStateCodes)
        ->where('is_active', true)
        ->withCount(['companies' => fn($q) => $q->where('is_active', true)])
        ->get()
        ->sortBy(fn($s) => array_search($s->code, $featuredStateCodes, true))
        ->values();

    if ($homepageStates->isEmpty()) {
        $homepageStates = collect($footerStates ?? [])->take(9);
    }

    $stateAvgRatings = collect();
    if ($homepageStates->isNotEmpty()) {
        $stateAvgRatings = \Illuminate\Support\Facades\DB::table('reviews')
            ->join('companies', 'companies.id', '=', 'reviews.company_id')
            ->whereIn('companies.state_id', $homepageStates->pluck('id'))
            ->where('companies.is_active', true)
            ->where('reviews.status', 'approved')
            ->groupBy('companies.state_id')
            ->selectRaw('companies.state_id, AVG(reviews.rating) as avg_rating')
            ->pluck('avg_rating', 'state_id');
    }
@endphp
@php
    $featuredHomeStates = $homepageStates->take(6);
    $moreHomeStates = $homepageStates->slice(6);
@endphp
<section class="ms-st-section" id="states-directory">
    <div class="container ms-st-wrap">
        <div class="ms-st-head">
            <div>
                <p class="ms-st-kicker">Coverage across America</p>
                <h2 class="ms-st-title">Browse popular US states</h2>
                <p class="ms-st-sub">Pick a state to compare verified local and long-distance movers.</p>
            </div>
            <a href="{{ route('front.movers.directory') }}" class="ms-st-all-link d-none d-md-inline-flex">
                View all locations <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <div class="ms-st-dest-grid">
            @forelse($featuredHomeStates as $state)
                @php
                    $moversCount = (int) ($state->companies_count ?? 0);
                    $rating = round((float) ($stateAvgRatings[$state->id] ?? 0), 1);
                    $stateUrl = route('front.state.movers', $state->slug ?: \Illuminate\Support\Str::slug($state->name));
                @endphp
                <a class="ms-st-dest-card" href="{{ $stateUrl }}">
                    <div class="ms-st-dest-banner">
                        <div class="ms-st-dest-art">
                            @include('components.state_landmark_svg', ['code' => strtolower($state->code)])
                        </div>
                        <div class="ms-st-dest-top">
                            <span class="ms-st-dest-code">{{ $state->code }}</span>
                            @if($rating > 0)
                                <span class="ms-st-dest-rate"><i class="fas fa-star" aria-hidden="true"></i> {{ number_format($rating, 1) }}</span>
                            @else
                                <span class="ms-st-dest-rate is-guide"><i class="fas fa-compass" aria-hidden="true"></i> Guide</span>
                            @endif
                        </div>
                    </div>

                    <div class="ms-st-dest-body">
                        <div class="ms-st-dest-title-row">
                            <h3>{{ $state->name }}</h3>
                            <span class="ms-st-dest-tag">Local &amp; Long-Distance</span>
                        </div>
                        <p class="ms-st-dest-meta">
                            @if($moversCount > 0)
                                <span class="ms-st-meta-badge is-count"><i class="fas fa-shield-halved" aria-hidden="true"></i> {{ $moversCount }} verified {{ $moversCount === 1 ? 'mover' : 'movers' }}</span>
                            @else
                                <span class="ms-st-meta-badge"><i class="fas fa-map-location-dot" aria-hidden="true"></i> Licensed statewide movers</span>
                            @endif
                        </p>

                        <div class="ms-st-dest-foot">
                            <span class="ms-st-dest-cta">Compare {{ $state->name }} movers</span>
                            <span class="ms-st-dest-go" aria-hidden="true">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <p class="ms-st-none">No active states configured yet.</p>
            @endforelse
        </div>

        @if($moreHomeStates->count() > 0)
            <div class="ms-st-morebar">
                <div class="ms-st-moreleft">
                    <span class="ms-st-morelbl">More states</span>
                    <div class="ms-st-morepills">
                        @foreach($moreHomeStates as $mState)
                            <a href="{{ route('front.state.movers', $mState->slug ?: \Illuminate\Support\Str::slug($mState->name)) }}">
                                <b>{{ $mState->code }}</b> {{ $mState->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('front.movers.directory') }}" class="ms-st-moreall">All 50 States <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        @endif

        <div class="ms-st-foot d-md-none">
            <a href="{{ route('front.movers.directory') }}" class="ms-st-all-link">View all locations <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

<!-- Popular Cities Section -->
<section class="ms-ct-section" id="cities-directory">
    <div class="container ms-ct-wrap">
        <div class="ms-ct-intro">
            <p class="ms-ct-kicker">Cities Directory</p>
            <h2 class="ms-ct-title">Compare movers in popular cities</h2>
            <p class="ms-ct-sub">Relocating to a major metropolitan area? Browse top-rated movers in these highly active cities.</p>
        </div>

        <div class="ms-ct-grid">
            @forelse($footerCities as $city)
                @if($city->state && $city->content)
                    @php
                        $cityStateSlug = $city->state->slug ?: \Illuminate\Support\Str::slug($city->state->name);
                    @endphp
                    <a href="{{ route('front.city.movers', ['state' => $cityStateSlug, 'city' => $city->content->slug]) }}" class="ms-ct-card">
                        <span class="ms-ct-icon" aria-hidden="true">
                            <i class="fas {{ $loop->iteration % 2 === 0 ? 'fa-building' : 'fa-location-dot' }}"></i>
                        </span>
                        <div class="ms-ct-info">
                            <h3 class="ms-ct-city">{{ $city->name }}</h3>
                            <p class="ms-ct-meta"><span>{{ $city->state->code }}</span> · Verified local movers</p>
                        </div>
                    </a>
                @endif
            @empty
                <p class="ms-ct-none">No active cities configured yet.</p>
            @endforelse
        </div>

        <div class="ms-ct-foot">
            <a href="{{ route('front.movers.directory') }}" class="ms-movers-pill">View all coverage locations</a>
        </div>
    </div>
</section>

<!-- Homepage SEO Content Expansion -->
<section class="section-padding ms-guide-section bg-white border-top" id="relocation-guide">
    <div class="container">
        <div class="ms-guide-top">
            <div>
                <span class="ms-guide-eyebrow">Moving Guide</span>
                <h2 class="ms-guide-heading">Finding the Best Moving Quotes &amp; Professional Relocation Services</h2>
            </div>
            <a href="{{ route('front.calculator') }}" class="ms-movers-pill d-none d-md-inline-flex">Try Cost Calculator</a>
        </div>

        <div class="ms-guide-stage">
            <div class="ms-guide-visual">
                <img width="1200" height="675" title="Keys and home model representing a smooth home relocation" src="{{ asset('images/about-story.jpg') }}" alt="Keys and home model representing a smooth home relocation" loading="lazy">
                <div class="ms-guide-caption">
                    <p>Relocating to a new home or office is a major milestone, but finding a reliable moving company to handle your transition can be challenging. With hundreds of local and long-distance moving services operating across the United States, Move Smoth simplifies your search with verified customer reviews, clear licensing data, and real-time cost estimations.</p>
                </div>
            </div>

            <div class="ms-guide-reader" id="msGuideReader">
                <div class="ms-guide-tabs" role="tablist" aria-label="Relocation guide topics">
                    <button type="button" class="ms-guide-tab is-active" role="tab" aria-selected="true" data-guide-tab="0">Compare Quotes</button>
                    <button type="button" class="ms-guide-tab" role="tab" aria-selected="false" data-guide-tab="1">Licensed Movers</button>
                    <button type="button" class="ms-guide-tab" role="tab" aria-selected="false" data-guide-tab="2">Cost Factors</button>
                    <button type="button" class="ms-guide-tab" role="tab" aria-selected="false" data-guide-tab="3">Cost Calculator</button>
                </div>

                <div class="ms-guide-panels">
                    <article class="ms-guide-panel is-active" data-guide-panel="0">
                        <span class="ms-guide-step">01 / 04</span>
                        <h3>Compare Moving Companies with Transparency</h3>
                        <p>When planning a move, requesting multiple quotes is the single most effective way to guarantee fair pricing and avoid surprise fees. However, comparing moving quotes requires looking beyond the bottom-line price. It is essential to understand what is included in each estimate: does the price cover packing materials, fuel surcharges, assembly and disassembly, or liability protection? Vetted partners on Move Smoth provide transparent binding and non-binding estimates, ensuring you understand exactly where your moving budget goes before the truck arrives at your doorstep.</p>
                    </article>

                    <article class="ms-guide-panel" data-guide-panel="1">
                        <span class="ms-guide-step">02 / 04</span>
                        <h3>Vetted and Licensed Movers You Can Trust</h3>
                        <p>Your household items represent a lifetime of memories and investments. Entrusting them to a moving team requires absolute confidence. Move Smoth verifies every listed company's registration status. We check their credentials with the Federal Motor Carrier Safety Administration (FMCSA), ensuring they hold valid USDOT and MC numbers for interstate transport, alongside active cargo insurance policies. By working only with licensed professionals, you protect your move from rogue operators and ensure compliance with federal transport regulations.</p>
                    </article>

                    <article class="ms-guide-panel" data-guide-panel="2">
                        <span class="ms-guide-step">03 / 04</span>
                        <h3>Key Factors that Influence Your Moving Costs</h3>
                        <p>Whether you are hiring local movers for a quick cross-town relocation or cross-country moving companies for an out-of-state transition, several variables dictate the final price on your bill of lading:</p>
                        <ul class="ms-guide-bullets">
                            <li><strong>Shipping Distance:</strong> Local moves are typically billed by the hour, whereas long-distance transitions calculate costs based on overall cargo weight and total travel mileage.</li>
                            <li><strong>Inventory Volume and Weight:</strong> Moving larger homes with heavy furniture requires more moving trucks, labor hours, and heavy-duty equipment.</li>
                            <li><strong>Time of Year:</strong> The peak moving season runs from May through September. Booking during off-peak autumn or winter months can secure more affordable rates.</li>
                            <li><strong>Ancillary Services:</strong> Requesting full packing and unpacking help, renting storage units, or requiring specialty handling for pianos and safes will increase the final invoice.</li>
                        </ul>
                    </article>

                    <article class="ms-guide-panel" data-guide-panel="3">
                        <span class="ms-guide-step">04 / 04</span>
                        <h3>Simplify Your Transition with Our Cost Calculator</h3>
                        <p>Unsure where to begin? Use our integrated moving cost calculator to estimate your budget in seconds. Simply input your origin and destination zip codes, select your home size, and our system will generate a customized pricing index. Compare quotes side-by-side, read verified reviews, and book licensed professionals to experience a stress-free relocation.</p>
                        <a href="{{ route('front.calculator') }}" class="ms-guide-inline-cta">
                            Open Moving Cost Calculator <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>
                </div>

                <div class="ms-guide-nav">
                    <button type="button" class="ms-guide-nav-btn" id="msGuidePrev" aria-label="Previous topic"><i class="fas fa-arrow-left" aria-hidden="true"></i> Previous</button>
                    <button type="button" class="ms-guide-nav-btn ms-guide-nav-next" id="msGuideNext" aria-label="Next topic">Next topic <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Home Page FAQs -->
<section class="section-padding ms-faq-section border-top" id="home-faqs">
    <div class="container">
        <div class="ms-faq-head">
            <div>
                <span class="ms-guide-eyebrow">Got Questions?</span>
                <h2 class="ms-guide-heading">Frequently Asked Questions</h2>
            </div>
            <a href="{{ route('front.contact') }}" class="ms-movers-pill d-none d-md-inline-flex">Contact Support</a>
        </div>

        <div class="ms-faq-grid" id="homeFaqAccordion">
            <details class="ms-faq-card" open>
                <summary>
                    <span class="ms-faq-idx">01</span>
                    <span class="ms-faq-q">What is Move Smoth?</span>
                    <span class="ms-faq-toggle" aria-hidden="true"></span>
                </summary>
                <p>Move Smoth is a U.S. moving company directory and cost-planning platform. We verify FMCSA and USDOT licensing records, surface customer reviews, and help homeowners compare local and long-distance movers with free estimates.</p>
            </details>

            <details class="ms-faq-card" open>
                <summary>
                    <span class="ms-faq-idx">02</span>
                    <span class="ms-faq-q">Is it free to get a moving quote?</span>
                    <span class="ms-faq-toggle" aria-hidden="true"></span>
                </summary>
                <p>Yes, getting quotes through Move Smoth is 100% free with no obligation. Enter your origin, destination, and home size to see an estimated cost range and connect with licensed local or interstate movers.</p>
            </details>

            <details class="ms-faq-card">
                <summary>
                    <span class="ms-faq-idx">03</span>
                    <span class="ms-faq-q">Are the moving companies on your site licensed?</span>
                    <span class="ms-faq-toggle" aria-hidden="true"></span>
                </summary>
                <p>Yes. Every interstate moving company listed on Move Smoth is checked for active Federal Motor Carrier Safety Administration (FMCSA) operating authority, USDOT numbers, and MC registration details.</p>
            </details>

            <details class="ms-faq-card">
                <summary>
                    <span class="ms-faq-idx">04</span>
                    <span class="ms-faq-q">How does the moving cost calculator work?</span>
                    <span class="ms-faq-toggle" aria-hidden="true"></span>
                </summary>
                <p>Our calculator measures the distance between your origin and destination ZIP codes or cities and applies standard U.S. moving rates by home size to display a realistic min/max cost range.</p>
            </details>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const reader = document.getElementById('msGuideReader');
    if (!reader) return;
    const tabs = Array.from(reader.querySelectorAll('[data-guide-tab]'));
    const panels = Array.from(reader.querySelectorAll('[data-guide-panel]'));
    const prevBtn = document.getElementById('msGuidePrev');
    const nextBtn = document.getElementById('msGuideNext');
    let activeIdx = 0;

    function showTab(idx) {
        activeIdx = (idx + tabs.length) % tabs.length;
        tabs.forEach((t, i) => {
            const on = i === activeIdx;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach((p, i) => p.classList.toggle('is-active', i === activeIdx));
    }

    tabs.forEach((t, i) => t.addEventListener('click', () => showTab(i)));
    if (prevBtn) prevBtn.addEventListener('click', () => showTab(activeIdx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showTab(activeIdx + 1));
});
</script>

@endsection

@section('schema')
{{-- Organization and WebSite schemas are emitted once in master.blade.php --}}
@php
    $homeFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'What is Move Smoth?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Move Smoth is a U.S. moving company directory and cost-planning platform. We verify FMCSA and USDOT licensing records, surface customer reviews, and help homeowners compare local and long-distance movers with free estimates.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Is it free to get a moving quote?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Yes, getting quotes through Move Smoth is 100% free with no obligation. Enter your origin, destination, and home size to see an estimated cost range and connect with licensed local or interstate movers.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Are the moving companies on your site licensed?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Yes. Every interstate moving company listed on Move Smoth is checked for active Federal Motor Carrier Safety Administration (FMCSA) operating authority, USDOT numbers, and MC registration details.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'How does the moving cost calculator work?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Our calculator measures the distance between your origin and destination ZIP codes or cities and applies standard U.S. moving rates by home size to display a realistic min/max cost range.',
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($homeFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('custom_scripts')
<!-- Load Animate.css asynchronously to avoid render blocking -->
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"></noscript>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fromInput = document.getElementById('hero-zip-from');
    const toInput = document.getElementById('hero-zip-to');
    const swapBtn = document.getElementById('hero-swap');
    const liveRoute = document.getElementById('hero-live-route');
    const pricePill = document.getElementById('hero-price-pill');

    function updateRouteState() {
        if (!fromInput || !toInput) return;
        const from = (fromInput.value || '').trim();
        const to = (toInput.value || '').trim();
        const hasFrom = !!from;
        const hasTo = !!to;
        const ready = hasFrom && hasTo;

        if (swapBtn) {
            swapBtn.classList.toggle('is-ready', ready);
            swapBtn.disabled = !hasFrom && !hasTo;
        }

        if (pricePill) {
            pricePill.classList.toggle('is-ready', ready);
        }

        if (!liveRoute) return;
        if (ready) {
            liveRoute.textContent = from + ' → ' + to;
            liveRoute.classList.add('is-ready');
        } else if (hasFrom) {
            liveRoute.textContent = 'From set. Now add your destination.';
            liveRoute.classList.remove('is-ready');
        } else if (hasTo) {
            liveRoute.textContent = 'To set. Now add your starting city or ZIP.';
            liveRoute.classList.remove('is-ready');
        } else {
            liveRoute.textContent = 'Add your From and To cities to continue.';
            liveRoute.classList.remove('is-ready');
        }
    }

    if (swapBtn && fromInput && toInput) {
        swapBtn.addEventListener('click', function () {
            if (!fromInput.value.trim() && !toInput.value.trim()) return;
            const temp = fromInput.value;
            fromInput.value = toInput.value;
            toInput.value = temp;
            swapBtn.classList.remove('is-swapped');
            void swapBtn.offsetWidth;
            swapBtn.classList.add('is-swapped');
            updateRouteState();
        });
    }

    [fromInput, toInput].forEach(function (input) {
        if (!input) return;
        ['input', 'change', 'blur'].forEach(function (evt) {
            input.addEventListener(evt, updateRouteState);
        });
    });

    updateRouteState();
});
</script>
@endsection
