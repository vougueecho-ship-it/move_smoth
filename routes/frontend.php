<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\SiteController;
use App\Http\Controllers\Frontend\AuthController;

// Main Pages
Route::get('/', [SiteController::class, 'home'])->name('front.home');
Route::get('/about', [SiteController::class, 'about'])->name('front.about');
Route::view('/authors/jordan-blake', 'pages.author')->name('front.author.jordan');
Route::get('/contact', [SiteController::class, 'contact'])->name('front.contact');
Route::post('/contact', [SiteController::class, 'contactStore'])->name('front.contact.store');
Route::get('/moving-cost-calculator', [SiteController::class, 'movingCostCalculator'])->name('front.calculator');
Route::post('/get-quote', [SiteController::class, 'quoteSubmit'])->name('front.quote.submit');
Route::get('/get-quote', function() {
    return redirect()->route('front.calculator', [], 301);
});
Route::get('/thank-you', [SiteController::class, 'thankYou'])->name('front.thankyou');
Route::get('/api/zip-search', [SiteController::class, 'zipSuggestions'])->name('front.api.zip-search');
Route::get('/api/states/{state_id}/cities', [SiteController::class, 'getCitiesByState'])->name('front.api.cities');
Route::post('/api/chatbot/chat', [SiteController::class, 'chatbotChat'])->name('front.api.chatbot.chat');
Route::post('/api/chatbot/lead', [SiteController::class, 'chatbotLeadStore'])->name('front.api.chatbot.lead');
Route::get('/compare-movers', [SiteController::class, 'compareMovers'])->name('front.compare-movers');

// Legacy URL fixes (broken links audit — same URL structure, old paths only)
Route::redirect('/blog/how-much-does-it-cost-to-move-2026', '/moving-costs/how-much-does-it-cost-to-move', 301);
Route::redirect('/blog/how-to-get-accurate-moving-quotes-2026', '/moving-tips/how-to-get-accurate-moving-quotes-and-avoid-being-overcharged', 301);
Route::redirect('/how-to-avoid-moving-scams', '/moving-tips/how-to-get-accurate-moving-quotes-and-avoid-being-overcharged', 301);
Route::redirect('/how-to-choose-a-mover', '/blogs?category=moving-tips', 301);
Route::redirect('/movers/georgia/athens', '/movers/georgia', 301);
Route::redirect('/movers/georgia/columbus', '/movers/georgia', 301);
Route::redirect('/movers/georgia/macon', '/movers/georgia', 301);
Route::redirect('/movers/washington/bellevue', '/movers/washington', 301);
Route::redirect('/movers/washington/redmond', '/movers/washington', 301);
Route::redirect('/movers/ny/new-york', '/movers/new-york/new-york-city', 301);
Route::redirect('/movers/ny/movers-in-new-york-city', '/movers/new-york/new-york-city', 301);
Route::redirect('/movers/ny/new-york-city', '/movers/new-york/new-york-city', 301);
Route::redirect('/movers/new-york/new-york', '/movers/new-york/new-york-city', 301);
Route::redirect('/movers/dc', '/movers/district-of-columbia', 301);
Route::redirect('/movers/washington-dc', '/movers/district-of-columbia', 301);
Route::redirect('/movers/movers/{path}', '/movers/{path}', 301)->where('path', '.*');
Route::redirect('/state-move-guides/wmoving-to-washington-state-the-ultimate-relocation-guide', '/state-move-guides/moving-to-washington-state-the-ultimate-relocation-guide', 301);

// ── Duplicate URL Fix: State Abbreviations → Full State Slugs (301 Redirects) ──
// T-08: SEO Audit fix — ek hi canonical URL pattern: /movers/{full-state-slug}/{city-slug}
Route::redirect('/movers/ca',          '/movers/california', 301);
Route::redirect('/movers/tx',          '/movers/texas', 301);
Route::redirect('/movers/fl',          '/movers/florida', 301);
Route::redirect('/movers/ny',          '/movers/new-york', 301);
Route::redirect('/movers/wa',          '/movers/washington', 301);
Route::redirect('/movers/il',          '/movers/illinois', 301);
Route::redirect('/movers/pa',          '/movers/pennsylvania', 301);
Route::redirect('/movers/oh',          '/movers/ohio', 301);
Route::redirect('/movers/ga',          '/movers/georgia', 301);
Route::redirect('/movers/nc',          '/movers/north-carolina', 301);
Route::redirect('/movers/mi',          '/movers/michigan', 301);
Route::redirect('/movers/nj',          '/movers/new-jersey', 301);
Route::redirect('/movers/va',          '/movers/virginia', 301);
Route::redirect('/movers/az',          '/movers/arizona', 301);
Route::redirect('/movers/co',          '/movers/colorado', 301);
Route::redirect('/movers/tn',          '/movers/tennessee', 301);
Route::redirect('/movers/or',          '/movers/oregon', 301);
Route::redirect('/movers/mn',          '/movers/minnesota', 301);
Route::redirect('/movers/wi',          '/movers/wisconsin', 301);
Route::redirect('/movers/mo',          '/movers/missouri', 301);
Route::redirect('/movers/md',          '/movers/maryland', 301);
Route::redirect('/movers/ma',          '/movers/massachusetts', 301);
Route::redirect('/movers/sc',          '/movers/south-carolina', 301);
Route::redirect('/movers/al',          '/movers/alabama', 301);
Route::redirect('/movers/la',          '/movers/louisiana', 301);
Route::redirect('/movers/ky',          '/movers/kentucky', 301);
Route::redirect('/movers/ok',          '/movers/oklahoma', 301);
Route::redirect('/movers/ct',          '/movers/connecticut', 301);
Route::redirect('/movers/ut',          '/movers/utah', 301);
Route::redirect('/movers/nv',          '/movers/nevada', 301);
Route::redirect('/movers/ar',          '/movers/arkansas', 301);
Route::redirect('/movers/ms',          '/movers/mississippi', 301);
Route::redirect('/movers/ks',          '/movers/kansas', 301);
Route::redirect('/movers/nm',          '/movers/new-mexico', 301);
Route::redirect('/movers/ne',          '/movers/nebraska', 301);
Route::redirect('/movers/id',          '/movers/idaho', 301);
Route::redirect('/movers/wv',          '/movers/west-virginia', 301);
Route::redirect('/movers/hi',          '/movers/hawaii', 301);
Route::redirect('/movers/nh',          '/movers/new-hampshire', 301);
Route::redirect('/movers/me',          '/movers/maine', 301);
Route::redirect('/movers/mt',          '/movers/montana', 301);
Route::redirect('/movers/ri',          '/movers/rhode-island', 301);
Route::redirect('/movers/de',          '/movers/delaware', 301);
Route::redirect('/movers/sd',          '/movers/south-dakota', 301);
Route::redirect('/movers/nd',          '/movers/north-dakota', 301);
Route::redirect('/movers/ak',          '/movers/alaska', 301);
Route::redirect('/movers/vt',          '/movers/vermont', 301);
Route::redirect('/movers/wy',          '/movers/wyoming', 301);
Route::redirect('/movers/in',          '/movers/indiana', 301);
Route::redirect('/movers/ia',          '/movers/iowa', 301);

// City abbreviation redirects
Route::redirect('/movers/wa/seattle',          '/movers/washington/seattle', 301);
Route::redirect('/movers/wa/vancouver',        '/movers/washington/vancouver', 301);
Route::redirect('/movers/ca/los-angeles',      '/movers/california/los-angeles', 301);
Route::redirect('/movers/ca/san-francisco',    '/movers/california/san-francisco', 301);
Route::redirect('/movers/ca/san-diego',        '/movers/california/san-diego', 301);
Route::redirect('/movers/il/chicago',          '/movers/illinois/chicago', 301);
Route::redirect('/movers/tx/houston',          '/movers/texas/houston', 301);
Route::redirect('/movers/tx/dallas',           '/movers/texas/dallas', 301);
Route::redirect('/movers/tx/austin',           '/movers/texas/austin', 301);
Route::redirect('/movers/fl/naples',           '/movers/florida/naples', 301);
Route::redirect('/movers/fl/st-petersburg',    '/movers/florida/st-petersburg', 301);
Route::redirect('/movers/fl/miami',            '/movers/florida/miami', 301);
Route::redirect('/movers/fl/orlando',          '/movers/florida/orlando', 301);

// Old/junk URL redirects — T-07
Route::redirect('/q', '/', 301);
Route::redirect('/z', '/', 301);
// Old city URL with timestamp suffix
Route::redirect('/movers/ny/new-york-city-old-1795796532', '/movers/new-york/new-york-city', 301);

// Listing Pages
Route::get('/movers', [SiteController::class, 'moversDirectory'])->name('front.movers.directory');
Route::get('/movers/search', [SiteController::class, 'movers'])->name('front.movers');
Route::redirect('/movers/directory', '/movers', 301); // legacy path (avoid matching as a state slug)
Route::get('/movers/{state}', [SiteController::class, 'stateMovers'])->name('front.state.movers');
Route::get('/movers/{state}/{city}', [SiteController::class, 'cityMovers'])->name('front.city.movers');
Route::get('/mover/{slug}', [SiteController::class, 'companyProfile'])->name('front.company.profile');
Route::get('/contact-mover/{slug}', [SiteController::class, 'contactMover'])->name('front.contact-mover');
Route::post('/contact-mover/{slug}', [SiteController::class, 'contactMoverSubmit'])->name('front.contact-mover.submit');
Route::get('/contact-mover/{slug}/thank-you', [SiteController::class, 'contactMoverThankYou'])->name('front.contact-mover.thankyou');
Route::get('/company/write-review', [SiteController::class, 'reviewCreate'])->name('front.review.create');
Route::get('/mover/{company}/review', [SiteController::class, 'reviewForm'])->name('front.review.form');
Route::post('/mover/{company}/review/store', [SiteController::class, 'reviewStore'])->name('front.review.store');

// Service Pages
Route::get('/best-movers/local-moving-companies', [SiteController::class, 'serviceLocal'])->name('front.service.local');
Route::get('/best-movers/long-distance-moving-companies', [SiteController::class, 'serviceLongDistance'])->name('front.service.long');
Route::get('/best-movers/commercial-moving-companies', [SiteController::class, 'serviceCommercial'])->name('front.service.commercial');
Route::get('/best-movers/packing-services-moving-companies', [SiteController::class, 'servicePacking'])->name('front.service.packing');
Route::get('/best-movers/storage-units-moving-companies', [SiteController::class, 'serviceStorage'])->name('front.service.storage');
Route::get('/best-movers/residential-moving-companies', [SiteController::class, 'serviceResidential'])->name('front.service.residential');

// Blog
Route::get('/blogs', [SiteController::class, 'blog'])->name('front.blog');
Route::redirect('/blog', '/blogs', 301);
Route::get('/blog/{slug}', function($slug) {
    $blog = \App\Models\Blog::with('category')->where('slug', $slug)->firstOrFail();
    return redirect()->route('front.blog.detail', [
        'category_slug' => $blog->category->slug ?? 'uncategorized',
        'slug' => $blog->slug
    ], 301);
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/register/company', [AuthController::class, 'showCompanyRegister'])->name('register.company');
Route::post('/register/company', [AuthController::class, 'companyRegister'])->name('register.company.submit');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Legal Pages
Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('front.privacy');
Route::get('/terms-of-service', [SiteController::class, 'terms'])->name('front.terms');
Route::get('/cookie-policy', [SiteController::class, 'cookies'])->name('front.cookies');
Route::redirect('/cookies', '/cookie-policy', 301);
Route::get('/disclaimer', [SiteController::class, 'disclaimer'])->name('front.disclaimer');

// Blog Detail (Root level category/slug) - MUST be defined last to prevent conflicts with other two-segment routes
Route::get('/{category_slug}/{slug}', [SiteController::class, 'blogDetail'])
    ->name('front.blog.detail')
    ->where('category_slug', '(?!(admin|dashboard|movers|mover|contact-mover|api|company|blog|blogs|login|register|logout|best-movers)(/|$))[a-zA-Z0-9_-]+');
