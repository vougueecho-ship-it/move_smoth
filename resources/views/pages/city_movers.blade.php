@extends('layouts.master')

@php
    $stateSlug = $stateModel->slug ?: \Illuminate\Support\Str::slug($stateModel->name);
    $realMoverCount = $companies->total();
    $ratedInCity = $companies->getCollection()->filter(fn($c) => ($c->reviews_count ?? 0) > 0 && ($c->reviews_avg_rating ?? 0) > 0);
    $realAvgRating = $ratedInCity->count() > 0 ? number_format((float) $ratedInCity->avg('reviews_avg_rating'), 1) : null;
    $cityMetaTitle = $cityModel->content->meta_title ?: ('Best Movers in ' . $cityName . ', ' . strtoupper($stateModel->code) . ' | Move Smoth');
    $cityMetaDesc = $cityModel->content->meta_description ?: ('Compare licensed local and interstate movers in ' . $cityName . ', ' . strtoupper($stateModel->code) . '. Check USDOT records and get free quotes on Move Smoth.');
@endphp

@section('title', \Illuminate\Support\Str::limit($cityMetaTitle, 60, ''))
@section('meta_description', \Illuminate\Support\Str::limit($cityMetaDesc, 155, ''))
@section('og_title', \Illuminate\Support\Str::limit('Movers in ' . $cityName . ', ' . strtoupper($stateModel->code) . ' | Move Smoth', 60, ''))
@section('og_description', \Illuminate\Support\Str::limit($cityMetaDesc, 145, ''))
@section('og_image', asset('images/movers-directory-vector.jpg'))

@section('schema_breadcrumb')
@php
    $cityBreadcrumb = [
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
                'name' => 'Movers',
                'item' => route('front.movers.directory'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $stateName . ' Movers',
                'item' => route('front.state.movers', $stateSlug),
            ],
            [
                '@type' => 'ListItem',
                'position' => 4,
                'name' => 'Movers in ' . $cityName,
                'item' => url()->current(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($cityBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('schema')
@php
    $cleanText = fn(?string $t) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $t), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

    $cityItemListElements = [];
    foreach ($companies as $index => $company) {
        $item = [
            '@type' => 'MovingCompany',
            'name' => $company->name,
            'url' => route('front.company.profile', $company->slug),
        ];
        if (!empty($company->city) || !empty($stateModel->code)) {
            $item['address'] = array_filter([
                '@type' => 'PostalAddress',
                'addressLocality' => $company->city ?: $cityName,
                'addressRegion' => $stateModel->code,
                'addressCountry' => 'US',
            ]);
        }
        if (($company->reviews_count ?? 0) > 0 && ($company->reviews_avg_rating ?? 0) > 0) {
            $item['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $company->reviews_avg_rating, 1),
                'reviewCount' => (string) $company->reviews_count,
                'bestRating' => '5',
                'worstRating' => '1',
            ];
        }
        $cityItemListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => $item,
        ];
    }

    $cityCollectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => url()->current() . '#collectionpage',
        'url' => url()->current(),
        'name' => 'Moving Companies in ' . $cityName . ', ' . strtoupper($stateModel->code),
        'description' => $cityMetaDesc,
        'isPartOf' => ['@id' => 'https://movesmoth.com/#website'],
        'about' => [
            '@type' => 'AdministrativeArea',
            'name' => $cityName . ', ' . $stateModel->code,
        ],
    ];
    if (!empty($cityItemListElements)) {
        $cityCollectionSchema['mainEntity'] = [
            '@type' => 'ItemList',
            'name' => 'Top Movers in ' . $cityName,
            'numberOfItems' => count($cityItemListElements),
            'itemListElement' => $cityItemListElements,
        ];
    }

    if (\Illuminate\Support\Facades\Schema::hasTable('city_faqs') && $cityModel->faqs->count() > 0) {
        $cityFaqItems = $cityModel->faqs->map(fn($faq) => [
            '@type' => 'Question',
            'name' => $cleanText($faq->question),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $cleanText($faq->answer),
            ],
        ])->values()->all();
    } else {
        $cityFaqItems = [
            [
                '@type' => 'Question',
                'name' => 'How much do movers cost in ' . $cityName . '?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Local moves in ' . $cityName . ' typically cost between $400 and $1,500 depending on home size. Long-distance relocations range from $2,500 to $6,000+ based on shipment weight and mileage.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Are movers in ' . $cityName . ' licensed?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Yes. All interstate movers listed on Move Smoth hold active USDOT numbers and FMCSA registrations with verified insurance.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'How do I get a moving quote in ' . $cityName . '?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Use the free Moving Cost Calculator on this page to get an instant estimate based on your move details.',
                ],
            ],
        ];
    }

    $cityFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $cityFaqItems,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($cityCollectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($cityFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/city_movers.css') }}?v=cty7" rel="stylesheet">
@endsection

@section('content')
@php
    $cityHeading = !empty($cityModel->content->heading)
        ? $cityModel->content->heading
        : 'Best Movers in ' . $cityName . ', ' . strtoupper($stateModel->code);
@endphp

<div class="ms-cty">

    {{-- ====================== UNIQUE CITY PHOTO-SPLIT EDITORIAL HERO ====================== --}}
    <section class="cty-hero">
        <div class="container">
            <nav class="cty-bc" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('front.movers.directory') }}">Movers</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('front.state.movers', $stateSlug) }}">{{ $stateName }}</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">{{ $cityName }}</span>
            </nav>

            <div class="cty-hero-grid">
                <div class="cty-hero-copy">
                    <div class="cty-hero-pills">
                        <span class="cty-pill-loc"><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $cityName }}, {{ strtoupper($stateModel->code) }}</span>
                        <span class="cty-pill-ver"><i class="fas fa-shield-halved" aria-hidden="true"></i> FMCSA Checked · 2026</span>
                    </div>

                    <h1>{{ $cityHeading }}@if(request()->integer('page') > 1) — Page {{ request()->integer('page') }}@endif</h1>
                    <p class="cty-hero-sub">
                        Compare top-rated local and interstate moving companies serving {{ $cityName }}. Review verified ratings, active USDOT licenses, and get free written estimates.
                    </p>

                    {{-- Quick Inline Route Bar (jumps straight to calculator with values) --}}
                    <form action="{{ route('front.calculator') }}" method="GET" class="cty-quick-form">
                        <div class="cty-qf-field zip-input-wrapper">
                            <i class="fas fa-box-open" aria-hidden="true"></i>
                            <input type="text" name="from" class="zip-autocomplete" placeholder="From ({{ $cityName }} or ZIP)" autocomplete="off" required>
                            <div class="zip-autocomplete-dropdown"></div>
                        </div>
                        <span class="cty-qf-div" aria-hidden="true"></span>
                        <div class="cty-qf-field zip-input-wrapper">
                            <i class="fas fa-truck-fast" aria-hidden="true"></i>
                            <input type="text" name="to" class="zip-autocomplete" placeholder="Moving to (City or ZIP)" autocomplete="off" required>
                            <div class="zip-autocomplete-dropdown"></div>
                        </div>
                        <button type="submit" class="cty-qf-btn">
                            Check Cost <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </button>
                    </form>

                    <div class="cty-hero-trust">
                        @if($realMoverCount > 0)
                            <span><i class="fas fa-circle-check" aria-hidden="true"></i> {{ $realMoverCount }} Verified {{ $realMoverCount === 1 ? 'Mover' : 'Movers' }}</span>
                            @if($realAvgRating)
                                <span><i class="fas fa-star" aria-hidden="true"></i> {{ $realAvgRating }} / 5 Verified Rating</span>
                            @endif
                        @else
                            <span><i class="fas fa-shield-halved" aria-hidden="true"></i> FMCSA Screened Network</span>
                        @endif
                        <span><i class="fas fa-lock" aria-hidden="true"></i> 100% Free Quotes</span>
                    </div>
                </div>

                {{-- Right: Editorial Photo Showcase + Local Snapshot Card --}}
                <div class="cty-hero-visual">
                    <div class="cty-photo-frame">
                        <img width="1200" height="675" title="Licensed movers serving {{ $cityName }}, {{ $stateName }}" src="{{ asset('images/ms-hero-movers.jpg') }}" alt="Licensed movers serving {{ $cityName }}, {{ $stateName }}">
                        <div class="cty-snap-card">
                            <div class="cty-snap-head">
                                <span><i class="fas fa-city" aria-hidden="true"></i> {{ $cityName }} Snapshot</span>
                                <b>{{ strtoupper($stateModel->code) }}</b>
                            </div>
                            <div class="cty-snap-nums">
                                <div>
                                    <small>Avg. Local Rate</small>
                                    <strong>$110–$180/hr</strong>
                                </div>
                                <div>
                                    <small>{{ $realMoverCount > 0 ? 'Verified Movers' : 'Directory Status' }}</small>
                                    <strong>{{ $realMoverCount > 0 ? ($realMoverCount . ' ' . ($realMoverCount === 1 ? 'Carrier' : 'Carriers')) : 'Free Quotes' }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ====================== 70/30 EDITORIAL HUB + STICKY SIDEBAR ====================== --}}
    <section class="cty-hub">
        <div class="container">
            <div class="cty-hub-grid">

                {{-- ========== MAIN LEFT EDITORIAL COLUMN (70%) ========== --}}
                <div class="cty-main">

                    {{-- 1. TOP MOVERS HORIZONTAL SPOTLIGHT CARDS --}}
                    @if($topMovers->count() > 0)
                    <div class="cty-block" id="top-movers">
                        <div class="cty-block-head">
                            <div>
                                <span class="cty-kicker"><i class="fas fa-trophy" aria-hidden="true"></i> Editor’s Top Picks</span>
                                <h2>Top {{ $topMovers->count() }} Movers in {{ $cityName }}</h2>
                            </div>
                            <a href="{{ route('front.compare-movers') }}" class="cty-link">Compare Side-by-Side →</a>
                        </div>

                        <div class="cty-spot-list">
                            @foreach($topMovers as $index => $company)
                                @php
                                    $badges = ['Best Overall', 'Top Rated', 'Best Value'];
                                    $badge = $company->mover_badge ?: $badges[$index % count($badges)];
                                    $highlights = [
                                        ['Nationwide Network', 'Satisfaction Guarantee', 'Dedicated Support'],
                                        ['Deep Local Experience', 'Competitive Flat Rates', 'Safe Appliance Care'],
                                        ['Transparent Pricing', 'Vetted & Bonded Crew', 'Flexible Scheduling']
                                    ];
                                    $hl = [
                                        $company->mover_heading_1 ?: $highlights[$index % count($highlights)][0],
                                        $company->mover_heading_2 ?: $highlights[$index % count($highlights)][1],
                                        $company->mover_heading_3 ?: $highlights[$index % count($highlights)][2],
                                    ];
                                    $ratingVal = number_format((float)($company->reviews_avg_rating ?? 0), 1);
                                @endphp
                                <article class="cty-spot-card {{ $index === 0 ? 'is-top' : '' }}">
                                    <div class="cty-sc-left">
                                        <span class="cty-sc-num">#{{ $index + 1 }}</span>
                                        <div class="cty-sc-logo">
                                            @if(!empty($company->logo_url))
                                                <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                            @elseif(!empty($company->logo))
                                                <img title="{{ $company->name }}" width="72" height="72" src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" loading="lazy">
                                            @else
                                                <span>{{ strtoupper(substr($company->name, 0, 2)) }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="cty-sc-mid">
                                        <div class="cty-sc-title">
                                            <h3><a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a></h3>
                                            <span class="cty-sc-badge">{{ $badge }}</span>
                                        </div>
                                        <div class="cty-sc-rate">
                                            <span class="cty-sc-stars"><i class="fas fa-star" aria-hidden="true"></i> <strong>{{ $ratingVal }}</strong>/5</span>
                                            <span>({{ $company->reviews_count ?? 0 }} reviews)</span>
                                            <span class="cty-sc-ver"><i class="fas fa-circle-check" aria-hidden="true"></i> FMCSA Verified</span>
                                        </div>
                                        <ul class="cty-sc-hl">
                                            @foreach($hl as $item)
                                                <li><i class="fas fa-check" aria-hidden="true"></i> {{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="cty-sc-cta">
                                        <a href="{{ route('front.contact-mover', $company->slug) }}" class="cty-btn-orange">Free Quote</a>
                                        <a href="{{ route('front.company.profile', $company->slug) }}" class="cty-btn-out" aria-label="View {{ $company->name }} profile">View profile</a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- 2. ALL MOVERS DIRECTORY IN CITY / STATE --}}
                    <div class="cty-block" id="city-directory">
                        <div class="cty-block-head">
                            <div>
                                <span class="cty-kicker"><i class="fas fa-list-check" aria-hidden="true"></i> Verified Directory</span>
                                <h2>Moving Companies Serving {{ $cityName }}</h2>
                            </div>
                            <span class="cty-count-pill">{{ $companies->total() }} {{ $companies->total() === 1 ? 'mover' : 'movers' }}</span>
                        </div>

                        @if($companies->count() > 0)
                            <div class="cty-dir-list">
                                @foreach($companies as $idx => $company)
                                    @php
                                        $rank = ($companies->currentPage() - 1) * $companies->perPage() + $idx + 1;
                                        $stars = (float)($company->reviews_count > 0 ? ($company->reviews_avg_rating ?? 0) : 0);
                                        $loc = trim(($company->city ?? $cityName) . ', ' . $stateName, ' ,');
                                    @endphp
                                    <article class="cty-dir-item">
                                        <div class="cty-di-brand">
                                            <span class="cty-di-rank">{{ str_pad($rank, 2, '0', STR_PAD_LEFT) }}</span>
                                            <div class="cty-di-logo">
                                                @if($company->logo_url)
                                                    <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                                @else
                                                    <span>{{ strtoupper(substr($company->name, 0, 2)) }}</span>
                                                @endif
                                            </div>
                                            <div class="cty-di-info">
                                                <h3>
                                                    <a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a>
                                                    <i class="fas fa-circle-check cty-ver-dot" title="Verified" aria-hidden="true"></i>
                                                </h3>
                                                <div class="cty-di-meta">
                                                    <span><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $loc }}</span>
                                                    @if(!empty($company->dot_number))
                                                        <span class="cty-di-dot"><i class="fas fa-shield-halved" aria-hidden="true"></i> USDOT {{ $company->dot_number }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="cty-di-right">
                                            <div class="cty-di-score">
                                                <span><i class="fas fa-star" aria-hidden="true"></i> <b>{{ $stars > 0 ? number_format($stars, 1) : '0.0' }}</b></span>
                                                <small>{{ $company->reviews_count }} {{ $company->reviews_count == 1 ? 'review' : 'reviews' }}</small>
                                            </div>
                                            <div class="cty-di-btns">
                                                <a href="{{ route('front.company.profile', $company->slug) }}" class="cty-btn-out cty-btn-sm" aria-label="View {{ $company->name }} profile">View profile</a>
                                                <a href="{{ route('front.contact-mover', $company->slug) }}" class="cty-btn-orange cty-btn-sm">Get Quote</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            @if($companies->hasPages())
                                <div class="cty-pagination">
                                    {{ $companies->links('pagination::bootstrap-5') }}
                                </div>
                            @endif
                        @else
                            <div class="cty-empty">
                                <i class="fas fa-truck-moving" aria-hidden="true"></i>
                                <h3>No Local Listings Yet</h3>
                                <p>Use the calculator on the right to get matched with licensed carriers serving {{ $cityName }}, {{ $stateName }}.</p>
                            </div>
                        @endif
                    </div>

                    {{-- 3. IN-DEPTH BOTTOM MOVER REVIEWS --}}
                    @if($bottomMovers->count() > 0)
                    <div class="cty-block" id="in-depth-reviews">
                        <div class="cty-block-head">
                            <div>
                                <span class="cty-kicker"><i class="fas fa-magnifying-glass" aria-hidden="true"></i> Closer Look</span>
                                <h2>In-Depth Reviews in {{ $cityName }}</h2>
                            </div>
                        </div>

                        <div class="cty-rev-list">
                            @foreach($bottomMovers as $index => $company)
                                @php
                                    $ratingVal = number_format((float)($company->reviews_avg_rating ?? 0), 1);
                                    $pros = ['Licensed, insured & active USDOT carrier', 'Transparent hourly & flat-rate written estimates', 'Background-checked full-time moving crews'];
                                    $cons = ['Peak summer weekends fill up quickly', 'Advance booking recommended 3–4 weeks prior'];
                                @endphp
                                <article class="cty-rev-card">
                                    <div class="cty-rv-top">
                                        <div>
                                            <h3>{{ $index + 1 }}. <a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a></h3>
                                            <span class="cty-rv-rate"><i class="fas fa-star" aria-hidden="true"></i> {{ $ratingVal }} / 5 ({{ $company->reviews_count ?? 0 }} reviews)</span>
                                        </div>
                                        <a href="{{ route('front.contact-mover', $company->slug) }}" class="cty-btn-orange cty-btn-sm">Request Quote</a>
                                    </div>
                                    <p class="cty-rv-desc">
                                        {{ strip_tags($company->description ?? "{$company->name} serves {$cityName}, {$stateName} with vetted moving crews, transparent pricing, and full cargo protection options.") }}
                                    </p>

                                    @if($company->mover_content)
                                        <div class="cty-rv-custom">
                                            {!! str_replace('__ID__', $company->id, $company->mover_content) !!}
                                        </div>
                                    @else
                                        <details class="cty-rv-det" {{ $index === 0 ? 'open' : '' }}>
                                            <summary>Pros, Cons &amp; Typical Cost</summary>
                                            <div class="cty-rv-det-body">
                                                <div class="cty-pc-2">
                                                    <div class="is-pro">
                                                        <strong>Pros</strong>
                                                        <ul>@foreach($pros as $p)<li><i class="fas fa-check" aria-hidden="true"></i> {{ $p }}</li>@endforeach</ul>
                                                    </div>
                                                    <div class="is-con">
                                                        <strong>Cons</strong>
                                                        <ul>@foreach($cons as $c)<li><i class="fas fa-times" aria-hidden="true"></i> {{ $c }}</li>@endforeach</ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </details>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- 4. DYNAMIC CITY RELOCATION GUIDE --}}
                    @if($cityModel->content && ($cityModel->content->content || $cityModel->content->content_below))
                    <div class="cty-block" id="city-guide">
                        <div class="cty-guide-card">
                            <span class="cty-kicker"><i class="fas fa-book-open" aria-hidden="true"></i> Local Moving Guide</span>
                            @if($cityModel->content->content)
                                <div class="cty-prose">{!! $cityModel->content->content !!}</div>
                            @endif
                            @if($cityModel->content->content_below)
                                <div class="cty-prose cty-prose-sep">{!! $cityModel->content->content_below !!}</div>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- 5. CITY FAQS --}}
                    <div class="cty-block" id="city-faqs">
                        <div class="cty-block-head">
                            <div>
                                <span class="cty-kicker"><i class="fas fa-circle-question" aria-hidden="true"></i> Common Questions</span>
                                <h2>{{ $cityName }} Moving FAQs</h2>
                            </div>
                        </div>

                        <div class="cty-faq-stack">
                            @if(\Illuminate\Support\Facades\Schema::hasTable('city_faqs') && $cityModel->faqs->count() > 0)
                                @foreach($cityModel->faqs as $index => $faq)
                                    <details class="cty-faq" {{ $index === 0 ? 'open' : '' }}>
                                        <summary>
                                            <span class="cty-faq-n">0{{ $index + 1 }}</span>
                                            <span class="cty-faq-q">{{ $faq->question }}</span>
                                            <span class="cty-faq-ico" aria-hidden="true"></span>
                                        </summary>
                                        <div class="cty-faq-a">{!! $faq->answer !!}</div>
                                    </details>
                                @endforeach
                            @else
                                <details class="cty-faq" open>
                                    <summary>
                                        <span class="cty-faq-n">01</span>
                                        <span class="cty-faq-q">How much do movers cost in {{ $cityName }}?</span>
                                        <span class="cty-faq-ico" aria-hidden="true"></span>
                                    </summary>
                                    <div class="cty-faq-a">Local moves in {{ $cityName }} typically cost between <strong>$400 and $1,500</strong> depending on home size and hourly crew rates. Long-distance moves average <strong>$2,500 to $6,000+</strong> based on weight and mileage.</div>
                                </details>
                                <details class="cty-faq">
                                    <summary>
                                        <span class="cty-faq-n">02</span>
                                        <span class="cty-faq-q">Are movers in {{ $cityName }} licensed and insured?</span>
                                        <span class="cty-faq-ico" aria-hidden="true"></span>
                                    </summary>
                                    <div class="cty-faq-a">Yes. Every interstate mover listed on Move Smoth holds an active USDOT license registered with the FMCSA along with verified cargo insurance.</div>
                                </details>
                                <details class="cty-faq">
                                    <summary>
                                        <span class="cty-faq-n">03</span>
                                        <span class="cty-faq-q">How far ahead should I book {{ $cityName }} movers?</span>
                                        <span class="cty-faq-ico" aria-hidden="true"></span>
                                    </summary>
                                    <div class="cty-faq-a">Booking <strong>2 to 4 weeks ahead</strong> secures the best crew slots for local {{ $cityName }} moves, and 4–6 weeks ahead during peak summer months.</div>
                                </details>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- ========== STICKY RIGHT ACTION SIDEBAR (30%) ========== --}}
                <aside class="cty-side">

                    {{-- Sticky 4-Step Instant Cost Calculator Widget --}}
                    <div class="cty-calc-box" id="stateCalcCard">
                        <div class="cty-cb-head">
                            <div>
                                <h3>{{ $cityName }} Cost Estimator</h3>
                                <p>Instant free range in 4 steps</p>
                            </div>
                            <span id="sc-step-pill">1 / 4</span>
                        </div>

                        <div class="cty-cb-body">
                            <div class="cty-prog">
                                <span class="active" id="prog-1"></span>
                                <span id="prog-2"></span>
                                <span id="prog-3"></span>
                                <span id="prog-4"></span>
                            </div>

                            <form id="stateCalcForm" novalidate>
                                @csrf
                                <input type="hidden" name="move_size" id="sc_move_size" value="Studio / 1BR">
                                <input type="hidden" name="packing_service" id="sc_packing" value="No Packing">
                                <input type="hidden" name="storage_option" id="sc_storage" value="No Storage">

                                {{-- STEP 1 --}}
                                <div class="state-calc-step active" id="sc-step-1">
                                    <div class="cty-fgrp">
                                        <label for="sc_zip_from">Moving From *</label>
                                        <div class="calc-input-box zip-input-wrapper" id="box-from">
                                            <i class="fas fa-box-open" aria-hidden="true"></i>
                                            <input type="text" name="zip_from" id="sc_zip_from" class="zip-autocomplete" placeholder="{{ $cityName }} or ZIP" autocomplete="off" required>
                                            <div class="zip-autocomplete-dropdown"></div>
                                        </div>
                                        <div class="validation-msg" id="err-from">Enter origin city or ZIP.</div>
                                    </div>
                                    <div class="cty-fgrp">
                                        <label for="sc_zip_to">Moving To *</label>
                                        <div class="calc-input-box zip-input-wrapper" id="box-to">
                                            <i class="fas fa-truck-fast" aria-hidden="true"></i>
                                            <input type="text" name="zip_to" id="sc_zip_to" class="zip-autocomplete" placeholder="Destination city or ZIP" autocomplete="off" required>
                                            <div class="zip-autocomplete-dropdown"></div>
                                        </div>
                                        <div class="validation-msg" id="err-to">Enter destination city or ZIP.</div>
                                    </div>
                                    <button type="button" class="cty-cbtn" onclick="scGoTo(2)">Next: Move Size <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                                </div>

                                {{-- STEP 2 --}}
                                <div class="state-calc-step" id="sc-step-2">
                                    <p class="cty-csub">Choose home size:</p>
                                    <div class="cty-csize">
                                        <button type="button" class="size-card active" onclick="scSelectSize('Studio / 1BR', this)">Studio / 1BR</button>
                                        <button type="button" class="size-card" onclick="scSelectSize('2 - 3 Bedroom', this)">2 – 3 Bedroom</button>
                                        <button type="button" class="size-card" onclick="scSelectSize('4+ Bedroom', this)">4+ Bedroom</button>
                                    </div>
                                    <div class="cty-cnav">
                                        <button type="button" class="cty-cback" onclick="scGoTo(1)">Back</button>
                                        <button type="button" class="cty-cbtn" onclick="scGoTo(3)">Next →</button>
                                    </div>
                                </div>

                                {{-- STEP 3 --}}
                                <div class="state-calc-step" id="sc-step-3">
                                    <p class="cty-csub">Packing &amp; Storage:</p>
                                    <div class="cty-copt">
                                        <button type="button" class="opt-pill active" onclick="scSelectPacking('No Packing', this)">Self-Pack <b>Free</b></button>
                                        <button type="button" class="opt-pill" onclick="scSelectPacking('Partial Packing', this)">Partial Pack <b>+$250</b></button>
                                        <button type="button" class="opt-pill" onclick="scSelectPacking('Full Packing', this)">Full Pack <b>+$500</b></button>
                                    </div>
                                    <div class="cty-copt">
                                        <button type="button" class="opt-pill active" id="sc-stor-1" onclick="scSelectStorage('No Storage', this)">No Storage <b>Free</b></button>
                                        <button type="button" class="opt-pill" id="sc-stor-2" onclick="scSelectStorage('Storage Required', this)">Storage Unit <b>+$300</b></button>
                                    </div>
                                    <div class="cty-cnav">
                                        <button type="button" class="cty-cback" onclick="scGoTo(2)">Back</button>
                                        <button type="button" class="cty-cbtn" onclick="scGoTo(4)">Next →</button>
                                    </div>
                                </div>

                                {{-- STEP 4 --}}
                                <div class="state-calc-step" id="sc-step-4">
                                    <div class="cty-fgrp">
                                        <label for="sc_name">Full Name *</label>
                                        <div class="calc-input-box" id="box-name">
                                            <i class="fas fa-user" aria-hidden="true"></i>
                                            <input type="text" name="name" id="sc_name" placeholder="John Doe" required>
                                        </div>
                                        <div class="validation-msg" id="err-name">Enter your name.</div>
                                    </div>
                                    <div class="cty-fgrp">
                                        <label for="sc_email">Email *</label>
                                        <div class="calc-input-box" id="box-email">
                                            <i class="fas fa-envelope" aria-hidden="true"></i>
                                            <input type="email" name="email" id="sc_email" placeholder="john@example.com" required>
                                        </div>
                                        <div class="validation-msg" id="err-email">Enter valid email.</div>
                                    </div>
                                    <div class="cty-fgrp">
                                        <label for="sc_phone">Phone *</label>
                                        <div class="calc-input-box" id="box-phone">
                                            <i class="fas fa-phone" aria-hidden="true"></i>
                                            <input type="tel" name="phone" id="sc_phone" placeholder="(555) 555-5555" required>
                                        </div>
                                        <div class="validation-msg" id="err-phone">Enter phone number.</div>
                                    </div>
                                    <div class="cty-fgrp">
                                        <label for="sc_move_date">Move Date *</label>
                                        <div class="calc-input-box" id="box-date">
                                            <i class="fas fa-calendar" aria-hidden="true"></i>
                                            <input type="text" name="move_date" id="sc_move_date" class="flatpickr-date" placeholder="Select Date" required>
                                        </div>
                                        <div class="validation-msg" id="err-date">Select move date.</div>
                                    </div>
                                    <div class="cty-cnav">
                                        <button type="button" class="cty-cback" onclick="scGoTo(3)">Back</button>
                                        <button type="submit" class="cty-cbtn" id="sc-submit-btn">Get Estimate</button>
                                    </div>
                                </div>

                                {{-- STEP 5: RESULT --}}
                                <div class="state-calc-step" id="sc-step-5">
                                    <div class="cty-res">
                                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                                        <strong id="sc-result-price">$0 – $0</strong>
                                        <small id="sc-result-sub">Estimated cost range</small>
                                        <dl>
                                            <div><dt>From</dt><dd id="sc-sum-from">—</dd></div>
                                            <div><dt>To</dt><dd id="sc-sum-to">—</dd></div>
                                            <div><dt>Size</dt><dd id="sc-sum-size">—</dd></div>
                                            <div><dt>Distance</dt><dd id="sc-sum-dist">—</dd></div>
                                        </dl>
                                    </div>
                                    <button type="button" class="cty-cbtn" onclick="scReset()">Calculate Again</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Local Cost Snapshot Card --}}
                    <div class="cty-side-card">
                        <h4><i class="fas fa-tag" aria-hidden="true"></i> Typical {{ $cityName }} Rates</h4>
                        <ul class="cty-rates">
                            <li><span>Studio / 1BR Local</span><strong>$350 – $650</strong></li>
                            <li><span>2–3 BR Local Move</span><strong>$750 – $1,450</strong></li>
                            <li><span>4+ BR Home Move</span><strong>$1,500 – $2,800</strong></li>
                            <li><span>Interstate Move</span><strong>$1,800 – $5,200</strong></li>
                        </ul>
                    </div>

                    {{-- Quick Service Links Card --}}
                    <div class="cty-side-card">
                        <h4><i class="fas fa-compass" aria-hidden="true"></i> Explore Services</h4>
                        <div class="cty-slinks">
                            <a href="{{ route('front.service.local') }}">Local Moving <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                            <a href="{{ route('front.service.long') }}">Long Distance <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                            <a href="{{ route('front.service.packing') }}">Packing Services <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                            <a href="{{ route('front.service.storage') }}">Storage Units <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                            <a href="{{ route('front.state.movers', $stateSlug) }}" class="is-state">All {{ $stateName }} Movers <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </div>

                </aside>
            </div>
        </div>
    </section>

</div>
@endsection

@section('custom_scripts')
<script>
(function() {
    let currentStep = 1;
    let scMoveSize = 'Studio / 1BR';
    let scPacking = 'No Packing';
    let scStorage = 'No Storage';

    window.scGoTo = function(step) {
        if (step > currentStep && !validateStep(currentStep)) return;
        document.querySelectorAll('.state-calc-step').forEach(el => el.classList.remove('active'));
        const target = document.getElementById('sc-step-' + step);
        if (target) target.classList.add('active');
        currentStep = step;
        for (let i = 1; i <= 4; i++) {
            const bar = document.getElementById('prog-' + i);
            if (!bar) continue;
            bar.classList.toggle('done', i < currentStep);
            bar.classList.toggle('active', i === currentStep);
        }
        const pill = document.getElementById('sc-step-pill');
        if (pill) pill.textContent = currentStep <= 4 ? (currentStep + ' / 4') : 'Done';
    };

    function showError(boxId, msgId) {
        const box = document.getElementById(boxId);
        const msg = document.getElementById(msgId);
        if (box) box.classList.add('is-invalid');
        if (msg) msg.style.display = 'block';
    }

    function clearErrors() {
        document.querySelectorAll('.calc-input-box.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.validation-msg').forEach(el => el.style.display = 'none');
    }

    function validateStep(step) {
        clearErrors();
        let valid = true;
        if (step === 1) {
            const f = document.getElementById('sc_zip_from');
            const t = document.getElementById('sc_zip_to');
            if (!f.value.trim() || f.value.trim().length < 2) { showError('box-from', 'err-from'); valid = false; }
            if (!t.value.trim() || t.value.trim().length < 2) { showError('box-to', 'err-to'); valid = false; }
        }
        if (step === 4) {
            const n = document.getElementById('sc_name');
            const e = document.getElementById('sc_email');
            const p = document.getElementById('sc_phone');
            const d = document.getElementById('sc_move_date');
            if (!n.value.trim() || n.value.trim().length < 2) { showError('box-name', 'err-name'); valid = false; }
            if (!e.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e.value.trim())) { showError('box-email', 'err-email'); valid = false; }
            if (!p.value.trim() || p.value.replace(/\D/g, '').length < 7) { showError('box-phone', 'err-phone'); valid = false; }
            if (!d.value.trim()) { showError('box-date', 'err-date'); valid = false; }
        }
        return valid;
    }

    window.scSelectSize = function(size, el) {
        scMoveSize = size;
        document.getElementById('sc_move_size').value = size;
        document.querySelectorAll('.size-card').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
    };

    window.scSelectPacking = function(pack, el) {
        scPacking = pack;
        document.getElementById('sc_packing').value = pack;
        el.parentElement.querySelectorAll('.opt-pill').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
    };

    window.scSelectStorage = function(stor, el) {
        scStorage = stor;
        document.getElementById('sc_storage').value = stor;
        document.getElementById('sc-stor-1').classList.remove('active');
        document.getElementById('sc-stor-2').classList.remove('active');
        el.classList.add('active');
    };

    window.scReset = function() {
        document.getElementById('stateCalcForm').reset();
        scMoveSize = 'Studio / 1BR';
        scPacking = 'No Packing';
        scStorage = 'No Storage';
        currentStep = 1;
        scGoTo(1);
    };

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('stateCalcForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!validateStep(4)) return;

            const btn = document.getElementById('sc-submit-btn');
            btn.disabled = true;
            btn.textContent = 'Calculating...';

            const formData = new FormData(form);
            formData.set('move_size', scMoveSize);

            fetch('{{ route("front.quote.submit") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect || '{{ route("front.thankyou") }}';
                    return;
                } else {
                    alert('Could not calculate estimate. Please check your inputs.');
                }
            })
            .catch(() => alert('Network error. Please try again.'))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Get Estimate';
            });
        });
    });
})();
</script>
@endsection
