@extends('layouts.master')

@section('title', \Illuminate\Support\Str::limit('Get a Quote from ' . $company->name . ' | Move Smoth', 60, ''))
@section('meta_description', \Illuminate\Support\Str::limit('Request a free moving quote from ' . $company->name . ' in ' . $company->city . ', ' . ($company->state->code ?? $company->state->name ?? '') . ' on Move Smoth.', 155, ''))
@section('og_description', \Illuminate\Support\Str::limit('Get a free quote from ' . $company->name . ($company->city ? ' in ' . $company->city : '') . ' via Move Smoth.', 140, ''))
@section('meta_robots', 'noindex, follow')

@section('custom_styles')
    <link href="{{ asset('css/pages/contact_mover.css') }}?v=cm7" rel="stylesheet">
@endsection

@section('content')
@php
    $avgRating = (float) ($company->reviews_avg_rating ?? $company->rating ?? 0);
    $ratingStr = $avgRating > 0 ? number_format($avgRating, 1) : 'New';
    $revCount = (int) ($company->reviews_count ?? 0);
    $loc = trim(($company->city ?? '') . ', ' . ($company->state->name ?? $company->state->code ?? 'US'), ' ,');
    $initials = strtoupper(substr($company->name, 0, 2));
    $serviceTags = array_values(array_filter(array_map('trim', explode(',', (string) ($company->service_type ?? '')))));
@endphp

<div class="ms-cm">

    {{-- Compact Top Breadcrumb Strip --}}
    <div class="cm-topbar">
        <div class="container cm-topbar-inner">
            <nav class="cm-bc" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('front.movers.directory') }}">Movers</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">Free Quote</span>
            </nav>
            <a href="{{ route('front.company.profile', $company->slug) }}" class="cm-back-link">
                <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to Profile
            </a>
        </div>
    </div>

    <section class="cm-main">
        <div class="container">
            <div class="cm-layout">

                {{-- ========== LEFT: MOVING PHOTO + VERIFIED COMPANY CARD ========== --}}
                <aside class="cm-left">
                    <div class="cm-comp-card">
                        <div class="cm-photo-box">
                            <img title="{{ $company->name }} licensed moving crew" width="1200" height="675" src="{{ asset('images/ms-hero-movers.jpg') }}" alt="{{ $company->name }} licensed moving crew">
                            <span class="cm-photo-badge">
                                <i class="fas fa-shield-halved" aria-hidden="true"></i> FMCSA Verified
                            </span>
                            <div class="cm-comp-logo">
                                @if(!empty($company->logo_url))
                                    <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}">
                                @else
                                    <span>{{ $initials }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="cm-comp-body">
                            <p class="cm-comp-name">{{ $company->name }}</p>
                            <p class="cm-comp-loc"><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $loc }}</p>

                            <div class="cm-comp-rating">
                                <div class="cm-stars" aria-label="{{ $ratingStr }} out of 5 stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if((float)$ratingStr >= $i)
                                            <i class="fas fa-star"></i>
                                        @elseif((float)$ratingStr >= ($i - 0.5))
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star is-empty"></i>
                                        @endif
                                    @endfor
                                </div>
                                <strong>{{ $ratingStr }}</strong>
                                <span>({{ $revCount > 0 ? $revCount . ' ' . ($revCount === 1 ? 'review' : 'reviews') : 'Move Smoth rated' }})</span>
                            </div>

                            <div class="cm-comp-facts">
                                @if(!empty($company->dot_number))
                                    <div><span>USDOT #</span><strong>{{ $company->dot_number }}</strong></div>
                                @endif
                                @if(!empty($company->mc_number))
                                    <div><span>MC #</span><strong>{{ $company->mc_number }}</strong></div>
                                @endif
                                @if(!empty($company->phone))
                                    <div>
                                        <span>Direct Phone</span>
                                        <strong><a href="tel:{{ preg_replace('/\D+/', '', $company->phone) }}">{{ $company->phone }}</a></strong>
                                    </div>
                                @endif
                            </div>

                            @if(count($serviceTags) > 0)
                                <div class="cm-comp-tags">
                                    @foreach(array_slice($serviceTags, 0, 4) as $tag)
                                        <span>{{ ucwords(str_replace('_', ' ', $tag)) }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <ul class="cm-comp-guarantees">
                                <li><i class="fas fa-circle-check" aria-hidden="true"></i> Direct request to {{ $company->name }}</li>
                                <li><i class="fas fa-circle-check" aria-hidden="true"></i> Written estimate within 24 hours</li>
                                <li><i class="fas fa-circle-check" aria-hidden="true"></i> 100% free · Zero obligation to book</li>
                            </ul>
                        </div>
                    </div>
                </aside>

                {{-- ========== RIGHT: SINGLE-PAGE CLEAN GROUPED QUOTE FORM ========== --}}
                <div class="cm-form-card">
                    <div class="cm-form-head">
                        <span class="cm-form-kicker"><i class="fas fa-bolt" aria-hidden="true"></i> Free Direct Quote</span>
                        <h1>Request Your Estimate from {{ $company->name }}</h1>
                        <p>Fill out your move details below — takes less than 60 seconds.</p>
                    </div>

                    @if($errors->any())
                        <div class="cm-alert-err" role="alert">
                            <strong><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Please fix the following:</strong>
                            <ul>
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="contactMoverForm" action="{{ route('front.contact-mover.submit', $company->slug) }}" method="POST">
                        @csrf

                        {{-- GROUP 1: ROUTE & MOVE DATE --}}
                        <div class="cm-group">
                            <div class="cm-group-head">
                                <span class="cm-gnum">01</span>
                                <h3>Route &amp; Move Date</h3>
                            </div>

                            <div class="cm-row-2">
                                <div class="cm-field">
                                    <label for="zip_from">Moving From <span>*</span></label>
                                    <div class="cm-input-wrap zip-input-wrapper">
                                        <span class="cm-ico-chip is-navy" aria-hidden="true"><i class="fas fa-box-open"></i></span>
                                        <input type="text" name="zip_from" id="zip_from" class="zip-autocomplete" value="{{ old('zip_from') }}" placeholder="Origin city or ZIP code" autocomplete="off" required>
                                        <div class="zip-autocomplete-dropdown"></div>
                                    </div>
                                </div>

                                <div class="cm-field">
                                    <label for="zip_to">Moving To <span>*</span></label>
                                    <div class="cm-input-wrap zip-input-wrapper">
                                        <span class="cm-ico-chip is-orange" aria-hidden="true"><i class="fas fa-truck-fast"></i></span>
                                        <input type="text" name="zip_to" id="zip_to" class="zip-autocomplete" value="{{ old('zip_to') }}" placeholder="Destination city or ZIP code" autocomplete="off" required>
                                        <div class="zip-autocomplete-dropdown"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="cm-row-2 cm-mt-14">
                                <div class="cm-field">
                                    <label for="move_date">Target Move Date <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-calendar"></i></span>
                                        <input type="text" name="move_date" id="move_date" class="flatpickr-date" value="{{ old('move_date') }}" placeholder="Select preferred date" autocomplete="off" required>
                                    </div>
                                </div>

                                <div class="cm-field">
                                    <label for="move_size">Home / Move Size <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-house"></i></span>
                                        <select name="move_size" id="move_size" required>
                                            <option value="Studio / 1BR" {{ old('move_size') === 'Studio / 1BR' ? 'selected' : '' }}>Studio / 1 Bedroom</option>
                                            <option value="2 - 3 Bedroom" {{ old('move_size', '2 - 3 Bedroom') === '2 - 3 Bedroom' ? 'selected' : '' }}>2 – 3 Bedroom Home</option>
                                            <option value="4+ Bedroom" {{ old('move_size') === '4+ Bedroom' ? 'selected' : '' }}>4+ Bedroom House</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- GROUP 2: MOVE DETAILS & SERVICES --}}
                        <div class="cm-group">
                            <div class="cm-group-head">
                                <span class="cm-gnum">02</span>
                                <h3>Rooms &amp; Optional Services</h3>
                            </div>

                            <div class="cm-row-3">
                                <div class="cm-field">
                                    <label for="num_rooms">Total Rooms <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-door-open"></i></span>
                                        <select name="num_rooms" id="num_rooms" required>
                                            <option value="1-2 Rooms" {{ old('num_rooms') === '1-2 Rooms' ? 'selected' : '' }}>1 – 2 Rooms</option>
                                            <option value="3-4 Rooms" {{ old('num_rooms', '3-4 Rooms') === '3-4 Rooms' ? 'selected' : '' }}>3 – 4 Rooms</option>
                                            <option value="5+ Rooms" {{ old('num_rooms') === '5+ Rooms' ? 'selected' : '' }}>5+ Rooms</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="cm-field">
                                    <label for="packing_service">Packing Service <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-boxes-stacked"></i></span>
                                        <select name="packing_service" id="packing_service" required>
                                            <option value="No Packing" {{ old('packing_service', 'No Packing') === 'No Packing' ? 'selected' : '' }}>I’ll Pack Myself</option>
                                            <option value="Partial Packing" {{ old('packing_service') === 'Partial Packing' ? 'selected' : '' }}>Partial Packing</option>
                                            <option value="Full Packing" {{ old('packing_service') === 'Full Packing' ? 'selected' : '' }}>Full Packing</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="cm-field">
                                    <label for="storage_option">Storage Option <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-warehouse"></i></span>
                                        <select name="storage_option" id="storage_option" required>
                                            <option value="No Storage" {{ old('storage_option', 'No Storage') === 'No Storage' ? 'selected' : '' }}>No Storage Needed</option>
                                            <option value="Storage Required" {{ old('storage_option') === 'Storage Required' ? 'selected' : '' }}>Storage-in-Transit</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- GROUP 3: YOUR CONTACT DETAILS --}}
                        <div class="cm-group">
                            <div class="cm-group-head">
                                <span class="cm-gnum">03</span>
                                <h3>Your Contact Information</h3>
                            </div>

                            <div class="cm-row-3">
                                <div class="cm-field">
                                    <label for="name">Full Name <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-user"></i></span>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="John Doe" required>
                                    </div>
                                </div>

                                <div class="cm-field">
                                    <label for="email">Email Address <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="john@example.com" required>
                                    </div>
                                </div>

                                <div class="cm-field">
                                    <label for="phone">Phone Number <span>*</span></label>
                                    <div class="cm-input-wrap">
                                        <span class="cm-fld-ico" aria-hidden="true"><i class="fas fa-phone"></i></span>
                                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="(555) 000-0000" required>
                                    </div>
                                </div>
                            </div>

                            <div class="cm-field cm-mt-14">
                                <label for="message">Special Instructions <small>(Optional)</small></label>
                                <textarea name="message" id="message" rows="2" placeholder="Mention stairs, elevator access, heavy items (piano, safe), or flexible move dates...">{{ old('message') }}</textarea>
                            </div>
                        </div>

                        <div class="cm-submit-bar">
                            <button type="submit" class="cm-submit-btn" id="submitBtn">
                                Get My Free Quote <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </button>
                            <p class="cm-submit-fine">
                                <i class="fas fa-lock" aria-hidden="true"></i> SSL Encrypted · Direct to {{ $company->name }} · 100% Free
                            </p>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection

@section('custom_scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactMoverForm');
    const btn = document.getElementById('submitBtn');
    if (form && btn) {
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Sending Request...';
        });
    }
});
</script>
@endsection
