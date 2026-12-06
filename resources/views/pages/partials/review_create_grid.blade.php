@if($companies->count() > 0)
    <div class="wr-grid">
        @foreach($companies as $company)
            @php
                $rating = (float) ($company->rating ?: 0);
                $reviewCount = (int) ($company->approved_reviews_count ?? 0);
                $loc = implode(', ', array_filter([
                    $company->city,
                    $company->state->name ?? ($company->state->code ?? null),
                ]));
                $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $company->name) ?: 'MS', 0, 2));
                $profileUrl = route('front.company.profile', $company->slug);
                $reviewUrl = route('front.review.form', $company->slug);
            @endphp
            <article class="wr-card">
                <div class="wr-card-locbar">
                    <span class="wr-loc-tag">
                        <i class="fas fa-location-dot" aria-hidden="true"></i>
                        {{ $loc ?: 'United States' }}
                    </span>
                    @if($company->dot_number)
                        <span class="wr-dot-tag">USDOT {{ $company->dot_number }}</span>
                    @endif
                </div>

                <div class="wr-card-body">
                    <div class="wr-card-id">
                        <div class="wr-logo">
                            @if($company->logo_url)
                                <img width="72" height="72" title="{{ $company->name }}" src="{{ $company->logo_url }}" alt="{{ $company->name }}" loading="lazy">
                            @else
                                <span>{{ $initials }}</span>
                            @endif
                        </div>
                        <div class="wr-title">
                            <h3><a href="{{ $profileUrl }}">{{ $company->name }}</a></h3>
                            <div class="wr-rating">
                                @if($rating > 0)
                                    <span class="wr-stars" aria-label="{{ number_format($rating, 1) }} out of 5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= round($rating) ? 'on' : '' }}" aria-hidden="true"></i>
                                        @endfor
                                    </span>
                                    <strong>{{ number_format($rating, 1) }}</strong>
                                    <small>({{ $reviewCount }})</small>
                                @else
                                    <small>No reviews yet — be the first</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="wr-card-actions">
                        <a href="{{ $reviewUrl }}" class="wr-btn-rate" aria-label="Write {{ $company->name }} review">
                            <i class="fas fa-pen-to-square" aria-hidden="true"></i> Write a review
                        </a>
                        <a href="{{ $profileUrl }}" class="wr-btn-prof" aria-label="View {{ $company->name }} profile">View profile</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if($companies->hasPages())
        <div class="wr-pager">
            {{ $companies->links('pagination::bootstrap-5') }}
        </div>
    @endif
@else
    <div class="wr-empty">
        <p class="ms-rc-empty-title">No moving companies found</p>
        <p>Try a different company name, city, or clear your filter.</p>
        <button type="button" class="wr-btn-rate wr-js-reset">Show All Movers</button>
    </div>
@endif
