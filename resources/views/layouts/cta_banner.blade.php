<section class="ms-cta-section" id="siteCta">
    <div class="container">
        <div class="ms-cta-box">
            <div class="ms-cta-copy">
                <span class="ms-cta-kicker">Start your move</span>
                <h2 class="ms-cta-title">Ready for a Smooth Move?</h2>
                <p class="ms-cta-sub">Compare licensed movers, calculate your estimated moving cost in seconds, or speak with our moving specialists.</p>

                <div class="ms-cta-actions">
                    <a href="{{ route('front.movers') }}" class="ms-cta-btn-primary">
                        Find Movers <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('front.calculator') }}" class="ms-cta-btn-secondary">
                        Get Free Estimate
                    </a>
                </div>

                <div class="ms-cta-meta">
                    <a href="tel:+14065059198" class="ms-cta-phone">
                        <i class="fas fa-phone" aria-hidden="true"></i> (406) 505-9198
                    </a>
                    <span><i class="fas fa-circle-check" aria-hidden="true"></i> Free quotes</span>
                    <span><i class="fas fa-shield-halved" aria-hidden="true"></i> USDOT checked</span>
                </div>
            </div>

            <div class="ms-cta-visual">
                <div class="ms-cta-img-main">
                    <img src="{{ asset('images/ms-hero-movers.jpg') }}" alt="Professional movers loading moving boxes" loading="lazy">
                </div>
                <div class="ms-cta-img-mini">
                    <img src="{{ asset('images/about-story.jpg') }}" alt="Home keys for a smooth move" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
