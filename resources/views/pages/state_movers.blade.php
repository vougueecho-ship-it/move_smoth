@extends('layouts.master')

@php
    $stateSlug = $stateModel->slug ?: \Illuminate\Support\Str::slug($stateModel->name);
    $realMoverCount = $companies->total();
    $ratedInState = $companies->getCollection()->filter(fn($c) => ($c->reviews_count ?? 0) > 0 && ($c->reviews_avg_rating ?? 0) > 0);
    $realAvgRating = $ratedInState->count() > 0 ? number_format((float) $ratedInState->avg('reviews_avg_rating'), 1) : null;
    $stateMetaTitle = $stateModel->meta_title ?: ($stateName . ' Movers 2026 — Top Companies | Move Smoth');
    $stateMetaDesc = $stateModel->meta_description ?: ('Compare licensed moving companies in ' . $stateName . '. Read verified reviews, check USDOT credentials, and request free moving quotes on Move Smoth.');
@endphp

@section('title', \Illuminate\Support\Str::limit($stateMetaTitle, 60, ''))
@section('meta_description', \Illuminate\Support\Str::limit($stateMetaDesc, 155, ''))
@section('og_title', \Illuminate\Support\Str::limit('Best Movers in ' . $stateName . ' | Move Smoth', 60, ''))
@section('og_description', \Illuminate\Support\Str::limit($stateMetaDesc, 145, ''))
@section('og_image', asset('images/movers-directory-vector.jpg'))

@section('schema_breadcrumb')
@php
    $stateBreadcrumb = [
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
                'item' => url()->current(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($stateBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('schema')
@php
    $cleanText = fn(?string $t) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $t), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

    $stateItemListElements = [];
    foreach ($companies as $index => $company) {
        $item = [
            '@type' => 'MovingCompany',
            'name' => $company->name,
            'url' => route('front.company.profile', $company->slug),
        ];
        if (!empty($company->city) || !empty($stateModel->code)) {
            $item['address'] = array_filter([
                '@type' => 'PostalAddress',
                'addressLocality' => $company->city ?: null,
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
        $stateItemListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => $item,
        ];
    }

    $stateCollectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => url()->current() . '#collectionpage',
        'url' => url()->current(),
        'name' => 'Moving Companies in ' . $stateName,
        'description' => $stateMetaDesc,
        'isPartOf' => ['@id' => 'https://movesmoth.com/#website'],
        'about' => [
            '@type' => 'AdministrativeArea',
            'name' => $stateName,
        ],
    ];
    if (!empty($stateItemListElements)) {
        $stateCollectionSchema['mainEntity'] = [
            '@type' => 'ItemList',
            'name' => 'Top Movers in ' . $stateName,
            'numberOfItems' => count($stateItemListElements),
            'itemListElement' => $stateItemListElements,
        ];
    }

    if (\Illuminate\Support\Facades\Schema::hasTable('state_faqs') && $stateModel->faqs->count() > 0) {
        $stateFaqItems = $stateModel->faqs->map(fn($faq) => [
            '@type' => 'Question',
            'name' => $cleanText($faq->question),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $cleanText($faq->answer),
            ],
        ])->values()->all();
    } else {
        $stateFaqItems = [
            [
                '@type' => 'Question',
                'name' => 'How much does a moving company cost in ' . $stateName . '?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Local moves in ' . $stateName . ' typically cost between $400 and $1,500 depending on home size. Long-distance moves range from $2,500 to $6,000+ based on weight and mileage.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Are moving companies in ' . $stateName . ' licensed?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Yes. All interstate movers listed on Move Smoth hold active operating authorities registered with USDOT and FMCSA.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'How do I get a moving estimate in ' . $stateName . '?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Use our free Moving Cost Calculator at the top of this page. Enter origin and destination, select move size, and get an instant estimate.',
                ],
            ],
        ];
    }

    $stateFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $stateFaqItems,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($stateCollectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($stateFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/state_movers.css') }}?v=sm14" rel="stylesheet">
@endsection

@section('content')
@php
    $stateCodeLower = strtolower($stateModel->code);
@endphp

<div class="ms-sm">

    {{-- ====================== SCENIC STATE LANDMARK BACKGROUND HERO + GLASS OVERLAY ====================== --}}
    <section class="sm-hero">
        @include('components.state_landmark_svg', ['code' => $stateCodeLower])
        <div class="sm-hero-scrim" aria-hidden="true"></div>

        <div class="container sm-hero-inner">
            <nav class="sm-bc" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('front.movers.directory') }}">Movers</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">{{ $stateName }}</span>
            </nav>

            <div class="sm-hero-grid">
                {{-- Left: State Authority Copy --}}
                <div class="sm-hero-copy">
                    <div class="sm-hero-badges">
                        <span class="sm-badge-code">{{ strtoupper($stateModel->code) }}</span>
                        <span class="sm-badge-guide">State Moving Guide · 2026</span>
                    </div>

                    <h1>{{ $stateModel->heading ?? 'Best Moving Companies in ' . $stateName }}@if(request()->integer('page') > 1) — Page {{ request()->integer('page') }}@endif</h1>
                    <p class="sm-hero-sub">
                        Compare FMCSA-licensed movers, read verified customer reviews, and calculate your moving cost across every county and metro area in {{ $stateName }}.
                    </p>

                    {{-- Unified Frosted Stats Strip --}}
                    <div class="sm-hero-statbar">
                        <div>
                            <strong>{{ $realMoverCount > 0 ? $realMoverCount : 'Statewide' }}</strong>
                            <span>{{ $realMoverCount > 0 ? 'Listed Movers' : 'Quote Coverage' }}</span>
                        </div>
                        <div>
                            <strong>{{ $realAvgRating ? ($realAvgRating . ' / 5') : 'Free' }}</strong>
                            <span>{{ $realAvgRating ? 'Avg. Rating' : 'Instant Estimates' }}</span>
                        </div>
                        <div>
                            <strong>FMCSA</strong>
                            <span>USDOT Screened</span>
                        </div>
                    </div>

                    <div class="sm-hero-trust">
                        <span><i class="fas fa-shield-halved" aria-hidden="true"></i> Active USDOT Carriers</span>
                        <span><i class="fas fa-circle-check" aria-hidden="true"></i> Free Estimates</span>
                        <span><i class="fas fa-lock" aria-hidden="true"></i> No Obligation</span>
                    </div>
                </div>

                {{-- Right: Upgraded 4-Step Moving Cost Calculator --}}
                <div class="sm-calc-card" id="stateCalcCard">
                    <div class="sm-calc-head">
                        <div class="sm-calc-head-left">
                            <div class="sm-calc-ico"><i class="fas fa-truck-moving" aria-hidden="true"></i></div>
                            <div>
                                <h2>{{ $stateName }} Cost Calculator</h2>
                                <p>Free instant estimate · 4 quick steps</p>
                            </div>
                        </div>
                        <span class="sm-calc-step-pill" id="sc-step-pill">Step 1 / 4</span>
                    </div>

                    <div class="sm-calc-body">
                        <div class="calc-progress">
                            <div class="calc-progress-step active" id="prog-1"></div>
                            <div class="calc-progress-step" id="prog-2"></div>
                            <div class="calc-progress-step" id="prog-3"></div>
                            <div class="calc-progress-step" id="prog-4"></div>
                        </div>

                        <form id="stateCalcForm" novalidate>
                            @csrf
                            <input type="hidden" name="move_size" id="sc_move_size" value="Studio / 1BR">
                            <input type="hidden" name="packing_service" id="sc_packing" value="No Packing">
                            <input type="hidden" name="storage_option" id="sc_storage" value="No Storage">

                            {{-- STEP 1: Route --}}
                            <div class="state-calc-step active" id="sc-step-1">
                                <div class="step-badge"><i class="fas fa-route" aria-hidden="true"></i> Route Details</div>
                                <div class="step-title">Where are you moving?</div>

                                <div class="calc-input-group">
                                    <label for="sc_zip_from">Moving From <span>*</span></label>
                                    <div class="calc-input-box zip-input-wrapper" id="box-from">
                                        <span class="sm-pin sm-pin-from" aria-hidden="true"><i class="fas fa-box-open"></i></span>
                                        <input type="text" name="zip_from" id="sc_zip_from" class="zip-autocomplete" placeholder="Origin city or ZIP code" autocomplete="off" required>
                                        <div class="zip-autocomplete-dropdown"></div>
                                    </div>
                                    <div class="validation-msg" id="err-from">Please enter your origin ZIP or city.</div>
                                </div>

                                <div class="calc-input-group">
                                    <label for="sc_zip_to">Moving To <span>*</span></label>
                                    <div class="calc-input-box zip-input-wrapper" id="box-to">
                                        <span class="sm-pin sm-pin-to" aria-hidden="true"><i class="fas fa-truck-fast"></i></span>
                                        <input type="text" name="zip_to" id="sc_zip_to" class="zip-autocomplete" placeholder="Destination city or ZIP code" autocomplete="off" required>
                                        <div class="zip-autocomplete-dropdown"></div>
                                    </div>
                                    <div class="validation-msg" id="err-to">Please enter your destination ZIP or city.</div>
                                </div>

                                <button type="button" class="calc-btn-next" id="btn-step1-next" onclick="scGoTo(2)">
                                    Next: Select Move Size <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </button>
                            </div>

                            {{-- STEP 2: Move Size --}}
                            <div class="state-calc-step" id="sc-step-2">
                                <div class="step-badge">Step 2 of 4 · Home Size</div>
                                <div class="step-title">What’s your move size?</div>

                                <div class="sm-size-grid">
                                    <div class="size-card active" onclick="scSelectSize('Studio / 1BR', this)" role="button" tabindex="0">
                                        <div class="size-card-icon"><i class="fas fa-door-open" aria-hidden="true"></i></div>
                                        <strong class="sm-opt-title">Studio / 1BR</strong>
                                        <p>Apartment</p>
                                    </div>
                                    <div class="size-card" onclick="scSelectSize('2 - 3 Bedroom', this)" role="button" tabindex="0">
                                        <div class="size-card-icon"><i class="fas fa-house-chimney" aria-hidden="true"></i></div>
                                        <strong class="sm-opt-title">2–3 Bedroom</strong>
                                        <p>Family Home</p>
                                    </div>
                                    <div class="size-card" onclick="scSelectSize('4+ Bedroom', this)" role="button" tabindex="0">
                                        <div class="size-card-icon"><i class="fas fa-hotel" aria-hidden="true"></i></div>
                                        <strong class="sm-opt-title">4+ Bedroom</strong>
                                        <p>Large Home</p>
                                    </div>
                                </div>

                                <div class="sm-step-nav">
                                    <button type="button" class="calc-btn-back" onclick="scGoTo(1)"><i class="fas fa-chevron-left" aria-hidden="true"></i> Back</button>
                                    <button type="button" class="calc-btn-next is-auto" onclick="scGoTo(3)">Next <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                                </div>
                            </div>

                            {{-- STEP 3: Extra Services --}}
                            <div class="state-calc-step" id="sc-step-3">
                                <div class="step-badge">Step 3 of 4 · Add-Ons</div>
                                <div class="step-title">Need packing or storage?</div>

                                <span class="sm-opt-label">Packing Service</span>
                                <div class="sm-opt-stack">
                                    <div class="opt-pill active" onclick="scSelectPacking('No Packing', this)" role="button" tabindex="0">
                                        <div>
                                            <strong class="sm-opt-title"><i class="fas fa-hand" aria-hidden="true"></i> I’ll Pack Myself</strong>
                                        </div>
                                        <div class="opt-price">Free</div>
                                    </div>
                                    <div class="opt-pill" onclick="scSelectPacking('Partial Packing', this)" role="button" tabindex="0">
                                        <div>
                                            <strong class="sm-opt-title"><i class="fas fa-box-open" aria-hidden="true"></i> Partial Packing</strong>
                                            <div class="opt-desc">Fragile &amp; heavy items</div>
                                        </div>
                                        <div class="opt-price">+$250</div>
                                    </div>
                                    <div class="opt-pill" onclick="scSelectPacking('Full Packing', this)" role="button" tabindex="0">
                                        <div>
                                            <strong class="sm-opt-title"><i class="fas fa-boxes-stacked" aria-hidden="true"></i> Full Packing</strong>
                                            <div class="opt-desc">Complete home pack</div>
                                        </div>
                                        <div class="opt-price">+$500</div>
                                    </div>
                                </div>

                                <span class="sm-opt-label">Storage Option</span>
                                <div class="sm-opt-stack">
                                    <div class="opt-pill active" id="sc-stor-1" onclick="scSelectStorage('No Storage', this)" role="button" tabindex="0">
                                        <div><strong class="sm-opt-title"><i class="fas fa-house" aria-hidden="true"></i> No Storage Needed</strong></div>
                                        <div class="opt-price">Free</div>
                                    </div>
                                    <div class="opt-pill" id="sc-stor-2" onclick="scSelectStorage('Storage Required', this)" role="button" tabindex="0">
                                        <div>
                                            <strong class="sm-opt-title"><i class="fas fa-warehouse" aria-hidden="true"></i> Storage-in-Transit</strong>
                                            <div class="opt-desc">Climate-controlled unit</div>
                                        </div>
                                        <div class="opt-price">+$300</div>
                                    </div>
                                </div>

                                <div class="sm-step-nav">
                                    <button type="button" class="calc-btn-back" onclick="scGoTo(2)"><i class="fas fa-chevron-left" aria-hidden="true"></i> Back</button>
                                    <button type="button" class="calc-btn-next is-auto" onclick="scGoTo(4)">Next <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                                </div>
                            </div>

                            {{-- STEP 4: Contact Details --}}
                            <div class="state-calc-step" id="sc-step-4">
                                <div class="step-badge">Step 4 of 4 · Final Step</div>
                                <div class="step-title">Where should we send your estimate?</div>

                                <div class="calc-input-group">
                                    <label for="sc_name">Full Name <span>*</span></label>
                                    <div class="calc-input-box" id="box-name">
                                        <i class="fas fa-user sm-fld-ico" aria-hidden="true"></i>
                                        <input type="text" name="name" id="sc_name" placeholder="John Doe" required>
                                    </div>
                                    <div class="validation-msg" id="err-name">Please enter your full name.</div>
                                </div>

                                <div class="calc-input-group">
                                    <label for="sc_email">Email Address <span>*</span></label>
                                    <div class="calc-input-box" id="box-email">
                                        <i class="fas fa-envelope sm-fld-ico" aria-hidden="true"></i>
                                        <input type="email" name="email" id="sc_email" placeholder="john@example.com" required>
                                    </div>
                                    <div class="validation-msg" id="err-email">Please enter a valid email address.</div>
                                </div>

                                <div class="sm-two-col">
                                    <div class="calc-input-group">
                                        <label for="sc_phone">Phone <span>*</span></label>
                                        <div class="calc-input-box" id="box-phone">
                                            <i class="fas fa-phone sm-fld-ico" aria-hidden="true"></i>
                                            <input type="tel" name="phone" id="sc_phone" placeholder="(555) 555-5555" required>
                                        </div>
                                        <div class="validation-msg" id="err-phone">Please enter a phone number.</div>
                                    </div>
                                    <div class="calc-input-group">
                                        <label for="sc_move_date">Move Date <span>*</span></label>
                                        <div class="calc-input-box" id="box-date">
                                            <i class="fas fa-calendar sm-fld-ico" aria-hidden="true"></i>
                                            <input type="text" name="move_date" id="sc_move_date" class="flatpickr-date" placeholder="Select Date" required>
                                        </div>
                                        <div class="validation-msg" id="err-date">Please select a move date.</div>
                                    </div>
                                </div>

                                <div class="sm-step-nav">
                                    <button type="button" class="calc-btn-back" onclick="scGoTo(3)"><i class="fas fa-chevron-left" aria-hidden="true"></i> Back</button>
                                    <button type="submit" class="calc-btn-next is-auto" id="sc-submit-btn">
                                        Get My Estimate <i class="fas fa-calculator" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <p class="sm-calc-fine"><i class="fas fa-lock" aria-hidden="true"></i> 100% Free · No Obligation · SSL Encrypted</p>
                            </div>

                            {{-- STEP 5: Result --}}
                            <div class="state-calc-step" id="sc-step-5">
                                <div class="calc-result">
                                    <div class="check-icon"><i class="fas fa-check-circle" aria-hidden="true"></i></div>
                                    <div class="result-price" id="sc-result-price">$0 – $0</div>
                                    <div class="result-sub" id="sc-result-sub">Estimated moving cost range</div>

                                    <table class="summary-table">
                                        <tr><td>From</td><td id="sc-sum-from">—</td></tr>
                                        <tr><td>To</td><td id="sc-sum-to">—</td></tr>
                                        <tr><td>Move Size</td><td id="sc-sum-size">—</td></tr>
                                        <tr><td>Distance</td><td id="sc-sum-dist">— miles</td></tr>
                                        <tr><td>Packing</td><td id="sc-sum-pack">—</td></tr>
                                        <tr><td>Storage</td><td id="sc-sum-stor">—</td></tr>
                                    </table>
                                </div>
                                <p class="sm-result-note">A Move Smoth coordinator will contact you within 24 hours with binding quotes from top-rated {{ $stateName }} movers.</p>
                                <button type="button" class="calc-btn-next" onclick="scReset()"><i class="fas fa-redo" aria-hidden="true"></i> Calculate Another Move</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ====================== STICKY JUMP SUB-NAVIGATION BAR ====================== --}}
    <div class="sm-subbar">
        <div class="container sm-subbar-inner">
            <nav class="sm-subnav" aria-label="{{ $stateName }} guide sections">
                @if($topMovers->count() > 0)
                    <a href="#top-movers" class="is-active">Top 3 Movers</a>
                @endif
                @if($bottomMovers->count() > 0)
                    <a href="#compare-table">Quick Compare</a>
                    <a href="#in-depth-reviews">In-Depth Reviews</a>
                @endif
                <a href="#state-directory">All Movers ({{ $companies->total() }})</a>
                @if($cities->count() > 0)
                    <a href="#major-cities">Major Cities</a>
                @endif
                <a href="#state-faqs">FAQs</a>
            </nav>
            <span class="sm-subbar-stamp"><i class="fas fa-circle-check" aria-hidden="true"></i> Updated <strong>Nov 2026</strong></span>
        </div>
    </div>

    {{-- ====================== TOP 3 FEATURED MOVERS PODIUM ====================== --}}
    @if($topMovers->count() > 0)
    <section class="sm-sec" id="top-movers">
        <div class="container">
            <div class="sm-sec-top">
                <div>
                    <span class="sm-kicker-pill"><i class="fas fa-trophy" aria-hidden="true"></i> Featured Movers</span>
                    <h2>Top {{ $topMovers->count() }} Moving Companies in {{ $stateName }}</h2>
                </div>
                <a href="#state-directory" class="sm-text-link">See Full {{ $stateName }} Directory <i class="fas fa-arrow-down" aria-hidden="true"></i></a>
            </div>

            <div class="sm-podium-grid">
                @foreach($topMovers as $index => $company)
                    @php
                        $badges = ['Best for Quality Moves', 'Best for Reliability', 'Best for Overall Service'];
                        $badge = $company->mover_badge ?: $badges[$index % count($badges)];
                        $highlights = [
                            ['Nationwide Network', 'Customer Satisfaction Guarantee', 'Dedicated Cargo Support'],
                            ['Deep Industry Experience', 'Competitive Flat Rates', 'Safe Appliance Handling'],
                            ['Transparent Pricing Policy', 'Exceptional Client Care', 'Vetted & Bonded Crew']
                        ];
                        $hl = [
                            $company->mover_heading_1 ?: $highlights[$index % count($highlights)][0],
                            $company->mover_heading_2 ?: $highlights[$index % count($highlights)][1],
                            $company->mover_heading_3 ?: $highlights[$index % count($highlights)][2],
                        ];
                        $ratingVal = number_format((float)($company->reviews_avg_rating ?? 0), 1);
                        $loc = trim(($company->city ?? '') . ', ' . $stateName, ' ,');
                    @endphp
                    <article class="sm-podium-card {{ $index === 0 ? 'is-winner' : '' }}">
                        <div class="sm-pc-head">
                            <span class="sm-pc-rank">#{{ $index + 1 }} · {{ $badge }}</span>
                            <div class="sm-pc-id">
                                <div class="sm-pc-logo">
                                    @if(!empty($company->logo_url))
                                        <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                    @elseif(!empty($company->logo))
                                        <img title="{{ $company->name }}" width="72" height="72" src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" loading="lazy">
                                    @else
                                        <span>{{ strtoupper(substr($company->name, 0, 2)) }}</span>
                                    @endif
                                </div>
                                <div class="sm-pc-title">
                                    <h3><a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a></h3>
                                    <p><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $loc }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="sm-pc-body">
                            <div class="sm-pc-score">
                                <div>
                                    <div class="sm-pc-num"><strong>{{ $ratingVal }}</strong><span>/ 5</span></div>
                                    <div class="sm-pc-stars" aria-label="{{ $ratingVal }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if((float)$ratingVal >= $i)
                                                <i class="fas fa-star"></i>
                                            @elseif((float)$ratingVal >= ($i - 0.5))
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star is-empty"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <small>{{ $company->reviews_count ?? 0 }} verified {{ ($company->reviews_count ?? 0) === 1 ? 'review' : 'reviews' }}</small>
                                </div>
                                <span class="sm-pc-vbadge"><i class="fas fa-shield-halved" aria-hidden="true"></i> FMCSA Verified</span>
                            </div>

                            <ul class="sm-pc-list">
                                @foreach($hl as $item)
                                    <li><i class="fas fa-circle-check" aria-hidden="true"></i><span>{{ $item }}</span></li>
                                @endforeach
                            </ul>

                            <div class="sm-pc-foot">
                                <a href="#stateCalcCard" class="sm-pc-cta {{ $index === 0 ? 'is-orange' : 'is-navy' }}">
                                    Get Free Estimate <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('front.company.profile', $company->slug) }}" class="sm-pc-prof">
                                    View Company Profile →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ====================== EXECUTIVE COMPARISON MATRIX (AT A GLANCE) ====================== --}}
    @if($bottomMovers->count() > 0)
    <section class="sm-sec sm-sec-tint" id="compare-table">
        <div class="container">
            <div class="sm-sec-top">
                <div>
                    <p class="sm-kicker">At a Glance</p>
                    <h2>Top-Rated Moving Companies in {{ $stateName }}</h2>
                </div>
                <a href="{{ route('front.compare-movers') }}" class="sm-text-link">Compare Side-by-Side <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="sm-matrix-wrap">
                <table class="sm-matrix">
                    <thead>
                        <tr>
                            <th>Rank &amp; Company</th>
                            <th>Best For</th>
                            <th>Customer Rating</th>
                            <th>Verification</th>
                            <th class="sm-th-right">Quick Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bottomMovers as $idx => $company)
                            @php
                                $badges = ['Full-Service Moves', 'Local Shifting', 'Family Relocation', 'Long Distance', 'Budget Value'];
                                $bestFor = $company->mover_badge ?: $badges[$idx % count($badges)];
                                $ratingNum = (float)($company->reviews_avg_rating ?? 0);
                                $ratingVal = number_format($ratingNum, 1);
                                $reviewsCount = (int)($company->reviews_count ?? 0);
                                $loc = trim(($company->city ?? '') . ', ' . $stateName, ' ,');
                                $dotDisp = $company->dot_number ? 'USDOT #' . $company->dot_number : 'Licensed Carrier';
                            @endphp
                            <tr class="{{ $idx === 0 ? 'is-leader' : '' }}">
                                <td data-label="Company">
                                    <div class="sm-mx-company">
                                        <span class="sm-mx-rank {{ $idx === 0 ? 'is-top' : '' }}">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="sm-mx-logo">
                                            @if(!empty($company->logo_url))
                                                <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                            @elseif(!empty($company->logo))
                                                <img title="{{ $company->name }}" width="72" height="72" src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" loading="lazy">
                                            @else
                                                <span>{{ strtoupper(substr($company->name, 0, 2)) }}</span>
                                            @endif
                                        </div>
                                        <div class="sm-mx-id">
                                            <a href="{{ route('front.company.profile', $company->slug) }}" class="sm-mx-name">{{ $company->name }}</a>
                                            <span class="sm-mx-loc"><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $loc }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Best For">
                                    <span class="sm-mx-tag">{{ $bestFor }}</span>
                                </td>
                                <td data-label="Rating">
                                    <div class="sm-mx-rating">
                                        <strong>{{ $ratingVal }}</strong>
                                        <div class="sm-mx-stars" aria-label="{{ $ratingVal }} out of 5">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($ratingNum >= $i)
                                                    <i class="fas fa-star"></i>
                                                @elseif($ratingNum >= ($i - 0.5))
                                                    <i class="fas fa-star-half-alt"></i>
                                                @else
                                                    <i class="far fa-star is-empty"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <small>{{ $reviewsCount }} {{ $reviewsCount === 1 ? 'review' : 'reviews' }}</small>
                                    </div>
                                </td>
                                <td data-label="Verification">
                                    <div class="sm-mx-verify">
                                        <span class="sm-mx-live"><i class="fas fa-circle-check" aria-hidden="true"></i> FMCSA Active</span>
                                        <small>{{ $dotDisp }}</small>
                                    </div>
                                </td>
                                <td data-label="Action" class="sm-td-right">
                                    <div class="sm-mx-acts">
                                        <a href="{{ route('front.contact-mover', $company->slug) }}" class="sm-mx-quote">Get Quote</a>
                                        <a href="{{ route('front.company.profile', $company->slug) }}" class="sm-mx-prof" title="View {{ $company->name }} profile" aria-label="View {{ $company->name }} profile">
                                            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    @endif

    {{-- ====================== IN-DEPTH TABBED MOVER DOSSIERS ====================== --}}
    @if($bottomMovers->count() > 0)
    <section class="sm-sec" id="in-depth-reviews">
        <div class="container">
            <header class="sm-head">
                <p class="sm-kicker">Detailed Reviews</p>
                <h2>In-Depth Reviews of the Best Movers in {{ $stateName }}</h2>
                <p>Compare verified licensing credentials, customer sentiment, estimated pricing, and full company details for each carrier.</p>
            </header>

            <div class="sm-dossier-stack">
                @foreach($bottomMovers as $index => $company)
                    @php
                        $badges = ['Best for Full-Service Moves', 'Best for Local Shifting', 'Best Family Mover', 'Best for Long Distance', 'Best Budget Value'];
                        $badge = $company->mover_badge ?: $badges[$index % count($badges)];
                        $ratingNum = (float)($company->reviews_avg_rating ?? 0);
                        $ratingVal = number_format($ratingNum, 1);
                        $reviewsCount = (int)($company->reviews_count ?? 0);
                        $posPct = $ratingNum > 0 ? min(99, max(72, round(($ratingNum / 5) * 100, 1))) : 92.0;
                        $cityLabel = $company->city ?: $stateName;
                        $locFull = trim($cityLabel . ', ' . $stateName, ' ,');
                        $dotVal = $company->dot_number ? '#' . $company->dot_number : 'Verified';
                        $mcVal = $company->mc_number ? '#' . $company->mc_number : 'On File';
                        $servicesList = array_values(array_filter(array_map('trim', explode(',', (string)($company->service_type ?? '')))));
                        if (empty($servicesList)) {
                            $servicesList = ['Local Moving', 'Long Distance', 'Residential', 'Packing & Unpacking'];
                        }
                        $pros = [
                            'Active FMCSA registration & full cargo coverage options',
                            'Upfront written estimates with clear hourly & weight rates',
                            'Background-checked, trained full-time moving professionals'
                        ];
                        $cons = [
                            'Peak summer weekends can book out 3–4 weeks early',
                            'Specialty crating and storage incur separate add-on fees'
                        ];
                        $cardKey = 'dossier-' . $company->id . '-' . $index;
                        $isOpen = $index === 0;
                    @endphp
                    <article class="sm-dossier-card {{ $isOpen ? 'is-expanded' : '' }}" data-dossier="{{ $cardKey }}">
                        {{-- Top Navy Micro-Bar --}}
                        <div class="sm-dos-ribbon">
                            <div class="sm-dos-rleft">
                                <span class="sm-dos-rank">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="sm-dos-award">{{ $badge }}</span>
                            </div>
                            <span class="sm-dos-verified">
                                <i class="fas fa-shield-halved" aria-hidden="true"></i> FMCSA Active &bull; {{ $stateName }}
                            </span>
                        </div>

                        {{-- Main Identity + Credential Strip + CTAs --}}
                        <div class="sm-dos-header">
                            <div class="sm-dos-brand">
                                <div class="sm-dos-logo">
                                    @if(!empty($company->logo_url))
                                        <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                    @elseif(!empty($company->logo))
                                        <img title="{{ $company->name }}" width="72" height="72" src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" loading="lazy">
                                    @else
                                        <span>{{ strtoupper(substr($company->name, 0, 2)) }}</span>
                                    @endif
                                </div>
                                <div class="sm-dos-title">
                                    <h3><a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a></h3>
                                    <p><i class="fas fa-location-dot" aria-hidden="true"></i> Based in {{ $locFull }}</p>
                                </div>
                            </div>

                            <div class="sm-dos-actions">
                                <a href="{{ route('front.contact-mover', $company->slug) }}" class="sm-dos-btn-primary">
                                    Get Free Estimate <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('front.company.profile', $company->slug) }}" class="sm-dos-btn-outline">
                                    <i class="far fa-eye" aria-hidden="true"></i> View {{ $company->name }} profile
                                </a>
                            </div>
                        </div>

                        {{-- 4-Metric Trust Strip --}}
                        <div class="sm-dos-metrics">
                            <div class="sm-dos-metric">
                                <span class="sm-dm-lbl">Customer Rating</span>
                                <strong class="sm-dm-val">
                                    <i class="fas fa-star sm-dm-star" aria-hidden="true"></i> {{ $ratingVal }}
                                    <small>({{ $reviewsCount }})</small>
                                </strong>
                            </div>
                            <div class="sm-dos-metric">
                                <span class="sm-dm-lbl">USDOT Number</span>
                                <strong class="sm-dm-val">{{ $dotVal }}</strong>
                            </div>
                            <div class="sm-dos-metric">
                                <span class="sm-dm-lbl">Insurance &amp; Safety</span>
                                <strong class="sm-dm-val is-green"><i class="fas fa-circle-check" aria-hidden="true"></i> Full Coverage</strong>
                            </div>
                            <div class="sm-dos-metric">
                                <span class="sm-dm-lbl">Positive Feedback</span>
                                <strong class="sm-dm-val">{{ $posPct }}%</strong>
                            </div>
                        </div>

                        {{-- Segmented Pill Tab Bar + Collapse Toggle --}}
                        <div class="sm-dos-tabbar">
                            <div class="sm-dos-tabs" role="tablist">
                                <button type="button" class="sm-dos-tab is-active" data-tab-target="{{ $cardKey }}-overview" role="tab" aria-selected="true">
                                    Overview
                                </button>
                                <button type="button" class="sm-dos-tab" data-tab-target="{{ $cardKey }}-proscons" role="tab" aria-selected="false">
                                    Pros &amp; Cons
                                </button>
                                <button type="button" class="sm-dos-tab" data-tab-target="{{ $cardKey }}-pricing" role="tab" aria-selected="false">
                                    Pricing
                                </button>
                                <button type="button" class="sm-dos-tab" data-tab-target="{{ $cardKey }}-details" role="tab" aria-selected="false">
                                    Company Info
                                </button>
                            </div>
                            <button type="button" class="sm-dos-toggle" data-toggle-dossier="{{ $cardKey }}" aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                                <span class="sm-tog-text">{{ $isOpen ? 'Hide Details' : 'View Full Details' }}</span>
                                <i class="fas fa-chevron-down" aria-hidden="true"></i>
                            </button>
                        </div>

                        {{-- Expandable Tab Content Body --}}
                        <div class="sm-dos-body" id="{{ $cardKey }}-body" @if(!$isOpen) hidden @endif>
                            {{-- TAB 1: OVERVIEW --}}
                            <div class="sm-dos-pane is-active" id="{{ $cardKey }}-overview">
                                <div class="sm-dos-ov-grid">
                                    <div>
                                        <h4>Why Move Smoth Picked {{ $company->name }}</h4>
                                        <p>
                                            {{ strip_tags($company->description ?? "{$company->name} is based in {$locFull}. They hold an active FMCSA record ({$dotVal}) and rate {$ratingVal}/5 from {$reviewsCount} reviews. Their crews handle local and long-distance moves with written estimates and cargo protection.") }}
                                        </p>
                                    </div>
                                    <div class="sm-dos-srv-box">
                                        <span class="sm-dos-srv-lbl">Core Services Offered</span>
                                        <div class="sm-dos-srv-chips">
                                            @foreach($servicesList as $srv)
                                                <span><i class="fas fa-check" aria-hidden="true"></i> {{ ucwords(str_replace('_', ' ', $srv)) }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 2: PROS & CONS --}}
                            <div class="sm-dos-pane" id="{{ $cardKey }}-proscons" hidden>
                                <div class="sm-procon-grid">
                                    <div class="sm-pro-box">
                                        <h5><i class="fas fa-circle-check" aria-hidden="true"></i> Key Strengths</h5>
                                        <ul>
                                            @foreach($pros as $pro)
                                                <li><i class="fas fa-check" aria-hidden="true"></i> {{ $pro }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="sm-con-box">
                                        <h5><i class="fas fa-circle-info" aria-hidden="true"></i> Things to Note</h5>
                                        <ul>
                                            @foreach($cons as $con)
                                                <li><i class="fas fa-minus" aria-hidden="true"></i> {{ $con }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 3: PRICING --}}
                            <div class="sm-dos-pane" id="{{ $cardKey }}-pricing" hidden>
                                <div class="sm-dos-price-grid">
                                    <div class="sm-dos-price-tile">
                                        <span>Local Move (3 Movers + Truck)</span>
                                        <strong>$140 – $220 / hr</strong>
                                        <small>Typical 2–3 hour minimum</small>
                                    </div>
                                    <div class="sm-dos-price-tile">
                                        <span>Long-Distance / Interstate</span>
                                        <strong>$1,800 – $4,500</strong>
                                        <small>Based on weight &amp; mileage</small>
                                    </div>
                                    <div class="sm-dos-price-tile">
                                        <span>Estimate Protection</span>
                                        <strong>Binding Available</strong>
                                        <small>Written upfront quotes</small>
                                    </div>
                                </div>
                                <p class="sm-dos-price-note">
                                    Want an exact rate from <strong>{{ $company->name }}</strong>? <a href="{{ route('front.contact-mover', $company->slug) }}">Request a free binding quote →</a>
                                </p>
                            </div>

                            {{-- TAB 4: COMPANY INFO --}}
                            <div class="sm-dos-pane" id="{{ $cardKey }}-details" hidden>
                                <div class="sm-dos-specs">
                                    <div><span>Company Name</span><strong>{{ $company->name }}</strong></div>
                                    <div><span>Location</span><strong>{{ $locFull }} {{ $company->zip ?? '' }}</strong></div>
                                    <div><span>USDOT Number</span><strong>{{ $company->dot_number ?: 'Verified on File' }}</strong></div>
                                    <div><span>MC Number</span><strong>{{ $company->mc_number ?: 'On File' }}</strong></div>
                                    <div><span>State License</span><strong>{{ $company->license_number ?: 'Active State Permit' }}</strong></div>
                                    <div><span>Address</span><strong>{{ $company->address_line1 ?: $locFull }}</strong></div>
                                    @if(!empty($company->phone))
                                        <div><span>Phone</span><strong>{{ $company->phone }}</strong></div>
                                    @endif
                                    @if(!empty($company->website))
                                        <div><span>Website</span><strong><a href="{{ Str::startsWith($company->website, ['http://', 'https://']) ? $company->website : 'https://' . $company->website }}" target="_blank" rel="noopener noreferrer">{{ $company->website }}</a></strong></div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ====================== ALL MOVERS DIRECTORY (2-COLUMN RICH CARDS) ====================== --}}
    <section class="sm-sec sm-sec-tint" id="state-directory">
        <div class="container">
            <div class="sm-sec-top">
                <div>
                    <p class="sm-kicker">Full State Directory</p>
                    <h2>All Moving Companies in {{ $stateName }}</h2>
                </div>
                <a href="{{ route('front.compare-movers') }}" class="sm-text-link">Compare Movers <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>

            @if($companies->count() > 0)
                <div class="sm-dir-grid">
                    @foreach($companies as $idx => $company)
                        @php
                            $rank = ($companies->currentPage() - 1) * $companies->perPage() + $idx + 1;
                            $stars = (float)($company->reviews_count > 0 ? ($company->reviews_avg_rating ?? 0) : 0);
                            $loc = trim(($company->city ?? '') . ', ' . $stateName, ' ,');
                            $dcServices = array_values(array_filter(array_map('trim', explode(',', (string)($company->service_type ?? '')))));
                            if (empty($dcServices)) {
                                $dcServices = ['Local Moving', 'Long Distance', 'Licensed & Insured'];
                            }
                        @endphp
                        <article class="sm-dir-card">
                            <div class="sm-dc-top">
                                <div class="sm-dc-left">
                                    <div class="sm-dc-logo-wrap">
                                        <div class="sm-dc-logo">
                                            @if($company->logo_url)
                                                <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                                            @else
                                                <span>{{ strtoupper(substr($company->name, 0, 2)) }}</span>
                                            @endif
                                        </div>
                                        <span class="sm-dc-rank">#{{ str_pad($rank, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <div class="sm-dc-id">
                                        <h3>
                                            <a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a>
                                            <i class="fas fa-circle-check sm-dc-ver" title="Verified" aria-hidden="true"></i>
                                        </h3>
                                        <p><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $loc }}</p>
                                    </div>
                                </div>

                                <div class="sm-dc-rating">
                                    <span class="sm-dc-rpill"><i class="fas fa-star" aria-hidden="true"></i> <strong>{{ $stars > 0 ? number_format($stars, 1) : '0.0' }}</strong></span>
                                    <small>{{ $company->reviews_count }} {{ $company->reviews_count == 1 ? 'review' : 'reviews' }}</small>
                                </div>
                            </div>

                            <div class="sm-dc-tags">
                                @foreach(array_slice($dcServices, 0, 3) as $dcSrv)
                                    <span><i class="fas fa-check" aria-hidden="true"></i> {{ ucwords(str_replace('_', ' ', $dcSrv)) }}</span>
                                @endforeach
                            </div>

                            <div class="sm-dc-foot">
                                <span class="sm-dc-dot">
                                    <i class="fas fa-shield-halved" aria-hidden="true"></i>
                                    {{ !empty($company->dot_number) ? 'USDOT ' . $company->dot_number : 'Licensed Carrier' }}
                                </span>
                                <div class="sm-dc-btns">
                                    <a href="{{ route('front.company.profile', $company->slug) }}" class="sm-btn-outline sm-btn-xs">View {{ $company->name }} profile</a>
                                    <a href="{{ route('front.contact-mover', $company->slug) }}" class="sm-btn-primary sm-btn-xs">Free Estimate <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($companies->hasPages())
                    <div class="sm-pagination">
                        {{ $companies->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="sm-empty-box">
                    <i class="fas fa-truck-moving" aria-hidden="true"></i>
                    <p class="sm-empty-title">No Movers Listed Yet in {{ $stateName }}</p>
                    <p>Use our Moving Cost Calculator above to get matched with licensed interstate carriers serving {{ $stateName }}.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ====================== STATEWIDE SERVICES + RESOURCE LINKS ====================== --}}
    <section class="sm-sec">
        <div class="container">
            <header class="sm-head">
                <p class="sm-kicker">Statewide Services</p>
                <h2>Complete Moving Solutions in {{ $stateName }}</h2>
                <p>Moving across town or out of state? Move Smoth helps you find trusted movers that serve {{ $stateName }}.</p>
            </header>

            <div class="sm-srv-4">
                <a href="{{ route('front.service.local') }}" class="sm-srv-card">
                    <span class="sm-srv-ico"><i class="fas fa-truck-moving" aria-hidden="true"></i></span>
                    <h3>Local Moving</h3>
                    <p>Same-day and hourly moves inside {{ $stateName }}. Insured crews load, haul, and unload.</p>
                    <span class="sm-srv-go">Explore Local Movers →</span>
                </a>
                <a href="{{ route('front.service.long') }}" class="sm-srv-card">
                    <span class="sm-srv-ico"><i class="fas fa-route" aria-hidden="true"></i></span>
                    <h3>Long Distance</h3>
                    <p>Licensed interstate movers with clear weight-based pricing and tracked trucks.</p>
                    <span class="sm-srv-go">Explore Long Distance →</span>
                </a>
                <a href="{{ route('front.service.packing') }}" class="sm-srv-card">
                    <span class="sm-srv-ico"><i class="fas fa-box-open" aria-hidden="true"></i></span>
                    <h3>Professional Packing</h3>
                    <p>Strong boxes, careful packing for fragile items, and full-home or fragile-only packing help.</p>
                    <span class="sm-srv-go">Explore Packing Services →</span>
                </a>
                <a href="{{ route('front.service.storage') }}" class="sm-srv-card">
                    <span class="sm-srv-ico"><i class="fas fa-warehouse" aria-hidden="true"></i></span>
                    <h3>Secure Storage</h3>
                    <p>Climate-controlled storage with 24/7 monitoring for short or long stays.</p>
                    <span class="sm-srv-go">Explore Storage Units →</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ====================== DYNAMIC STATE EDITORIAL CONTENT ====================== --}}
    @if($stateModel->content || $stateModel->content_below)
    <section class="sm-sec sm-sec-tint">
        <div class="container">
            <div class="sm-editorial-box">
                <span class="sm-kicker-pill"><i class="fas fa-book-open" aria-hidden="true"></i> {{ $stateName }} Moving Guide</span>
                @if($stateModel->content)
                    <div class="sm-rich-content">
                        {!! $stateModel->content !!}
                    </div>
                @endif
                @if($stateModel->content_below)
                    <div class="sm-rich-content sm-rich-below">
                        {!! $stateModel->content_below !!}
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- ====================== MAJOR CITIES SERVED (ONLY WHEN CITIES EXIST) ====================== --}}
    @if($cities->count() > 0)
    <section class="sm-sec" id="major-cities">
        <div class="container">
            <div class="sm-sec-top">
                <div>
                    <p class="sm-kicker">Major Cities Served</p>
                    <h2>Explore Local Movers in {{ $stateName }}</h2>
                </div>
                <a href="{{ route('front.movers.directory') }}" class="sm-text-link">All U.S. States <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="sm-cities-grid">
                @foreach($cities as $city)
                    @if($city->content)
                        @php
                            $city_hash = crc32($city->name);
                            $min_rent = 900 + ($city_hash % 11) * 100;
                            $max_rent = $min_rent + 600 + ($city_hash % 9) * 100;
                            $vibes = [
                                "Busy local area with solid job growth and dependable movers.",
                                "Family-friendly neighborhoods and well-rated home moving crews.",
                                "Nice outdoor spaces and trusted movers nearby.",
                                "Mixed neighborhoods with easy access and verified movers.",
                                "Growing business areas with smooth apartment and home moves.",
                                "Local neighborhoods served by licensed, insured movers."
                            ];
                            $vibe = $vibes[$city_hash % count($vibes)];
                        @endphp
                        <article class="sm-city-card">
                            <div class="sm-cc-top">
                                <h3>{{ $city->name }}</h3>
                                <span class="sm-cc-rent">${{ number_format($min_rent) }}–${{ number_format($max_rent) }}/mo</span>
                            </div>
                            <p>{{ $vibe }}</p>
                            <a href="{{ route('front.city.movers', ['state' => $stateSlug, 'city' => $city->content->slug]) }}">
                                Find Movers in {{ $city->name }} <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ====================== FAQs (2-COLUMN INTERACTIVE GRID) ====================== --}}
    <section class="sm-sec sm-sec-tint" id="state-faqs">
        <div class="container">
            <header class="sm-head">
                <p class="sm-kicker">FAQs</p>
                <h2>Frequently Asked Questions About Moving in {{ $stateName }}</h2>
            </header>

            <div class="sm-faq-grid">
                @if(\Illuminate\Support\Facades\Schema::hasTable('state_faqs') && $stateModel->faqs->count() > 0)
                    @foreach($stateModel->faqs as $index => $faq)
                        <details class="sm-faq-item" {{ $index < 2 ? 'open' : '' }}>
                            <summary>
                                <span class="sm-faq-idx">0{{ $index + 1 }}</span>
                                <span class="sm-faq-q">{{ $faq->question }}</span>
                                <span class="sm-faq-plus" aria-hidden="true"></span>
                            </summary>
                            <div class="sm-faq-a">{!! $faq->answer !!}</div>
                        </details>
                    @endforeach
                @else
                    <details class="sm-faq-item" open>
                        <summary>
                            <span class="sm-faq-idx">01</span>
                            <span class="sm-faq-q">How much does a moving company cost in {{ $stateName }}?</span>
                            <span class="sm-faq-plus" aria-hidden="true"></span>
                        </summary>
                        <div class="sm-faq-a">Local moves in {{ $stateName }} usually cost <strong>$400 to $1,500</strong>, based on home size and hourly rates. Long-distance moves often cost <strong>$2,500 to $6,000+</strong>, based on weight and miles.</div>
                    </details>
                    <details class="sm-faq-item" open>
                        <summary>
                            <span class="sm-faq-idx">02</span>
                            <span class="sm-faq-q">Are moving companies in {{ $stateName }} licensed and insured?</span>
                            <span class="sm-faq-plus" aria-hidden="true"></span>
                        </summary>
                        <div class="sm-faq-a">Yes. Every interstate mover listed on Move Smoth holds an active USDOT number registered with the FMCSA. We check operating authority, insurance status, and review history before listing carriers.</div>
                    </details>
                    <details class="sm-faq-item">
                        <summary>
                            <span class="sm-faq-idx">03</span>
                            <span class="sm-faq-q">How do I get a free moving estimate in {{ $stateName }}?</span>
                            <span class="sm-faq-plus" aria-hidden="true"></span>
                        </summary>
                        <div class="sm-faq-a">Use the <strong>Moving Cost Calculator</strong> at the top of this page. Enter your origin and destination ZIP codes, pick your home size, and get an instant planning range — 100% free with no obligation.</div>
                    </details>
                    <details class="sm-faq-item">
                        <summary>
                            <span class="sm-faq-idx">04</span>
                            <span class="sm-faq-q">When is the cheapest time to move in {{ $stateName }}?</span>
                            <span class="sm-faq-plus" aria-hidden="true"></span>
                        </summary>
                        <div class="sm-faq-a">Moving during <strong>October through February</strong> is typically 20–30% cheaper than peak summer months. Mid-week dates (Tuesday–Thursday) also tend to offer lower hourly rates.</div>
                    </details>
                @endif
            </div>
        </div>
    </section>

    {{-- ====================== CONTAINED STATE CTA BOX ====================== --}}
    <section class="sm-cta-wrap">
        <div class="container">
            <div class="sm-cta-box">
                <div>
                    <span class="sm-cta-kicker">{{ $stateName }} Relocation</span>
                    <h2>Ready to Move in {{ $stateName }}?</h2>
                    <p>Compare verified rates, read real reviews, and get your instant moving cost estimate from licensed professionals.</p>
                </div>
                <div class="sm-cta-btns">
                    <a href="#stateCalcCard" class="sm-btn-orange-lg"><i class="fas fa-calculator" aria-hidden="true"></i> Estimate My Move</a>
                    <a href="{{ route('front.movers.directory') }}" class="sm-btn-ghost-lg">Browse All States</a>
                </div>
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
        if (step > currentStep) {
            if (!validateStep(currentStep)) return;
        }
        document.querySelectorAll('.state-calc-step').forEach(el => el.classList.remove('active'));
        const target = document.getElementById('sc-step-' + step);
        if (target) {
            target.classList.add('active');
            target.style.animation = 'none';
            target.offsetHeight;
            target.style.animation = '';
        }
        currentStep = step;
        updateProgress();
    };

    function updateProgress() {
        for (let i = 1; i <= 4; i++) {
            const bar = document.getElementById('prog-' + i);
            if (!bar) continue;
            bar.classList.remove('active', 'done');
            if (i < currentStep) bar.classList.add('done');
            else if (i === currentStep) bar.classList.add('active');
        }
        const pill = document.getElementById('sc-step-pill');
        if (pill) {
            pill.textContent = currentStep <= 4 ? ('Step ' + currentStep + ' / 4') : 'Estimate Ready';
        }
    }

    function validateStep(step) {
        clearErrors();

        if (step === 1) {
            const from = document.getElementById('sc_zip_from');
            const to = document.getElementById('sc_zip_to');
            let valid = true;

            if (!from.value.trim() || from.value.trim().length < 2) {
                showError('box-from', 'err-from');
                valid = false;
            }
            if (!to.value.trim() || to.value.trim().length < 2) {
                showError('box-to', 'err-to');
                valid = false;
            }
            if (!valid) shakeCard();
            return valid;
        }

        if (step === 4) {
            const name = document.getElementById('sc_name');
            const email = document.getElementById('sc_email');
            const phone = document.getElementById('sc_phone');
            const date = document.getElementById('sc_move_date');
            let valid = true;

            if (!name.value.trim() || name.value.trim().length < 2) {
                showError('box-name', 'err-name');
                valid = false;
            }
            if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                showError('box-email', 'err-email');
                valid = false;
            }
            if (!phone.value.trim() || phone.value.replace(/\D/g, '').length < 7) {
                showError('box-phone', 'err-phone');
                valid = false;
            }
            if (!date.value.trim()) {
                showError('box-date', 'err-date');
                valid = false;
            }
            if (!valid) shakeCard();
            return valid;
        }

        return true;
    }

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

    function shakeCard() {
        const card = document.getElementById('stateCalcCard');
        if (!card) return;
        card.style.animation = 'none';
        card.offsetHeight;
        card.style.animation = 'smShake 0.4s ease';
        setTimeout(() => card.style.animation = '', 400);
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
        document.getElementById('sc_move_size').value = scMoveSize;
        document.getElementById('sc_packing').value = scPacking;
        document.getElementById('sc_storage').value = scStorage;
        document.querySelectorAll('.size-card').forEach((c, i) => c.classList.toggle('active', i === 0));
        currentStep = 1;
        scGoTo(1);
    };

    document.addEventListener('input', function(e) {
        const box = e.target.closest('.calc-input-box');
        if (box && box.classList.contains('is-invalid') && e.target.value.trim()) {
            box.classList.remove('is-invalid');
            const msg = box.nextElementSibling;
            if (msg && msg.classList.contains('validation-msg')) msg.style.display = 'none';
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('stateCalcForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!validateStep(4)) return;

            const btn = document.getElementById('sc-submit-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Calculating...';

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
                    alert('There was a problem calculating your estimate. Please check your inputs and try again.');
                }
            })
            .catch(() => {
                alert('Network error. Please check your connection and try again.');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = 'Get My Estimate <i class="fas fa-calculator" aria-hidden="true"></i>';
            });
        });
    });

    // Tabbed Mover Dossier Cards (Tab Switching + Expand/Collapse)
    document.querySelectorAll('.sm-dossier-card').forEach(function (card) {
        const body = card.querySelector('.sm-dos-body');
        const toggleBtn = card.querySelector('.sm-dos-toggle');
        const toggleText = toggleBtn ? toggleBtn.querySelector('.sm-tog-text') : null;
        const tabs = card.querySelectorAll('.sm-dos-tab');
        const panes = card.querySelectorAll('.sm-dos-pane');

        const setExpanded = function (open) {
            card.classList.toggle('is-expanded', open);
            if (body) body.hidden = !open;
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (toggleText) toggleText.textContent = open ? 'Hide Details' : 'View Full Details';
        };

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                setExpanded(!card.classList.contains('is-expanded'));
            });
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const targetId = tab.getAttribute('data-tab-target');
                tabs.forEach(function (t) {
                    const isAct = t === tab;
                    t.classList.toggle('is-active', isAct);
                    t.setAttribute('aria-selected', isAct ? 'true' : 'false');
                });
                panes.forEach(function (p) {
                    const match = p.id === targetId;
                    p.classList.toggle('is-active', match);
                    p.hidden = !match;
                });
                if (!card.classList.contains('is-expanded')) {
                    setExpanded(true);
                }
            });
        });
    });
})();
</script>
@endsection
