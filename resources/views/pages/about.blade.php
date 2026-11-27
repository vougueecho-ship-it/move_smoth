@extends('layouts.master')

@section('title', 'About Move Smooth | Trusted Professional Movers')
@section('meta_description', 'Discover the Move Smooth journey. Learn how our team of logistics and tech professionals is transforming the relocation industry through transparency, FMCSA licensing verification, and smart compare tools.')

@section('schema_breadcrumb')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "About Us", "item": "{{ url()->current() }}"}
    ]
}
</script>
@endsection

@section('schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "AboutPage",
    "@@id": "{{ url()->current() }}#aboutpage",
    "url": "{{ url()->current() }}",
    "name": "About Move Smooth | Trusted Professional Movers",
    "description": "Discover the Move Smooth journey. Learn how our team of logistics and tech professionals is transforming the relocation industry through transparency, FMCSA licensing verification, and smart compare tools.",
    "mainEntity": {
        "@@type": "Organization",
        "@@id": "{{ url('/') }}#organization",
        "name": "Move Smooth",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/logo.png') }}",
        "contactPoint": {
            "@@type": "ContactPoint",
            "telephone": "+1-406-505-9198",
            "contactType": "customer service",
            "email": "contact@movesmooth.com"
        }
    }
}
</script>
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/about.css') }}?v=about13" rel="stylesheet">
@endsection

@section('content')
<div class="ms-about">

    {{-- Full-bleed about hero --}}
    <section class="ms-about-hero">
        <div class="ms-about-hero-media" aria-hidden="true">
            <img src="{{ asset('images/ms-hero-bg-v2.jpg') }}" alt="" width="1600" height="900" fetchpriority="high">
            <div class="ms-about-hero-shade"></div>
        </div>

        <div class="container ms-about-hero-inner">
            <nav class="ms-about-bc ms-about-bc-on-dark" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <span>About</span>
            </nav>

            <p class="ms-about-hero-brand">Move Smooth</p>
            <h1>The clearer way to research movers before you book</h1>
            <p class="ms-about-hero-lead">We verify licensing signals, surface real reviews, and give you planning tools — so relocating starts with facts, not guesswork.</p>

            <div class="ms-about-hero-actions">
                <a href="{{ route('front.movers') }}" class="ms-about-btn">Find verified movers</a>
                <a href="#ms-about-story" class="ms-about-btn-ghost ms-about-btn-ghost-light">Our story</a>
            </div>
        </div>

        <div class="ms-about-hero-bar">
            <div class="container">
                <ul class="ms-about-hero-stats">
                    <li><strong>2021</strong><span>Founded</span></li>
                    <li><strong>1,000+</strong><span>Movers listed</span></li>
                    <li><strong>50</strong><span>States covered</span></li>
                    <li><strong>FMCSA</strong><span>License checks</span></li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Origin story — editorial, not card grid --}}
    <section class="ms-about-story" id="ms-about-story">
        <div class="container ms-about-narrow">
            <p class="ms-about-label">Our origin</p>
            <h2>A platform born from relocation frustration</h2>
            <div class="ms-about-prose">
                <p>Move Smooth started when developers and logistics managers on our founding team watched the same pattern repeat: families spent days comparing movers, then still could not tell which companies were fully licensed carriers and which were brokers or unverified operators.</p>
                <p>Hidden fees, thin insurance coverage, and hard-to-check credentials made a normal household move feel like a gamble. We built Move Smooth to put verification, ratings, and comparison tools in one place so people can research first — then choose with clearer context.</p>
            </div>
        </div>
    </section>

    {{-- SMOOTH values — bold brand alphabet --}}
    <section class="ms-about-values">
        <div class="container">
            <header class="ms-about-values-top">
                <p class="ms-about-label">What SMOOTH stands for</p>
                <h2>Five letters. One standard for every move.</h2>
            </header>

            <div class="ms-about-alpha" role="list">
                <article role="listitem">
                    <span class="ms-about-alpha-letter">S</span>
                    <h3>Smart</h3>
                    <p>Route tools, ZIP search, and cost ranges that cut planning noise.</p>
                </article>
                <article role="listitem">
                    <span class="ms-about-alpha-letter">M</span>
                    <h3>Modern</h3>
                    <p>Clean directories and live comparisons — not outdated phone books.</p>
                </article>
                <article role="listitem">
                    <span class="ms-about-alpha-letter">O</span>
                    <h3>Optimized</h3>
                    <p>Transparent rate context so budget talks start on solid ground.</p>
                </article>
                <article role="listitem">
                    <span class="ms-about-alpha-letter">T</span>
                    <h3>Trusted</h3>
                    <p>Active FMCSA / USDOT signals before a mover is marked verified.</p>
                </article>
                <article role="listitem">
                    <span class="ms-about-alpha-letter">H</span>
                    <h3>Honest</h3>
                    <p>Clear reviews and labeled placements — no ranking tricks.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- How we vet — vertical process --}}
    <section class="ms-about-vet">
        <div class="container">
            <div class="ms-about-vet-grid">
                <div class="ms-about-vet-intro">
                    <p class="ms-about-label">Verification</p>
                    <h2>How we decide who gets listed as verified</h2>
                    <p>Directory sites sometimes stop at a quick email check. Our team applies a stricter process before a carrier is highlighted as verified in regional guides.</p>
                    <a href="{{ route('front.contact') }}" class="ms-about-link">Questions about a listing? →</a>
                </div>
                <ol class="ms-about-vet-steps">
                    <li>
                        <strong>Federal authority</strong>
                        <p>Interstate movers need active FMCSA authority, USDOT, and MC details where required. Intrastate carriers are checked against state DOT sources.</p>
                    </li>
                    <li>
                        <strong>Insurance &amp; bonds</strong>
                        <p>We look for cargo coverage, liability insurance, and required surety bonds so customers know protection exists on paper.</p>
                    </li>
                    <li>
                        <strong>Safety history</strong>
                        <p>Inspection and crash signals help us spot carriers that fall short of a reasonable safety baseline.</p>
                    </li>
                    <li>
                        <strong>Real operating footprint</strong>
                        <p>We look for a real office, yard, or warehouse footprint — not just a virtual mailbox.</p>
                    </li>
                    <li>
                        <strong>Consumer reputation</strong>
                        <p>Public complaint patterns and review history are reviewed before a company stays in the verified set.</p>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    {{-- Tools --}}
    <section class="ms-about-tools">
        <div class="container">
            <div class="ms-about-tools-head">
                <p class="ms-about-label">Platform tools</p>
                <h2>What you can do on Move Smooth today</h2>
            </div>
            <div class="ms-about-tools-grid">
                <a href="{{ route('front.calculator') }}" class="ms-about-tool">
                    <i class="fas fa-calculator" aria-hidden="true"></i>
                    <h3>Cost estimator</h3>
                    <p>Enter route and home size to get a practical price range before you request quotes.</p>
                </a>
                <a href="{{ route('front.movers') }}" class="ms-about-tool">
                    <i class="fas fa-columns" aria-hidden="true"></i>
                    <h3>Compare movers</h3>
                    <p>Review ratings, licensing signals, and services in one place instead of jumping across tabs.</p>
                </a>
                <a href="{{ route('front.movers') }}" class="ms-about-tool">
                    <i class="fas fa-user-lock" aria-hidden="true"></i>
                    <h3>Direct requests</h3>
                    <p>Contact the companies you choose — we do not blast your number to an open call list.</p>
                </a>
                <a href="{{ route('front.movers.directory') }}" class="ms-about-tool">
                    <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                    <h3>State &amp; city guides</h3>
                    <p>Browse regional directories with local movers, cost context, and planning notes.</p>
                </a>
            </div>
        </div>
    </section>

    {{-- Company / operator --}}
    <section class="ms-about-company">
        <div class="container">
            <div class="ms-about-company-panel">
                <div class="ms-about-company-main">
                    <p class="ms-about-label">Accountability</p>
                    <h2>Who operates Move Smooth</h2>
                    <p>Move Smooth is operated by <strong>LeadmotionX LLC</strong>, registered in Texas. We are not a moving carrier or freight broker, so we do not hold a USDOT or MC number of our own. Our role is to help consumers research licensed carriers and plan with clearer information.</p>
                    <p>Licensed movers can claim a profile, update credentials, or report a listing issue through our mover relations team.</p>
                    <a href="{{ route('front.contact') }}" class="ms-about-link-plain">Contact the team →</a>
                </div>

                <div class="ms-about-company-meta">
                    <a href="mailto:contact@movesmooth.com" class="ms-about-meta-row">
                        <span class="ms-about-meta-ico"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                        <span class="ms-about-meta-txt">
                            <small>Email</small>
                            <strong>contact@movesmooth.com</strong>
                        </span>
                    </a>
                    <a href="tel:+14065059198" class="ms-about-meta-row">
                        <span class="ms-about-meta-ico"><i class="fas fa-phone" aria-hidden="true"></i></span>
                        <span class="ms-about-meta-txt">
                            <small>Phone</small>
                            <strong>+1 (406) 505-9198</strong>
                        </span>
                    </a>
                    <div class="ms-about-meta-row is-static">
                        <span class="ms-about-meta-ico"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
                        <span class="ms-about-meta-txt">
                            <small>Office</small>
                            <strong>5900 Balcones Drive STE 100, Austin, TX 78731</strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="ms-about-cta">
        <div class="container">
            <div class="ms-about-cta-panel">
                <div>
                    <h2>Ready to research your move with clearer data?</h2>
                    <p>Start with verified movers or run a quick cost estimate — then decide on your timeline.</p>
                </div>
                <div class="ms-about-cta-actions">
                    <a href="{{ route('front.movers') }}" class="ms-about-btn">Browse movers</a>
                    <a href="{{ route('front.contact') }}" class="ms-about-btn-ghost ms-about-btn-ghost-light">Contact us</a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
