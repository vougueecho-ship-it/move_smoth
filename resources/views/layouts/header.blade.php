<header class="ms-site-header" id="mainNavbar">
    <div class="container ms-header-shell">
        <div class="ms-header-bar">
            <a class="ms-header-brand" href="{{ route('front.home') }}">
                <img title="Move Smoth" src="{{ asset('images/logo.png') }}" alt="Move Smoth" width="150" height="38">
            </a>

            <button class="ms-header-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>

            <div class="collapse navbar-collapse ms-header-collapse" id="navbarContent">
                <nav class="ms-header-nav" aria-label="Primary">
                    <a class="ms-header-link" href="{{ route('front.movers') }}">Find Movers</a>
                    <a class="ms-header-link" href="{{ route('front.compare-movers') }}">Compare</a>
                    <div class="ms-header-drop">
                        <button type="button" class="ms-header-link ms-header-drop-btn" aria-expanded="false" aria-haspopup="true">
                            Resources <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="ms-mega" role="menu">
                            <p class="ms-mega-label">Services</p>
                            <a class="ms-mega-item" href="{{ route('front.service.local') }}">Local Moving</a>
                            <a class="ms-mega-item" href="{{ route('front.service.long') }}">Long Distance</a>
                            <a class="ms-mega-item" href="{{ route('front.service.commercial') }}">Commercial Moving</a>
                            <a class="ms-mega-item" href="{{ route('front.service.residential') }}">Residential Moving</a>
                            <span class="ms-mega-divider" aria-hidden="true"></span>
                            <a class="ms-mega-item" href="{{ route('front.service.packing') }}">Packing Services</a>
                            <a class="ms-mega-item" href="{{ route('front.service.storage') }}">Storage Units</a>
                        </div>
                    </div>
                    <a class="ms-header-link" href="{{ route('front.blog') }}">Blog</a>
                    <a class="ms-header-link" href="{{ route('front.about') }}">About</a>
                    <a class="ms-header-link" href="{{ route('front.calculator') }}">Calculator</a>
                </nav>

                <div class="ms-header-actions">
                    @auth
                        <div class="dropdown">
                            <button class="ms-header-user" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="ms-header-user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                <span class="ms-header-user-name">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 p-2">
                                @if(auth()->user()->is_admin)
                                    <li><a class="dropdown-item rounded-3 py-2" href="{{ route('admin.dashboard') }}"><i class="fas fa-cog me-2"></i> Admin Panel</a></li>
                                @elseif(auth()->user()->role === 'company')
                                    <li><a class="dropdown-item rounded-3 py-2" href="{{ route('company.dashboard') }}"><i class="fas fa-chart-line me-2"></i> Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider mx-2"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3 py-2 text-danger fw-bold"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                    <a href="{{ route('front.review.create') }}" class="ms-header-cta">Write a Review</a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    (function () {
        const nav = document.getElementById('mainNavbar');
        if (!nav) return;

        let scrolled = false;
        let frame = 0;

        function syncSticky() {
            frame = 0;
            const y = window.scrollY || window.pageYOffset || 0;
            // Hysteresis: don't flip the class on every pixel around the threshold.
            const next = scrolled ? y > 2 : y > 20;
            if (next === scrolled) return;
            scrolled = next;
            nav.classList.toggle('is-scrolled', scrolled);
        }

        window.addEventListener('scroll', function () {
            if (frame) return;
            frame = requestAnimationFrame(syncSticky);
        }, { passive: true });

        syncSticky();
    })();

    document.addEventListener('DOMContentLoaded', function () {
        const drop = document.querySelector('.ms-header-drop');
        const btn = document.querySelector('.ms-header-drop-btn');
        if (!drop || !btn) return;

        function setDropOpen(open) {
            drop.classList.toggle('is-open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        btn.addEventListener('click', function (e) {
            if (!window.matchMedia('(max-width: 991.98px)').matches) return;
            e.preventDefault();
            e.stopPropagation();
            const open = !drop.classList.contains('is-open');
            setDropOpen(open);
            if (!open) btn.blur();
        });

        document.addEventListener('click', function (e) {
            if (!drop.classList.contains('is-open')) return;
            if (drop.contains(e.target)) return;
            setDropOpen(false);
        });

        const navCollapse = document.getElementById('navbarContent');
        if (navCollapse) {
            navCollapse.addEventListener('hide.bs.collapse', function () {
                setDropOpen(false);
            });
        }
    });
</script>
