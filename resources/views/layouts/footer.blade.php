<footer class="ms-ft">
    <div class="container ms-ft-wrap">
        <div class="ms-ft-top">
            <div class="ms-ft-brand">
                <a href="{{ route('front.home') }}" class="ms-ft-logo">
                    <img title="Move Smoth" src="{{ asset('images/logo.png') }}" alt="Move Smoth" width="140" height="40">
                </a>
                <p class="ms-ft-tag">Local & long-distance movers, verified reviews, and free estimates.</p>
                <div class="ms-ft-contact">
                    <a href="mailto:contact@movesmoth.com">contact@movesmoth.com</a>
                </div>
            </div>

            <div class="ms-ft-cols">
                <div class="ms-ft-col">
                    <p class="ms-ft-h">Services</p>
                    <ul>
                        <li><a href="{{ route('front.service.local') }}">Local Moving</a></li>
                        <li><a href="{{ route('front.service.long') }}">Long Distance</a></li>
                        <li><a href="{{ route('front.service.packing') }}">Packing</a></li>
                        <li><a href="{{ route('front.service.storage') }}">Storage</a></li>
                    </ul>
                </div>

                <div class="ms-ft-col">
                    <p class="ms-ft-h">Company</p>
                    <ul>
                        <li><a href="{{ route('front.about') }}">About</a></li>
                        <li><a href="{{ route('front.movers') }}">Find Movers</a></li>
                        <li><a href="{{ route('front.calculator') }}">Cost Calculator</a></li>
                        <li><a href="{{ route('front.contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div class="ms-ft-col">
                    <p class="ms-ft-h">Resources</p>
                    <ul>
                        <li><a href="{{ route('front.blog') }}">Blog</a></li>
                        <li><a href="{{ route('front.review.create') }}">Write a Review</a></li>
                        <li><a href="{{ route('front.movers.directory') }}">Coverage</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="ms-ft-bottom">
            <p>&copy; {{ date('Y') }} Move Smoth. All rights reserved.</p>
            <div class="ms-ft-legal">
                <a href="{{ route('front.privacy') }}">Privacy</a>
                <a href="{{ route('front.terms') }}">Terms</a>
                <a href="{{ route('front.cookies') }}">Cookies</a>
            </div>
        </div>
    </div>
</footer>
