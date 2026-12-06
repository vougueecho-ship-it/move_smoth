<!DOCTYPE html>
<html lang="en" translate="no">
<head>
    <!-- Google tag (gtag.js) - Deferred loading to speed up initial render and solve unused JavaScript errors -->
    <script>
      window.addEventListener('load', function() {
        var script = document.createElement('script');
        script.src = "https://www.googletagmanager.com/gtag/js?id=G-S1E71C8ZZ3";
        script.async = true;
        document.head.appendChild(script);

        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-S1E71C8ZZ3');
      });
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <meta name="google-site-verification" content="w8JFych0DrhcP4fFP6YqOkq_VHRM0oQECvcqpjuU0Jg" />
    @php
        $decode = fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // @section('title', ...) already escapes once. Decode so {{ }} does not turn & into &amp;amp;.
        $pageTitle = $decode(trim($__env->yieldContent('title'))) ?: 'Best Moving Companies 2026 | Move Smoth';
        $metaDescRaw = $decode(trim($__env->yieldContent('meta_description')));
        $bareTitle = trim(preg_replace('/\s*\|\s*Move\s*Smoth.*$/i', '', $pageTitle));
        // Unique fallback from page title — avoids one shared default across legal/misc pages
        $pageDesc = $metaDescRaw !== ''
            ? $metaDescRaw
            : \Illuminate\Support\Str::limit(
                ($bareTitle !== '' ? $bareTitle . '. ' : '') . 'Compare licensed movers, reviews, and free quotes on Move Smoth.',
                155,
                ''
            );
        $ogTitleRaw = $decode(trim($__env->yieldContent('og_title')));
        $ogDescRaw  = $decode(trim($__env->yieldContent('og_description')));
        // Shorter social titles/descriptions (M-04) — do not reuse raw SEO strings when possible.
        $ogTitle   = \Illuminate\Support\Str::limit($ogTitleRaw !== '' ? $ogTitleRaw : preg_replace('/\s*\|\s*Move Smoth$/i', '', $pageTitle), 55, '');
        if ($ogTitle !== '' && !str_contains($ogTitle, 'Move Smoth')) {
            $ogTitle = \Illuminate\Support\Str::limit(rtrim($ogTitle) . ' | Move Smoth', 60, '');
        }
        $ogDesc    = \Illuminate\Support\Str::limit($ogDescRaw !== '' ? $ogDescRaw : $pageDesc, 140, '');
        $ogType    = trim($__env->yieldContent('og_type')) ?: 'website';

        $pageNumForMeta = max(1, (int) request()->query('page', 1));
        $isFilterQueryEarly = request()->hasAny(['q', 'search', 'state', 'sort']);
        if ($pageNumForMeta > 1 && !$isFilterQueryEarly) {
            $pageLabel = 'Page ' . $pageNumForMeta;
            $withPage = function (string $value, int $max) use ($pageLabel): string {
                $base = trim(preg_replace('/\s*\|\s*Move Smoth\s*$/i', '', $value));
                $base = trim(preg_replace('/\s*\|\s*Page\s+\d+\s*$/i', '', $base));
                $suffix = ' | ' . $pageLabel . ' | Move Smoth';
                $room = max(12, $max - mb_strlen($suffix));
                return rtrim(\Illuminate\Support\Str::limit($base, $room, '')) . $suffix;
            };
            $pageTitle = $withPage($pageTitle, 60);
            $pageDesc = \Illuminate\Support\Str::limit(trim($pageDesc) . ' ' . $pageLabel . '.', 145, '');
            $ogTitle = $withPage($ogTitle, 60);
            $ogDesc = \Illuminate\Support\Str::limit(trim($ogDesc) . ' ' . $pageLabel . '.', 140, '');
        }

        $titlePixels = function (string $text): int {
            $wide = 'mwMW@#%&QGOD';
            $px = 0;
            foreach (mb_str_split($text) as $ch) {
                if ($ch === ' ' || str_contains('ijlI1|\'.,:;!', $ch)) {
                    $px += 4;
                } elseif (str_contains($wide, $ch)) {
                    $px += 12;
                } else {
                    $px += 8;
                }
            }
            return $px;
        };
        while (mb_strlen($pageTitle) > 20 && $titlePixels($pageTitle) > 540) {
            if (preg_match('/^(.*)(\s\|\s(?:Page\s+\d+\s\|\s)?Move Smoth)$/u', $pageTitle, $titleParts) && mb_strlen($titleParts[1]) > 8) {
                $pageTitle = rtrim(mb_substr($titleParts[1], 0, mb_strlen($titleParts[1]) - 1)) . $titleParts[2];
            } else {
                $pageTitle = rtrim(mb_substr($pageTitle, 0, mb_strlen($pageTitle) - 1));
            }
        }
        if (mb_strlen($pageDesc) > 145) {
            $pageDesc = rtrim(\Illuminate\Support\Str::limit($pageDesc, 145, ''));
        }
        if (mb_strlen($ogTitle) > 60) {
            $ogTitle = rtrim(\Illuminate\Support\Str::limit($ogTitle, 60, ''));
        }
        if (mb_strlen($ogDesc) > 140) {
            $ogDesc = rtrim(\Illuminate\Support\Str::limit($ogDesc, 140, ''));
        }

        $robots = 'index, follow';
        // Search and sort filters stay out of the index. Blog ?category= archives are real topic pages.
        if (request()->hasAny(['q', 'search', 'state', 'sort'])) {
            $robots = 'noindex, follow';
        }
        $robotsFinal = trim($__env->yieldContent('meta_robots')) ?: $robots;
        $isNoindex = str_contains(strtolower($robotsFinal), 'noindex');

        $canonicalHost = str_contains(request()->getHost(), 'localhost') || str_contains(request()->getHost(), '127.0.0.1')
            ? request()->getSchemeAndHttpHost()
            : 'https://movesmoth.com';
        $baseCanonical = rtrim($canonicalHost, '/') . (request()->path() === '/' ? '/' : '/' . ltrim(request()->path(), '/'));

        $isFilterQuery = request()->hasAny(['q', 'search', 'state', 'sort']);
        $pageNum = (int) request()->query('page', 1);
        $categorySlug = request()->query('category');
        $canonicalQuery = [];
        if (!$isFilterQuery && is_string($categorySlug) && $categorySlug !== '') {
            $canonicalQuery['category'] = $categorySlug;
        }
        if (!$isFilterQuery && $pageNum > 1) {
            $canonicalQuery['page'] = $pageNum;
        }
        $canonicalUrl = $baseCanonical . ($canonicalQuery !== [] ? '?' . http_build_query($canonicalQuery) : '');

        $ogImage = trim($__env->yieldContent('og_image'));
        if ($ogImage === '') {
            $ogImage = rtrim($canonicalHost, '/') . '/images/ms-hero-movers.jpg';
        }

        // Hreflang only on indexable, clean URLs (never on noindex pages)
        $showHreflang = empty(request()->query()) && !$isNoindex;
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="robots" content="{{ $robotsFinal }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    
    @if($showHreflang)
    <!-- International SEO (Targeting English speakers in the United States) -->
    <link rel="alternate" hreflang="en-us" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">
    @endif
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDesc }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="Move Smoth">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@movesmoth">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Early Connection to CDNs (Preconnect) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <!-- Preload FontAwesome Webfonts to eliminate Flash of Invisible Text (FOIT) -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-solid-900.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-brands-400.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Google Fonts: Outfit, Inter, Roboto (Asynchronous loading to prevent render-blocking) -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&family=Roboto:wght@400;500;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"></noscript>

    <!-- Bootstrap 5 (Critical CSS - remains synchronous to avoid Flash of Unstyled Content) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome (Asynchronous loading to prevent render-blocking) -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"></noscript>

    <!-- Flatpickr CSS (Asynchronous loading to prevent render-blocking) -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet"></noscript>
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css" rel="stylesheet"></noscript>

    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}?v=app17" rel="stylesheet">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @yield('custom_styles')

    <!-- Global WebPage & Organization Schema (YMYL & Brand Entity) -->
    @php
        $globalGraph = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => 'https://movesmoth.com/#organization',
                    'name' => 'Move Smoth',
                    'url' => 'https://movesmoth.com/',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('images/logo.png'),
                        'caption' => 'Move Smoth Logo',
                    ],
                    'description' => 'Move Smoth is an independent moving directory simplifying relocation through verified FMCSA/USDOT data, reviews, and cost tools. Austin, TX HQ with a national call center line.',
                    'email' => 'contact@movesmoth.com',
                    'telephone' => '+1-406-505-9198',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '5900 Balcones Drive STE 100',
                        'addressLocality' => 'Austin',
                        'addressRegion' => 'TX',
                        'postalCode' => '78731',
                        'addressCountry' => 'US',
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+1-406-505-9198',
                        'contactType' => 'customer service',
                        'name' => 'National Call Center',
                        'description' => 'National Call Center line for Move Smoth customer support (not a local Austin exchange).',
                        'email' => 'contact@movesmoth.com',
                        'areaServed' => 'US',
                        'availableLanguage' => 'en',
                    ],
                    'sameAs' => [
                        'https://www.instagram.com/movesmoth.official',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => 'https://movesmoth.com/#website',
                    'url' => 'https://movesmoth.com/',
                    'name' => 'Move Smoth',
                    'description' => 'Find licensed and verified moving companies across the United States.',
                    'publisher' => [
                        '@id' => 'https://movesmoth.com/#organization',
                    ],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => 'https://movesmoth.com/movers?q={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl . '#webpage',
                    'url' => $canonicalUrl,
                    'name' => $pageTitle,
                    'description' => $pageDesc,
                    'isPartOf' => [
                        '@id' => 'https://movesmoth.com/#website',
                    ],
                    'about' => [
                        '@id' => 'https://movesmoth.com/#organization',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($globalGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Breadcrumb Schema -->
    @yield('schema_breadcrumb')

    <!-- Page-specific Schema -->
    @yield('schema')
</head>
<body class="d-flex flex-column min-vh-100">

    @include('layouts.header')

    <main class="flex-grow-1">
        @yield('content')

        {{-- Same bottom CTA on every page --}}
        @include('layouts.cta_banner')
    </main>

    @include('layouts.footer')

    <!-- Quote Modal -->
    <div class="modal fade" id="quoteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg ms-quote-dialog">
            <div class="modal-content ms-quote-card border-0">
                <div class="ms-quote-hero">
                    <div class="ms-quote-hero-copy">
                        <p class="ms-quote-kicker">Free · No obligation · Takes ~60 seconds</p>
                        <p class="ms-quote-title">Let’s plan a smoother move</p>
                        <p class="ms-quote-sub">Tell us your route — we’ll match you with verified movers and a clear price range.</p>
                    </div>
                    <button type="button" class="ms-quote-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="modal-body ms-quote-body">
                    <div class="ms-quote-steps" data-step="1" aria-label="Quote progress">
                        <div class="ms-quote-step active" id="node-1">
                            <span class="ms-quote-step-num">1</span>
                            <span class="ms-quote-step-label">Route</span>
                        </div>
                        <span class="ms-quote-step-line" id="stepper-progress-line" aria-hidden="true"></span>
                        <div class="ms-quote-step" id="node-2">
                            <span class="ms-quote-step-num">2</span>
                            <span class="ms-quote-step-label">Details</span>
                        </div>
                        <span class="ms-quote-step-line" aria-hidden="true"></span>
                        <div class="ms-quote-step" id="node-3">
                            <span class="ms-quote-step-num">3</span>
                            <span class="ms-quote-step-label">Contact</span>
                        </div>
                    </div>

                    <form id="multistepQuoteForm" action="{{ route('front.quote.submit') }}" method="POST">
                        @csrf

                        <div class="modal-step-section" id="modal-step-1">
                            <p class="ms-quote-prompt">Where are you headed?</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="modal_zip_from">Moving From</label>
                                    <div class="zip-input-wrapper">
                                        <i class="fas fa-map-marker-alt input-icon"></i>
                                        <input type="text" name="zip_from" id="modal_zip_from" class="form-control zip-autocomplete" placeholder="City or ZIP" autocomplete="off" required>
                                        <div class="zip-autocomplete-dropdown"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="modal_zip_to">Moving To</label>
                                    <div class="zip-input-wrapper">
                                        <i class="fas fa-route input-icon"></i>
                                        <input type="text" name="zip_to" id="modal_zip_to" class="form-control zip-autocomplete" placeholder="City or ZIP" autocomplete="off" required>
                                        <div class="zip-autocomplete-dropdown"></div>
                                    </div>
                                </div>
                                <div class="col-12 mt-3 step-nav-buttons d-flex justify-content-end">
                                    <button type="button" class="btn btn-next" id="btn-next-1">
                                        Continue <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="modal-step-section d-none" id="modal-step-2">
                            <p class="ms-quote-prompt">A few details help us estimate better</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="modal_move_date">Move Date</label>
                                    <div class="zip-input-wrapper">
                                        <i class="fas fa-calendar-alt input-icon"></i>
                                        <input type="text" name="move_date" id="modal_move_date" class="form-control flatpickr-date" placeholder="Pick a date" tabindex="0" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="modal_move_size_btn">Home size</label>
                                    <div class="zip-input-wrapper ms-size-picker" id="msSizePicker">
                                        <i class="fas fa-home input-icon"></i>
                                        <button type="button" class="form-control ms-size-btn" id="modal_move_size_btn" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="ms-size-btn-text">Select home size</span>
                                            <i class="fas fa-chevron-down ms-size-caret" aria-hidden="true"></i>
                                        </button>
                                        <input type="hidden" name="move_size" id="modal_move_size" value="" required>
                                        <ul class="ms-size-menu" role="listbox" aria-label="Home size" hidden>
                                            <li role="option" tabindex="-1" data-value="Studio">Studio</li>
                                            <li role="option" tabindex="-1" data-value="1 Bedroom">1 Bedroom</li>
                                            <li role="option" tabindex="-1" data-value="2 Bedroom">2 Bedroom</li>
                                            <li role="option" tabindex="-1" data-value="3+ Bedroom">3+ Bedroom</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-12 mt-3 step-nav-buttons d-flex justify-content-between">
                                    <button type="button" class="btn btn-back" id="btn-back-2">
                                        <i class="fas fa-arrow-left me-2"></i> Back
                                    </button>
                                    <button type="button" class="btn btn-next" id="btn-next-2">
                                        Continue <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="modal-step-section d-none" id="modal-step-3">
                            <p class="ms-quote-prompt">Almost there — where should we send your estimate?</p>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="modal_name">Full Name</label>
                                    <div class="zip-input-wrapper">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" name="name" id="modal_name" class="form-control" placeholder="Your full name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="modal_email">Email</label>
                                    <div class="zip-input-wrapper">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" name="email" id="modal_email" class="form-control" placeholder="you@email.com" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="modal_phone">Phone</label>
                                    <div class="zip-input-wrapper">
                                        <i class="fas fa-phone-alt input-icon"></i>
                                        <input type="text" name="phone" id="modal_phone" class="form-control" placeholder="(555) 000-0000" required>
                                    </div>
                                </div>
                                <div class="col-12 mt-3 step-nav-buttons d-flex justify-content-between align-items-center">
                                    <button type="button" class="btn btn-back" id="btn-back-3">
                                        <i class="fas fa-arrow-left me-2"></i> Back
                                    </button>
                                    <button type="submit" class="btn btn-accent" id="btn-submit">
                                        Get my free estimate <i class="fas fa-check ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Quote Button -->
    <button class="sticky-quote-btn animate-pulse-glow" id="stickyQuoteBtn" data-bs-toggle="modal" data-bs-target="#quoteModal">
        <i class="fas fa-calculator"></i> Free Quote
    </button>

    <!-- Click-to-Call (Mobile) -->
    <a href="tel:+14065059198" class="click-to-call" title="Call Move Smoth" aria-label="Call Move Smoth">
        <i class="fas fa-phone-alt" aria-hidden="true"></i>
        <span class="visually-hidden">Call Move Smoth</span>
    </a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>

    <!-- Zip Autocomplete Script -->
    <!-- Zip Autocomplete Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    (function() {
        const MIN_CHARS = 2;

        function fullZip(raw) {
            const digits = String(raw || '').replace(/\D/g, '');
            return digits ? digits.padStart(5, '0') : '';
        }

        function applyZipSelection(input, item, dropdown) {
            if (!item) return;
            const zip = fullZip(item.getAttribute('data-zip'));
            const city = item.getAttribute('data-city') || '';
            const state = item.getAttribute('data-state') || '';
            const place = [city, state].filter(Boolean).join(', ');
            input.dataset.picking = '1';
            input.value = zip && place ? (zip + ' — ' + place) : (item.getAttribute('data-label') || zip || place);
            input.dataset.valid = 'true';
            if (item.dataset.lat) input.dataset.lat = item.dataset.lat;
            else delete input.dataset.lat;
            if (item.dataset.lng) input.dataset.lng = item.dataset.lng;
            else delete input.dataset.lng;
            input.dataset.city = city;
            input.dataset.state = state;
            input.dataset.zip = zip;
            input.classList.remove('is-invalid');
            const feedback = input.closest('.zip-input-wrapper')?.querySelector('.invalid-feedback');
            if (feedback) feedback.remove();
            if (dropdown) {
                dropdown.classList.remove('show');
                dropdown.innerHTML = '';
            }
            input.dispatchEvent(new Event('change', { bubbles: true }));
            input.dispatchEvent(new CustomEvent('zip:selected', {
                bubbles: true,
                detail: {
                    value: input.value,
                    lat: item.dataset.lat ? parseFloat(item.dataset.lat) : null,
                    lng: item.dataset.lng ? parseFloat(item.dataset.lng) : null,
                    city: city,
                    state: state,
                    zip: zip
                }
            }));
            delete input.dataset.picking;
        }

        function initAutocomplete(input) {
            if (input.dataset.zipReady === '1') return;
            const wrapper = input.closest('.zip-input-wrapper');
            if (!wrapper) return;
            const dropdown = wrapper.querySelector('.zip-autocomplete-dropdown');
            if (!dropdown) return;
            input.dataset.zipReady = '1';

            // Initialize valid state: true if pre-populated, false if empty
            input.dataset.valid = input.value.trim() !== '' ? 'true' : 'false';
            let localTimer = null;

            input.addEventListener('input', function() {
                // Programmatic pick must NOT clear valid=true
                if (input.dataset.picking === '1') return;

                input.dataset.valid = 'false';
                delete input.dataset.lat;
                delete input.dataset.lng;
                input.classList.remove('is-invalid');
                const feedback = input.closest('.zip-input-wrapper').querySelector('.invalid-feedback');
                if (feedback) feedback.remove();

                clearTimeout(localTimer);
                const query = this.value.trim();

                if (query.length < MIN_CHARS) {
                    dropdown.classList.remove('show');
                    dropdown.innerHTML = '';
                    return;
                }

                localTimer = setTimeout(function() {
                    fetch('/api/zip-search?q=' + encodeURIComponent(query))
                        .then(r => r.json())
                        .then(data => {
                            if (!Array.isArray(data) || !data.length) {
                                dropdown.classList.remove('show');
                                dropdown.innerHTML = '';
                                return;
                            }
                            dropdown.innerHTML = '';
                            data.forEach(function (item) {
                                const zip = fullZip(item.zip_code);
                                const city = item.city || '';
                                const state = item.state || '';
                                const row = document.createElement('div');
                                row.className = 'zip-autocomplete-item';
                                row.setAttribute('data-zip', zip);
                                row.setAttribute('data-city', city);
                                row.setAttribute('data-state', state);
                                row.setAttribute('data-label', zip && city ? (zip + ' — ' + city + (state ? ', ' + state : '')) : (zip || city));
                                if (item.latitude != null) row.setAttribute('data-lat', item.latitude);
                                if (item.longitude != null) row.setAttribute('data-lng', item.longitude);
                                const zipEl = document.createElement('span');
                                zipEl.className = 'zip-code';
                                zipEl.textContent = zip;
                                const cityEl = document.createElement('span');
                                cityEl.className = 'zip-location';
                                cityEl.textContent = city;
                                const stateEl = document.createElement('span');
                                stateEl.className = 'zip-state';
                                stateEl.textContent = state;
                                row.append(zipEl, cityEl, stateEl);
                                dropdown.appendChild(row);
                            });
                            dropdown.classList.add('show');
                        })
                        .catch(() => {
                            dropdown.classList.remove('show');
                            dropdown.innerHTML = '';
                        });
                }, 250);
            });

            dropdown.addEventListener('mousedown', function(e) {
                const item = e.target.closest('.zip-autocomplete-item');
                if (!item) return;
                e.preventDefault();
                applyZipSelection(input, item, dropdown);
            });

            input.addEventListener('blur', function() {
                setTimeout(() => dropdown.classList.remove('show'), 200);
            });

            input.addEventListener('keydown', function(e) {
                const items = dropdown.querySelectorAll('.zip-autocomplete-item');
                const active = dropdown.querySelector('.zip-autocomplete-item.active');
                let idx = Array.from(items).indexOf(active);

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (active) active.classList.remove('active');
                    idx = (idx + 1) % items.length;
                    items[idx]?.classList.add('active');
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (active) active.classList.remove('active');
                    idx = idx <= 0 ? items.length - 1 : idx - 1;
                    items[idx]?.classList.add('active');
                } else if (e.key === 'Enter') {
                    if (active) {
                        e.preventDefault();
                        applyZipSelection(input, active, dropdown);
                    }
                }
            });
        }

        // Initialize all current zip autocompletes
        document.querySelectorAll('.zip-autocomplete').forEach(initAutocomplete);

        // Global Dynamic Autocomplete Observer (handles AJAX-inserted elements)
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1) {
                        if (node.classList.contains('zip-autocomplete')) {
                            initAutocomplete(node);
                        }
                        node.querySelectorAll('.zip-autocomplete').forEach(initAutocomplete);
                    }
                });
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });

        // Intercept form submissions globally for validation
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const autocompletes = form.querySelectorAll('.zip-autocomplete');
            if (autocompletes.length === 0) return;

            let allValid = true;
            autocompletes.forEach(function(input) {
                if (input.dataset.valid !== 'true') {
                    allValid = false;
                    input.classList.add('is-invalid');
                    
                    const wrapper = input.closest('.zip-input-wrapper');
                    if (wrapper) {
                        let feedback = wrapper.querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback d-block';
                            feedback.style.fontSize = '0.8rem';
                            feedback.style.marginTop = '4px';
                            feedback.textContent = 'Please select a valid location from the suggestions list.';
                            wrapper.appendChild(feedback);
                        }
                    }
                }
            });

            if (!allValid) {
                e.preventDefault();
                e.stopPropagation();
                alert('Please select valid locations from the suggestions list for both origin and destination before proceeding.');
            }
        });

        // Sticky button scroll behavior
        const stickyBtn = document.getElementById('stickyQuoteBtn');
        if (stickyBtn) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 400) {
                    stickyBtn.style.opacity = '1';
                    stickyBtn.style.pointerEvents = 'auto';
                } else {
                    stickyBtn.style.opacity = '0';
                    stickyBtn.style.pointerEvents = 'none';
                }
            });
            stickyBtn.style.opacity = '0';
            stickyBtn.style.pointerEvents = 'none';
            stickyBtn.style.transition = 'opacity 0.3s ease';
        }

        // Multi-Step Modal Form JavaScript Logic
        const multistepForm = document.getElementById('multistepQuoteForm');
        if (multistepForm) {
            let currentStep = 1;
            
            const step1 = document.getElementById('modal-step-1');
            const step2 = document.getElementById('modal-step-2');
            const step3 = document.getElementById('modal-step-3');
            
            const btnNext1 = document.getElementById('btn-next-1');
            const btnNext2 = document.getElementById('btn-next-2');
            const btnBack2 = document.getElementById('btn-back-2');
            const btnBack3 = document.getElementById('btn-back-3');
            
            const node1 = document.getElementById('node-1');
            const node2 = document.getElementById('node-2');
            const node3 = document.getElementById('node-3');
            const quoteSteps = document.querySelector('.ms-quote-steps');

            function setStepState(node, state) {
                if (!node) return;
                node.classList.remove('active', 'completed');
                if (state) node.classList.add(state);
                const num = node.querySelector('.ms-quote-step-num');
                if (!num) return;
                if (state === 'completed') {
                    num.innerHTML = '<i class="fas fa-check"></i>';
                } else {
                    const map = { 'node-1': '1', 'node-2': '2', 'node-3': '3' };
                    num.textContent = map[node.id] || '';
                }
            }

            function updateProgress(step) {
                currentStep = step;

                step1.classList.toggle('d-none', step !== 1);
                step2.classList.toggle('d-none', step !== 2);
                step3.classList.toggle('d-none', step !== 3);

                if (quoteSteps) quoteSteps.setAttribute('data-step', String(step));

                if (step === 1) {
                    setStepState(node1, 'active');
                    setStepState(node2, '');
                    setStepState(node3, '');
                } else if (step === 2) {
                    setStepState(node1, 'completed');
                    setStepState(node2, 'active');
                    setStepState(node3, '');
                } else if (step === 3) {
                    setStepState(node1, 'completed');
                    setStepState(node2, 'completed');
                    setStepState(node3, 'active');
                }
            }
            
            const moveSizeInput = document.getElementById('modal_move_size');
            const sizePicker = document.getElementById('msSizePicker');
            const sizeBtn = document.getElementById('modal_move_size_btn');
            const sizeMenu = sizePicker ? sizePicker.querySelector('.ms-size-menu') : null;
            const sizeBtnText = sizeBtn ? sizeBtn.querySelector('.ms-size-btn-text') : null;

            function closeSizeMenu() {
                if (!sizePicker || !sizeBtn || !sizeMenu) return;
                sizePicker.classList.remove('is-open');
                sizeBtn.setAttribute('aria-expanded', 'false');
                sizeMenu.hidden = true;
            }

            function openSizeMenu() {
                if (!sizePicker || !sizeBtn || !sizeMenu) return;
                sizePicker.classList.add('is-open');
                sizeBtn.setAttribute('aria-expanded', 'true');
                sizeMenu.hidden = false;
            }

            function clearSizeError() {
                if (!sizeBtn || !sizePicker) return;
                sizeBtn.classList.remove('is-invalid');
                const feedback = sizePicker.querySelector('.invalid-feedback');
                if (feedback) feedback.remove();
            }

            if (sizeBtn && sizeMenu && moveSizeInput) {
                sizeBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (sizePicker.classList.contains('is-open')) closeSizeMenu();
                    else openSizeMenu();
                });

                sizeMenu.querySelectorAll('[role="option"]').forEach(function (opt) {
                    opt.addEventListener('click', function () {
                        const value = this.getAttribute('data-value') || '';
                        moveSizeInput.value = value;
                        if (sizeBtnText) sizeBtnText.textContent = value;
                        sizeMenu.querySelectorAll('[role="option"]').forEach(function (o) {
                            o.setAttribute('aria-selected', o === opt ? 'true' : 'false');
                            o.classList.toggle('is-active', o === opt);
                        });
                        clearSizeError();
                        closeSizeMenu();
                    });
                });

                document.addEventListener('click', function (e) {
                    if (!sizePicker.contains(e.target)) closeSizeMenu();
                });
            }

            // Validate Step 1
            btnNext1.addEventListener('click', function() {
                const zipFrom = document.getElementById('modal_zip_from');
                const zipTo = document.getElementById('modal_zip_to');
                
                let valid = true;
                
                function validateField(input) {
                    if (input.value.trim() === '') {
                        input.classList.add('is-invalid');
                        valid = false;
                    } else if (input.dataset.valid !== 'true') {
                        input.classList.add('is-invalid');
                        valid = false;
                        
                        const wrapper = input.closest('.zip-input-wrapper');
                        if (wrapper) {
                            let feedback = wrapper.querySelector('.invalid-feedback');
                            if (!feedback) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback d-block';
                                feedback.style.fontSize = '0.8rem';
                                feedback.style.marginTop = '4px';
                                feedback.textContent = 'Please select a valid location from the suggestions.';
                                wrapper.appendChild(feedback);
                            }
                        }
                    } else {
                        input.classList.remove('is-invalid');
                        const wrapper = input.closest('.zip-input-wrapper');
                        if (wrapper) {
                            const feedback = wrapper.querySelector('.invalid-feedback');
                            if (feedback) feedback.remove();
                        }
                    }
                }
                
                validateField(zipFrom);
                validateField(zipTo);
                
                if (valid) {
                    updateProgress(2);
                }
            });
            
            // Validate Step 2
            btnNext2.addEventListener('click', function() {
                const moveDate = document.getElementById('modal_move_date');
                const sizeHidden = document.getElementById('modal_move_size');
                
                let valid = true;
                
                if (moveDate.value.trim() === '') {
                    moveDate.classList.add('is-invalid');
                    valid = false;
                } else {
                    moveDate.classList.remove('is-invalid');
                }
                
                if (!sizeHidden || !sizeHidden.value.trim()) {
                    valid = false;
                    if (sizeBtn) sizeBtn.classList.add('is-invalid');
                    if (sizePicker) {
                        let feedback = sizePicker.querySelector('.invalid-feedback');
                        if (!feedback) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback d-block mt-2';
                            feedback.style.fontSize = '0.8rem';
                            feedback.textContent = 'Please select a home size to proceed.';
                            sizePicker.appendChild(feedback);
                        }
                    }
                } else {
                    clearSizeError();
                }
                
                if (valid) {
                    updateProgress(3);
                }
            });
            
            btnBack2.addEventListener('click', function() {
                updateProgress(1);
            });
            
            btnBack3.addEventListener('click', function() {
                updateProgress(2);
            });
            
            // Reset to step 1 when modal is hidden
            const myModalEl = document.getElementById('quoteModal');
            if (myModalEl) {
                myModalEl.addEventListener('hidden.bs.modal', function () {
                    updateProgress(1);
                    if (moveSizeInput) moveSizeInput.value = '';
                    if (sizeBtnText) sizeBtnText.textContent = 'Select home size';
                    if (sizeMenu) {
                        sizeMenu.querySelectorAll('[role="option"]').forEach(function (o) {
                            o.classList.remove('is-active');
                            o.removeAttribute('aria-selected');
                        });
                    }
                    clearSizeError();
                    closeSizeMenu();
                    multistepForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    multistepForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
                });
            }

            // Intercept all 2-field mini forms to open the multi-step modal quote form instead
            document.addEventListener('submit', function (e) {
                const form = e.target;
                
                // Skip if the form is part of the modal itself or on page calculators
                if (form.closest('#quoteModal') || 
                    form.id === 'stateCalcForm' || 
                    form.id === 'stateCalcFormInline' || 
                    form.id === 'calculator-steps-form' || 
                    form.id === 'cityCalcForm') {
                    return;
                }
                
                const zipFromInput = form.querySelector('input[name="zip_from"]') || form.querySelector('input[name="from"]');
                const zipToInput = form.querySelector('input[name="zip_to"]') || form.querySelector('input[name="to"]');
                
                // If both inputs exist and this is a simple 2-field form (e.g. not a full calculator form)
                if (zipFromInput && zipToInput && !form.querySelector('input[name="move_size"]')) {
                    e.preventDefault();
                    
                    const valFrom = zipFromInput.value.trim();
                    const valTo = zipToInput.value.trim();
                    
                    // Get the modal inputs
                    const modalZipFrom = document.getElementById('modal_zip_from');
                    const modalZipTo = document.getElementById('modal_zip_to');
                    
                    if (modalZipFrom && modalZipTo) {
                        modalZipFrom.value = valFrom;
                        modalZipTo.value = valTo;
                        modalZipFrom.dataset.valid = 'true';
                        modalZipTo.dataset.valid = 'true';
                        
                        // Clear validation errors on modal fields
                        modalZipFrom.classList.remove('is-invalid');
                        modalZipTo.classList.remove('is-invalid');
                        const formGroupFrom = modalZipFrom.closest('.zip-input-wrapper');
                        if (formGroupFrom) {
                            const feedback = formGroupFrom.querySelector('.invalid-feedback');
                            if (feedback) feedback.remove();
                        }
                        const formGroupTo = modalZipTo.closest('.zip-input-wrapper');
                        if (formGroupTo) {
                            const feedback = formGroupTo.querySelector('.invalid-feedback');
                            if (feedback) feedback.remove();
                        }
                        
                        // Copy date if exists
                        const dateInput = form.querySelector('input[name="date"]') || form.querySelector('input[name="move_date"]');
                        if (dateInput && dateInput.value.trim() !== '') {
                            const modalMoveDate = document.getElementById('modal_move_date');
                            if (modalMoveDate) {
                                modalMoveDate.value = dateInput.value.trim();
                                if (modalMoveDate._flatpickr) {
                                    modalMoveDate._flatpickr.setDate(dateInput.value.trim());
                                }
                            }
                        }
                        
                        // Open the quote modal using Bootstrap API
                        const modalElement = document.getElementById('quoteModal');
                        if (modalElement) {
                            const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
                            modalInstance.show();
                        }
                    }
                }
            });
        }

        // Initialize Flatpickr on all date fields
        if (typeof flatpickr !== 'undefined') {
            flatpickr(".flatpickr-date", {
                minDate: "today",
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "F j, Y",
                allowInput: true,
                disableMobile: true, // Force consistent elegant UI on mobile and avoid browser native tabindex injections
                onReady: function(selectedDates, dateStr, instance) {
                    if (instance.altInput) {
                        instance.altInput.setAttribute('tabindex', '0');
                    }
                    if (instance.input) {
                        instance.input.setAttribute('tabindex', '-1');
                    }
                },
                onChange: function(selectedDates, dateStr, instance) {
                    if (instance.altInput) {
                        instance.altInput.setAttribute('tabindex', '0');
                    }
                }
            });
        }

        // Global function to trigger quote modal for a specific company
        window.openQuoteModal = function(companyId, companyName) {
            const modalElement = document.getElementById('quoteModal');
            if (!modalElement) return;

            const compInput = modalElement.querySelector('input[name="company_id"]');
            if (compInput) {
                compInput.value = companyId;
            }

            const compBadge = modalElement.querySelector('.selected-company-badge');
            if (compBadge) {
                compBadge.innerText = companyName;
                compBadge.classList.remove('d-none');
            }

            if (typeof updateProgress === 'function') {
                updateProgress(1);
            }

            const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
            modalInstance.show();
        };
    })();
    });
    </script>

    <!-- Global Floating AI Chatbot Widget -->
    <style>
        /* GET A QUOTE button overrides - Move to Left Side */
        .sticky-quote-btn {
            left: 24px !important;
            right: auto !important;
        }

        #MoveSmoth-chatbot-toggle {
            position: fixed;
            bottom: 25px;
            right: 25px;
            left: auto;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #f26b3a 0%, #e25c2b 100%);
            border-radius: 50%;
            box-shadow: 0 8px 24px rgba(242, 107, 58, 0.4);
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            z-index: 99999;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            outline: none;
        }
        #MoveSmoth-chatbot-toggle:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 30px rgba(242, 107, 58, 0.6);
        }
        #MoveSmoth-chatbot-toggle i {
            font-size: 24px;
            color: white;
        }
        .chatbot-ai-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #0f2b4c;
            color: white;
            font-size: 9px;
            font-weight: 800;
            padding: 3px 6px;
            border-radius: 10px;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        #MoveSmoth-chatbot-window {
            position: fixed;
            bottom: 100px;
            right: 25px;
            left: auto;
            width: 380px;
            height: 520px;
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(15, 43, 76, 0.15);
            z-index: 99999;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(30px) scale(0.95);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.15);
        }
        #MoveSmoth-chatbot-window.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        /* Chat Header */
        .MoveSmoth-chat-header {
            background: linear-gradient(135deg, #0f2b4c 0%, #1e3a60 100%);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
        }
        .MoveSmoth-chat-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .MoveSmoth-chat-bot-av {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 3px rgba(242, 107, 58, 0.3);
            animation: chatBreathe 3s infinite;
        }
        @keyframes chatBreathe {
            0%,100% { box-shadow: 0 0 0 3px rgba(242, 107, 58, 0.3); }
            50% { box-shadow: 0 0 0 7px rgba(242, 107, 58, 0.1); }
        }
        .MoveSmoth-chat-bot-av img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .MoveSmoth-chat-header-text h3,
        .MoveSmoth-chat-assistant-title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: white;
        }
        .MoveSmoth-chat-header-text p {
            margin: 0;
            color: #f26b3a;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 600;
        }
        .MoveSmoth-chat-live-dot {
            width: 6px;
            height: 6px;
            background-color: #4ade80;
            border-radius: 50%;
            display: inline-block;
            animation: chatPulse 2s infinite;
        }
        @keyframes chatPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }

        /* Chat Messages */
        .MoveSmoth-chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px 16px;
            background-color: #f7fafc;
            display: flex;
            flex-direction: column;
            gap: 12px;
            scroll-behavior: smooth;
        }
        .MoveSmoth-chat-messages::-webkit-scrollbar {
            width: 4px;
        }
        .MoveSmoth-chat-messages::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 4px;
        }

        .MoveSmoth-chat-msg {
            display: flex;
            gap: 10px;
            animation: chatMsgIn 0.3s ease both;
            align-items: flex-start;
        }
        @keyframes chatMsgIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .MoveSmoth-chat-msg.user {
            flex-direction: row-reverse;
        }
        .MoveSmoth-chat-av {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            flex-shrink: 0;
        }
        .MoveSmoth-chat-msg.bot .MoveSmoth-chat-av {
            background-color: #0f2b4c;
            color: #f26b3a;
        }
        .MoveSmoth-chat-msg.user .MoveSmoth-chat-av {
            background-color: #f26b3a;
            color: white;
        }

        .MoveSmoth-chat-bub {
            max-width: 80%;
            padding: 10px 14px;
            border-radius: 16px;
            font-size: 0.85rem;
            line-height: 1.5;
            color: #2d3748;
        }
        .MoveSmoth-chat-msg.bot .MoveSmoth-chat-bub {
            background-color: white;
            border-top-left-radius: 4px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.04);
        }
        .MoveSmoth-chat-msg.user .MoveSmoth-chat-bub {
            background: linear-gradient(135deg, #0f2b4c 0%, #1e3a60 100%);
            color: white;
            border-top-right-radius: 4px;
        }

        /* Typing Indicator */
        .MoveSmoth-chat-typing-bub {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 12px 14px;
        }
        .MoveSmoth-chat-typing-bub span {
            width: 6px;
            height: 6px;
            background: #cbd5e0;
            border-radius: 50%;
            animation: chatBounce 1.2s infinite;
        }
        .MoveSmoth-chat-typing-bub span:nth-child(2) { animation-delay: 0.2s; }
        .MoveSmoth-chat-typing-bub span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes chatBounce {
            0%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-5px); }
        }

        /* Saved lead box */
        .MoveSmoth-chat-lead-saved {
            background: linear-gradient(135deg, #0f2b4c, #1e3a60);
            border-radius: 14px;
            padding: 14px;
            color: white;
            font-size: 0.78rem;
            line-height: 1.7;
            margin-top: 4px;
            width: 100%;
        }
        .MoveSmoth-chat-lead-saved .title {
            color: #f26b3a;
            font-weight: 800;
            font-size: 0.85rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .MoveSmoth-chat-lead-saved .row-info {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 2px 0;
        }
        .MoveSmoth-chat-lead-saved .row-info:last-child {
            border-bottom: none;
        }
        .MoveSmoth-chat-lead-saved .lbl {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 600;
        }

        /* Chat Footer */
        .MoveSmoth-chat-footer {
            padding: 12px 14px;
            background-color: white;
            border-top: 1px solid #edf2f7;
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .MoveSmoth-chat-inp {
            flex: 1;
            padding: 10px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 24px;
            font-size: 0.85rem;
            outline: none;
            background-color: #f7fafc;
            transition: all 0.2s ease;
            color: #2d3748;
        }
        .MoveSmoth-chat-inp:focus {
            border-color: #f26b3a;
            background-color: white;
        }
        .MoveSmoth-chat-send {
            width: 38px;
            height: 38px;
            background-color: #0f2b4c;
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .MoveSmoth-chat-send:hover {
            background-color: #f26b3a;
            transform: scale(1.05);
        }
        .MoveSmoth-chat-send:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            transform: none;
        }

        .MoveSmoth-chat-powered {
            text-align: center;
            font-size: 0.65rem;
            color: #a0aec0;
            padding: 4px 0 10px;
            background-color: white;
            letter-spacing: 0.2px;
        }

        @media (max-width: 767px) {
            .sticky-quote-btn {
                display: none !important;
            }
            #MoveSmoth-chatbot-window {
                bottom: 0;
                right: 0;
                left: auto;
                width: 100vw;
                height: 100vh;
                border-radius: 0;
            }
        }
    </style>

    <button id="MoveSmoth-chatbot-toggle">
        <i class="fas fa-comments"></i>
        <span class="chatbot-ai-badge">AI</span>
    </button>

    <div id="MoveSmoth-chatbot-window">
        <div class="MoveSmoth-chat-header">
            <div class="MoveSmoth-chat-header-left">
                <div class="MoveSmoth-chat-bot-av">
                    <img width="32" height="32" title="MoveSmoth Icon" src="{{ asset('images/favicon.png') }}" alt="MoveSmoth Icon">
                </div>
                <div class="MoveSmoth-chat-header-text">
                    <div class="MoveSmoth-chat-assistant-title">Move Smoth Assistant</div>
                    <p><span class="MoveSmoth-chat-live-dot"></span> Live AI Assistant</p>
                </div>
            </div>
            <div id="MoveSmoth-chatbot-close" style="cursor: pointer; padding: 5px;">
                <i class="fas fa-times" style="font-size: 1.1rem; opacity: 0.8;"></i>
            </div>
        </div>

        <div class="MoveSmoth-chat-messages" id="MoveSmoth-chat-messages">
            <!-- Messages load dynamically -->
        </div>

        <div class="MoveSmoth-chat-footer">
            <input class="MoveSmoth-chat-inp" id="MoveSmoth-chat-inp" placeholder="Ask me anything about moving..." autocomplete="off" />
            <button class="MoveSmoth-chat-send" id="MoveSmoth-chat-send">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
        <div class="MoveSmoth-chat-powered">AI-powered by Move Smoth © 2026</div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        (function() {
            let history = [];
            let leadSaved = false;

            const msgsEl = document.getElementById('MoveSmoth-chat-messages');
            const inpEl  = document.getElementById('MoveSmoth-chat-inp');
            const btnEl  = document.getElementById('MoveSmoth-chat-send');
            const toggleEl = document.getElementById('MoveSmoth-chatbot-toggle');
            const windowEl = document.getElementById('MoveSmoth-chatbot-window');
            const closeEl = document.getElementById('MoveSmoth-chatbot-close');

            function scrollBottom() {
                if(msgsEl) msgsEl.scrollTop = msgsEl.scrollHeight;
            }

            if (toggleEl && windowEl && closeEl) {
                toggleEl.onclick = () => {
                    windowEl.classList.toggle('active');
                    scrollBottom();
                    if (history.length === 0) {
                        initGreeting();
                    }
                };

                closeEl.onclick = () => {
                    windowEl.classList.remove('active');
                };
            }

            function addBubble(text, role) {
                if (!msgsEl) return;
                const wrap = document.createElement('div');
                wrap.className = `MoveSmoth-chat-msg ${role}`;

                const av = document.createElement('div');
                av.className = 'MoveSmoth-chat-av';
                av.innerHTML = role === 'bot' ? '🤖' : '<i class="fas fa-user"></i>';

                const bub = document.createElement('div');
                bub.className = 'MoveSmoth-chat-bub';
                bub.innerHTML = text
                    .replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>')
                    .replace(/\n/g,'<br>');

                wrap.appendChild(av);
                wrap.appendChild(bub);
                msgsEl.appendChild(wrap);
                scrollBottom();
                return bub;
            }

            function showTyping() {
                if (!msgsEl) return;
                const wrap = document.createElement('div');
                wrap.className = 'MoveSmoth-chat-msg bot';
                wrap.id = 'MoveSmoth-chat-typing';
                
                const av = document.createElement('div');
                av.className = 'MoveSmoth-chat-av';
                av.innerHTML = '🤖';
                
                const bub = document.createElement('div');
                bub.className = 'MoveSmoth-chat-bub MoveSmoth-chat-typing-bub';
                bub.innerHTML = '<span></span><span></span><span></span>';
                
                wrap.appendChild(av);
                wrap.appendChild(bub);
                msgsEl.appendChild(wrap);
                scrollBottom();
            }

            function hideTyping() {
                const t = document.getElementById('MoveSmoth-chat-typing');
                if(t) t.remove();
            }

            function showLeadCard(lead) {
                if (!msgsEl) return;
                const wrap = document.createElement('div');
                wrap.className = 'MoveSmoth-chat-msg bot';
                
                const av = document.createElement('div');
                av.className = 'MoveSmoth-chat-av';
                av.innerHTML = '🤖';
                
                const card = document.createElement('div');
                card.className = 'MoveSmoth-chat-lead-saved';
                card.innerHTML = `
                    <div class="title">✅ Quote Estimate Saved!</div>
                    <div class="row-info"><span class="lbl">Name</span><span>${lead.name||'—'}</span></div>
                    <div class="row-info"><span class="lbl">Email</span><span>${lead.email||'—'}</span></div>
                    <div class="row-info"><span class="lbl">Phone</span><span>${lead.phone||'—'}</span></div>
                    <div class="row-info"><span class="lbl">From</span><span>${lead.from_city||'—'}</span></div>
                    <div class="row-info"><span class="lbl">To</span><span>${lead.to_city||'—'}</span></div>
                    <div class="row-info"><span class="lbl">Home Size</span><span>${lead.home_size||'—'}</span></div>
                `;
                wrap.appendChild(av);
                wrap.appendChild(card);
                msgsEl.appendChild(wrap);
                scrollBottom();
            }

            function extractLead(text) {
                const match = text.match(/<!--LEAD_DATA:(\{.*?\})-->/s);
                if(match){
                    try { return JSON.parse(match[1]); } catch(e){}
                }
                return null;
            }

            function cleanText(text) {
                return text.replace(/<!--LEAD_DATA:.*?-->/s,'').trim();
            }

            async function saveLead(lead) {
                try {
                    await fetch('/api/chatbot/lead', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                        },
                        body: JSON.stringify(lead)
                    });
                } catch(e) {
                    console.log('Lead save offline fallback:', lead);
                }
            }

            async function sendMessage(userText) {
                if (!userText.trim() || !inpEl || !btnEl) return;

                inpEl.disabled = true;
                btnEl.disabled = true;
                inpEl.value = '';

                addBubble(userText, 'user');
                history.push({role: 'user', content: userText});

                showTyping();

                try {
                    const res = await fetch('/api/chatbot/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                        },
                        body: JSON.stringify({ messages: history })
                    });

                    const data = await res.json();
                    hideTyping();

                    const raw = data.content?.[0]?.text || "Oops, I'm having trouble connecting right now. Please try again in a bit!";
                    const lead = extractLead(raw);
                    const clean = cleanText(raw);

                    addBubble(clean, 'bot');
                    history.push({role: 'assistant', content: raw});

                    if (lead && !leadSaved) {
                        leadSaved = true;
                        showLeadCard(lead);
                        await saveLead(lead);
                    }
                } catch(e) {
                    hideTyping();
                    addBubble("Oops! Something went wrong. Let me reset my circuits, please try again 😅", 'bot');
                    console.error(e);
                }

                inpEl.disabled = false;
                btnEl.disabled = false;
                inpEl.focus();
            }

            async function initGreeting() {
                showTyping();
                try {
                    const res = await fetch('/api/chatbot/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                        },
                        body: JSON.stringify({ messages: [{role: 'user', content: 'hello'}] })
                    });
                    const data = await res.json();
                    hideTyping();
                    
                    const text = data.content?.[0]?.text || "Hey there! 👋 Welcome to MoveSmoth! How can I help you plan your upcoming move today?";
                    const clean = cleanText(text);
                    addBubble(clean, 'bot');
                    history.push({role: 'assistant', content: text});
                } catch(e) {
                    hideTyping();
                    addBubble("Hey! 👋 Welcome to MoveSmoth! Planning a move or just have questions? I'm here to help!", 'bot');
                }
            }

            if (btnEl) {
                btnEl.onclick = () => sendMessage(inpEl.value);
            }
            if (inpEl) {
                inpEl.onkeydown = e => {
                    if(e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        sendMessage(inpEl.value);
                    }
                };
            }
        })();
    });
    </script>

    @yield('custom_scripts')
    <script src="{{ asset('js/logo-fit.js') }}?v=lf4" defer></script>
</body>
</html>
