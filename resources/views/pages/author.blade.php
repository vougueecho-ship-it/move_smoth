@extends('layouts.master')

@section('title', 'Jordan Blake | Senior Moving Editor at Move Smoth')
@section('meta_description', 'Jordan Blake is the senior moving editor at Move Smoth, researching licensed movers, costs, and relocation tips for U.S. households.')
@section('og_title', 'Jordan Blake | Move Smoth Editorial')
@section('og_description', 'Senior moving editor covering licensed movers, cost guides, and practical relocation advice for Move Smoth readers.')
@section('og_type', 'profile')
@section('og_image', asset('images/about-story.jpg'))

@section('content')
<section class="section-padding" style="background:#f7f8fb;">
    <div class="container" style="max-width:760px;">
        <nav aria-label="Breadcrumb" class="mb-4" style="font-size:0.9rem;">
            <a href="{{ route('front.home') }}">Home</a>
            <span aria-hidden="true"> / </span>
            <a href="{{ route('front.blog') }}">Blog</a>
            <span aria-hidden="true"> / </span>
            <span>Author</span>
        </nav>

        <p class="text-uppercase fw-bold mb-2" style="letter-spacing:0.08em;color:#ff6b35;font-size:0.75rem;">Author</p>
        <h1 class="fw-800 mb-2" style="font-family:Outfit,sans-serif;color:#0f2747;">Jordan Blake</h1>
        <p class="lead text-muted mb-4">Senior Moving Editor at Move Smoth</p>

        <p>Jordan Blake leads Move Smoth’s editorial research on licensed moving companies, interstate cost ranges, and consumer protection tips. Guides are fact-checked against FMCSA/USDOT signals and updated as market pricing changes.</p>
        <p class="mb-0">Previously Jordan covered home logistics and relocation planning for U.S. households, with a focus on clear estimates, insurance basics, and avoiding common booking mistakes.</p>

        <div class="mt-4">
            <a href="{{ route('front.blog') }}" class="btn btn-primary fw-bold">Read moving guides</a>
        </div>
    </div>
</section>
@endsection
