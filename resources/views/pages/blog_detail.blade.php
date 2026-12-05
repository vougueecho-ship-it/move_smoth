@extends('layouts.master')

@php
    $blogTitleRaw = $blog->meta_title ?: ($blog->title . ' | Move Smoth');
    $blogDescRaw = $blog->meta_description ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($blog->content))), 152, '...');
    $blogMetaTitle = \Illuminate\Support\Str::limit($blogTitleRaw, 60, '');
    $blogMetaDesc = \Illuminate\Support\Str::limit($blogDescRaw, 155, '');
    $cleanSchemaText = fn(?string $t) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $t), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
@endphp

@section('title', $blogMetaTitle)
@section('meta_description', $blogMetaDesc)
@section('og_type', 'article')
@section('og_title', \Illuminate\Support\Str::limit($blog->title . ' | Move Smoth', 60, ''))
@section('og_description', \Illuminate\Support\Str::limit($blogMetaDesc, 145, ''))
@section('og_image', $blog->featured_image_url)

@section('schema_breadcrumb')
@php
    $blogBreadcrumb = [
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
                'name' => 'Blog',
                'item' => route('front.blog'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $blog->title,
                'item' => url()->current(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($blogBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('schema')
@php
    $blogPostingSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        '@id' => url()->current() . '#post',
        'headline' => $blog->title,
        'description' => $blogMetaDesc,
        'image' => $blog->featured_image_url,
        'datePublished' => ($blog->published_at ?? $blog->created_at)->toIso8601String(),
        'dateModified' => $blog->updated_at->toIso8601String(),
        'author' => [
            '@type' => 'Person',
            'name' => 'Jordan Blake',
            'url' => route('front.author.jordan'),
            'jobTitle' => 'Senior Moving Editor',
            'worksFor' => [
                '@type' => 'Organization',
                '@id' => 'https://movesmoth.com/#organization',
            ],
        ],
        'publisher' => [
            '@type' => 'Organization',
            '@id' => 'https://movesmoth.com/#organization',
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => url()->current() . '#webpage',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($blogPostingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@if($blog->faqs && $blog->faqs->count() > 0)
@php
    $blogFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $blog->faqs->sortBy('order')->map(fn($faq) => [
            '@type' => 'Question',
            'name' => $cleanSchemaText($faq->question),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $cleanSchemaText($faq->answer),
            ],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($blogFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/blog_detail.css') }}?v=bd19" rel="stylesheet">
@endsection

@section('content')
@php
    $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($blog->content)));
    $readMins = max(3, (int) ceil(str_word_count($plainText) / 200));
    $pubDate = ($blog->published_at ?? $blog->created_at)->format('M d, Y');
    $pubYear = ($blog->published_at ?? $blog->created_at)->format('Y');
    $deck = $blog->meta_description ?: Str::limit($plainText, 165);
    $shareUrl = urlencode(url()->current());
    $shareTitle = urlencode($blog->title);
    $categoryName = $blog->category->name ?? 'Moving Guide';
    $categoryUrl = $blog->category ? route('front.blog', ['category' => $blog->category->slug]) : route('front.blog');
    $h2Count = max(1, preg_match_all('/<h2\b/i', $blog->content));
@endphp

<div class="ms-bd" id="bdTop">
    {{-- ========== 1. LIGHT ASYMMETRIC SPLIT EDITORIAL HERO ========== --}}
    <header class="bd-hero">
        <div class="container">
            <div class="bd-hero-grid">
                <div class="bd-hero-left">
                    <nav class="bd-bc" aria-label="Breadcrumb">
                        <a href="{{ route('front.home') }}">Home</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('front.blog') }}">Blog</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ $categoryUrl }}">{{ $categoryName }}</a>
                    </nav>

                    <div class="bd-pill-row">
                        <a href="{{ $categoryUrl }}" class="bd-cat-pill">{{ $categoryName }}</a>
                        <span class="bd-check-pill">
                            <i class="fas fa-circle-check" aria-hidden="true"></i> Fact-Checked {{ $pubYear }}
                        </span>
                    </div>

                    <h1>{{ $blog->title }}</h1>

                    @if($deck)
                        <p class="bd-deck">{{ $deck }}</p>
                    @endif

                    <div class="bd-meta-bar">
                        <div class="bd-author">
                            <div class="bd-avatar" aria-hidden="true">MS</div>
                            <div class="bd-author-info">
                                <strong>Move Smoth Editorial</strong>
                                <span class="bd-author-sub">Updated {{ $pubDate }} &bull; {{ $readMins }} min read</span>
                            </div>
                        </div>

                        <div class="bd-share" aria-label="Share guide">
                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                               target="_blank" rel="noopener noreferrer" title="Share on Twitter" aria-label="Share on Twitter">
                                <i class="fab fa-twitter" aria-hidden="true"></i>
                                <span class="visually-hidden">Share on Twitter</span>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                               target="_blank" rel="noopener noreferrer" title="Share on Facebook" aria-label="Share on Facebook">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                <span class="visually-hidden">Share on Facebook</span>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                               target="_blank" rel="noopener noreferrer" title="Share on LinkedIn" aria-label="Share on LinkedIn">
                                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                <span class="visually-hidden">Share on LinkedIn</span>
                            </a>
                            <button type="button" class="bd-copy-btn" data-copy-url="{{ url()->current() }}" title="Copy link">
                                <i class="fas fa-link" aria-hidden="true"></i>
                                <span class="bd-copy-label">Copy</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bd-hero-right">
                    <figure class="bd-hero-photo">
                        <img width="1200" height="675" title="{{ $blog->title }}" src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}" loading="eager">
                    </figure>
                </div>
            </div>
        </div>
    </header>

    {{-- ========== 2. CLEAN HORIZONTAL JUMP BAR ========== --}}
    <div class="bd-jump-bar" id="bdJumpBar" hidden>
        <div class="container">
            <div class="bd-jump-inner">
                <span class="bd-jump-label">Jump to:</span>
                <nav class="bd-jump-links" id="bdJumpLinks" aria-label="Article sections"></nav>
                <a href="{{ route('front.calculator') }}" class="bd-jump-cta">
                    Estimate Move Cost <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- ========== 3. FOCUSED CENTERED EDITORIAL READING CANVAS ========== --}}
    <section class="bd-reader-section">
        <div class="container">
            <article class="bd-reader-wrap">
                {{-- 3-Chip Key Info Strip --}}
                <div class="bd-info-strip">
                    <div class="bd-info-chip">
                        <i class="fas fa-folder-open" aria-hidden="true"></i>
                        <span>Topic: <strong>{{ $categoryName }}</strong></span>
                    </div>
                    <div class="bd-info-chip">
                        <i class="fas fa-list-check" aria-hidden="true"></i>
                        <span>Scope: <strong>{{ $h2Count }} Key {{ $h2Count === 1 ? 'Section' : 'Sections' }}</strong></span>
                    </div>
                    <div class="bd-info-chip">
                        <i class="fas fa-shield-halved" aria-hidden="true"></i>
                        <span>Standard: <strong>FMCSA-Aligned Data</strong></span>
                    </div>
                </div>

                {{-- Article Body --}}
                <div class="bd-prose" id="bdArticleBody">
                    {!! $blog->content !!}
                </div>

                {{-- Split Editorial 2-Input Route Estimator Card (with Live ZIP Autocomplete) --}}
                <div class="bd-quote-split">
                    <div class="bd-quote-info">
                        <div class="bd-quote-badge" aria-hidden="true">
                            <i class="fas fa-route"></i>
                        </div>
                        <span class="bd-quote-kicker">Instant Moving Estimate</span>
                        <h3>Ready to price your move?</h3>
                        <p>Enter your pickup and drop-off ZIP codes to unlock instant pricing from verified movers.</p>
                        <ul class="bd-quote-perks">
                            <li><i class="fas fa-circle-check" aria-hidden="true"></i> Live ZIP-to-ZIP cost breakdown</li>
                            <li><i class="fas fa-circle-check" aria-hidden="true"></i> FMCSA-licensed local &amp; interstate carriers</li>
                            <li><i class="fas fa-circle-check" aria-hidden="true"></i> 100% free &bull; Zero obligation</li>
                        </ul>
                    </div>

                    <div class="bd-quote-panel">
                        <form action="{{ route('front.calculator') }}" method="GET" class="bd-quote-form">
                            <div class="bd-q-group zip-input-wrapper">
                                <label for="bd_zip_from">Moving From</label>
                                <div class="bd-q-input">
                                    <i class="fas fa-box-open bd-q-ico-from" aria-hidden="true"></i>
                                    <input type="text" id="bd_zip_from" name="zip_from" class="zip-autocomplete" placeholder="Origin city or ZIP code" autocomplete="off" required>
                                </div>
                                <div class="zip-autocomplete-dropdown"></div>
                            </div>

                            <div class="bd-q-group zip-input-wrapper">
                                <label for="bd_zip_to">Moving To</label>
                                <div class="bd-q-input">
                                    <i class="fas fa-truck-fast bd-q-ico-to" aria-hidden="true"></i>
                                    <input type="text" id="bd_zip_to" name="zip_to" class="zip-autocomplete" placeholder="Destination city or ZIP code" autocomplete="off" required>
                                </div>
                                <div class="zip-autocomplete-dropdown"></div>
                            </div>

                            <button type="submit" class="bd-q-submit">
                                Get Free Estimate <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Minimalist Numbered FAQs Accordion (if present) --}}
                @if($blog->faqs && $blog->faqs->count() > 0)
                    <section class="bd-faq-wrap" id="sec-faqs">
                        <span class="bd-eyebrow">Common Questions</span>
                        <h2>Frequently Asked Questions</h2>
                        <div class="bd-faq-list">
                            @foreach($blog->faqs->sortBy('order') as $idx => $faq)
                                <details class="bd-faq-item" @if($idx === 0) open @endif>
                                    <summary>
                                        <span class="bd-faq-num">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="bd-faq-q">{{ $faq->question }}</span>
                                        <i class="fas fa-plus bd-faq-plus" aria-hidden="true"></i>
                                    </summary>
                                    <div class="bd-faq-a">
                                        {!! nl2br(e($faq->answer)) !!}
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Editorial Verification Sign-off --}}
                <footer class="bd-signoff">
                    <div class="bd-signoff-badge" aria-hidden="true">MS</div>
                    <div class="bd-signoff-text">
                        <div class="bd-signoff-head">
                            <strong>Move Smoth Editorial Team</strong>
                            <span><i class="fas fa-circle-check"></i> Verified Research</span>
                        </div>
                        <p>
                            Our moving guides are fact-checked against active USDOT/FMCSA licensing records, current seasonal carrier benchmarks, and verified customer moves.
                        </p>
                    </div>
                </footer>

            </article>
        </div>
    </section>

    {{-- ========== PREVIOUS / NEXT BLOG NAVIGATION ========== --}}
    @php
        $previousBlog = $previousBlog ?? null;
        $nextBlog = $nextBlog ?? null;
    @endphp
    @if($previousBlog || $nextBlog)
        <section class="bd-post-nav-sec">
            <div class="container">
                <nav class="bd-post-nav" aria-label="Previous and next guides">
                    @if($previousBlog)
                        @php
                            $prevUrl = route('front.blog.detail', [
                                'category_slug' => $previousBlog->category->slug ?? 'moving',
                                'slug' => $previousBlog->slug,
                            ]);
                        @endphp
                        <a href="{{ $prevUrl }}" class="bd-post-nav-btn is-prev" title="{{ $previousBlog->title }}">
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                            <span>Previous</span>
                        </a>
                    @else
                        <span class="bd-post-nav-btn is-empty" aria-hidden="true"></span>
                    @endif

                    @if($nextBlog)
                        @php
                            $nextUrl = route('front.blog.detail', [
                                'category_slug' => $nextBlog->category->slug ?? 'moving',
                                'slug' => $nextBlog->slug,
                            ]);
                        @endphp
                        <a href="{{ $nextUrl }}" class="bd-post-nav-btn is-next" title="{{ $nextBlog->title }}">
                            <span>Next</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <span class="bd-post-nav-btn is-empty" aria-hidden="true"></span>
                    @endif
                </nav>
            </div>
        </section>
    @endif

    {{-- ========== 4. RELATED MOVING GUIDES (3-COLUMN MAGAZINE GRID) ========== --}}
    @if($relatedBlogs->count() > 0)
        <section class="bd-related">
            <div class="container">
                <div class="bd-related-top">
                    <div>
                        <span class="bd-eyebrow">Keep Reading</span>
                        <h2>More Moving Guides</h2>
                    </div>
                    <a href="{{ route('front.blog') }}" class="bd-all-link">
                        All Guides <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="bd-related-grid">
                    @foreach($relatedBlogs as $rel)
                        @php
                            $relUrl = route('front.blog.detail', ['category_slug' => $rel->category->slug ?? 'moving', 'slug' => $rel->slug]);
                            $relRead = max(3, (int) ceil(str_word_count(strip_tags($rel->content)) / 200));
                        @endphp
                        <article class="bd-rel-card">
                            <a href="{{ $relUrl }}" class="bd-rel-img">
                                <img width="1200" height="675" title="{{ $rel->title }}" src="{{ $rel->featured_image_url }}" alt="{{ $rel->title }}" loading="lazy">
                                <span class="bd-rel-badge">{{ $rel->category->name ?? 'Guide' }}</span>
                            </a>
                            <div class="bd-rel-body">
                                <div class="bd-rel-meta">
                                    <span>{{ ($rel->published_at ?? $rel->created_at)->format('M d, Y') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $relRead }} min read</span>
                                </div>
                                <h3><a href="{{ $relUrl }}">{{ $rel->title }}</a></h3>
                                <p>{{ Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($rel->content))), 100) }}</p>
                                <a href="{{ $relUrl }}" class="bd-rel-more">
                                    Read article <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-populate horizontal Jump-to-Section pills from h2 headings
    var articleBody = document.getElementById('bdArticleBody');
    var jumpBar = document.getElementById('bdJumpBar');
    var jumpLinks = document.getElementById('bdJumpLinks');

    if (articleBody && jumpBar && jumpLinks) {
        var headings = Array.prototype.slice.call(articleBody.querySelectorAll('h2'));
        var faqSec = document.getElementById('sec-faqs');
        if (faqSec) {
            var faqH2 = faqSec.querySelector('h2');
            if (faqH2) headings.push(faqH2);
        }

        if (headings.length > 0) {
            headings.forEach(function (h, idx) {
                var num = String(idx + 1).padStart(2, '0');
                if (!h.id) {
                    var slug = h.textContent.trim().toLowerCase()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-|-$/g, '');
                    h.id = slug ? ('sec-' + slug) : ('sec-' + num);
                }
                var a = document.createElement('a');
                a.href = '#' + h.id;
                a.className = 'bd-jump-pill';
                a.innerHTML = '<span>' + num + '</span>' + h.textContent.trim();
                jumpLinks.appendChild(a);
            });
            jumpBar.hidden = false;
        }
    }

    // Soft Bootstrap classes only — no table-responsive scrollbar wrapper
    if (articleBody) {
        articleBody.querySelectorAll('table').forEach(function (table) {
            table.classList.add('table', 'align-middle', 'mb-0', 'cost-table', 'bd-fit-table');
            // Unwrap accidental table-responsive wrappers from CMS paste
            var parent = table.parentElement;
            if (parent && parent.classList.contains('table-responsive')) {
                parent.replaceWith(table);
            }
        });
    }

    // 2. Copy link button
    document.querySelectorAll('.bd-copy-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = btn.getAttribute('data-copy-url') || window.location.href;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).catch(function () {});
            }
            var label = btn.querySelector('.bd-copy-label');
            btn.classList.add('is-copied');
            if (label) label.textContent = 'Copied!';
            setTimeout(function () {
                btn.classList.remove('is-copied');
                if (label) label.textContent = 'Copy';
            }, 1800);
        });
    });
});
</script>
@endsection
