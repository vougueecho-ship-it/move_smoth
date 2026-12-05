@extends('layouts.master')

@section('title', 'Moving Blog & Expert Relocation Guides | Move Smoth')
@section('meta_description', 'Explore expert moving tips, 2026 relocation cost breakdowns, and packing checklists from Move Smoth to plan an affordable, stress-free move.')
@section('og_title', 'Moving Blog & Relocation Guides | Move Smoth')
@section('og_description', 'Cost breakdowns, packing checklists, and state moving guides from Move Smoth.')
@section('og_image', asset('images/moving-guide.jpg'))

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
            "name": "Moving Blog",
            "item": "{{ url()->current() }}"
        }
    ]
}
</script>
@endsection

@section('schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "CollectionPage",
    "@@id": "{{ url()->current() }}#blogpage",
    "url": "{{ url()->current() }}",
    "name": "Moving Blog & Expert Relocation Guides | Move Smoth",
    "description": "Expert moving tips, cost-saving guides, and relocation advice from the industry pros at Move Smoth. Make your next move your best move."
}
</script>
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/blog.css') }}?v=blg14" rel="stylesheet">
@endsection

@section('content')
@php
    $activeCat = request()->query('category');
    $searchTerm = trim((string) request()->query('search', ''));
    $showFeatured = $blogs->currentPage() === 1 && $blogs->count() > 0 && empty($activeCat) && $searchTerm === '';
    $featured = $showFeatured ? $blogs->first() : null;
@endphp

<div class="ms-blg">

    {{-- ========== CLEAN EDITORIAL MASTHEAD HERO ========== --}}
    <section class="blg-hero">
        <div class="container">
            <nav class="blg-bc" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">Moving Blog</span>
            </nav>

            <div class="blg-mast">
                <div class="blg-mast-copy">
                    <span class="blg-kicker"><i class="fas fa-newspaper" aria-hidden="true"></i> Move Smoth Journal</span>
                    <h1>Moving Guides, Cost Breakdowns &amp; Expert Tips @if(request()->integer('page') > 1)— Page {{ request()->integer('page') }}@endif</h1>
                    <p>Practical advice, real 2026 cost ranges, and step-by-step checklists written to help you plan a smooth, stress-free relocation.</p>
                </div>

                <form action="{{ route('front.blog') }}" method="GET" class="blg-search">
                    @if($activeCat)
                        <input type="hidden" name="category" value="{{ $activeCat }}">
                    @endif
                    <i class="fas fa-magnifying-glass blg-s-ico" aria-hidden="true"></i>
                    <input type="text" name="search" value="{{ $searchTerm }}" placeholder="Search guides, costs, checklists..." aria-label="Search blog articles">
                    @if($searchTerm !== '')
                        <a href="{{ route('front.blog', $activeCat ? ['category' => $activeCat] : []) }}" class="blg-s-clear" title="Clear search" aria-label="Clear search">
                            Clear
                        </a>
                    @endif
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>

        {{-- Flush Category Filter Tabs --}}
        <div class="blg-catbar">
            <div class="container">
                <nav class="blg-cats" aria-label="Blog categories">
                    <a href="{{ route('front.blog', $searchTerm !== '' ? ['search' => $searchTerm] : []) }}" class="blg-cat {{ empty($activeCat) ? 'is-active' : '' }}">
                        All Guides
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('front.blog', array_filter(['category' => $cat->slug, 'search' => $searchTerm ?: null])) }}"
                           class="blg-cat {{ $activeCat === $cat->slug ? 'is-active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    </section>

    {{-- ========== MAIN EDITORIAL FEED ========== --}}
    <section class="blg-feed">
        <div class="container">

            {{-- Active Filter Banner --}}
            @if($searchTerm !== '' || !empty($activeCat))
                <div class="blg-filter-bar">
                    <p>
                        Showing <strong>{{ $blogs->total() }}</strong> {{ $blogs->total() === 1 ? 'article' : 'articles' }}
                        @if(!empty($activeCat))
                            in <strong>{{ optional($categories->firstWhere('slug', $activeCat))->name ?? ucwords(str_replace('-', ' ', $activeCat)) }}</strong>
                        @endif
                        @if($searchTerm !== '')
                            matching “<strong>{{ $searchTerm }}</strong>”
                        @endif
                    </p>
                    <a href="{{ route('front.blog') }}" class="blg-reset">Reset filters ×</a>
                </div>
            @endif

            {{-- FEATURED SPOTLIGHT ARTICLE (MAGAZINE 2-COL CARD) --}}
            @if($featured)
                @php
                    $featUrl = route('front.blog.detail', [$featured->category?->slug ?? 'uncategorized', $featured->slug]);
                    $featMins = max(3, (int) ceil(str_word_count(strip_tags($featured->content)) / 200));
                    $featDate = ($featured->published_at ?? $featured->created_at)->format('M d, Y');
                @endphp
                <article class="blg-featured">
                    <a href="{{ $featUrl }}" class="blg-feat-media">
                        <span class="blg-feat-badge"><i class="fas fa-star" aria-hidden="true"></i> Featured Guide</span>
                        <img width="1200" height="675" title="{{ $featured->title }}" src="{{ $featured->featured_image_url }}" alt="{{ $featured->title }}">
                    </a>

                    <div class="blg-feat-body">
                        <div class="blg-feat-meta">
                            <span class="blg-chip">{{ $featured->category->name ?? 'Relocation' }}</span>
                            <span><i class="far fa-clock" aria-hidden="true"></i> {{ $featMins }} min read</span>
                            <span>{{ $featDate }}</span>
                        </div>

                        <h2><a href="{{ $featUrl }}">{{ $featured->title }}</a></h2>
                        <p>{{ Str::limit(strip_tags($featured->content), 195) }}</p>

                        <div class="blg-feat-foot">
                            <div class="blg-author">
                                <span class="blg-av">JB</span>
                                <div>
                                    <strong><a href="{{ route('front.author.jordan') }}" style="color:inherit;text-decoration:none;">Jordan Blake</a></strong>
                                    <small>Senior Moving Editor</small>
                                </div>
                            </div>
                            <a href="{{ $featUrl }}" class="blg-read-btn">
                                Read Full Guide <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            {{-- 3-COLUMN ARTICLE GRID --}}
            @if($blogs->count() > 0)
                <div class="blg-grid-head">
                    <h2>{{ $showFeatured ? 'Latest Relocation Guides' : 'Articles' }}</h2>
                    <span>{{ $blogs->total() }} {{ $blogs->total() === 1 ? 'guide' : 'guides' }}</span>
                </div>

                <div class="blg-grid">
                    @foreach($blogs as $index => $blog)
                        @if($showFeatured && $index === 0)
                            @continue
                        @endif
                        @php
                            $postUrl = route('front.blog.detail', [$blog->category?->slug ?? 'uncategorized', $blog->slug]);
                            $readMins = max(3, (int) ceil(str_word_count(strip_tags($blog->content)) / 200));
                            $postDate = ($blog->published_at ?? $blog->created_at)->format('M d, Y');
                        @endphp
                        <article class="blg-card">
                            <a href="{{ $postUrl }}" class="blg-card-media">
                                <img width="1200" height="675" title="{{ $blog->title }}" src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}" loading="lazy">
                            </a>

                            <div class="blg-card-body">
                                <span class="blg-card-cat">{{ $blog->category->name ?? 'Relocation' }}</span>
                                <div class="blg-card-meta">
                                    <span>{{ $postDate }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span><i class="far fa-clock" aria-hidden="true"></i> {{ $readMins }} min read</span>
                                </div>

                                <h3><a href="{{ $postUrl }}">{{ $blog->title }}</a></h3>
                                <p>{{ Str::limit(strip_tags($blog->content), 125) }}</p>

                                <div class="blg-card-foot">
                                    <span class="blg-card-auth"><b>JB</b> <a href="{{ route('front.author.jordan') }}">Jordan Blake</a></span>
                                    <a href="{{ $postUrl }}" class="blg-card-go">Read {{ \Illuminate\Support\Str::limit($blog->title, 42, '…') }} <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($blogs->hasPages())
                    <div class="blg-pagination">
                        {{ $blogs->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="blg-empty">
                    <span class="blg-empty-ico"><i class="fas fa-newspaper" aria-hidden="true"></i></span>
                    <h3>No matching articles found</h3>
                    <p>Try a different keyword or browse all moving guides.</p>
                    <a href="{{ route('front.blog') }}" class="blg-read-btn">View All Articles</a>
                </div>
            @endif

        </div>
    </section>

    {{-- ========== CONTAINED PLANNING TOOLS CTA ========== --}}
    <section class="blg-cta-sec">
        <div class="container">
            <div class="blg-cta-box">
                <div>
                    <span class="blg-cta-eyebrow">Free Moving Tools</span>
                    <h2>Ready to plan your upcoming move?</h2>
                    <p>Get an instant cost range for your route or compare FMCSA-licensed movers side-by-side.</p>
                </div>
                <div class="blg-cta-btns">
                    <a href="{{ route('front.calculator') }}" class="blg-btn-orange">
                        <i class="fas fa-calculator" aria-hidden="true"></i> Moving Cost Calculator
                    </a>
                    <a href="{{ route('front.movers.directory') }}" class="blg-btn-ghost">
                        Browse Verified Movers
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
