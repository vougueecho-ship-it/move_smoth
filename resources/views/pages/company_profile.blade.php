<!--email_off-->
@extends('layouts.master')

@section('title', $company->meta_title)
@section('meta_description', $company->meta_description)
@section('og_title', \Illuminate\Support\Str::limit($company->name . ($company->city ? ' — ' . $company->city : '') . ' | Move Smoth', 60, ''))
@section('og_description', \Illuminate\Support\Str::limit($company->meta_description, 145))
@section('og_image', $company->logo_url ?: asset('images/ms-hero-movers.jpg'))

@section('schema_breadcrumb')
@php
    $breadcrumbSchema = [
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
                'item' => route('front.movers'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $company->name,
                'item' => url()->current(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('schema')
@php
    $approvedReviews = $company->reviews()->where('status', 'approved')->latest()->get();
    $schemaCity = trim((string) ($company->city ?? ''));
    $schemaStateCode = trim((string) ($company->state->code ?? ''));
    $schemaStateName = trim((string) ($company->state->name ?? ''));
    $schemaStreet = trim((string) ($company->address_line1 ?? ''));
    $schemaZipDigits = preg_replace('/\D+/', '', (string) ($company->zip ?? ''));

    if ($schemaZipDigits === '' && preg_match('/\b(\d{4,5})(?:-\d{4})?\b/', $schemaStreet, $zipMatch)) {
        $schemaZipDigits = $zipMatch[1];
    }

    $schemaPostalCode = $schemaZipDigits !== ''
        ? str_pad(substr($schemaZipDigits, -5), 5, '0', STR_PAD_LEFT)
        : '';

    $schemaStreetClean = $schemaStreet;
    if ($schemaCity !== '') {
        $schemaStreetClean = preg_replace('/,?\s*' . preg_quote($schemaCity, '/') . '\b.*$/i', '', $schemaStreetClean) ?? $schemaStreetClean;
    }
    if ($schemaStateCode !== '') {
        $schemaStreetClean = preg_replace('/,?\s*' . preg_quote($schemaStateCode, '/') . '\b.*$/i', '', $schemaStreetClean) ?? $schemaStreetClean;
    }
    $schemaStreetClean = preg_replace('/,?\s*\d{4,5}(?:-\d{4})?\s*$/', '', $schemaStreetClean) ?? $schemaStreetClean;
    $schemaStreetClean = trim($schemaStreetClean, " ,");
    if ($schemaStreetClean === '') {
        $schemaStreetClean = $schemaStreet !== '' ? $schemaStreet : 'Address on file';
    }

    $displayAddressParts = array_values(array_filter([
        $schemaStreetClean !== 'Address on file' ? $schemaStreetClean : null,
        $schemaCity,
        trim(($schemaStateName ?: $schemaStateCode) . ($schemaPostalCode ? ' ' . $schemaPostalCode : '')),
    ]));
    $displayFullAddress = implode(', ', $displayAddressParts);

    $locationLabel = trim($schemaCity . ($schemaStateName ? ', ' . $schemaStateName : ($schemaStateCode ? ', ' . $schemaStateCode : '')));
    $serviceMap = [
        'local' => 'local moving',
        'long_distance' => 'long-distance interstate moving',
        'commercial' => 'commercial and office relocations',
        'packing' => 'professional packing and crating',
        'storage' => 'secure storage solutions',
        'residential' => 'residential household moves',
    ];
    $parsedServices = array_values(array_filter(array_map('trim', explode(',', (string) ($company->service_type ?? '')))));
    $offeredList = collect($parsedServices)->map(fn($s) => $serviceMap[$s] ?? null)->filter()->values()->all();
    $offeredText = !empty($offeredList) ? implode(', ', $offeredList) : 'local and long-distance moving services';

    $dotText = $company->dot_number ? 'USDOT #' . $company->dot_number : null;
    $mcText = $company->mc_number ? 'MC #' . $company->mc_number : null;
    $licenseBits = array_values(array_filter([$dotText, $mcText]));
    $licenseAnswer = !empty($licenseBits)
        ? $company->name . ' holds ' . implode(' and ', $licenseBits) . ($locationLabel ? ' and operates out of ' . $locationLabel : '') . '. Customers can verify active authority and insurance directly on the FMCSA SAFER database before booking.'
        : $company->name . ($locationLabel ? ' operates in ' . $locationLabel : '') . '. Always confirm active state or federal carrier authority and cargo insurance certificates prior to booking.';

    $revCountNum = $approvedReviews->count();
    $revAvgStr = $revCountNum > 0 ? number_format((float) $approvedReviews->avg('rating'), 1) : null;
    $ratingAnswer = $revCountNum > 0
        ? $company->name . ' currently holds an average rating of ' . $revAvgStr . ' out of 5 based on ' . $revCountNum . ' approved customer ' . ($revCountNum === 1 ? 'review' : 'reviews') . ' on Move Smoth.'
        : $company->name . ' does not yet have published customer reviews on Move Smoth. Past customers can submit a verified move review directly from this profile.';

    $contactMethod = $company->phone
        ? 'Call ' . $company->name . ' at ' . $company->phone . ' or request a written estimate directly through the quote form on this Move Smoth profile.'
        : 'Use the quote form on this Move Smoth profile to request a written moving estimate from ' . $company->name . '.';

    $profileFaqs = [
        [
            'q' => 'What USDOT or MC license does ' . $company->name . ' hold?',
            'a' => $licenseAnswer,
        ],
        [
            'q' => 'What moving services does ' . $company->name . ' offer' . ($locationLabel ? ' in ' . $locationLabel : '') . '?',
            'a' => $company->name . ($locationLabel ? ' serves ' . $locationLabel . ' and surrounding routes with ' : ' provides ') . $offeredText . '.',
        ],
        [
            'q' => 'What is the customer rating for ' . $company->name . '?',
            'a' => $ratingAnswer,
        ],
        [
            'q' => 'How do I contact ' . $company->name . ' for a quote?',
            'a' => $contactMethod,
        ],
    ];

    $cleanReviewText = function (?string $text): string {
        $decoded = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/', ' ', $decoded));
    };

    $identifiers = [];
    if (!empty($company->dot_number)) {
        $identifiers[] = [
            '@type' => 'PropertyValue',
            'propertyID' => 'USDOT',
            'value' => (string) $company->dot_number,
        ];
    }
    if (!empty($company->mc_number)) {
        $identifiers[] = [
            '@type' => 'PropertyValue',
            'propertyID' => 'MC',
            'value' => (string) $company->mc_number,
        ];
    }

    $addressSchema = array_filter([
        '@type' => 'PostalAddress',
        'streetAddress' => $schemaStreetClean !== 'Address on file' ? $schemaStreetClean : null,
        'addressLocality' => $schemaCity ?: null,
        'addressRegion' => $schemaStateCode ?: null,
        'postalCode' => $schemaPostalCode ?: null,
        'addressCountry' => 'US',
    ]);

    $reviewSchemas = $approvedReviews->take(5)->map(function ($review) use ($cleanReviewText) {
        return [
            '@type' => 'Review',
            'author' => [
                '@type' => 'Person',
                'name' => $cleanReviewText($review->name ?: 'Verified Customer'),
            ],
            'datePublished' => optional($review->created_at)->toIso8601String(),
            'reviewBody' => $cleanReviewText($review->comment),
            'reviewRating' => [
                '@type' => 'Rating',
                'ratingValue' => (string) $review->rating,
                'bestRating' => '5',
                'worstRating' => '1',
            ],
        ];
    })->values()->all();

    $movingCompanySchema = [
        '@context' => 'https://schema.org',
        '@type' => 'MovingCompany',
        '@id' => url()->current() . '#movingcompany',
        'name' => $company->name,
        'image' => $company->logo_url ?: asset('images/logo.png'),
        'telephone' => $company->phone ?: '+1-406-505-9198',
        'email' => $company->email ?: 'contact@movesmoth.com',
        'url' => url()->current(),
        'address' => $addressSchema,
        'isPartOf' => [
            '@id' => 'https://movesmoth.com/#website',
        ],
    ];
    if (!empty($identifiers)) {
        $movingCompanySchema['identifier'] = $identifiers;
    }
    if ($locationLabel !== '') {
        $movingCompanySchema['areaServed'] = [
            '@type' => 'Place',
            'name' => $locationLabel,
        ];
    }
    if ($revCountNum > 0) {
        $movingCompanySchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => $revAvgStr,
            'reviewCount' => (string) $revCountNum,
            'bestRating' => '5',
            'worstRating' => '1',
        ];
        $movingCompanySchema['review'] = $reviewSchemas;
    }

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($faq) => [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ], $profileFaqs),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($movingCompanySchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('custom_styles')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/pages/company_profile.css') }}?v=cp50" rel="stylesheet">
@endsection

@section('content')
@php
    $heroRating = number_format($approvedReviews->avg('rating') ?: 0.0, 1);
    $heroCount = $approvedReviews->count();
    $fiveStarCount = $approvedReviews->where('rating', '>=', 4.5)->count();
    $fourStarCount = $approvedReviews->where('rating', '>=', 3.5)->where('rating', '<', 4.5)->count();
    $threeStarCount = $approvedReviews->where('rating', '>=', 2.5)->where('rating', '<', 3.5)->count();
    $twoStarCount = $approvedReviews->where('rating', '>=', 1.5)->where('rating', '<', 2.5)->count();
    $oneStarCount = $approvedReviews->where('rating', '<', 1.5)->count();
    $totalApproved = max($heroCount, 1);
    $fiveStarPercent = round(($fiveStarCount / $totalApproved) * 100);
    $fourStarPercent = round(($fourStarCount / $totalApproved) * 100);
    $threeStarPercent = round(($threeStarCount / $totalApproved) * 100);
    $twoStarPercent = round(($twoStarCount / $totalApproved) * 100);
    $oneStarPercent = round(($oneStarCount / $totalApproved) * 100);
    $services = array_values(array_filter(array_map('trim', explode(',', $company->service_type ?: 'local,long_distance'))));
    $serviceLabels = [
        'local' => 'Local moving',
        'long_distance' => 'Long-distance & interstate',
        'commercial' => 'Commercial & office',
        'packing' => 'Packing & crating',
        'storage' => 'Storage',
        'residential' => 'Residential moves',
    ];
    $cityStateStr = trim(($company->city ?: '') . (($company->state->name ?? false) ? ', ' . $company->state->name : ''));
    $ratingLabel = $heroRating >= 4.5 ? 'Excellent' : ($heroRating >= 4.0 ? 'Very good' : ($heroRating >= 3.0 ? 'Average' : ($heroCount ? 'Mixed' : 'New')));
    $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $company->name) ?: 'MS', 0, 2));
    $truckLabel = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $company->name), 14, ''));
    $pitch = $company->description
        ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($company->description))), 160)
        : ('Moving services' . ($cityStateStr ? ' from ' . $cityStateStr : '') . ($company->dot_number ? ' · USDOT ' . $company->dot_number . ' on file' : '') . '.');
    $serviceLine = collect($services)->map(fn ($s) => $serviceLabels[$s] ?? null)->filter()->take(3)->implode(', ');
@endphp

{{-- Company profile — hero + tabs + sidebar (MoveSmoth colors) --}}
<div class="ms-cp" id="top">

    <section class="ms-cp-hero">
        <div class="container ms-cp-hero-inner">
            <nav class="ms-cp-bc" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <a href="{{ route('front.movers') }}">Movers</a>
                @if($company->state->name ?? false)
                    <span>/</span>
                    <span>{{ $company->state->name }}</span>
                @endif
                <span>/</span>
                <span>{{ $company->name }}</span>
            </nav>

            <div class="ms-cp-hgrid">
                <div class="ms-cp-hero-copy">
                    <div class="ms-cp-idr">
                        <div class="ms-cp-mark {{ $company->logo_url ? 'has-img' : '' }}">
                            @if($company->logo_url)
                                <img width="72" height="72" title="{{ $company->name }} logo" src="{{ $company->logo_url }}" alt="{{ $company->name }} logo">
                            @else
                                <span aria-hidden="true">{{ $initials }}</span>
                            @endif
                        </div>
                        <span class="ms-cp-vt"><i class="fas fa-check" aria-hidden="true"></i> Verified listing</span>
                    </div>

                    <h1 class="ms-cp-big">{{ $company->name }}</h1>
                    <p class="ms-cp-pitch">{{ $pitch }}</p>

                    <div class="ms-cp-cta">
                        <a class="ms-cp-hb ms-cp-hb-p" href="{{ route('front.review.form', $company->slug) }}">
                            <i class="fas fa-star" aria-hidden="true"></i>
                            Write a review
                        </a>
                    </div>
                </div>

                <div class="ms-cp-scene" aria-hidden="true">
                    <svg viewBox="0 0 520 400" role="presentation">
                        <circle cx="420" cy="110" r="74" fill="rgba(242,107,58,.16)"/>
                        <circle cx="420" cy="110" r="44" fill="rgba(242,107,58,.22)"/>
                        <g fill="rgba(255,255,255,.09)">
                            <rect x="20" y="200" width="58" height="130"/><rect x="86" y="150" width="46" height="180"/>
                            <rect x="140" y="215" width="64" height="115"/><rect x="300" y="170" width="52" height="160"/>
                            <rect x="360" y="130" width="60" height="200"/><rect x="428" y="205" width="70" height="125"/>
                        </g>
                        <g fill="rgba(242,107,58,.55)">
                            <rect x="98" y="170" width="6" height="8"/><rect x="114" y="190" width="6" height="8"/>
                            <rect x="98" y="214" width="6" height="8"/><rect x="376" y="152" width="6" height="8"/>
                            <rect x="398" y="176" width="6" height="8"/><rect x="376" y="200" width="6" height="8"/>
                            <rect x="314" y="192" width="6" height="8"/><rect x="36" y="222" width="6" height="8"/>
                        </g>
                        <rect x="-40" y="330" width="600" height="52" fill="#0B1F38"/>
                        <path d="M-40 356 H560" stroke="rgba(255,255,255,.35)" stroke-width="3" stroke-dasharray="26 20"/>
                        <g class="ms-cp-truck">
                            <rect x="40" y="226" width="250" height="104" rx="8" fill="#ffffff"/>
                            <rect x="40" y="300" width="250" height="12" fill="#F26B3A"/>
                            <text x="165" y="272" text-anchor="middle" font-family="Outfit,sans-serif" font-weight="800" font-size="22" fill="#0F2B4C">{{ e($truckLabel) }}</text>
                            <text x="165" y="292" text-anchor="middle" font-family="Outfit,sans-serif" font-weight="600" font-size="11" fill="#F26B3A" letter-spacing="2">MOVERS</text>
                            <path d="M296 256 h58 l36 36 v38 h-94 z" fill="#F26B3A"/>
                            <path d="M310 268 h32 l22 24 h-54 z" fill="#0F2B4C" opacity=".75"/>
                            <rect x="384" y="306" width="10" height="8" rx="2" fill="#fff"/>
                            <g fill="#0B1F38">
                                <circle class="ms-cp-wh" cx="92" cy="334" r="18"/>
                                <circle class="ms-cp-wh" cx="140" cy="334" r="18"/>
                                <circle class="ms-cp-wh" cx="340" cy="334" r="18"/>
                            </g>
                            <g fill="#C5D0DB">
                                <circle cx="92" cy="334" r="7"/><circle cx="140" cy="334" r="7"/><circle cx="340" cy="334" r="7"/>
                            </g>
                        </g>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    {{-- Floating dock under hero --}}
    <div class="ms-cp-dock-wrap">
        <div class="container">
            <div class="ms-cp-dock">
                <div class="ms-cp-dock-score">
                    <span class="ms-cp-dock-num">{{ $heroRating }}</span>
                    <div class="ms-cp-dock-score-meta">
                        <div class="ms-cp-stars" aria-hidden="true">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{ $heroRating >= $i ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                        </div>
                        <p>{{ $ratingLabel }} · <a href="#reviews">{{ $heroCount }} reviews</a></p>
                    </div>
                </div>
                <ul class="ms-cp-dock-facts">
                    <li>
                        <i class="fas fa-id-card" aria-hidden="true"></i>
                        <div>
                            <b>{{ $company->dot_number ? 'USDOT ' . $company->dot_number : 'USDOT not listed' }}</b>
                            <span>{{ $company->dot_number ? 'Registration on file' : 'Confirm with mover' }}</span>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        <div>
                            <b>{{ $displayFullAddress ?: ($cityStateStr ?: 'Address on file') }}</b>
                            <span>
                                @if($company->email)
                                    <!--email_off--><a href="mailto:{{ $company->email }}">{{ $company->email }}</a><!--/email_off-->
                                @else
                                    Primary location
                                @endif
                            </span>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-{{ $company->phone ? 'phone' : 'shield-alt' }}" aria-hidden="true"></i>
                        <div>
                            @if($company->phone)
                                <b><a href="tel:{{ preg_replace('/\D+/', '', $company->phone) }}">{{ $company->phone }}</a></b>
                                <span>Call this mover</span>
                            @else
                                <b>{{ ($company->dot_number || $company->mc_number) ? 'Licensed signals' : 'Verify licenses' }}</b>
                                <span>{{ $company->mc_number ? 'MC ' . $company->mc_number : 'Ask for current authority' }}</span>
                            @endif
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="ms-cp-main">
            <div class="ms-cp-content">

                <nav class="ms-cp-jump" aria-label="On this page">
                    <span>Jump to</span>
                    <a href="#reviews" class="cp-nav-tab active">Reviews</a>
                    <a href="#licenses" class="cp-nav-tab">Licensing</a>
                    <a href="#services" class="cp-nav-tab">Services</a>
                    <a href="#overview" class="cp-nav-tab">Overview</a>
                    <a href="#faq" class="cp-nav-tab">FAQ</a>
                </nav>

                <section class="ms-cp-block cp-section" id="reviews">
                    <header class="ms-cp-block-head">
                        <div class="ms-cp-block-title">
                            <span class="ms-cp-num">01</span>
                            <h2>Reviews for {{ $company->name }}</h2>
                        </div>
                    </header>
                    <div class="ms-cp-sum">
                        <div>
                            <b>{{ $heroRating }}</b>
                            <span>out of 5 · {{ $ratingLabel }}</span>
                        </div>
                        <div class="ms-cp-bars">
                            @foreach([5=>$fiveStarPercent,4=>$fourStarPercent,3=>$threeStarPercent,2=>$twoStarPercent,1=>$oneStarPercent] as $star=>$pct)
                                @php
                                    $cnt = match($star) {
                                        5 => $fiveStarCount, 4 => $fourStarCount, 3 => $threeStarCount, 2 => $twoStarCount, default => $oneStarCount,
                                    };
                                @endphp
                                <div>
                                    <span>{{ $star }}★</span>
                                    <i style="--w: {{ $pct }}%"></i>
                                    <span>{{ $cnt }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @php
                        $moveSizeLabels = [
                            'studio' => 'Studio',
                            '1br' => '1 bedroom',
                            '2br' => '2 bedroom',
                            '3br' => '3 bedroom',
                            '4br+' => '4+ bedroom',
                            'office' => 'Office / commercial',
                        ];
                        $moveTypeLabels = [
                            'local' => 'Local move',
                            'interstate' => 'Long-distance',
                            'commercial' => 'Commercial',
                            'specialty' => 'Specialty',
                        ];
                    @endphp

                    <div class="ms-cp-rv-list">
                        @forelse($approvedReviews as $review)
                            @php
                                $rvName = $review->name ?: 'Verified customer';
                                $rvInitials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $rvName) ?: 'VC', 0, 2));
                                $sizeKey = (string) ($review->move_size ?: '');
                                $typeKey = (string) ($review->move_type ?: '');
                                $sizeLabel = $moveSizeLabels[$sizeKey] ?? ($sizeKey !== '' ? $sizeKey : null);
                                $typeLabel = $moveTypeLabels[$typeKey] ?? ($typeKey !== '' ? $typeKey : null);
                                $from = trim(($review->pickup_city ?: '') . (($review->pickupState->name ?? false) ? ', ' . $review->pickupState->name : ''));
                                $to = trim(($review->delivery_city ?: '') . (($review->deliveryState->name ?? false) ? ', ' . $review->deliveryState->name : ''));
                                $routeLabel = ($from && $to) ? ($from . ' → ' . $to) : ($from ?: $to ?: null);
                                $facts = array_values(array_filter([
                                    $sizeLabel,
                                    $typeLabel,
                                    $routeLabel,
                                    $review->move_date ? \Carbon\Carbon::parse($review->move_date)->format('M Y') : null,
                                ]));
                            @endphp
                            <article class="ms-cp-rv">
                                <div class="ms-cp-rv-av" aria-hidden="true">{{ $rvInitials }}</div>
                                <div class="ms-cp-rv-main">
                                    <div class="ms-cp-rv-meta">
                                        <div class="ms-cp-rv-who">
                                            <strong>{{ $rvName }}</strong>
                                            @if($review->would_recommend)
                                                <span class="ms-cp-rv-rec"><i class="fas fa-thumbs-up" aria-hidden="true"></i> Recommends</span>
                                            @endif
                                        </div>
                                        <div class="ms-cp-rv-score" title="{{ number_format((float) $review->rating, 1) }} out of 5">
                                            <b>{{ number_format((float) $review->rating, 1) }}</b>
                                            <div class="ms-cp-stars" aria-hidden="true">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="{{ $review->rating >= $i ? 'fas' : 'far' }} fa-star"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    @if($review->title)
                                        <h3 class="ms-cp-rv-title">{{ $review->title }}</h3>
                                    @endif
                                    @php
                                        $rvComment = trim((string) $review->comment);
                                        $isLongRv = mb_strlen($rvComment) > 220;
                                    @endphp
                                    @if($isLongRv)
                                        <p class="ms-cp-rv-text">
                                            <span class="ms-cp-rv-short">{{ \Illuminate\Support\Str::limit($rvComment, 220, '...') }}</span>
                                            <span class="ms-cp-rv-full" hidden>{{ $rvComment }}</span>
                                            <button type="button" class="ms-cp-rv-more" onclick="toggleReviewText(this)" aria-expanded="false">Show full review</button>
                                        </p>
                                    @else
                                        <p class="ms-cp-rv-text">{{ $rvComment }}</p>
                                    @endif
                                    @if(count($facts))
                                        <p class="ms-cp-rv-facts">
                                            @foreach($facts as $i => $fact)
                                                @if($i > 0)<span class="ms-cp-rv-dot" aria-hidden="true">·</span>@endif
                                                <span>{{ $fact }}</span>
                                            @endforeach
                                        </p>
                                    @endif
                                    <time class="ms-cp-rv-date" datetime="{{ $review->created_at->toDateString() }}">Reviewed {{ $review->created_at->format('M d, Y') }}</time>
                                </div>
                            </article>
                        @empty
                            <div class="ms-cp-empty">
                                <p>No published reviews yet for {{ $company->name }}.</p>
                            </div>
                        @endforelse
                    </div>

                    <aside class="ms-cp-review-invite">
                        <div class="ms-cp-review-invite-icon" aria-hidden="true">
                            <i class="fas fa-comment-dots"></i>
                        </div>
                        <div class="ms-cp-review-invite-copy">
                            <strong>Been a customer?</strong>
                            <p>Your review helps others choose with more confidence.</p>
                        </div>
                        <a class="ms-cp-review-invite-btn" href="{{ route('front.review.form', $company->slug) }}">
                            Write a review
                        </a>
                    </aside>
                </section>

                <section class="ms-cp-block cp-section ms-cp-v50-sec" id="licenses">
                    <header class="ms-cp-v50-head">
                        <div class="ms-cp-v50-title">
                            <span class="ms-cp-v50-ico" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                            <div>
                                <span class="ms-cp-v50-kicker">Section 02</span>
                                <h2>{{ $company->name }} Licensing &amp; Credentials</h2>
                            </div>
                        </div>
                        @if($company->dot_number || $company->mc_number)
                            <span class="ms-cp-v50-pill is-verified">
                                <i class="fas fa-circle-check" aria-hidden="true"></i> Registration on file
                            </span>
                        @endif
                    </header>

                    <p class="ms-cp-v50-sub">
                        Public carrier signals for <strong>{{ $company->name }}</strong> — always confirm active operating authority and insurance certificates before booking.
                    </p>

                    <div class="ms-cp-v50-lic-grid">
                        <div class="ms-cp-v50-lic-card {{ $company->dot_number ? 'is-active' : '' }}">
                            <div class="ms-cp-v50-lic-top">
                                <span class="ms-cp-v50-lic-lbl">USDOT Number</span>
                                <i class="fas fa-id-card" aria-hidden="true"></i>
                            </div>
                            <strong class="ms-cp-v50-lic-val">{{ $company->dot_number ?: 'Not Listed' }}</strong>
                            <span class="ms-cp-v50-status {{ $company->dot_number ? 'is-ok' : 'is-muted' }}">
                                <i class="fas {{ $company->dot_number ? 'fa-circle-check' : 'fa-circle-minus' }}" aria-hidden="true"></i>
                                {{ $company->dot_number ? 'On file' : 'Unverified' }}
                            </span>
                        </div>

                        <div class="ms-cp-v50-lic-card {{ $company->mc_number ? 'is-active' : '' }}">
                            <div class="ms-cp-v50-lic-top">
                                <span class="ms-cp-v50-lic-lbl">MC Authority</span>
                                <i class="fas fa-file-shield" aria-hidden="true"></i>
                            </div>
                            <strong class="ms-cp-v50-lic-val">{{ $company->mc_number ?: 'Not Listed' }}</strong>
                            <span class="ms-cp-v50-status {{ $company->mc_number ? 'is-ok' : 'is-muted' }}">
                                <i class="fas {{ $company->mc_number ? 'fa-circle-check' : 'fa-circle-minus' }}" aria-hidden="true"></i>
                                {{ $company->mc_number ? 'On file' : 'Unverified' }}
                            </span>
                        </div>

                        <div class="ms-cp-v50-lic-card {{ $company->license_number ? 'is-active' : '' }}">
                            <div class="ms-cp-v50-lic-top">
                                <span class="ms-cp-v50-lic-lbl">State License</span>
                                <i class="fas fa-stamp" aria-hidden="true"></i>
                            </div>
                            <strong class="ms-cp-v50-lic-val">{{ $company->license_number ?: 'Not Listed' }}</strong>
                            <span class="ms-cp-v50-status {{ $company->license_number ? 'is-ok' : 'is-muted' }}">
                                <i class="fas {{ $company->license_number ? 'fa-circle-check' : 'fa-circle-minus' }}" aria-hidden="true"></i>
                                {{ $company->license_number ? 'On file' : 'Unverified' }}
                            </span>
                        </div>

                        <div class="ms-cp-v50-lic-card">
                            <div class="ms-cp-v50-lic-top">
                                <span class="ms-cp-v50-lic-lbl">Cargo Insurance</span>
                                <i class="fas fa-umbrella" aria-hidden="true"></i>
                            </div>
                            <strong class="ms-cp-v50-lic-val">Ask Carrier</strong>
                            <span class="ms-cp-v50-status is-warn">
                                <i class="fas fa-circle-info" aria-hidden="true"></i>
                                Confirm certificate
                            </span>
                        </div>
                    </div>
                </section>

                @php
                    $serviceIcons = [
                        'local' => 'fa-house-chimney',
                        'long_distance' => 'fa-route',
                        'commercial' => 'fa-building',
                        'packing' => 'fa-box-open',
                        'storage' => 'fa-warehouse',
                        'residential' => 'fa-couch',
                    ];
                @endphp
                <section class="ms-cp-block cp-section ms-cp-v50-sec" id="services">
                    <header class="ms-cp-v50-head">
                        <div class="ms-cp-v50-title">
                            <span class="ms-cp-v50-ico" aria-hidden="true"><i class="fas fa-truck-fast"></i></span>
                            <div>
                                <span class="ms-cp-v50-kicker">Section 03</span>
                                <h2>Moving Services from {{ $company->name }}</h2>
                            </div>
                        </div>
                    </header>
                    <p class="ms-cp-v50-sub">Relocation services listed by {{ $company->name }} for {{ $cityStateStr ?: 'their service area' }}.</p>

                    <div class="ms-cp-v50-svc-grid">
                        @forelse($services as $srv)
                            @if(isset($serviceLabels[$srv]))
                                <div class="ms-cp-v50-svc-card">
                                    <span class="ms-cp-v50-svc-ico" aria-hidden="true">
                                        <i class="fas {{ $serviceIcons[$srv] ?? 'fa-truck-moving' }}"></i>
                                    </span>
                                    <div class="ms-cp-v50-svc-copy">
                                        <strong>{{ $serviceLabels[$srv] }}</strong>
                                        <span>Available in {{ $cityStateStr ?: 'service area' }}</span>
                                    </div>
                                    <i class="fas fa-circle-check ms-cp-v50-svc-chk" aria-hidden="true"></i>
                                </div>
                            @endif
                        @empty
                            <div class="ms-cp-v50-svc-empty">
                                <i class="fas fa-circle-info" aria-hidden="true"></i>
                                <span>Contact {{ $company->name }} directly to confirm available moving services.</span>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="ms-cp-block cp-section ms-cp-v50-sec" id="overview">
                    <header class="ms-cp-v50-head">
                        <div class="ms-cp-v50-title">
                            <span class="ms-cp-v50-ico" aria-hidden="true"><i class="fas fa-building"></i></span>
                            <div>
                                <span class="ms-cp-v50-kicker">Section 04</span>
                                <h2>{{ $company->name }} Overview</h2>
                            </div>
                        </div>
                    </header>

                    <div class="ms-cp-v50-ov-card">
                        <div class="ms-cp-v50-ov-top">
                            <span class="ms-cp-v50-ov-lbl">About {{ $company->name }}</span>
                            @if($cityStateStr)
                                <span class="ms-cp-v50-ov-loc"><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $cityStateStr }}</span>
                            @endif
                        </div>

                        <div class="ms-cp-v50-ov-body">
                            @if($company->description)
                                {!! $company->description !!}
                            @else
                                <p>{{ $company->name }} is listed on Move Smoth{{ $cityStateStr ? ' serving customers in ' . $cityStateStr : '' }}. Review their licensing credentials, service coverage, and customer feedback before requesting a binding estimate.</p>
                            @endif
                        </div>

                        <div class="ms-cp-v50-ov-foot">
                            <div>
                                <small>Primary Area</small>
                                <strong>{{ $cityStateStr ?: 'Regional Coverage' }}</strong>
                            </div>
                            <div>
                                <small>Services Listed</small>
                                <strong>{{ count($services) > 0 ? count($services) . ' Core Services' : 'Full Relocation' }}</strong>
                            </div>
                            <div>
                                <small>Profile Status</small>
                                <strong class="is-green"><i class="fas fa-circle-check" aria-hidden="true"></i> Active Listing</strong>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="ms-cp-block cp-section" id="faq">
                    <header class="ms-cp-block-head">
                        <div class="ms-cp-block-title">
                            <span class="ms-cp-num">05</span>
                            <h2>{{ $company->name }} FAQ</h2>
                        </div>
                    </header>
                    <div class="ms-cp-faq">
                        @foreach($profileFaqs as $faq)
                            <div class="cp-faq-item ms-cp-faq-item {{ $loop->first ? 'open' : '' }}">
                                <button class="cp-faq-question ms-cp-faq-q" type="button" onclick="toggleFaq(this)">
                                    <span class="ms-cp-faq-ix">Q{{ $loop->iteration }}</span>
                                    <span class="ms-cp-faq-text">{{ $faq['q'] }}</span>
                                    <i class="fas fa-plus" aria-hidden="true"></i>
                                </button>
                                <div class="cp-faq-answer ms-cp-faq-a">
                                    <p>{{ $faq['a'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <aside class="ms-cp-side">
                <div class="ms-cp-quote-slot" id="ms-cp-quote-slot">
                    <div class="ms-cp-quote" id="ms-cp-quote">
                        <div class="ms-cp-quote-head">
                            <span class="ms-cp-quote-badge"><i class="fas fa-bolt" aria-hidden="true"></i> Instant Estimate</span>
                            <h3>Request a free quote</h3>
                            <p>Direct to <strong>{{ $company->name }}</strong></p>
                        </div>

                        <form class="ms-cp-quote-form" action="{{ route('front.contact-mover', $company->slug) }}" method="GET" id="quote-form">
                            <div id="quote-step-1">
                                <div class="ms-cp-quote-route">
                                    <div class="ms-cp-quote-field">
                                        <label for="q-zip-from">Moving from</label>
                                        <div class="field-wrap">
                                            <span class="ms-cp-pin ms-cp-pin-from" aria-hidden="true">A</span>
                                            <input type="text" name="zip_from" id="q-zip-from" placeholder="Origin ZIP code" required autocomplete="off" maxlength="5" inputmode="numeric">
                                            <div class="zip-suggestions" id="sug-zip-from"></div>
                                        </div>
                                        <div class="zip-resolved" id="resolved-zip-from"></div>
                                    </div>

                                    <div class="ms-cp-quote-field">
                                        <label for="q-zip-to">Moving to</label>
                                        <div class="field-wrap">
                                            <span class="ms-cp-pin ms-cp-pin-to" aria-hidden="true">B</span>
                                            <input type="text" name="zip_to" id="q-zip-to" placeholder="Destination ZIP code" required autocomplete="off" maxlength="5" inputmode="numeric">
                                            <div class="zip-suggestions" id="sug-zip-to"></div>
                                        </div>
                                        <div class="zip-resolved" id="resolved-zip-to"></div>
                                    </div>
                                </div>

                                <button class="ms-cp-quote-submit" type="button" id="btn-quote-next">
                                    Get free estimate <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </button>
                                <p class="ms-cp-fine"><i class="fas fa-lock" aria-hidden="true"></i> Free &amp; no obligation. Details stay with this request.</p>
                            </div>
                        </form>

                        <div class="ms-cp-quote-foot">
                            @if($company->phone)
                                <a class="ms-cp-quote-call" href="tel:{{ preg_replace('/\D+/', '', $company->phone) }}">
                                    <i class="fas fa-phone" aria-hidden="true"></i>
                                    <span>{{ $company->phone }}</span>
                                </a>
                            @endif
                            <a class="ms-cp-quote-review" href="{{ route('front.review.form', $company->slug) }}">
                                <i class="fas fa-star" aria-hidden="true"></i> Write a review
                            </a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <div class="ms-cp-mob">
        @if($company->phone)
            <a class="ms-cp-btn-o" href="tel:{{ preg_replace('/\D+/', '', $company->phone) }}">Call</a>
        @endif
        <a class="ms-cp-btn" href="#ms-cp-quote">Free estimate</a>
    </div>

</div>
<!-- ============================== SCRIPTS ============================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ==========================================================
       1. SCROLLSPY FOR NAV TABS
       ========================================================== */
    const navTabs = document.querySelectorAll('.cp-nav-tab');
    const sections = document.querySelectorAll('.cp-section');

    window.addEventListener('scroll', function() {
        let current = 'reviews';
        sections.forEach(sec => {
            const top = sec.offsetTop - 140;
            if (window.scrollY >= top) {
                current = sec.getAttribute('id');
            }
        });
        navTabs.forEach(tab => {
            tab.classList.remove('active');
            if (tab.getAttribute('href') === '#' + current) {
                tab.classList.add('active');
            }
        });
    });

    /* ==========================================================
       1b. QUOTE STICKY (JS — CSS sticky broken by overflow-x)
       Stays visible through FAQ; only releases after column ends.
       ========================================================== */
    const quoteEl = document.getElementById('ms-cp-quote');
    const quoteSlot = document.getElementById('ms-cp-quote-slot');
    const quoteTopGap = 104;

    function clearQuoteSticky() {
        if (!quoteEl || !quoteSlot) return;
        quoteEl.classList.remove('is-fixed');
        quoteEl.style.left = '';
        quoteEl.style.width = '';
        quoteEl.style.top = '';
    }

    function syncQuoteSticky() {
        if (!quoteEl || !quoteSlot) return;

        if (window.innerWidth <= 980) {
            clearQuoteSticky();
            return;
        }

        const quoteH = quoteEl.offsetHeight;
        const slotRect = quoteSlot.getBoundingClientRect();
        const maxTop = slotRect.bottom - quoteH - 16;

        // Still above stick point
        if (slotRect.top > quoteTopGap) {
            clearQuoteSticky();
            return;
        }

        // Column fully past viewport
        if (slotRect.bottom <= 0 || maxTop + quoteH <= 0) {
            clearQuoteSticky();
            return;
        }

        // Stick under header, then ride up with column end (keeps form on FAQ)
        const top = Math.min(quoteTopGap, maxTop);

        quoteEl.classList.add('is-fixed');
        quoteEl.style.width = quoteSlot.offsetWidth + 'px';
        quoteEl.style.left = slotRect.left + 'px';
        quoteEl.style.top = top + 'px';
    }

    window.addEventListener('scroll', syncQuoteSticky, { passive: true });
    window.addEventListener('resize', syncQuoteSticky);
    syncQuoteSticky();

    /* ==========================================================
       2. ZIP CODE AUTOCOMPLETE WITH SUGGESTIONS
       ========================================================== */
    // Top 120 US ZIP codes with city/state for instant matching
    const zipDatabase = [
        {z:'10001',c:'New York',s:'NY'},{z:'10002',c:'New York',s:'NY'},{z:'10003',c:'New York',s:'NY'},
        {z:'10010',c:'New York',s:'NY'},{z:'10016',c:'New York',s:'NY'},{z:'10019',c:'New York',s:'NY'},
        {z:'10021',c:'New York',s:'NY'},{z:'10022',c:'New York',s:'NY'},{z:'10023',c:'New York',s:'NY'},
        {z:'10036',c:'New York',s:'NY'},{z:'10128',c:'New York',s:'NY'},{z:'11201',c:'Brooklyn',s:'NY'},
        {z:'11215',c:'Brooklyn',s:'NY'},{z:'11226',c:'Brooklyn',s:'NY'},{z:'11385',c:'Ridgewood',s:'NY'},
        {z:'07001',c:'Avenel',s:'NJ'},{z:'07030',c:'Hoboken',s:'NJ'},{z:'07102',c:'Newark',s:'NJ'},
        {z:'08701',c:'Lakewood',s:'NJ'},{z:'06510',c:'New Haven',s:'CT'},
        {z:'20001',c:'Washington',s:'DC'},{z:'20002',c:'Washington',s:'DC'},{z:'20009',c:'Washington',s:'DC'},
        {z:'21201',c:'Baltimore',s:'MD'},{z:'21202',c:'Baltimore',s:'MD'},
        {z:'22101',c:'McLean',s:'VA'},{z:'22202',c:'Arlington',s:'VA'},{z:'23220',c:'Richmond',s:'VA'},
        {z:'30301',c:'Atlanta',s:'GA'},{z:'30303',c:'Atlanta',s:'GA'},{z:'30309',c:'Atlanta',s:'GA'},
        {z:'30318',c:'Atlanta',s:'GA'},{z:'33101',c:'Miami',s:'FL'},{z:'33109',c:'Miami Beach',s:'FL'},
        {z:'33125',c:'Miami',s:'FL'},{z:'33132',c:'Miami',s:'FL'},{z:'33139',c:'Miami Beach',s:'FL'},
        {z:'33301',c:'Fort Lauderdale',s:'FL'},{z:'33401',c:'West Palm Beach',s:'FL'},
        {z:'32801',c:'Orlando',s:'FL'},{z:'32803',c:'Orlando',s:'FL'},
        {z:'34102',c:'Naples',s:'FL'},{z:'33602',c:'Tampa',s:'FL'},{z:'33701',c:'St. Petersburg',s:'FL'},
        {z:'28202',c:'Charlotte',s:'NC'},{z:'27601',c:'Raleigh',s:'NC'},{z:'27701',c:'Durham',s:'NC'},
        {z:'29401',c:'Charleston',s:'SC'},{z:'37201',c:'Nashville',s:'TN'},{z:'37203',c:'Nashville',s:'TN'},
        {z:'40202',c:'Louisville',s:'KY'},{z:'43215',c:'Columbus',s:'OH'},{z:'44114',c:'Cleveland',s:'OH'},
        {z:'45202',c:'Cincinnati',s:'OH'},{z:'48201',c:'Detroit',s:'MI'},{z:'48226',c:'Detroit',s:'MI'},
        {z:'46204',c:'Indianapolis',s:'IN'},{z:'53202',c:'Milwaukee',s:'WI'},
        {z:'55401',c:'Minneapolis',s:'MN'},{z:'55402',c:'Minneapolis',s:'MN'},
        {z:'60601',c:'Chicago',s:'IL'},{z:'60602',c:'Chicago',s:'IL'},{z:'60603',c:'Chicago',s:'IL'},
        {z:'60606',c:'Chicago',s:'IL'},{z:'60610',c:'Chicago',s:'IL'},{z:'60611',c:'Chicago',s:'IL'},
        {z:'60614',c:'Chicago',s:'IL'},{z:'60616',c:'Chicago',s:'IL'},{z:'60622',c:'Chicago',s:'IL'},
        {z:'63101',c:'St. Louis',s:'MO'},{z:'64101',c:'Kansas City',s:'MO'},
        {z:'68102',c:'Omaha',s:'NE'},{z:'70112',c:'New Orleans',s:'LA'},{z:'70130',c:'New Orleans',s:'LA'},
        {z:'73301',c:'Austin',s:'TX'},{z:'75201',c:'Dallas',s:'TX'},{z:'75202',c:'Dallas',s:'TX'},
        {z:'75204',c:'Dallas',s:'TX'},{z:'76102',c:'Fort Worth',s:'TX'},
        {z:'77001',c:'Houston',s:'TX'},{z:'77002',c:'Houston',s:'TX'},{z:'77003',c:'Houston',s:'TX'},
        {z:'77019',c:'Houston',s:'TX'},{z:'78201',c:'San Antonio',s:'TX'},{z:'78205',c:'San Antonio',s:'TX'},
        {z:'80202',c:'Denver',s:'CO'},{z:'80203',c:'Denver',s:'CO'},{z:'80204',c:'Denver',s:'CO'},
        {z:'80301',c:'Boulder',s:'CO'},{z:'84101',c:'Salt Lake City',s:'UT'},
        {z:'85001',c:'Phoenix',s:'AZ'},{z:'85004',c:'Phoenix',s:'AZ'},{z:'85281',c:'Tempe',s:'AZ'},
        {z:'85701',c:'Tucson',s:'AZ'},{z:'87101',c:'Albuquerque',s:'NM'},
        {z:'89101',c:'Las Vegas',s:'NV'},{z:'89109',c:'Las Vegas',s:'NV'},{z:'89119',c:'Las Vegas',s:'NV'},
        {z:'90001',c:'Los Angeles',s:'CA'},{z:'90005',c:'Los Angeles',s:'CA'},{z:'90010',c:'Los Angeles',s:'CA'},
        {z:'90012',c:'Los Angeles',s:'CA'},{z:'90015',c:'Los Angeles',s:'CA'},{z:'90024',c:'Los Angeles',s:'CA'},
        {z:'90028',c:'Los Angeles',s:'CA'},{z:'90036',c:'Los Angeles',s:'CA'},{z:'90046',c:'Los Angeles',s:'CA'},
        {z:'90066',c:'Los Angeles',s:'CA'},{z:'90210',c:'Beverly Hills',s:'CA'},
        {z:'90401',c:'Santa Monica',s:'CA'},{z:'91101',c:'Pasadena',s:'CA'},
        {z:'92101',c:'San Diego',s:'CA'},{z:'92103',c:'San Diego',s:'CA'},
        {z:'94102',c:'San Francisco',s:'CA'},{z:'94103',c:'San Francisco',s:'CA'},
        {z:'94105',c:'San Francisco',s:'CA'},{z:'94107',c:'San Francisco',s:'CA'},
        {z:'94110',c:'San Francisco',s:'CA'},{z:'94114',c:'San Francisco',s:'CA'},
        {z:'94301',c:'Palo Alto',s:'CA'},{z:'95101',c:'San Jose',s:'CA'},
        {z:'95814',c:'Sacramento',s:'CA'},{z:'97201',c:'Portland',s:'OR'},{z:'97204',c:'Portland',s:'OR'},
        {z:'98101',c:'Seattle',s:'WA'},{z:'98102',c:'Seattle',s:'WA'},{z:'98104',c:'Seattle',s:'WA'},
        {z:'98109',c:'Seattle',s:'WA'},{z:'02101',c:'Boston',s:'MA'},{z:'02108',c:'Boston',s:'MA'},
        {z:'02110',c:'Boston',s:'MA'},{z:'02116',c:'Boston',s:'MA'},
        {z:'15201',c:'Pittsburgh',s:'PA'},{z:'15222',c:'Pittsburgh',s:'PA'},
        {z:'19101',c:'Philadelphia',s:'PA'},{z:'19102',c:'Philadelphia',s:'PA'},{z:'19103',c:'Philadelphia',s:'PA'}
    ];

    // Cache for API lookups
    const zipCache = {};

    // Resolved city display state
    const resolvedState = { from: '', to: '' };

    function initZipAutocomplete(inputId, sugBoxId, resolvedId, resolvedKey) {
        const input = document.getElementById(inputId);
        const sugBox = document.getElementById(sugBoxId);
        const resolvedEl = document.getElementById(resolvedId);
        let debounceTimer = null;
        let highlightIdx = -1;

        // Only allow digits
        input.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
            const val = this.value;

            // Clear resolved if changed
            resolvedEl.textContent = '';
            resolvedState[resolvedKey] = '';

            clearTimeout(debounceTimer);
            if (val.length === 0) { hideSuggestions(); return; }

            // Filter local database
            const matches = zipDatabase.filter(z => z.z.startsWith(val)).slice(0, 6);

            if (matches.length > 0 && val.length < 5) {
                showLocalSuggestions(matches);
            } else if (val.length >= 3) {
                // Try API for unlisted ZIPs
                debounceTimer = setTimeout(() => lookupZipAPI(val), 300);
                if (matches.length > 0) showLocalSuggestions(matches);
                else if (val.length < 5) showLoading();
            } else {
                hideSuggestions();
            }

            // Auto-resolve if 5 digits
            if (val.length === 5) {
                resolveZip(val);
            }
        });

        // Keyboard navigation
        input.addEventListener('keydown', function(e) {
            const items = sugBox.querySelectorAll('.zip-suggestion-item');
            if (!items.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                highlightIdx = Math.min(highlightIdx + 1, items.length - 1);
                updateHighlight(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                highlightIdx = Math.max(highlightIdx - 1, 0);
                updateHighlight(items);
            } else if (e.key === 'Enter' && highlightIdx >= 0) {
                e.preventDefault();
                items[highlightIdx].click();
            } else if (e.key === 'Escape') {
                hideSuggestions();
            }
        });

        // Close suggestions on outside click
        document.addEventListener('click', function(e) {
            if (!input.contains(e.target) && !sugBox.contains(e.target)) {
                hideSuggestions();
            }
        });

        function updateHighlight(items) {
            items.forEach((it, i) => {
                it.classList.toggle('highlighted', i === highlightIdx);
            });
        }

        function showLocalSuggestions(matches) {
            highlightIdx = -1;
            sugBox.innerHTML = matches.map(m =>
                `<div class="zip-suggestion-item" data-zip="${m.z}" data-city="${m.c}" data-state="${m.s}">` +
                `<i class="fas fa-map-pin"></i>` +
                `<span class="zip-code">${m.z}</span>` +
                `<span class="zip-city">${m.c}, ${m.s}</span>` +
                `</div>`
            ).join('');
            sugBox.classList.add('show');
            bindSuggestionClicks();
        }

        function showLoading() {
            sugBox.innerHTML = '<div class="zip-loading"><i class="fas fa-spinner"></i> Looking up...</div>';
            sugBox.classList.add('show');
        }

        function hideSuggestions() {
            sugBox.classList.remove('show');
            sugBox.innerHTML = '';
            highlightIdx = -1;
        }

        function bindSuggestionClicks() {
            sugBox.querySelectorAll('.zip-suggestion-item').forEach(item => {
                item.addEventListener('click', function() {
                    const zip = this.dataset.zip;
                    const city = this.dataset.city;
                    const state = this.dataset.state;
                    input.value = zip;
                    resolvedEl.innerHTML = '<i class="fas fa-check-circle"></i> ' + city + ', ' + state;
                    resolvedState[resolvedKey] = zip + ' (' + city + ', ' + state + ')';
                    hideSuggestions();
                });
            });
        }

        function resolveZip(zip) {
            // Check cache first
            if (zipCache[zip]) {
                showResolved(zipCache[zip]);
                return;
            }
            // Check local DB
            const local = zipDatabase.find(z => z.z === zip);
            if (local) {
                zipCache[zip] = { city: local.c, state: local.s };
                showResolved(zipCache[zip]);
                hideSuggestions();
                return;
            }
            // API lookup
            lookupZipAPI(zip);
        }

        function lookupZipAPI(zip) {
            if (zip.length < 5) return;
            if (zipCache[zip]) { showResolved(zipCache[zip]); hideSuggestions(); return; }

            fetch('https://api.zippopotam.us/us/' + zip)
                .then(r => { if (!r.ok) throw new Error('not found'); return r.json(); })
                .then(data => {
                    const place = data.places[0];
                    const info = { city: place['place name'], state: place['state abbreviation'] };
                    zipCache[zip] = info;
                    showResolved(info);
                    hideSuggestions();
                })
                .catch(() => {
                    // ZIP not found — just hide
                    hideSuggestions();
                    resolvedEl.innerHTML = '';
                    resolvedState[resolvedKey] = zip;
                });
        }

        function showResolved(info) {
            resolvedEl.innerHTML = '<i class="fas fa-check-circle"></i> ' + info.city + ', ' + info.state;
            resolvedState[resolvedKey] = input.value + ' (' + info.city + ', ' + info.state + ')';
        }
    }

    // Initialize autocomplete on both ZIP fields
    initZipAutocomplete('q-zip-from', 'sug-zip-from', 'resolved-zip-from', 'from');
    initZipAutocomplete('q-zip-to', 'sug-zip-to', 'resolved-zip-to', 'to');

    /* ==========================================================
       3. CONTINUE BUTTON → OPEN MASTER MODAL
       ========================================================== */
    const btnNext = document.getElementById('btn-quote-next');
    const zipFrom = document.getElementById('q-zip-from');
    const zipTo = document.getElementById('q-zip-to');

    btnNext.addEventListener('click', function() {
        if (!zipFrom.value.trim() || !zipTo.value.trim()) {
            zipFrom.reportValidity();
            zipTo.reportValidity();
            return;
        }
        document.getElementById('quote-form').submit();
    });
});

/* ---- FAQ Toggle ---- */
function toggleFaq(btn) {
    const item = btn.closest('.cp-faq-item');
    const wasOpen = item.classList.contains('open');

    // Close all
    document.querySelectorAll('.cp-faq-item').forEach(el => el.classList.remove('open'));

    // Toggle current
    if (!wasOpen) {
        item.classList.add('open');
    }
}

/* ---- Review Read More Toggle ---- */
function toggleReviewText(btn) {
    const wrap = btn.closest('.ms-cp-rv-text');
    if (!wrap) return;
    const shortEl = wrap.querySelector('.ms-cp-rv-short');
    const fullEl = wrap.querySelector('.ms-cp-rv-full');
    if (!shortEl || !fullEl) return;

    const expanded = btn.getAttribute('aria-expanded') === 'true';
    shortEl.hidden = !expanded;
    fullEl.hidden = expanded;
    btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
    btn.textContent = expanded ? 'Show full review' : 'Show less';
}
</script>
@endsection
<!--/email_off-->
