@extends('layouts.master')

@section('title', 'Rate ' . $company->name . ' | Leave a Review | Move Smoth')
@section('meta_description', \Illuminate\Support\Str::limit('Leave an honest review of ' . $company->name . ($company->city ? ' in ' . $company->city : '') . '. Share your move experience on Move Smoth.', 155, ''))
@section('og_description', \Illuminate\Support\Str::limit('Rate ' . $company->name . ' and share your moving experience on Move Smoth.', 140, ''))
@section('meta_robots', 'noindex, follow')

@section('custom_styles')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/pages/review_form.css') }}?v=rf2" rel="stylesheet">
@endsection

@section('content')
@php
    $cityState = trim(($company->city ?: '') . (($company->state->name ?? false) ? ', ' . $company->state->name : ''));
    $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $company->name) ?: 'MS', 0, 2));
@endphp

<div class="ms-rf">
    <div class="container">

        <nav class="ms-rf-bc" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ route('front.company.profile', $company->slug) }}">{{ $company->name }}</a>
            <span>/</span>
            <span>Write a review</span>
        </nav>

        {{-- Company summary --}}
        <section class="ms-rf-company">
            <div class="ms-rf-company-left">
                <div class="ms-rf-logo {{ $company->logo_url ? 'has-img' : '' }}">
                    @if($company->logo_url)
                        <img title="{{ $company->name }} logo" src="{{ $company->logo_url }}" alt="{{ $company->name }} logo" width="88" height="88">
                    @else
                        <span>{{ $initials }}</span>
                    @endif
                </div>
                <div>
                    <h1>{{ $company->name }}</h1>
                    <div class="ms-rf-company-meta">
                        <span class="ms-rf-stars" aria-label="{{ $avgRating }} out of 5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{ $avgRating >= $i ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                        </span>
                        <strong>{{ $avgRating }}/5</strong>
                        <span>· {{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}</span>
                        @if($cityState)
                            <span>· {{ $cityState }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <p class="ms-rf-company-note">Share your moving experience so other customers can decide with confidence. Reviews are checked before they appear on the profile.</p>
        </section>

        <div class="ms-rf-layout">
            {{-- Form --}}
            <div class="ms-rf-main">
                <form class="ms-rf-card" action="{{ route('front.review.store', $company->slug) }}" method="POST" id="ms-rf-form">
                    @csrf
                    <input type="hidden" name="company_id" value="{{ $company->id }}">

                    <header class="ms-rf-card-head">
                        <p class="ms-rf-kicker">Your feedback</p>
                        <h2>Write a review</h2>
                        <p>Tell others what went well — and what could improve.</p>
                    </header>

                    @if($errors->any())
                        <div class="ms-rf-errors" role="alert">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <section class="ms-rf-section">
                        <h3><span>01</span> Review details</h3>

                        <label class="ms-rf-label" for="rf-title">Review subject</label>
                        <input class="ms-rf-input" type="text" id="rf-title" name="title" value="{{ old('title') }}" placeholder="e.g. On-time crew and careful packing" required maxlength="255">

                        <label class="ms-rf-label">Your rating</label>
                        <div class="ms-rf-stars-input" role="radiogroup" aria-label="Rating">
                            @for($s = 5; $s >= 1; $s--)
                                <input type="radio" id="rf-star{{ $s }}" name="rating" value="{{ $s }}" {{ (string) old('rating') === (string) $s ? 'checked' : '' }} {{ $s === 5 && !old('rating') ? 'checked' : '' }} required>
                                <label for="rf-star{{ $s }}" title="{{ $s }} stars"><i class="fas fa-star"></i></label>
                            @endfor
                        </div>

                        <div class="ms-rf-tips">
                            <strong>Helpful details to include</strong>
                            <ul>
                                <li>Communication and booking process</li>
                                <li>Punctuality on moving day</li>
                                <li>Care of furniture and belongings</li>
                                <li>Final price vs quote</li>
                            </ul>
                        </div>

                        <label class="ms-rf-label" for="rf-comment">Your review</label>
                        <textarea class="ms-rf-input ms-rf-textarea" id="rf-comment" name="comment" rows="7" placeholder="Describe your move experience..." required minlength="10">{{ old('comment') }}</textarea>
                        <p class="ms-rf-hint"><span id="rf-count">0</span>/10 minimum characters</p>
                    </section>

                    <section class="ms-rf-section">
                        <h3><span>02</span> Move information</h3>
                        <div class="ms-rf-grid-2">
                            <div>
                                <label class="ms-rf-label" for="rf-move-type">What did you move?</label>
                                <select class="ms-rf-input" id="rf-move-type" name="move_type">
                                    <option value="">Select type</option>
                                    <option value="local" @selected(old('move_type') === 'local')>Local move</option>
                                    <option value="interstate" @selected(old('move_type') === 'interstate')>Long-distance / interstate</option>
                                    <option value="commercial" @selected(old('move_type') === 'commercial')>Commercial / office</option>
                                    <option value="specialty" @selected(old('move_type') === 'specialty')>Specialty items</option>
                                </select>
                            </div>
                            <div>
                                <label class="ms-rf-label" for="rf-move-size">Move size</label>
                                <select class="ms-rf-input" id="rf-move-size" name="move_size">
                                    <option value="">Select size</option>
                                    <option value="studio" @selected(old('move_size') === 'studio')>Studio</option>
                                    <option value="1br" @selected(old('move_size') === '1br')>1 bedroom</option>
                                    <option value="2br" @selected(old('move_size') === '2br')>2 bedroom</option>
                                    <option value="3br" @selected(old('move_size') === '3br')>3 bedroom</option>
                                    <option value="4br+" @selected(old('move_size') === '4br+')>4+ bedroom / large home</option>
                                    <option value="office" @selected(old('move_size') === 'office')>Office / commercial</option>
                                </select>
                            </div>
                            <div>
                                <label class="ms-rf-label" for="rf-move-date">Move date</label>
                                <input class="ms-rf-input" type="date" id="rf-move-date" name="move_date" value="{{ old('move_date') }}">
                            </div>
                            <div>
                                <label class="ms-rf-label">Would you recommend them?</label>
                                <div class="ms-rf-recommend">
                                    <label><input type="radio" name="would_recommend" value="1" {{ old('would_recommend', '1') == '1' ? 'checked' : '' }} required> Yes</label>
                                    <label><input type="radio" name="would_recommend" value="0" {{ old('would_recommend') === '0' ? 'checked' : '' }}> No</label>
                                </div>
                            </div>
                            <div>
                                <label class="ms-rf-label" for="rf-pickup-city">From city <span>(optional)</span></label>
                                <input class="ms-rf-input" type="text" id="rf-pickup-city" name="pickup_city" value="{{ old('pickup_city') }}" placeholder="e.g. Metro City" maxlength="100">
                            </div>
                            <div>
                                <label class="ms-rf-label" for="rf-delivery-city">To city <span>(optional)</span></label>
                                <input class="ms-rf-input" type="text" id="rf-delivery-city" name="delivery_city" value="{{ old('delivery_city') }}" placeholder="e.g. Brooklyn" maxlength="100">
                            </div>
                        </div>
                    </section>

                    <section class="ms-rf-section">
                        <h3><span>03</span> Your information</h3>
                        <div class="ms-rf-grid-2">
                            <div>
                                <label class="ms-rf-label" for="rf-name">Your name</label>
                                <input class="ms-rf-input" type="text" id="rf-name" name="name" value="{{ old('name') }}" placeholder="Full name" required maxlength="255">
                            </div>
                            <div>
                                <label class="ms-rf-label" for="rf-email">Email address</label>
                                <input class="ms-rf-input" type="email" id="rf-email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required maxlength="255">
                            </div>
                            <div class="ms-rf-grid-full">
                                <label class="ms-rf-label" for="rf-phone">Phone <span>(optional)</span></label>
                                <input class="ms-rf-input" type="tel" id="rf-phone" name="phone" value="{{ old('phone') }}" placeholder="Phone number" maxlength="20">
                            </div>
                        </div>
                    </section>

                    <div class="ms-rf-cert">
                        <label>
                            <input type="checkbox" id="rf-cert" required>
                            <span>I confirm this review is based on my own experience and I have no affiliation with this company.</span>
                        </label>
                    </div>

                    <div class="ms-rf-actions">
                        <a class="ms-rf-cancel" href="{{ route('front.company.profile', $company->slug) }}">Cancel</a>
                        <button class="ms-rf-submit" type="submit">Submit review</button>
                    </div>
                </form>
            </div>

            {{-- Recent reviews --}}
            <aside class="ms-rf-side">
                <div class="ms-rf-side-card">
                    <p class="ms-rf-kicker">From customers</p>
                    <h2>Recent reviews</h2>

                    @forelse($recentReviews as $review)
                        <article class="ms-rf-side-item">
                            <header>
                                <strong>{{ $review->name ?: 'Verified customer' }}</strong>
                                <time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->format('M d, Y') }}</time>
                            </header>
                            <div class="ms-rf-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{ $review->rating >= $i ? 'fas' : 'far' }} fa-star"></i>
                                @endfor
                            </div>
                            @if($review->title)
                                <h3>{{ $review->title }}</h3>
                            @endif
                            <p>{{ \Illuminate\Support\Str::limit($review->comment, 140) }}</p>
                        </article>
                    @empty
                        <p class="ms-rf-side-empty">No published reviews yet. Yours could be the first.</p>
                    @endforelse

                    <a class="ms-rf-side-link" href="{{ route('front.company.profile', $company->slug) }}#reviews">View full profile</a>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection

@section('custom_scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ta = document.getElementById('rf-comment');
    var count = document.getElementById('rf-count');
    if (!ta || !count) return;
    function sync() { count.textContent = String(ta.value.trim().length); }
    ta.addEventListener('input', sync);
    sync();
});
</script>
@endsection
