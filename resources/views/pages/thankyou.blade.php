@extends('layouts.master')

@section('title', 'Thank You — Quote Request Confirmed | Move Smoth')
@section('meta_description', 'Your Move Smoth relocation quote request has been confirmed. Verified licensed movers are preparing your personalized moving estimates.')
@section('og_description', 'Quote request confirmed—licensed movers are preparing your Move Smoth estimates.')
@section('meta_robots', 'noindex, nofollow')

@section('custom_styles')
    <link href="{{ asset('css/pages/thankyou.css') }}?v=ty1" rel="stylesheet">
@endsection

@section('content')
@php
    $q = session('quote_data', []);
    $customerName = !empty($q['name']) ? $q['name'] : 'there';
    $customerEmail = !empty($q['email']) ? $q['email'] : 'your email inbox';
    $zipFrom = !empty($q['zip_from']) ? $q['zip_from'] : 'Origin ZIP / City';
    $zipTo = !empty($q['zip_to']) ? $q['zip_to'] : 'Destination ZIP / City';
    $moveSize = !empty($q['move_size']) ? ucwords(str_replace('_', ' ', $q['move_size'])) : 'Standard Move';
    $moveDate = !empty($q['move_date']) ? \Carbon\Carbon::parse($q['move_date'])->format('M d, Y') : 'Flexible Date';
    $distance = !empty($q['calculated_distance']) ? number_format((float)$q['calculated_distance']) . ' miles' : 'Route Verified';
    $hasPrice = !empty($q['min_price']) && !empty($q['max_price']);
    $refCode = 'MS-' . strtoupper(substr(md5(($q['email'] ?? 'guest') . date('Ymd')), 0, 6));
@endphp

<div class="ms-ty">
    <section class="ty-stage">
        <div class="container">
            <div class="ty-shell">
                {{-- 1. Celebratory Confirmation Header --}}
                <header class="ty-hero">
                    <div class="ty-check-wrap" aria-hidden="true">
                        <span class="ty-check-ring"></span>
                        <span class="ty-check-core"><i class="fas fa-check"></i></span>
                    </div>

                    <div class="ty-ref-pill">
                        <span class="ty-live-dot"></span>
                        Request Confirmed &bull; Ref <strong>#{{ $refCode }}</strong>
                    </div>

                    <h1>Thank you, {{ $customerName }}! Your moving request is confirmed.</h1>
                    <p class="ty-lead">
                        We’ve received your relocation details and matched your route with top-rated, FMCSA-verified moving companies. Expect tailored written estimates shortly.
                    </p>

                    {{-- 3-Step Horizontal Progress Rail --}}
                    <div class="ty-steps" aria-label="Quote request progress">
                        <div class="ty-step is-done">
                            <span class="ty-step-dot"><i class="fas fa-check" aria-hidden="true"></i></span>
                            <span>Request Submitted</span>
                        </div>
                        <div class="ty-step-line is-done" aria-hidden="true"></div>
                        <div class="ty-step is-done">
                            <span class="ty-step-dot"><i class="fas fa-route" aria-hidden="true"></i></span>
                            <span>Route Matched</span>
                        </div>
                        <div class="ty-step-line is-active" aria-hidden="true"></div>
                        <div class="ty-step is-active">
                            <span class="ty-step-dot"><i class="fas fa-paper-plane" aria-hidden="true"></i></span>
                            <span>Quotes Dispatching</span>
                        </div>
                    </div>
                </header>

                {{-- 2. Boarding-Pass Move Summary & Estimate Dossier --}}
                <div class="ty-card">
                    {{-- Left Panel: Route & Parameters --}}
                    <div class="ty-route-panel">
                        <div class="ty-panel-head">
                            <span class="ty-kicker">Relocation Summary</span>
                            <h2>Your Move Route</h2>
                        </div>

                        <div class="ty-route-track">
                            <div class="ty-node">
                                <span class="ty-node-ico is-from" aria-hidden="true">
                                    <i class="fas fa-box-open"></i>
                                </span>
                                <div class="ty-node-copy">
                                    <small>Pickup Origin</small>
                                    <strong>{{ $zipFrom }}</strong>
                                </div>
                            </div>

                            <div class="ty-track-connector" aria-hidden="true">
                                <span class="ty-track-dash"></span>
                                <span class="ty-track-pill">{{ $distance }}</span>
                                <span class="ty-track-dash"></span>
                            </div>

                            <div class="ty-node">
                                <span class="ty-node-ico is-to" aria-hidden="true">
                                    <i class="fas fa-truck-fast"></i>
                                </span>
                                <div class="ty-node-copy">
                                    <small>Drop-Off Destination</small>
                                    <strong>{{ $zipTo }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="ty-param-grid">
                            <div class="ty-param-tile">
                                <i class="fas fa-house" aria-hidden="true"></i>
                                <div>
                                    <small>Move Size</small>
                                    <strong>{{ $moveSize }}</strong>
                                </div>
                            </div>
                            <div class="ty-param-tile">
                                <i class="far fa-calendar" aria-hidden="true"></i>
                                <div>
                                    <small>Target Date</small>
                                    <strong>{{ $moveDate }}</strong>
                                </div>
                            </div>
                            <div class="ty-param-tile">
                                <i class="fas fa-shield-halved" aria-hidden="true"></i>
                                <div>
                                    <small>Network</small>
                                    <strong>FMCSA Verified</strong>
                                </div>
                            </div>
                        </div>

                        <div class="ty-inbox-note">
                            <span class="ty-live-dot" aria-hidden="true"></span>
                            <p>
                                <strong>Live Dispatch:</strong> Confirmation and carrier quotes are being sent to <span>{{ $customerEmail }}</span>.
                            </p>
                        </div>
                    </div>

                    {{-- Right Panel: Deep-Navy Estimate Summary --}}
                    <div class="ty-est-panel">
                        <span class="ty-est-badge">
                            {{ $hasPrice ? 'Instant Auto-Estimate' : 'Custom Carrier Quotes' }}
                        </span>

                        <div class="ty-est-label">Estimated Moving Range</div>

                        @if($hasPrice)
                            <div class="ty-est-price">
                                ${{ number_format((float)$q['min_price']) }} – ${{ number_format((float)$q['max_price']) }}
                            </div>
                            <p class="ty-est-sub">
                                Estimated using regional carrier tariffs for a <strong>{{ $moveSize }}</strong> over <strong>{{ $distance }}</strong>.
                            </p>
                        @else
                            <div class="ty-est-price is-custom">Tailored Quotes</div>
                            <p class="ty-est-sub">
                                Licensed local and long-distance carriers are preparing binding written quotes based on your exact route.
                            </p>
                        @endif

                        <ul class="ty-est-checks">
                            <li><i class="fas fa-circle-check" aria-hidden="true"></i> Active USDOT &amp; insured movers only</li>
                            <li><i class="fas fa-circle-check" aria-hidden="true"></i> Written binding estimates available</li>
                            <li><i class="fas fa-circle-check" aria-hidden="true"></i> 100% free &bull; Zero obligation</li>
                        </ul>
                    </div>
                </div>

                {{-- 3. What Happens Next (3-Column Timeline) --}}
                <div class="ty-next-section">
                    <div class="ty-next-head">
                        <span class="ty-kicker">What Happens Next</span>
                        <h2>How you’ll receive your moving quotes</h2>
                    </div>

                    <div class="ty-next-grid">
                        <div class="ty-next-card">
                            <span class="ty-next-num">01</span>
                            <h3>Carrier Matching</h3>
                            <p>We verify availability with licensed moving companies operating along your exact pickup and drop-off corridor.</p>
                        </div>
                        <div class="ty-next-card">
                            <span class="ty-next-num">02</span>
                            <h3>Compare Written Quotes</h3>
                            <p>Within 24 hours, you’ll receive itemized quotes by email or phone so you can compare rates and services side by side.</p>
                        </div>
                        <div class="ty-next-card">
                            <span class="ty-next-num">03</span>
                            <h3>Book With Confidence</h3>
                            <p>Choose the mover that fits your budget and schedule — comparing multiple quotes saves households up to 25%.</p>
                        </div>
                    </div>
                </div>

                {{-- 4. Helpful Action Buttons --}}
                <div class="ty-actions">
                    <a href="{{ route('front.movers.directory') }}" class="ty-btn-primary">
                        Explore Verified Movers <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('front.blog') }}" class="ty-btn-outline">
                        <i class="fas fa-book-open" aria-hidden="true"></i> Read Moving Guides
                    </a>
                    <a href="{{ route('front.home') }}" class="ty-btn-ghost">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
