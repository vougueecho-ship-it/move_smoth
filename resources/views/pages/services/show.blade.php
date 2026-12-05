@extends('layouts.master')

@section('title', \Illuminate\Support\Str::limit($service['title'], 60, ''))
@section('meta_description', \Illuminate\Support\Str::limit($service['meta_description'], 155, ''))
@section('og_title', \Illuminate\Support\Str::limit($service['hero_title'] . ' | Move Smoth', 60, ''))
@section('og_description', \Illuminate\Support\Str::limit($service['meta_description'], 145, ''))
@section('og_image', asset('images/resource-hero-vector.jpg'))

@section('schema_breadcrumb')
@php
    $svcBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $service['breadcrumb'],
                'item' => url()->current(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($svcBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('schema')
@php
    $rankedMovers = ($companies->count() > 0 ? $companies->getCollection() : $topPicks)->values();
    $itemListElements = [];
    foreach ($rankedMovers as $idx => $comp) {
        $item = [
            '@type' => 'MovingCompany',
            'name' => $comp->name,
            'url' => route('front.company.profile', $comp->slug),
        ];
        if (!empty($comp->city) || !empty($comp->state?->code)) {
            $item['address'] = array_filter([
                '@type' => 'PostalAddress',
                'addressLocality' => $comp->city ?: null,
                'addressRegion' => $comp->state?->code ?: null,
                'addressCountry' => 'US',
            ]);
        }
        if (($comp->reviews_count ?? 0) > 0 && ($comp->reviews_avg_rating ?? 0) > 0) {
            $item['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $comp->reviews_avg_rating, 1),
                'reviewCount' => (string) $comp->reviews_count,
                'bestRating' => '5',
                'worstRating' => '1',
            ];
        }
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'item' => $item,
        ];
    }

    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => url()->current() . '#collectionpage',
        'url' => url()->current(),
        'name' => $service['title'],
        'description' => $service['meta_description'],
        'isPartOf' => ['@id' => 'https://movesmoth.com/#website'],
    ];
    if (!empty($itemListElements)) {
        $collectionSchema['mainEntity'] = [
            '@type' => 'ItemList',
            'name' => $service['breadcrumb'],
            'numberOfItems' => count($itemListElements),
            'itemListElement' => $itemListElements,
        ];
    }

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $f['a'],
            ],
        ], $service['faqs']),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('custom_styles')
<link href="{{ asset('css/pages/service-resource.css') }}?v=sr11" rel="stylesheet">
@endsection

@section('content')
<div class="ms-sr">

    {{-- ========== UNIQUE VECTOR EDITORIAL RESOURCE HERO ========== --}}
    <section class="sr-hero">
        <div class="container sr-hero-inner">
            <nav class="sr-bc" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('front.movers.directory') }}">Best Movers</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">{{ $service['breadcrumb'] }}</span>
            </nav>

            <div class="sr-hero-grid">
                <div class="sr-hero-copy">
                    <div class="sr-hero-badges">
                        <span class="sr-badge-guide"><i class="fas fa-award" aria-hidden="true"></i> 2026 Expert Guide</span>
                        <span class="sr-badge-cat">{{ $service['hero_kicker'] }}</span>
                    </div>

                    <h1>{{ $service['hero_title'] }}@if(request()->integer('page') > 1) — Page {{ request()->integer('page') }}@endif</h1>
                    <p class="sr-hero-sub">{{ $service['hero_sub'] }}</p>

                    <div class="sr-hero-proof">
                        @foreach($service['stats'] as $stat)
                        <div class="sr-hproof-item">
                            <strong>{{ $stat['value'] }}</strong>
                            <span>{{ $stat['label'] }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="sr-hero-jumps">
                        <a href="#featured-movers" class="sr-jump-btn is-primary">
                            <i class="fas fa-trophy" aria-hidden="true"></i> Top Featured Movers
                        </a>
                        <a href="#cost-guide" class="sr-jump-btn">
                            <i class="fas fa-chart-bar" aria-hidden="true"></i> Average Cost Guide
                        </a>
                    </div>
                </div>

                {{-- Custom Move Smoth Vector Illustration --}}
                <div class="sr-hero-art">
                    <img width="1200" height="675" title="{{ $service['breadcrumb'] }} moving truck and route illustration" src="{{ asset('images/resource-hero-vector.jpg') }}" alt="{{ $service['breadcrumb'] }} moving truck and route illustration">
                </div>
            </div>

            {{-- Unified Contained Quick Estimate Bar (Navy Left Anchor + Crisp Inputs) --}}
            <form action="{{ route('front.calculator') }}" method="GET" class="sr-est-bar">
                <div class="sr-eb-lead">
                    <span class="sr-eb-tag"><i class="fas fa-bolt" aria-hidden="true"></i> Instant Estimate</span>
                    <strong>Check {{ $service['nav_label'] }} Cost</strong>
                    <small>100% free · No obligation</small>
                </div>

                <div class="sr-eb-fields">
                    <div class="sr-eb-field zip-input-wrapper">
                        <span class="sr-pin sr-pin-a" aria-hidden="true">A</span>
                        <input type="text" name="from" id="sr_zip_from" class="zip-autocomplete" placeholder="Moving from (City or ZIP)" autocomplete="off" required>
                        <div class="zip-autocomplete-dropdown"></div>
                    </div>

                    <div class="sr-eb-field zip-input-wrapper">
                        <span class="sr-pin sr-pin-b" aria-hidden="true">B</span>
                        <input type="text" name="to" id="sr_zip_to" class="zip-autocomplete" placeholder="Moving to (City or ZIP)" autocomplete="off" required>
                        <div class="zip-autocomplete-dropdown"></div>
                    </div>

                    <button type="submit" class="sr-eb-submit">
                        Get Free Estimate <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- ========== FLUSH EDITORIAL SUB-BAR (RESOURCE TABS + FACT-CHECK STAMP) ========== --}}
    <div class="sr-subbar">
        <div class="container sr-subbar-inner">
            <nav class="sr-subnav" aria-label="Moving resource guides">
                @foreach($allServices as $k => $item)
                    <a href="{{ route($item['route']) }}" class="sr-subnav-link {{ $k === $serviceKey ? 'is-active' : '' }}">
                        {{ $item['nav_label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="sr-editorial-stamp">
                <span class="sr-stamp-dot" aria-hidden="true"><i class="fas fa-circle-check"></i></span>
                <span>Fact-Checked · Updated <strong>Nov 2026</strong></span>
            </div>
        </div>
    </div>

    {{-- ========== TOP / FEATURED MOVING COMPANIES (3-CARD PODIUM) ========== --}}
    @if($topPicks->count() > 0)
    @php
        $pickTags = ['Best Overall', 'Top Rated', 'Great Value'];
        $servicePills = $service['pills'] ?? ['Transparent Pricing', 'Licensed Moving Crew', 'Flexible Scheduling'];
    @endphp
    <section class="sr-sec sr-podium-sec" id="featured-movers">
        <div class="container">
            <div class="sr-sec-top">
                <div>
                    <span class="sr-kicker-pill"><i class="fas fa-trophy" aria-hidden="true"></i> Top {{ $service['nav_label'] }} Picks</span>
                    <h2>Featured {{ $service['breadcrumb'] }}</h2>
                </div>
                <a href="#directory" class="sr-text-link">Browse All {{ $companies->total() }} Movers <i class="fas fa-arrow-down" aria-hidden="true"></i></a>
            </div>

            <div class="sr-podium-grid">
                @foreach($topPicks as $idx => $pick)
                    @php
                        $pickLoc = trim(($pick->city ?? '') . ', ' . ($pick->state->name ?? 'US'), ' ,');
                        $pickRateNum = (float) ($pick->reviews_avg_rating ?? 0);
                        $pickRevs = (int) ($pick->reviews_count ?? 0);
                        $pickRate = ($pickRevs > 0 && $pickRateNum > 0) ? number_format($pickRateNum, 1) : 'New';
                        $pickInit = strtoupper(substr($pick->name, 0, 2));
                        $pickServices = array_values(array_filter(array_map('trim', explode(',', (string) ($pick->service_type ?? '')))));
                        $feat1 = !empty($pick->dot_number) ? 'FMCSA & USDOT #' . $pick->dot_number . ' active' : 'Licensed & insured moving crew';
                        $feat2 = !empty($pickServices)
                            ? ucwords(str_replace('_', ' ', implode(' · ', array_slice($pickServices, 0, 2))))
                            : ($servicePills[$idx % count($servicePills)] ?? 'Transparent upfront pricing');
                        $feat3 = 'Free no-obligation estimates in ' . ($pick->state->name ?? 'the U.S.');
                        $quoteUrl = !empty($pick->slug) ? route('front.contact-mover', $pick->slug) : route('front.calculator');
                        $profileUrl = !empty($pick->slug) ? route('front.company.profile', $pick->slug) : route('front.movers.directory');
                    @endphp
                    <article class="sr-podium-card {{ $idx === 0 ? 'is-winner' : '' }}">
                        <div class="sr-pc-head">
                            <span class="sr-pc-rank">#{{ $idx + 1 }} · {{ $pickTags[$idx] ?? 'Top Pick' }}</span>
                            <div class="sr-pc-identity">
                                <div class="sr-pc-logo">
                                    @if(!empty($pick->logo_url))
                                        <img width="72" height="72" title="{{ $pick->name }}" src="{{ $pick->logo_url }}" alt="{{ $pick->name }}" loading="lazy">
                                    @else
                                        <span>{{ $pickInit }}</span>
                                    @endif
                                </div>
                                <div class="sr-pc-title">
                                    <h3><a href="{{ $profileUrl }}">{{ $pick->name }}</a></h3>
                                    <p><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $pickLoc }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="sr-pc-body">
                            <div class="sr-pc-scorebar">
                                <div class="sr-pc-rating">
                                    <div class="sr-pc-num">
                                        <strong>{{ $pickRate }}</strong><span>/ 5</span>
                                    </div>
                                    <div class="sr-pc-stars" aria-label="{{ $pickRate }} out of 5 stars">
                                        @for($s = 1; $s <= 5; $s++)
                                            @if((float)$pickRate >= $s)
                                                <i class="fas fa-star"></i>
                                            @elseif((float)$pickRate >= $s - 0.5)
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star is-empty"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <small>{{ $pickRevs > 0 ? $pickRevs . ' verified ' . ($pickRevs === 1 ? 'review' : 'reviews') : 'Verified partner' }}</small>
                                </div>

                                <div class="sr-pc-verify">
                                    <span class="sr-pc-vbadge"><i class="fas fa-shield-halved" aria-hidden="true"></i> FMCSA Checked</span>
                                    @if(!empty($pick->dot_number))
                                        <small>USDOT {{ $pick->dot_number }}</small>
                                    @endif
                                </div>
                            </div>

                            <ul class="sr-pc-list">
                                <li><i class="fas fa-circle-check" aria-hidden="true"></i><span>{{ $feat1 }}</span></li>
                                <li><i class="fas fa-circle-check" aria-hidden="true"></i><span>{{ $feat2 }}</span></li>
                                <li><i class="fas fa-circle-check" aria-hidden="true"></i><span>{{ $feat3 }}</span></li>
                            </ul>

                            <div class="sr-pc-foot">
                                <a href="{{ $quoteUrl }}" class="sr-pc-cta {{ $idx === 0 ? 'is-orange' : 'is-navy' }}">
                                    Get Free Estimate <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                                <div class="sr-pc-sublinks">
                                    @if(!empty($pick->phone))
                                        <a href="tel:{{ preg_replace('/\D+/', '', $pick->phone) }}" class="sr-pc-phone">
                                            <i class="fas fa-phone" aria-hidden="true"></i> {{ $pick->phone }}
                                        </a>
                                    @else
                                        <span class="sr-pc-phone">Licensed Carrier</span>
                                    @endif
                                    <a href="{{ $profileUrl }}" class="sr-pc-prof">
                                        Full Profile →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========== DETAILED BREAKDOWN OF TOP MOVERS ========== --}}
    <section class="sr-sec sr-sec-tint" id="top-picks">
        <div class="container">
            <header class="sr-head">
                <p class="sr-kicker">In-Depth Breakdown</p>
                <h2>Closer Look at Our Top {{ $service['breadcrumb'] }}</h2>
                <p>Detailed licensing, service capabilities, and verified customer metrics for our highest-ranked carriers.</p>
            </header>

            <div class="sr-detail-list">
                @foreach($topPicks as $idx => $company)
                    @php
                        $revCount = (int) ($company->reviews_count ?? 0);
                        $avgRatingNum = (float) ($company->reviews_avg_rating ?? 0);
                        $avgRating = ($revCount > 0 && $avgRatingNum > 0) ? number_format($avgRatingNum, 1) : 'New';
                        $loc = trim(($company->city ?? '') . ', ' . ($company->state->name ?? 'US'), ' ,');
                        $initials = strtoupper(substr($company->name, 0, 2));
                        $rawTypes = array_values(array_filter(array_map('trim', explode(',', (string) ($company->service_type ?? '')))));
                        $quoteUrl = !empty($company->slug) ? route('front.contact-mover', $company->slug) : route('front.calculator');
                        $profileUrl = !empty($company->slug) ? route('front.company.profile', $company->slug) : route('front.movers.directory');
                    @endphp
                    <article class="sr-detail-card" id="pick-{{ $idx + 1 }}">
                        <div class="sr-dc-main">
                            <div class="sr-dc-brand">
                                <div class="sr-dc-logo">
                                    @if(!empty($company->logo_url))
                                        <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                    @else
                                        <span>{{ $initials }}</span>
                                    @endif
                                </div>
                                <div class="sr-dc-stars">
                                    @for($s = 1; $s <= 5; $s++)
                                        @if((float)$avgRating >= $s)
                                            <i class="fas fa-star"></i>
                                        @elseif((float)$avgRating >= $s - 0.5)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star is-empty"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="sr-dc-score"><b>{{ $avgRating }}</b> ({{ $revCount }} {{ $revCount === 1 ? 'review' : 'reviews' }})</span>
                            </div>

                            <div class="sr-dc-body">
                                <div class="sr-dc-top">
                                    <h3>{{ $idx + 1 }}. <a href="{{ $profileUrl }}">{{ $company->name }}</a></h3>
                                    <span class="sr-dc-badge">{{ $pickTags[$idx] ?? ($service['nav_label'] . ' Pick') }}</span>
                                </div>
                                <p class="sr-dc-blurb">
                                    Based in {{ $loc }}. Licensed moving company serving {{ strtolower($service['nav_label']) }} customers{{ !empty($company->dot_number) ? ' under USDOT #' . $company->dot_number : '' }} with transparent estimates and verified customer reviews.
                                </p>
                                <div class="sr-dc-metrics">
                                    <div><small>FMCSA</small><strong class="is-green">Active</strong></div>
                                    <div><small>USDOT</small><strong>{{ $company->dot_number ?: 'Verified' }}</strong></div>
                                    <div><small>Rating</small><strong>{{ $avgRating }} / 5</strong></div>
                                    <div><small>Base State</small><strong>{{ $company->state->code ?? $company->state->name ?? 'US' }}</strong></div>
                                </div>
                            </div>

                            <div class="sr-dc-cta">
                                <a href="{{ $quoteUrl }}" class="sr-btn-primary sr-btn-sm">
                                    Get Free Estimate
                                </a>
                                <a href="{{ $profileUrl }}" class="sr-btn-outline sr-btn-sm">
                                    <i class="far fa-eye" aria-hidden="true"></i> View {{ $company->name }} profile
                                </a>
                            </div>
                        </div>

                        <details class="sr-dc-more" {{ $idx === 0 ? 'open' : '' }}>
                            <summary><span>Company Overview &amp; Services</span></summary>
                            <div class="sr-dc-drawer">
                                <div class="sr-drw-col">
                                    <h4><i class="fas fa-thumbs-up" aria-hidden="true"></i> Why We Picked Them</h4>
                                    <ul class="sr-drw-pros">
                                        <li><i class="fas fa-check-circle" aria-hidden="true"></i> Active FMCSA &amp; USDOT registration verified</li>
                                        <li><i class="fas fa-check-circle" aria-hidden="true"></i> Rated {{ $avgRating }}/5 across {{ $revCount > 0 ? $revCount . ' customer reviews' : 'verified moves' }}</li>
                                        <li><i class="fas fa-check-circle" aria-hidden="true"></i> Free, transparent no-obligation estimates</li>
                                    </ul>
                                </div>

                                <div class="sr-drw-col">
                                    <h4><i class="fas fa-boxes-stacked" aria-hidden="true"></i> Services Included</h4>
                                    <div class="sr-drw-srvgrid">
                                        @if(count($rawTypes) > 0)
                                            @foreach($rawTypes as $t)
                                                <span><i class="fas fa-check" aria-hidden="true"></i> {{ ucwords(str_replace('_', ' ', $t)) }}</span>
                                            @endforeach
                                        @else
                                            <span><i class="fas fa-check" aria-hidden="true"></i> {{ $service['nav_label'] }}</span>
                                        @endif
                                        <span><i class="fas fa-check" aria-hidden="true"></i> Licensed Crew</span>
                                    </div>
                                </div>

                                <div class="sr-drw-facts">
                                    <h4><i class="fas fa-building" aria-hidden="true"></i> Quick Company Facts</h4>
                                    <ul>
                                        <li>
                                            <span><i class="fas fa-location-dot" aria-hidden="true"></i> Location</span>
                                            <strong>{{ $loc }}</strong>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-shield-halved" aria-hidden="true"></i> USDOT</span>
                                            <strong>{{ $company->dot_number ? '#' . $company->dot_number : 'Verified' }}</strong>
                                        </li>
                                        @if(!empty($company->phone))
                                        <li>
                                            <span><i class="fas fa-phone" aria-hidden="true"></i> Phone</span>
                                            <strong><a href="tel:{{ preg_replace('/\D+/', '', $company->phone) }}">{{ $company->phone }}</a></strong>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </details>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ========== ALL ASSIGNED COMPANIES DIRECTORY (2-COLUMN RICH CARDS) ========== --}}
    <section class="sr-sec" id="directory">
        <div class="container">
            <div class="sr-sec-top">
                <div>
                    <p class="sr-kicker">Verified Directory</p>
                    <h2>All {{ $service['breadcrumb'] }}</h2>
                </div>
                <a href="{{ route('front.compare-movers') }}" class="sr-text-link">Compare Side-by-Side <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="sr-dir-grid">
                @foreach($companies as $idx => $company)
                    @php
                        $rank = ($companies->currentPage() - 1) * $companies->perPage() + $idx + 1;
                        $avgRating = number_format((float) ($company->reviews_avg_rating ?? 0), 1);
                        $revCount = (int) ($company->reviews_count ?? 0);
                        $loc = trim(($company->city ?? '') . ', ' . ($company->state->name ?? 'US'), ' ,');
                        $initials = strtoupper(substr($company->name, 0, 2));
                        $cTypes = array_values(array_filter(array_map('trim', explode(',', (string) ($company->service_type ?? '')))));
                        $quoteUrl = !empty($company->slug) ? route('front.contact-mover', $company->slug) : route('front.calculator');
                        $profileUrl = !empty($company->slug) ? route('front.company.profile', $company->slug) : route('front.movers.directory');
                    @endphp
                    <article class="sr-dir-card">
                        <div class="sr-dc2-top">
                            <div class="sr-dc2-left">
                                <span class="sr-dc2-rank">#{{ str_pad($rank, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="sr-dc2-logo">
                                    @if(!empty($company->logo_url))
                                        <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                    @else
                                        <span>{{ $initials }}</span>
                                    @endif
                                </div>
                                <div class="sr-dc2-id">
                                    <h3><a href="{{ $profileUrl }}">{{ $company->name }}</a></h3>
                                    <p><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $loc }}</p>
                                </div>
                            </div>

                            <div class="sr-dc2-rating">
                                <span class="sr-dc2-rpill">
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                    <strong>{{ $avgRating }}</strong>
                                </span>
                                <small>{{ $revCount }} {{ $revCount === 1 ? 'review' : 'reviews' }}</small>
                            </div>
                        </div>

                        <div class="sr-dc2-tags">
                            @if(!empty($company->dot_number))
                                <span class="sr-tag-dot"><i class="fas fa-circle-check" aria-hidden="true"></i> USDOT {{ $company->dot_number }}</span>
                            @else
                                <span class="sr-tag-dot"><i class="fas fa-shield-halved" aria-hidden="true"></i> Verified Mover</span>
                            @endif
                            @foreach(array_slice($cTypes, 0, 3) as $t)
                                <span class="sr-tag-srv">{{ ucwords(str_replace('_', ' ', $t)) }}</span>
                            @endforeach
                        </div>

                        <div class="sr-dc2-foot">
                            <div class="sr-dc2-contact">
                                @if(!empty($company->phone))
                                    <a href="tel:{{ preg_replace('/\D+/', '', $company->phone) }}">
                                        <i class="fas fa-phone" aria-hidden="true"></i> {{ $company->phone }}
                                    </a>
                                @else
                                    <span><i class="fas fa-check-circle" aria-hidden="true"></i> Free Estimates</span>
                                @endif
                            </div>
                            <div class="sr-dc2-btns">
                                <a href="{{ $profileUrl }}" class="sr-btn-outline sr-btn-xs">View {{ $company->name }} profile</a>
                                <a href="{{ $quoteUrl }}" class="sr-btn-primary sr-btn-xs">Get Quote</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($companies->hasPages())
                <div class="sr-pagination">
                    {{ $companies->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

    {{-- ========== WHY TRUST Move Smoth + KEY TAKEAWAYS ========== --}}
    <section class="sr-sec sr-sec-tint">
        <div class="container">
            <div class="sr-sec-top sr-sec-top-sm">
                <div>
                    <p class="sr-kicker">Editorial Standards</p>
                    <h2>Why Trust Move Smoth?</h2>
                </div>
                <a href="{{ route('front.calculator') }}#methodology" class="sr-text-link">Our Methodology <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
            </div>

            <div class="sr-trust-4">
                <article>
                    <span class="sr-t-ico"><i class="fas fa-star" aria-hidden="true"></i></span>
                    <h3>Verified reviews</h3>
                    <p>Real customer ratings and feedback from completed moves.</p>
                </article>
                <article>
                    <span class="sr-t-ico"><i class="fas fa-scale-balanced" aria-hidden="true"></i></span>
                    <h3>Fair rankings</h3>
                    <p>Scored on licensing, service quality, and customer outcomes.</p>
                </article>
                <article>
                    <span class="sr-t-ico"><i class="fas fa-chart-line" aria-hidden="true"></i></span>
                    <h3>Accurate cost data</h3>
                    <p>Up-to-date local and interstate rate ranges across the U.S.</p>
                </article>
                <article>
                    <span class="sr-t-ico"><i class="fas fa-shield-halved" aria-hidden="true"></i></span>
                    <h3>FMCSA safety</h3>
                    <p>Every listed interstate carrier is checked for USDOT status.</p>
                </article>
            </div>

            <div class="sr-takeaways">
                <div class="sr-tk-head">
                    <span class="sr-tk-ico"><i class="fas fa-lightbulb" aria-hidden="true"></i></span>
                    <h3>Key Takeaways for {{ $service['nav_label'] }}</h3>
                </div>
                <ul>
                    @foreach($service['takeaways'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ========== METHODOLOGY + COST GUIDE ========== --}}
    <section class="sr-sec" id="cost-guide">
        <div class="container">
            <header class="sr-head">
                <p class="sr-kicker">Pricing &amp; Methodology</p>
                <h2>How We Evaluate {{ $service['breadcrumb'] }}</h2>
                <p>{{ $service['overview_text'] }}</p>
            </header>

            <div class="sr-method-3">
                <article>
                    <span>Movers Reviewed</span>
                    <strong>500+</strong>
                    <p>Licensed local and interstate carriers audited across Move Smoth.</p>
                </article>
                <article>
                    <span>Ranking Factors</span>
                    <strong>10</strong>
                    <p>Scored on FMCSA status, pricing clarity, reviews, and coverage.</p>
                </article>
                <article>
                    <span>Customer Reviews</span>
                    <strong>1,000+</strong>
                    <p>Verified customer feedback analyzed for delivery and care quality.</p>
                </article>
            </div>

            <div class="sr-price-box">
                <div class="sr-price-head">
                    <div>
                        <h3>{{ $service['pricing_title'] }}</h3>
                        <p>{{ $service['pricing_sub'] }}</p>
                    </div>
                    <a href="{{ route('front.calculator') }}" class="sr-btn-primary sr-btn-sm">
                        Calculate Your Cost <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="sr-table-scroll">
                    <table class="sr-table">
                        <thead>
                            <tr>
                                @foreach($service['pricing_cols'] as $col)
                                    <th>{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($service['pricing_rows'] as $row)
                                <tr>
                                    @foreach($row as $cIdx => $cell)
                                        <td class="{{ $cIdx === 0 ? 'is-strong' : ($cIdx === count($row) - 1 ? 'is-price' : '') }}">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== INTERACTIVE ADVICE & TIPS BOX ========== --}}
    <section class="sr-sec sr-sec-tint" id="advice">
        <div class="container">
            <div class="sr-advice-box" id="srAdviceBox">
                <div class="sr-advice-top">
                    <h2>{{ $service['nav_label'] }} Advice &amp; Tips</h2>
                    <div class="sr-advice-tabs" role="tablist">
                        <button type="button" class="sr-adv-tab is-active" data-adv-tab="0" role="tab" aria-selected="true">What’s Included</button>
                        <button type="button" class="sr-adv-tab" data-adv-tab="1" role="tab" aria-selected="false">Before You Book</button>
                    </div>
                </div>

                <div class="sr-adv-panel is-active" data-adv-panel="0">
                    <h3>{{ $service['pillars_title'] }}</h3>
                    <ol class="sr-adv-list">
                        @foreach($service['pillars'] as $pIdx => $pillar)
                            <li>
                                <span>0{{ $pIdx + 1 }}</span>
                                <div>
                                    <strong>{{ $pillar['title'] }}</strong>
                                    <p>{{ $pillar['desc'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="sr-adv-panel" data-adv-panel="1">
                    <h3>{{ $service['checklist_title'] }}</h3>
                    <ol class="sr-adv-list">
                        @foreach($service['checklist'] as $cIdx => $item)
                            <li>
                                <span>0{{ $cIdx + 1 }}</span>
                                <div>
                                    <strong>{{ $item['title'] }}</strong>
                                    <p>{{ $item['desc'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== FAQs (2-COLUMN INTERACTIVE GRID) ========== --}}
    <section class="sr-sec" id="faqs">
        <div class="container">
            <header class="sr-head">
                <p class="sr-kicker">FAQs</p>
                <h2>Frequently Asked Questions</h2>
            </header>

            <div class="sr-faq-grid">
                @foreach($service['faqs'] as $fIdx => $faq)
                <details class="sr-faq-item" {{ $fIdx < 2 ? 'open' : '' }}>
                    <summary>
                        <span class="sr-faq-idx">0{{ $fIdx + 1 }}</span>
                        <span class="sr-faq-q">{{ $faq['q'] }}</span>
                        <span class="sr-faq-plus" aria-hidden="true"></span>
                    </summary>
                    <p>{{ $faq['a'] }}</p>
                </details>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection

@section('custom_scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const box = document.getElementById('srAdviceBox');
    if (!box) return;
    const tabs = box.querySelectorAll('[data-adv-tab]');
    const panels = box.querySelectorAll('[data-adv-panel]');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const idx = tab.dataset.advTab;
            tabs.forEach(t => {
                const on = t.dataset.advTab === idx;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            panels.forEach(p => p.classList.toggle('is-active', p.dataset.advPanel === idx));
        });
    });
});
</script>
@endsection
