@extends('layouts.master')

@section('title', 'Moving Cost Calculator 2026 — Free Instant Estimate')
@section('meta_description', 'Use our free moving cost calculator and estimator for local & long-distance moves. Get instant cost ranges, then request free quotes from licensed movers.')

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
            "name": "Moving Cost Calculator",
            "item": "{{ url()->current() }}"
        }
    ]
}
</script>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [{
    "@@type": "Question",
    "name": "How much does a moving company cost?",
    "acceptedAnswer": {
      "@@type": "Answer",
      "text": "Costs vary with distance, home size, and services. A local move can run from a few hundred dollars for a small apartment to several thousand for a large house. Long-distance moves often start around $2,500 and can exceed $10,000."
    }
  }, {
    "@@type": "Question",
    "name": "Is the moving estimate accurate?",
    "acceptedAnswer": {
      "@@type": "Answer",
      "text": "The calculator builds a planning range from distance, size, and add-ons. Actual mover quotes can differ. Binding quotes usually need a full inventory or walkthrough."
    }
  }, {
    "@@type": "Question",
    "name": "Can I calculate long-distance moving costs?",
    "acceptedAnswer": {
      "@@type": "Answer",
      "text": "Yes. Enter origin and destination ZIPs or cities and the tool estimates mileage for both local and interstate moves."
    }
  }, {
    "@@type": "Question",
    "name": "Are packing services included?",
    "acceptedAnswer": {
      "@@type": "Answer",
      "text": "Base ranges assume no packing. You can add partial or full packing in the calculator to see how those options change the estimate."
    }
  }, {
    "@@type": "Question",
    "name": "What is the difference between an estimate and a quote?",
    "acceptedAnswer": {
      "@@type": "Answer",
      "text": "An estimate is a planning range based on averages. A quote comes from a specific mover after reviewing your inventory, and can be binding or non-binding."
    }
  }, {
    "@@type": "Question",
    "name": "Is it cheaper to move in a certain month?",
    "acceptedAnswer": {
      "@@type": "Answer",
      "text": "Usually yes. Fall and winter weekdays tend to cost less than summer weekends and month-end dates, when demand for movers peaks."
    }
  }]
}
</script>
@endsection

@section('schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "WebApplication",
    "@@id": "{{ url()->current() }}#webapplication",
    "url": "{{ url()->current() }}",
    "name": "Move Smooth Moving Cost Calculator",
    "description": "Calculate your moving costs instantly with Move Smooth. Get dynamic local and long distance moving estimates based on home size and distance.",
    "applicationCategory": "BusinessApplication",
    "operatingSystem": "All",
    "browserRequirements": "Requires HTML5 and JavaScript support.",
    "offers": {
        "@@type": "Offer",
        "price": "0.00",
        "priceCurrency": "USD",
        "category": "Free"
    },
    "publisher": {
        "@@type": "Organization",
        "@@id": "{{ url('/') }}#organization"
    }
}
</script>
@endsection

@section('custom_styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link href="{{ asset('css/pages/calculator.css') }}?v=calc11" rel="stylesheet">
@endsection

@section('content')
<div class="ms-calc">

    {{-- ========== HERO ========== --}}
    <section class="mc-hero">
        <div class="container">
            <nav class="mc-bc" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">Moving Cost Calculator</span>
            </nav>
            <div class="mc-hero-row">
                <div>
                    <h1>Moving Cost Calculator <span>Free planning estimate in 4 quick steps</span></h1>
                </div>
                <ul class="mc-hero-badges" aria-label="Highlights">
                    <li><i class="fas fa-bolt" aria-hidden="true"></i> Instant range</li>
                    <li><i class="fas fa-hand-holding-dollar" aria-hidden="true"></i> 100% free</li>
                    <li><i class="fas fa-user-shield" aria-hidden="true"></i> No obligation</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ========== TOOL ========== --}}
    <section class="mc-tool" id="estimateTool" aria-label="Cost calculator">
        <div class="container">
            <div class="mc-card">
                <div class="mc-stage ms-calc-form-col" id="calcStage" data-step="1">

                    {{-- Form panel --}}
                    <div class="mc-form">
                        <div class="mc-progress-head">
                            <span class="mc-progress-pill"><b id="mcStepNum">1</b> of 4</span>
                            <span class="mc-progress-name" id="mcStepName">Your route</span>
                            <span class="mc-progress-next" id="mcStepNext">Next: Move size</span>
                        </div>

                        <ol class="mc-steps" aria-label="Progress">
                            <li class="calc-progress-step active" id="indicator-1"><span class="calc-progress-num">1</span><span class="calc-progress-label">Route</span></li>
                            <li class="calc-progress-step" id="indicator-2"><span class="calc-progress-num">2</span><span class="calc-progress-label">Size</span></li>
                            <li class="calc-progress-step" id="indicator-3"><span class="calc-progress-num">3</span><span class="calc-progress-label">Extras</span></li>
                            <li class="calc-progress-step" id="indicator-4"><span class="calc-progress-num">4</span><span class="calc-progress-label">Details</span></li>
                        </ol>

                        <form id="calculatorForm" novalidate>
                            @csrf
                            <input type="hidden" name="move_size" id="input_move_size" value="Studio / 1BR">
                            <input type="hidden" name="num_rooms" id="input_num_rooms" value="1-2 Rooms">
                            <input type="hidden" name="packing_service" id="input_packing_service" value="No Packing">
                            <input type="hidden" name="storage_option" id="input_storage_option" value="No Storage">

                            {{-- STEP 1 --}}
                            <div class="calc-step active" id="step-section-1">
                                <h2 class="mc-step-title">Where are you moving?</h2>
                                <p class="mc-step-desc">Type a city or ZIP code and pick a suggestion.</p>

                                <div class="mc-route">
                                    <div class="mc-field">
                                        <div class="mc-field-head">
                                            <label for="zip_from">Moving from <span aria-hidden="true">*</span></label>
                                            <button type="button" class="mc-swap-btn" id="calcSwap" onclick="swapRoute()" title="Swap locations" aria-label="Swap moving from and moving to">
                                                <i class="fas fa-arrow-right-arrow-left" aria-hidden="true"></i> Swap
                                            </button>
                                        </div>
                                        <div class="input-box zip-input-wrapper">
                                            <span class="mc-badge-pin mc-badge-from" aria-hidden="true">A</span>
                                            <input type="text" name="zip_from" id="zip_from" class="form-control border-0 bg-transparent p-0 shadow-none zip-autocomplete" placeholder="Origin city or ZIP" autocomplete="off" required>
                                            <div class="zip-autocomplete-dropdown"></div>
                                        </div>
                                    </div>
                                    <div class="mc-field">
                                        <label for="zip_to">Moving to <span aria-hidden="true">*</span></label>
                                        <div class="input-box zip-input-wrapper">
                                            <span class="mc-badge-pin mc-badge-to" aria-hidden="true">B</span>
                                            <input type="text" name="zip_to" id="zip_to" class="form-control border-0 bg-transparent p-0 shadow-none zip-autocomplete" placeholder="Destination city or ZIP" autocomplete="off" required>
                                            <div class="zip-autocomplete-dropdown"></div>
                                        </div>
                                    </div>
                                </div>

                                <p class="mc-error" id="calcRouteError" role="alert" hidden><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Please enter both locations to continue.</p>

                                <button type="button" class="calc-btn-next mc-btn-block" onclick="goToStep(2)">Get my free estimate <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                                <p class="mc-fine"><i class="fas fa-lock" aria-hidden="true"></i> Free, no obligation. Planning estimate, not a final quote.</p>
                            </div>

                            {{-- STEP 2 --}}
                            <div class="calc-step" id="step-section-2">
                                <h2 class="mc-step-title">How big is the move?</h2>
                                <p class="mc-step-desc">Choose your home size and rooms.</p>

                                <p class="mc-label">Home size</p>
                                <div class="mc-choice-grid">
                                    <button type="button" class="size-option-card active" onclick="selectMoveSize('Studio / 1BR', this)">
                                        <span class="size-icon"><i class="fas fa-door-open" aria-hidden="true"></i></span>
                                        <strong>Studio / 1BR</strong>
                                        <span>Apartment</span>
                                    </button>
                                    <button type="button" class="size-option-card" onclick="selectMoveSize('2 - 3 Bedroom', this)">
                                        <span class="size-icon"><i class="fas fa-house" aria-hidden="true"></i></span>
                                        <strong>2 – 3 Bedroom</strong>
                                        <span>Family home</span>
                                    </button>
                                    <button type="button" class="size-option-card" onclick="selectMoveSize('4+ Bedroom', this)">
                                        <span class="size-icon"><i class="fas fa-building" aria-hidden="true"></i></span>
                                        <strong>4+ Bedroom</strong>
                                        <span>Large home</span>
                                    </button>
                                </div>

                                <p class="mc-label">Rooms to move</p>
                                <div class="mc-seg">
                                    <button type="button" class="ms-calc-room-btn active" id="btn-room-1" onclick="selectNumRooms('1-2 Rooms', this)">1 – 2</button>
                                    <button type="button" class="ms-calc-room-btn" id="btn-room-2" onclick="selectNumRooms('3-4 Rooms', this)">3 – 4</button>
                                    <button type="button" class="ms-calc-room-btn" id="btn-room-3" onclick="selectNumRooms('5+ Rooms', this)">5+</button>
                                </div>

                                <div class="mc-nav">
                                    <button type="button" class="btn-back" onclick="goToStep(1)"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back</button>
                                    <button type="button" class="calc-btn-next" onclick="goToStep(3)">Continue <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                                </div>
                            </div>

                            {{-- STEP 3 --}}
                            <div class="calc-step" id="step-section-3">
                                <h2 class="mc-step-title">Need packing or storage?</h2>
                                <p class="mc-step-desc">Optional — skip if you don’t need them.</p>

                                <p class="mc-label">Packing</p>
                                <div class="mc-list">
                                    <button type="button" class="option-select-box active" id="pack-opt-1" onclick="selectPacking('No Packing', this)">
                                        <span><strong>No packing</strong><small>I’ll pack myself</small></span>
                                        <em>$0</em>
                                    </button>
                                    <button type="button" class="option-select-box" id="pack-opt-2" onclick="selectPacking('Partial Packing', this)">
                                        <span><strong>Partial packing</strong><small>Fragile &amp; heavy items only</small></span>
                                        <em>+$250</em>
                                    </button>
                                    <button type="button" class="option-select-box" id="pack-opt-3" onclick="selectPacking('Full Packing', this)">
                                        <span><strong>Full packing</strong><small>Crew packs everything</small></span>
                                        <em>+$500</em>
                                    </button>
                                </div>

                                <p class="mc-label">Storage</p>
                                <div class="mc-list mc-list-2">
                                    <button type="button" class="option-select-box active" id="storage-opt-1" onclick="selectStorage('No Storage', this)">
                                        <span><strong>No storage</strong><small>Straight to new home</small></span>
                                    </button>
                                    <button type="button" class="option-select-box" id="storage-opt-2" onclick="selectStorage('Storage Required', this)">
                                        <span><strong>Storage-in-transit</strong><small>Climate-controlled</small></span>
                                        <em>+$300</em>
                                    </button>
                                </div>

                                <div class="mc-nav">
                                    <button type="button" class="btn-back" onclick="goToStep(2)"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back</button>
                                    <button type="button" class="calc-btn-next" onclick="goToStep(4)">Continue <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                                </div>
                            </div>

                            {{-- STEP 4 --}}
                            <div class="calc-step" id="step-section-4">
                                <h2 class="mc-step-title">Almost done — your details</h2>
                                <p class="mc-step-desc">We’ll show your cost range right away.</p>

                                <div class="mc-fields-2">
                                    <div class="mc-field">
                                        <label for="name">Full name</label>
                                        <div class="input-box">
                                            <i class="fas fa-user" aria-hidden="true"></i>
                                            <input type="text" name="name" id="name" class="form-control border-0 bg-transparent p-0 shadow-none" placeholder="Your name" required>
                                        </div>
                                    </div>
                                    <div class="mc-field">
                                        <label for="move_date">Move date</label>
                                        <div class="input-box">
                                            <i class="fas fa-calendar" aria-hidden="true"></i>
                                            <input type="text" name="move_date" id="move_date" class="form-control border-0 bg-transparent p-0 shadow-none flatpickr-date" placeholder="Select date" tabindex="0" required style="cursor: pointer;">
                                        </div>
                                    </div>
                                    <div class="mc-field">
                                        <label for="email">Email</label>
                                        <div class="input-box">
                                            <i class="fas fa-envelope" aria-hidden="true"></i>
                                            <input type="email" name="email" id="email" class="form-control border-0 bg-transparent p-0 shadow-none" placeholder="you@email.com" required>
                                        </div>
                                    </div>
                                    <div class="mc-field">
                                        <label for="phone">Phone</label>
                                        <div class="input-box">
                                            <i class="fas fa-phone" aria-hidden="true"></i>
                                            <input type="tel" name="phone" id="phone" class="form-control border-0 bg-transparent p-0 shadow-none" placeholder="(555) 555-5555" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mc-nav">
                                    <button type="button" class="btn-back" onclick="goToStep(3)"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back</button>
                                    <button type="submit" class="calc-btn-submit" id="submitBtn">Calculate my cost</button>
                                </div>
                                <p class="mc-fine"><i class="fas fa-lock" aria-hidden="true"></i> Your info is only shared with movers if you ask. See our <a href="{{ route('front.privacy') }}">privacy policy</a>.</p>
                            </div>

                            {{-- STEP 5: Result --}}
                            <div class="calc-step" id="step-section-5">
                                <p class="mc-result-kicker"><i class="fas fa-circle-check" aria-hidden="true"></i> Your estimate is ready</p>
                                <div class="price-result-box">
                                    <div class="price-result-label">Estimated moving cost</div>
                                    <div class="price-range-display" id="display-price-range">$500 – $850</div>
                                    <p class="price-result-note" id="display-subtitle">Based on average rates for a Studio / 1BR move.</p>
                                </div>

                                <dl class="mc-summary">
                                    <div><dt>From</dt><dd id="summary-from">-</dd></div>
                                    <div><dt>To</dt><dd id="summary-to">-</dd></div>
                                    <div><dt>Size</dt><dd id="summary-size">-</dd></div>
                                    <div><dt>Rooms</dt><dd id="summary-rooms">-</dd></div>
                                    <div><dt>Packing</dt><dd id="summary-packing">-</dd></div>
                                    <div><dt>Storage</dt><dd id="summary-storage">-</dd></div>
                                    <div><dt>Distance</dt><dd><span id="summary-distance">-</span> miles</dd></div>
                                </dl>

                                <p class="mc-fine">This is a planning range. Binding quotes come from movers after an inventory review.</p>

                                <div class="mc-nav">
                                    <button type="button" class="btn-back" onclick="goToStep(4)"><i class="fas fa-arrow-left" aria-hidden="true"></i> Edit</button>
                                    <a href="{{ route('front.movers') }}" class="calc-btn-next">Compare movers <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- Map panel --}}
                    <div class="mc-map-wrap" aria-label="Route map">
                        <div id="calcMap" class="mc-map" role="img" aria-label="United States map for your move route"></div>
                        <p class="mc-map-hint" id="calcMapHint">Select From and To — your route appears here</p>

                        <div class="mc-ticket" id="calcRouteChip" hidden>
                            <div class="mc-ticket-route">
                                <span class="mc-dot mc-dot-from" aria-hidden="true"></span>
                                <strong id="calcRouteFrom">—</strong>
                                <i class="fas fa-arrow-right-long" aria-hidden="true"></i>
                                <span class="mc-dot mc-dot-to" aria-hidden="true"></span>
                                <strong id="calcRouteTo">—</strong>
                            </div>
                            <div class="mc-ticket-meta">
                                <span class="mc-ticket-miles" id="calcMapBadge" hidden><i class="fas fa-road" aria-hidden="true"></i> <b id="calcMapMiles">—</b></span>
                                <em id="calcRouteMiles" hidden></em>
                                <span class="mc-ticket-price" id="calcLive">Planning range <b id="calcLivePrice">$500 – $850</b></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Meta / trust bar --}}
                <div class="mc-meta">
                    <span><i class="fas fa-rotate" aria-hidden="true"></i> Updated: <b>November 2026</b></span>
                    <span><i class="fas fa-pen-nib" aria-hidden="true"></i> Prepared by: <b>Move Smooth Editorial Team</b></span>
                    <span class="mc-meta-links">
                        <a href="#methodology"><i class="fas fa-file-lines" aria-hidden="true"></i> Our methodology</a>
                        <a href="{{ route('front.privacy') }}"><i class="fas fa-shield-halved" aria-hidden="true"></i> Privacy policy</a>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== JUMP NAV ========== --}}
    <nav class="mc-jump" aria-label="On this page">
        <div class="container">
            <ul>
                <li><a href="#how-it-works"><span>01</span>How it works</a></li>
                <li><a href="#methodology"><span>02</span>Our data</a></li>
                <li><a href="#cost-factors"><span>03</span>Cost factors</a></li>
                <li><a href="#estimate-vs-quote"><span>04</span>Estimate vs quote</a></li>
                <li><a href="#cost-snapshot"><span>05</span>Cost snapshot</a></li>
                <li><a href="#local-vs-long"><span>06</span>Local vs long</a></li>
                <li><a href="#faqs"><span>07</span>FAQs</a></li>
            </ul>
        </div>
    </nav>

    {{-- ========== HOW IT WORKS ========== --}}
    <section class="mc-sec" id="how-it-works">
        <div class="container">
            <div class="mc-hiw-grid">
                <div class="mc-hiw-intro">
                    <header class="mc-head">
                        <p class="mc-kicker">How it works</p>
                        <h2>How our moving cost calculator works</h2>
                        <p>Four short steps turn your route, home size, and extras into a budget range you can actually plan around.</p>
                    </header>

                    <div class="mc-note">
                        <i class="fas fa-circle-info" aria-hidden="true"></i>
                        <span><b>Good to know:</b> you’ll get a planning estimate, not a final mover quote. Licensed movers may contact you with personalized quotes only if you request it.</span>
                    </div>
                </div>

                <ol class="mc-hiw-list">
                    <li>
                        <div class="mc-hiw-step"><span>01</span></div>
                        <div class="mc-hiw-body">
                            <h3>Add your route</h3>
                            <p>Enter where you’re moving from and to. We map the path and calculate mileage automatically.</p>
                        </div>
                        <span class="mc-hiw-icon" aria-hidden="true"><i class="fas fa-route"></i></span>
                    </li>
                    <li>
                        <div class="mc-hiw-step"><span>02</span></div>
                        <div class="mc-hiw-body">
                            <h3>Pick your move size</h3>
                            <p>Choose your home size and rooms — the biggest driver of crew hours and truck space.</p>
                        </div>
                        <span class="mc-hiw-icon" aria-hidden="true"><i class="fas fa-couch"></i></span>
                    </li>
                    <li>
                        <div class="mc-hiw-step"><span>03</span></div>
                        <div class="mc-hiw-body">
                            <h3>Choose optional extras</h3>
                            <p>Add packing or storage only if you need them, and see how each affects your total.</p>
                        </div>
                        <span class="mc-hiw-icon" aria-hidden="true"><i class="fas fa-box-open"></i></span>
                    </li>
                    <li>
                        <div class="mc-hiw-step"><span>04</span></div>
                        <div class="mc-hiw-body">
                            <h3>Get your instant range</h3>
                            <p>Share your contact details to unlock your tailored moving cost range right away.</p>
                        </div>
                        <span class="mc-hiw-icon" aria-hidden="true"><i class="fas fa-file-invoice-dollar"></i></span>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    {{-- ========== METHODOLOGY ========== --}}
    <section class="mc-sec mc-sec-tint" id="methodology">
        <div class="container">
            <header class="mc-head">
                <p class="mc-kicker">Our data</p>
                <h2>How we build our cost estimates</h2>
                <p>A calculator is only as good as the numbers behind it. Here’s what goes into every range we show.</p>
            </header>

            <div class="mc-cards">
                <article>
                    <span class="mc-ico"><i class="fas fa-truck-moving" aria-hidden="true"></i></span>
                    <h3>Mover rates &amp; quotes</h3>
                    <p>We review typical hourly rates, crew sizes, and binding and non-binding quotes from movers in our network.</p>
                </article>
                <article>
                    <span class="mc-ico"><i class="fas fa-map-location-dot" aria-hidden="true"></i></span>
                    <h3>Route distance</h3>
                    <p>Your origin and destination are mapped to estimate mileage, which drives long-distance and fuel costs.</p>
                </article>
                <article>
                    <span class="mc-ico"><i class="fas fa-chart-line" aria-hidden="true"></i></span>
                    <h3>Price trends</h3>
                    <p>We track moving and storage price indexes from the <a href="https://www.bls.gov/cpi/" target="_blank" rel="noopener nofollow">U.S. Bureau of Labor Statistics</a> to keep ranges current.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- ========== COST FACTORS ========== --}}
    <section class="mc-sec" id="cost-factors">
        <div class="container">
            <header class="mc-head">
                <p class="mc-kicker">What shapes price</p>
                <h2>The 6 factors behind every estimate</h2>
            </header>

            <div class="mc-factors">
                <article><i class="fas fa-road" aria-hidden="true"></i><div><h3>Distance</h3><p>Local moves are often hourly. Interstate pricing leans on mileage, weight, fuel, and tolls.</p></div></article>
                <article><i class="fas fa-weight-hanging" aria-hidden="true"></i><div><h3>Home size &amp; weight</h3><p>More rooms mean more labor, truck space, and time — the biggest swing for most moves.</p></div></article>
                <article><i class="fas fa-box" aria-hidden="true"></i><div><h3>Packing</h3><p>DIY keeps cost down. Partial or full packing adds materials and crew hours.</p></div></article>
                <article><i class="fas fa-warehouse" aria-hidden="true"></i><div><h3>Storage</h3><p>Storage-in-transit helps when dates don’t line up, with warehousing and redelivery fees.</p></div></article>
                <article><i class="fas fa-calendar-days" aria-hidden="true"></i><div><h3>Season &amp; date</h3><p>Summer, weekends, and month-end are busier and often pricier than off-peak weekdays.</p></div></article>
                <article><i class="fas fa-stairs" aria-hidden="true"></i><div><h3>Access fees</h3><p>Stairs, long carries, elevators, and specialty items can add charges on top of base rates.</p></div></article>
            </div>
        </div>
    </section>

    {{-- ========== ESTIMATE VS QUOTE ========== --}}
    <section class="mc-sec mc-sec-tint" id="estimate-vs-quote">
        <div class="container">
            <header class="mc-head">
                <p class="mc-kicker">Estimate vs quote</p>
                <h2>What your calculator result means</h2>
                <p>See how an instant planning range differs from a formal mover quote.</p>
            </header>

            <div class="mc-evq">
                <article class="mc-evq-card mc-evq-est">
                    <div class="mc-evq-head">
                        <span class="mc-evq-ico"><i class="fas fa-calculator" aria-hidden="true"></i></span>
                        <div>
                            <span class="mc-evq-pill">Planning range</span>
                            <h3>Calculator estimate</h3>
                        </div>
                    </div>
                    <dl class="mc-evq-list">
                        <div><dt>Based on</dt><dd>Averages, distance &amp; home size</dd></div>
                        <div><dt>Speed</dt><dd>Instant</dd></div>
                        <div><dt>Binding?</dt><dd>No — planning only</dd></div>
                        <div><dt>Best for</dt><dd>Budgeting &amp; comparing options</dd></div>
                    </dl>
                </article>

                <span class="mc-evq-vs" aria-hidden="true">VS</span>

                <article class="mc-evq-card mc-evq-quote">
                    <div class="mc-evq-head">
                        <span class="mc-evq-ico"><i class="fas fa-file-signature" aria-hidden="true"></i></span>
                        <div>
                            <span class="mc-evq-pill">From a mover</span>
                            <h3>Mover quote</h3>
                        </div>
                    </div>
                    <dl class="mc-evq-list">
                        <div><dt>Based on</dt><dd>Your actual inventory</dd></div>
                        <div><dt>Speed</dt><dd>Hours to a few days</dd></div>
                        <div><dt>Binding?</dt><dd>Can be binding or non-binding</dd></div>
                        <div><dt>Best for</dt><dd>Booking your move</dd></div>
                    </dl>
                </article>
            </div>
        </div>
    </section>

    {{-- ========== COST SNAPSHOT ========== --}}
    <section class="mc-sec" id="cost-snapshot">
        <div class="container mc-narrow">
            <header class="mc-head">
                <p class="mc-kicker">Cost snapshot</p>
                <h2>Typical U.S. moving costs by home size</h2>
                <p>Ballpark figures — your calculator result refines this for your exact route.</p>
            </header>

            <div class="mc-table-wrap">
                <table class="mc-table">
                    <thead>
                        <tr><th scope="col">Move type</th><th scope="col">Estimated cost</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><i class="fas fa-door-open" aria-hidden="true"></i> Studio apartment</td><td>$300 – $1,000</td></tr>
                        <tr><td><i class="fas fa-bed" aria-hidden="true"></i> 1 bedroom</td><td>$500 – $1,500</td></tr>
                        <tr><td><i class="fas fa-house" aria-hidden="true"></i> 2 bedroom</td><td>$1,000 – $3,000</td></tr>
                        <tr><td><i class="fas fa-house-chimney" aria-hidden="true"></i> 3 bedroom</td><td>$2,000 – $6,000</td></tr>
                        <tr><td><i class="fas fa-truck-fast" aria-hidden="true"></i> Long-distance move</td><td>$2,500 – $10,000+</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="mc-table-note">Estimates vary with season, fuel, inventory, and add-on services.</p>
        </div>
    </section>

    {{-- ========== LOCAL VS LONG ========== --}}
    <section class="mc-sec mc-sec-tint" id="local-vs-long">
        <div class="container">
            <header class="mc-head">
                <p class="mc-kicker">Compare move types</p>
                <h2>Local vs long-distance pricing</h2>
            </header>

            <div class="mc-compare">
                <div>
                    <span class="mc-ico"><i class="fas fa-city" aria-hidden="true"></i></span>
                    <h3>Local moves</h3>
                    <p>Usually priced by the hour for crew and truck time in your metro area.</p>
                    <ul>
                        <li>Hourly labor rates in your city</li>
                        <li>Crew size needed for the job</li>
                        <li>Truck sized to your inventory</li>
                        <li>Optional packing add-ons</li>
                    </ul>
                    <a href="{{ route('front.service.local') }}">Explore local movers <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div>
                    <span class="mc-ico mc-ico-accent"><i class="fas fa-truck-fast" aria-hidden="true"></i></span>
                    <h3>Long-distance moves</h3>
                    <p>Usually priced by mileage and shipment weight rather than clock hours alone.</p>
                    <ul>
                        <li>Door-to-door mileage</li>
                        <li>Shipment weight / volume</li>
                        <li>Fuel and travel fees</li>
                        <li>Storage or specialty handling</li>
                    </ul>
                    <a href="{{ route('front.service.long') }}">Explore long-distance movers <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== FAQ ========== --}}
    <section class="mc-sec" id="faqs">
        <div class="container mc-narrow">
            <header class="mc-head">
                <p class="mc-kicker">FAQs</p>
                <h2>Common questions about moving estimates</h2>
            </header>

            <div class="mc-faq" id="seoFaqAccordion">
                <details open>
                    <summary>How much does a moving company cost?</summary>
                    <p>Costs vary with distance, home size, and services. A local move can run from a few hundred dollars for a small apartment to several thousand for a large house. Long-distance moves often start around $2,500 and can exceed $10,000 with full packing and a heavy inventory.</p>
                </details>
                <details>
                    <summary>Is the moving estimate accurate?</summary>
                    <p>The calculator builds a planning range from distance, size, and add-ons. Actual mover quotes can differ. Binding quotes usually need a full inventory or walkthrough with the company.</p>
                </details>
                <details>
                    <summary>Can I calculate long-distance moving costs?</summary>
                    <p>Yes. Enter origin and destination ZIPs or cities — the tool estimates mileage and works for both local and interstate moves.</p>
                </details>
                <details>
                    <summary>Are packing services included?</summary>
                    <p>Base ranges assume no packing. You can add partial or full packing in the calculator to see how those options change the estimate.</p>
                </details>
                <details>
                    <summary>What is the difference between an estimate and a quote?</summary>
                    <p>An estimate is a planning range based on averages. A quote comes from a specific mover after reviewing your inventory, and can be binding or non-binding.</p>
                </details>
                <details>
                    <summary>Is it cheaper to move in a certain month?</summary>
                    <p>Usually yes. Fall and winter weekdays tend to cost less than summer weekends and month-end dates, when demand for movers peaks.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- ========== STATE LINKS + CTA ========== --}}
    <section class="mc-end">
        <div class="container">
            <div class="mc-end-box">
                <div>
                    <h2>Ready to see your number?</h2>
                    <p>It takes less than a minute and it’s completely free.</p>
                </div>
                <a href="#estimateTool" class="mc-end-btn">Start my estimate <i class="fas fa-arrow-up" aria-hidden="true"></i></a>
            </div>
            <div class="mc-states">
                <p>Browse movers by state:</p>
                <a href="{{ route('front.state.movers', 'texas') }}">Texas</a>
                <a href="{{ route('front.state.movers', 'california') }}">California</a>
                <a href="{{ route('front.state.movers', 'florida') }}">Florida</a>
                <a href="{{ route('front.state.movers', 'new-york') }}">New York</a>
                <a href="{{ route('front.state.movers', 'illinois') }}">Illinois</a>
                <a href="{{ route('front.movers.directory') }}">Full directory</a>
            </div>
        </div>
    </section>

</div>
@endsection

@section('custom_scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let currentStep = 1;

    let moveSize = "Studio / 1BR";
    let numRooms = "1-2 Rooms";
    let packingService = "No Packing";
    let storageOption = "No Storage";
    let distanceMiles = 150;

    /* ---------- Route map (Leaflet) ---------- */
    let calcMap = null;
    let fromMarker = null;
    let toMarker = null;
    let fromHalo = null;
    let toHalo = null;
    let routeLine = null;
    let routeBand = null;
    const routePoints = { from: null, to: null };

    const stateFallback = {
        CA: [36.7783, -119.4179],
        FL: [27.6648, -81.5158],
        IL: [40.6331, -89.3985],
        NY: [42.1657, -74.9481],
        TX: [31.9686, -99.9018]
    };

    function initCalcMap() {
        const el = document.getElementById('calcMap');
        if (!el || typeof L === 'undefined') return;

        calcMap = L.map('calcMap', {
            zoomControl: true,
            scrollWheelZoom: false
        }).setView([39.5, -98.35], 4);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(calcMap);

        setTimeout(function () { calcMap.invalidateSize(); }, 80);
    }

    function pinIcon(kind) {
        const label = kind === 'from' ? 'A' : 'B';
        return L.divIcon({
            className: 'mc-pin mc-pin-' + kind,
            html: '<span>' + label + '</span>',
            iconSize: [30, 38],
            iconAnchor: [15, 36]
        });
    }

    function updateMapHint() {
        const hint = document.getElementById('calcMapHint');
        if (!hint) return;
        if (routePoints.from && routePoints.to) {
            hint.classList.add('is-hidden');
        } else if (routePoints.from || routePoints.to) {
            hint.textContent = 'Add the other city to draw your full route';
            hint.classList.remove('is-hidden');
        } else {
            hint.textContent = 'Select From and To — your route appears here';
            hint.classList.remove('is-hidden');
        }
    }

    function milesBetween(a, b) {
        const rad = Math.PI / 180;
        const dLat = (b[0] - a[0]) * rad;
        const dLng = (b[1] - a[1]) * rad;
        const lat1 = a[0] * rad;
        const lat2 = b[0] * rad;
        const h = Math.sin(dLat / 2) ** 2 + Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) ** 2;
        return Math.round(3958.8 * 2 * Math.asin(Math.min(1, Math.sqrt(h))));
    }

    /* Gentle curved arc between two points (quadratic bezier) */
    function arcPoints(a, b) {
        const midLat = (a[0] + b[0]) / 2;
        const midLng = (a[1] + b[1]) / 2;
        const dLat = b[0] - a[0];
        const dLng = b[1] - a[1];
        const bend = 0.18;
        const ctrl = [midLat + dLng * bend, midLng - dLat * bend];
        const pts = [];
        for (let i = 0; i <= 48; i++) {
            const t = i / 48;
            const u = 1 - t;
            pts.push([
                u * u * a[0] + 2 * u * t * ctrl[0] + t * t * b[0],
                u * u * a[1] + 2 * u * t * ctrl[1] + t * t * b[1]
            ]);
        }
        return pts;
    }

    function placeLabel(value) {
        const text = String(value || '').trim();
        const parts = text.split(/\s+[—–-]\s+/);
        return (parts[1] || parts[0] || '—').trim();
    }

    function updateRouteChip() {
        const chip = document.getElementById('calcRouteChip');
        const fromInput = document.getElementById('zip_from');
        const toInput = document.getElementById('zip_to');
        const fromText = placeLabel(fromInput && fromInput.value);
        const toText = placeLabel(toInput && toInput.value);
        const ready = fromText !== '—' && toText !== '—';
        const miles = (routePoints.from && routePoints.to) ? milesBetween(routePoints.from, routePoints.to) : 0;
        if (chip) chip.hidden = !ready;
        const fromEl = document.getElementById('calcRouteFrom');
        const toEl = document.getElementById('calcRouteTo');
        const milesEl = document.getElementById('calcRouteMiles');
        if (fromEl) fromEl.textContent = fromText;
        if (toEl) toEl.textContent = toText;
        if (milesEl) milesEl.textContent = miles ? (miles + ' mi') : '';

        const badge = document.getElementById('calcMapBadge');
        const badgeMiles = document.getElementById('calcMapMiles');
        if (badge) badge.hidden = !miles;
        if (badgeMiles && miles) badgeMiles.textContent = miles + ' mi';
    }

    function redrawRoute() {
        if (!calcMap) return;

        if (routeLine) { calcMap.removeLayer(routeLine); routeLine = null; }
        if (routeBand) { calcMap.removeLayer(routeBand); routeBand = null; }

        const pts = [];
        if (routePoints.from) pts.push(routePoints.from);
        if (routePoints.to) pts.push(routePoints.to);

        if (pts.length === 2) {
            const miles = milesBetween(pts[0], pts[1]);
            distanceMiles = miles || distanceMiles;
            const arc = arcPoints(pts[0], pts[1]);
            routeBand = L.polyline(arc, {
                color: '#0F2B4C',
                weight: 7,
                opacity: 0.12,
                lineCap: 'round',
                interactive: false
            }).addTo(calcMap);
            routeLine = L.polyline(arc, {
                color: '#0F2B4C',
                weight: 2.5,
                opacity: 0.9,
                dashArray: '2 9',
                lineCap: 'round',
                className: 'mc-route-line',
                interactive: false
            }).addTo(calcMap);
            calcMap.fitBounds(L.latLngBounds(arc).pad(0.3));
            calculateLiveEstimate();
        } else if (pts.length === 1) {
            calcMap.setView(pts[0], 6);
        }

        updateRouteChip();
        updateMapHint();
    }

    async function resolveCoords(detail, input) {
        if (detail && detail.lat != null && detail.lng != null && !Number.isNaN(detail.lat)) {
            return [detail.lat, detail.lng];
        }

        const state = (detail && detail.state) || (input && input.dataset.state) || '';
        if (state && stateFallback[state]) {
            const base = stateFallback[state];
            const jitter = ((detail && detail.zip) ? parseInt(String(detail.zip).slice(-2), 10) : 10) / 50;
            return [base[0] + jitter * 0.2, base[1] - jitter * 0.2];
        }

        const q = [
            (detail && detail.zip) || '',
            (detail && detail.city) || '',
            state,
            'USA'
        ].filter(Boolean).join(' ');

        if (!q || q === 'USA') return null;

        try {
            const res = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data && data[0]) {
                return [parseFloat(data[0].lat), parseFloat(data[0].lon)];
            }
        } catch (e) {}

        return null;
    }

    function placeMarker(which) {
        if (!calcMap) return;
        if (which === 'from') {
            if (fromMarker) calcMap.removeLayer(fromMarker);
            fromMarker = routePoints.from ? L.marker(routePoints.from, { icon: pinIcon('from') }).addTo(calcMap).bindTooltip('From') : null;
        } else {
            if (toMarker) calcMap.removeLayer(toMarker);
            toMarker = routePoints.to ? L.marker(routePoints.to, { icon: pinIcon('to') }).addTo(calcMap).bindTooltip('To') : null;
        }
    }

    async function setRoutePoint(which, detail, input) {
        const coords = await resolveCoords(detail, input);
        if (!coords) return;
        routePoints[which] = coords;
        placeMarker(which);
        redrawRoute();
    }

    function swapRoute() {
        const a = document.getElementById('zip_from');
        const b = document.getElementById('zip_to');
        const tmp = a.value; a.value = b.value; b.value = tmp;
        const tmpState = a.dataset.state; a.dataset.state = b.dataset.state || ''; b.dataset.state = tmpState || '';
        const p = routePoints.from; routePoints.from = routePoints.to; routePoints.to = p;
        placeMarker('from');
        placeMarker('to');
        redrawRoute();
        const btn = document.getElementById('calcSwap');
        if (btn) { btn.classList.remove('is-spun'); void btn.offsetWidth; btn.classList.add('is-spun'); }
    }

    const stepNames = { 1: 'Your route', 2: 'Move size', 3: 'Extras', 4: 'Your details', 5: 'Your estimate' };

    function updateProgressHead(step) {
        const shown = Math.min(step, 4);
        const numEl = document.getElementById('mcStepNum');
        const nameEl = document.getElementById('mcStepName');
        const nextEl = document.getElementById('mcStepNext');
        if (numEl) numEl.textContent = step === 5 ? '\u2713' : shown;
        if (nameEl) nameEl.textContent = stepNames[step];
        if (nextEl) nextEl.textContent = step < 4 ? 'Next: ' + stepNames[step + 1] : (step === 4 ? 'Last step' : 'All done');
    }

    function goToStep(step) {
        if (step > currentStep) {
            if (currentStep === 1) {
                const zipFrom = document.getElementById('zip_from');
                const zipTo = document.getElementById('zip_to');

                if (zipFrom.value.trim() === '' || zipTo.value.trim() === '') {
                    zipFrom.classList.add('is-invalid');
                    zipTo.classList.add('is-invalid');
                    const routeErr = document.getElementById('calcRouteError');
                    if (routeErr) routeErr.hidden = false;
                    return;
                } else {
                    zipFrom.classList.remove('is-invalid');
                    zipTo.classList.remove('is-invalid');
                    const routeErr = document.getElementById('calcRouteError');
                    if (routeErr) routeErr.hidden = true;
                }
            }
        }

        document.querySelectorAll('.calc-step').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.calc-progress-step').forEach(el => el.classList.remove('active', 'completed'));

        currentStep = step;
        document.getElementById(`step-section-${step}`).classList.add('active');
        const formCol = document.querySelector('.ms-calc-form-col');
        if (formCol) formCol.dataset.step = String(step);
        updateProgressHead(step);

        for (let i = 1; i <= 4; i++) {
            const indicator = document.getElementById(`indicator-${i}`);
            if (!indicator) continue;
            if (i < currentStep) {
                indicator.classList.add('completed');
            } else if (i === currentStep || (currentStep === 5 && i === 4)) {
                indicator.classList.add('active');
            }
        }

        const tool = document.getElementById('estimateTool');
        if (tool && step !== 5 && tool.getBoundingClientRect().top < 0) {
            tool.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        if (calcMap) {
            setTimeout(function () { calcMap.invalidateSize(); }, 120);
        }
    }

    function selectMoveSize(size, element) {
        moveSize = size;
        document.getElementById('input_move_size').value = size;
        document.querySelectorAll('.size-option-card').forEach(card => card.classList.remove('active'));
        element.classList.add('active');
        calculateLiveEstimate();
    }

    function selectNumRooms(rooms, element) {
        numRooms = rooms;
        document.getElementById('input_num_rooms').value = rooms;
        document.querySelectorAll('[id^="btn-room-"]').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');
        calculateLiveEstimate();
    }

    function selectPacking(pack, element) {
        packingService = pack;
        document.getElementById('input_packing_service').value = pack;
        document.querySelectorAll('[id^="pack-opt-"]').forEach(opt => opt.classList.remove('active'));
        element.classList.add('active');
        calculateLiveEstimate();
    }

    function selectStorage(storage, element) {
        storageOption = storage;
        document.getElementById('input_storage_option').value = storage;
        document.querySelectorAll('[id^="storage-opt-"]').forEach(opt => opt.classList.remove('active'));
        element.classList.add('active');
        calculateLiveEstimate();
    }

    function calculateLiveEstimate() {
        let base = 500;
        let roomMultiplier = 1.0;
        let packingCharge = 0;
        let storageCharge = 0;

        if (moveSize === "Studio / 1BR") base = 500;
        else if (moveSize === "2 - 3 Bedroom") base = 1000;
        else if (moveSize === "4+ Bedroom") base = 1800;

        if (numRooms === "1-2 Rooms") roomMultiplier = 1.0;
        else if (numRooms === "3-4 Rooms") roomMultiplier = 1.35;
        else if (numRooms === "5+ Rooms") roomMultiplier = 1.7;

        if (packingService === "Partial Packing") packingCharge = 250;
        else if (packingService === "Full Packing") packingCharge = 500;

        if (storageOption === "Storage Required") storageCharge = 300;

        let minPrice = (base * roomMultiplier) + (distanceMiles * 1.25) + packingCharge + storageCharge;
        let maxPrice = (base * roomMultiplier) + (distanceMiles * 1.75) + 120 + packingCharge + storageCharge;

        const rangeText = `$${Math.round(minPrice)} – $${Math.round(maxPrice)}`;
        const rangeEl = document.getElementById('display-price-range');
        const liveEl = document.getElementById('calcLivePrice');
        const subEl = document.getElementById('display-subtitle');
        if (rangeEl) rangeEl.textContent = rangeText;
        if (liveEl) liveEl.textContent = rangeText;
        if (subEl) subEl.textContent = `Based on a ${moveSize} move (${numRooms}) over ~${distanceMiles} miles, with ${packingService} and ${storageOption}.`;
    }

    document.addEventListener('DOMContentLoaded', function() {
        initCalcMap();

        const zipFrom = document.getElementById('zip_from');
        const zipTo = document.getElementById('zip_to');

        if (zipFrom) {
            zipFrom.addEventListener('zip:selected', function (e) {
                setRoutePoint('from', e.detail, zipFrom);
            });
        }
        if (zipTo) {
            zipTo.addEventListener('zip:selected', function (e) {
                setRoutePoint('to', e.detail, zipTo);
            });
        }
        if (zipFrom) zipFrom.addEventListener('change', updateRouteChip);
        if (zipTo) zipTo.addEventListener('change', updateRouteChip);

        const params = new URLSearchParams(window.location.search);
        const urlFrom = params.get('zip_from') || params.get('from');
        const urlTo = params.get('zip_to') || params.get('to');

        if (urlFrom) zipFrom.value = urlFrom;
        if (urlTo) zipTo.value = urlTo;
        if (urlFrom && urlTo) goToStep(2);

        const dateInput = document.getElementById('move_date');
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);
        }

        calculateLiveEstimate();

        document.getElementById('calculatorForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Calculating...';

            const formData = new FormData(this);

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
                    distanceMiles = data.distance;

                    let base = 500;
                    if (moveSize === "Studio / 1BR") base = 500;
                    else if (moveSize === "2 - 3 Bedroom") base = 1000;
                    else if (moveSize === "4+ Bedroom") base = 1800;

                    let roomMultiplier = 1.0;
                    if (numRooms === "1-2 Rooms") roomMultiplier = 1.0;
                    else if (numRooms === "3-4 Rooms") roomMultiplier = 1.35;
                    else if (numRooms === "5+ Rooms") roomMultiplier = 1.7;

                    let packingCharge = 0;
                    if (packingService === "Partial Packing") packingCharge = 250;
                    else if (packingService === "Full Packing") packingCharge = 500;

                    let storageCharge = 0;
                    if (storageOption === "Storage Required") storageCharge = 300;

                    let minPrice = (base * roomMultiplier) + (distanceMiles * 1.25) + packingCharge + storageCharge;
                    let maxPrice = (base * roomMultiplier) + (distanceMiles * 1.75) + 120 + packingCharge + storageCharge;

                    document.getElementById('display-price-range').textContent = `$${Math.round(minPrice)} – $${Math.round(maxPrice)}`;
                    document.getElementById('display-subtitle').textContent = `Based on average rates over ${distanceMiles} miles for a ${moveSize} move.`;

                    document.getElementById('summary-from').textContent = formData.get('zip_from');
                    document.getElementById('summary-to').textContent = formData.get('zip_to');
                    document.getElementById('summary-size').textContent = moveSize;
                    document.getElementById('summary-rooms').textContent = numRooms;
                    document.getElementById('summary-packing').textContent = packingService;
                    document.getElementById('summary-storage').textContent = storageOption;
                    document.getElementById('summary-distance').textContent = distanceMiles;

                    goToStep(5);
                } else {
                    alert('There was a problem calculating your estimate. Please check inputs.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Something went wrong. Please check your network and try again.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Calculate my cost';
            });
        });
    });
</script>
@endsection
