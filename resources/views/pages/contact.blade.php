@extends('layouts.master')

@section('title', 'Contact Move Smoth | Get Free Moving Quotes & Support')
@section('meta_description', 'Contact Move Smoth for free moving estimates, carrier verification help, or listing support. Reach our team by phone, email, or message today.')
@section('og_title', 'Contact Move Smoth | Moving Support & Free Quotes')
@section('og_description', 'Need help comparing movers or updating a listing? Reach the Move Smoth support team.')
@section('og_image', asset('images/contact-hero.jpg'))

@section('schema_breadcrumb')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {"@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}"},
        {"@@type": "ListItem", "position": 2, "name": "Contact Us", "item": "{{ url()->current() }}"}
    ]
}
</script>
@endsection

@section('schema')
@php
    $contactSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        '@id' => url()->current() . '#contactpage',
        'url' => url()->current(),
        'name' => 'Contact Move Smoth | Get Free Moving Quotes & Support',
        'description' => 'Contact Move Smoth for free moving estimates, carrier verification help, or listing support. Reach our team by phone, email, or message today.',
        'isPartOf' => ['@id' => 'https://movesmoth.com/#website'],
        'mainEntity' => ['@id' => 'https://movesmoth.com/#organization'],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('custom_styles')
    <link href="{{ asset('css/pages/contact.css') }}?v=contact6" rel="stylesheet">
@endsection

@section('content')
<div class="ms-cu">
    <div class="container">

        <nav class="ms-cu-bc" aria-label="Breadcrumb">
            <a href="{{ route('front.home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span class="is-active">Contact us</span>
        </nav>

        {{-- Intro + form shell --}}
        <div class="ms-cu-shell">
            <div class="ms-cu-intro">
                <p class="ms-cu-kicker">Get in touch</p>
                <h1>Contact Us</h1>
                <p class="ms-cu-lead">Whether you need help comparing movers, clarifying costs, or fixing a listing issue — reach out and we’ll point you in the right direction.</p>

                <ul class="ms-cu-channels">
                    <li>
                        <span class="ms-cu-ico"><i class="fas fa-phone" aria-hidden="true"></i></span>
                        <div>
                            <strong>National Call Center</strong>
                            <a href="tel:+14065059198">+1 (406) 505-9198</a>
                        </div>
                    </li>
                    <li>
                        <span class="ms-cu-ico"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                        <div>
                            <strong>Email us</strong>
                            <!--email_off-->
                            <a href="mailto:contact@movesmoth.com">contact@movesmoth.com</a>
                            <!--/email_off-->
                        </div>
                    </li>
                    <li>
                        <span class="ms-cu-ico"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
                        <div>
                            <strong>Our office</strong>
                            <p>5900 Balcones Drive STE 100, Austin, TX 78731</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="ms-cu-formwrap">
                <h2>Have a question?</h2>
                <p class="ms-cu-form-sub">Send a short message and our team will get back to you.</p>

                @if(session('success'))
                    <div class="ms-cu-alert is-ok" role="status">
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="ms-cu-alert is-bad" role="alert">
                        <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                        Please check the form and try again.
                    </div>
                @endif

                <form action="{{ route('front.contact.store') }}" method="POST" class="ms-cu-form" id="ms-cu-form">
                    @csrf

                    <div class="ms-cu-row">
                        <div class="ms-cu-field">
                            <label for="name">Full name</label>
                            <div class="ms-cu-inp">
                                <i class="fas fa-user" aria-hidden="true"></i>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Your name" required autocomplete="name">
                            </div>
                            @error('name')<span class="ms-cu-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="ms-cu-field">
                            <label for="email">Email address</label>
                            <div class="ms-cu-inp">
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@email.com" required autocomplete="email">
                            </div>
                            @error('email')<span class="ms-cu-err">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="ms-cu-field">
                        <span class="ms-cu-lbl">What can we help with?</span>
                        <div class="ms-cu-topics" role="radiogroup" aria-label="Inquiry type">
                            <label class="ms-cu-topic">
                                <input type="radio" name="topic_ui" value="General inquiry" checked>
                                <span>General inquiry</span>
                            </label>
                            <label class="ms-cu-topic">
                                <input type="radio" name="topic_ui" value="Listing or verification">
                                <span>Listing help</span>
                            </label>
                            <label class="ms-cu-topic">
                                <input type="radio" name="topic_ui" value="Platform support">
                                <span>Platform support</span>
                            </label>
                            <label class="ms-cu-topic">
                                <input type="radio" name="topic_ui" value="Feedback">
                                <span>Feedback</span>
                            </label>
                        </div>
                        <input type="hidden" name="subject" id="subject" value="{{ old('subject', 'General inquiry') }}">
                        @error('subject')<span class="ms-cu-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="ms-cu-field">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell us how we can help…" required>{{ old('message') }}</textarea>
                        @error('message')<span class="ms-cu-err">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="ms-cu-submit">
                        Send message
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>

        {{-- Support focus — text columns, not chips --}}
        <section class="ms-cu-help">
            <div class="ms-cu-help-panel">
                <div class="ms-cu-help-copy">
                    <p class="ms-cu-kicker">Support focus</p>
                    <h2>We handle the messy parts of planning a move</h2>
                    <p>Mention the closest match in your message so we can reply with the right context.</p>
                </div>

                <div class="ms-cu-help-cols">
                    <div>
                        <h3>Planning help</h3>
                        <p>General questions, cost confusion, and unclear quote responses.</p>
                    </div>
                    <div>
                        <h3>Site &amp; listings</h3>
                        <p>Platform problems, outdated company profiles, and listing concerns.</p>
                    </div>
                    <div>
                        <h3>Ideas</h3>
                        <p>Product feedback that would make tools or support clearer.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- For movers — dark band + 2x2 tiles --}}
        <section class="ms-cu-biz">
            <div class="ms-cu-biz-band">
                <header class="ms-cu-biz-head">
                    <p class="ms-cu-kicker">For licensed movers</p>
                    <h2>Carrier support starts with a clear request</h2>
                    <p>If you represent a moving company, write in for listing access, lead issues, or profile updates.</p>
                </header>

                <div class="ms-cu-biz-tiles">
                    <article>
                        <h3>Verification</h3>
                        <p>Listing status, credential checks, and going live.</p>
                    </article>
                    <article>
                        <h3>Leads &amp; quotes</h3>
                        <p>Inquiry delivery problems or mismatched customer requests.</p>
                    </article>
                    <article>
                        <h3>Technical help</h3>
                        <p>Errors that block you from managing your profile.</p>
                    </article>
                    <article>
                        <h3>Account access</h3>
                        <p>Ownership claims, profile edits, and login help.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- Map --}}
        <section class="ms-cu-map">
            <div class="ms-cu-map-head">
                <p class="ms-cu-kicker">Headquarters</p>
                <h2>Austin, Texas</h2>
            </div>
            <div class="ms-cu-map-frame">
                <iframe
                    title="Move Smoth office location map"
                    src="https://maps.google.com/maps?q=5900%20Balcones%20Drive%20STE%20100,%20Austin,%20TX%2078731&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </section>

    </div>
</div>
@endsection

@section('custom_scripts')
<script>
(function () {
    var form = document.getElementById('ms-cu-form');
    if (!form) return;
    var subject = document.getElementById('subject');
    form.querySelectorAll('input[name="topic_ui"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (radio.checked) subject.value = radio.value;
        });
    });
    var checked = form.querySelector('input[name="topic_ui"]:checked');
    if (checked && subject && !subject.defaultValue) subject.value = checked.value;
})();
</script>
@endsection
