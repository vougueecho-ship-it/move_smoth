@extends('layouts.master')

@section('title', 'Compare Best Moving Companies | Free Moving Quotes')
@section('meta_description', 'Compare licensed local and long-distance moving companies. Check ratings, reviews, USDOT registrations, phone numbers, and request quotes instantly.')
@section('og_title', 'Compare Verified Moving Companies Side-by-Side | Move Smoth')
@section('og_description', 'Compare USDOT credentials, services, and ratings for licensed U.S. movers in one place.')
@section('og_image', asset('images/compare-movers-vector.jpg'))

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
            "name": "Compare Movers",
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
    "@@type": "WebApplication",
    "name": "Move Smoth Mover Comparison Tool",
    "url": "{{ url()->current() }}",
    "applicationCategory": "BusinessApplication",
    "operatingSystem": "All",
    "publisher": {
        "@@type": "Organization",
        "@@id": "https://movesmoth.com/#organization"
    },
    "description": "Interactive moving company comparison tool to evaluate rates, ratings, and services of licensed movers in the US."
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        {
            "@@type": "Question",
            "name": "How do I compare moving company quotes effectively?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "To compare quotes effectively, ensure all estimates are based on the same inventory list and service requirements. Request binding or binding-not-to-exceed estimates, verify the movers' USDOT and MC licensing numbers via the FMCSA, and read verified reviews detailing customer experiences."
            }
        },
        {
            "@@type": "Question",
            "name": "What is the difference between a binding and non-binding estimate?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "A binding estimate guarantees the final price of the move based on the estimated inventory. A non-binding estimate is a general projection; the final cost is calculated based on the actual weight of the shipment and hours worked on moving day. A binding-not-to-exceed estimate is the most customer-friendly, ensuring you pay no more than the quote, but less if your cargo weighs less."
            }
        },
        {
            "@@type": "Question",
            "name": "How can I verify if a moving company is licensed and insured?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "All interstate movers must register with the Federal Motor Carrier Safety Administration (FMCSA) and hold an active USDOT number. You can verify licensing, insurance certificates, and safety records by inputting the USDOT number into the official FMCSA Mover Search Portal."
            }
        },
        {
            "@@type": "Question",
            "name": "What are common red flags when hiring a professional mover?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Common red flags include movers refusing to conduct a physical or virtual walk-through of your inventory, requesting a large cash deposit upfront, using unmarked rental trucks, lack of a physical office address, and failing to provide the federal 'Your Rights and Responsibilities When You Move' booklet."
            }
        },
        {
            "@@type": "Question",
            "name": "Do moving companies charge extra fees for stairs or long carries?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes, many moving companies charge additional fees for access obstacles, such as climbing multiple flights of stairs (flight fees), carrying items a long distance from the truck to the door (long-carry fees), elevator reservations, or using a smaller shuttle truck for narrow driveways."
            }
        }
    ]
}
</script>
@endsection

@section('custom_styles')
<link href="{{ asset('css/pages/compare_movers.css') }}?v=cmp23" rel="stylesheet">
@endsection

@section('content')
<div class="ms-cmp">

    {{-- ========== FULL-BACKGROUND VECTOR HERO ========== --}}
    <section class="cmp-hero">
        {{-- Subtle side route vector lines so left & right flanks feel balanced --}}
        <svg class="cmp-hero-flanks" viewBox="0 0 1440 340" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true">
            <path d="M-20 260 C 180 140, 320 220, 480 170" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="2" stroke-dasharray="6 7" stroke-linecap="round"/>
            <path d="M960 170 C 1120 220, 1260 140, 1460 260" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="2" stroke-dasharray="6 7" stroke-linecap="round"/>
            <circle cx="160" cy="180" r="90" fill="#F26B3A" fill-opacity="0.12"/>
            <circle cx="1280" cy="180" r="90" fill="#0F2B4C" fill-opacity="0.18"/>
        </svg>

        <div class="container position-relative">
            <nav class="cmp-bc" aria-label="Breadcrumb">
                <a href="{{ route('front.home') }}">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">Compare Movers</span>
            </nav>

            <div class="cmp-hero-stage">
                <div class="cmp-hero-pill-card cmp-hero-pill-left">
                    <span class="cmp-hp-ico"><i class="fas fa-star" aria-hidden="true"></i></span>
                    <div>
                        <strong>Verified Ratings</strong>
                        <span>Real customer reviews</span>
                    </div>
                </div>

                <div class="cmp-hero-center">
                    <h1>Compare Moving Companies <span>Side-by-Side</span></h1>
                    <p class="cmp-hero-sub">Select two or more licensed movers below to compare ratings, USDOT licenses, phone numbers, and services in one clean view.</p>
                </div>

                <div class="cmp-hero-pill-card cmp-hero-pill-right">
                    <span class="cmp-hp-ico cmp-hp-ico-green"><i class="fas fa-shield-halved" aria-hidden="true"></i></span>
                    <div>
                        <strong>FMCSA Checked</strong>
                        <span>Active USDOT licenses</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== COMPACT MOVER SELECTOR BOX ========== --}}
    <section class="cmp-dock-sec" aria-label="Select movers to compare">
        <div class="container">
            <div class="cmp-select-bar" id="cmpSelectBar" data-slots="2">
                <div class="cmp-select-list" id="cmpSelectList"></div>
                <div class="cmp-select-foot">
                    <button type="button" class="cmp-add-more" id="cmpAddMoreBtn" onclick="addMoverSlot()">
                        <i class="fas fa-plus" aria-hidden="true"></i> Add another mover
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== 4-IN-A-ROW COMPARISON CARDS ========== --}}
    <section class="cmp-matrix-sec" id="cmpMatrixSection">
        <div class="container">
            <p class="cmp-min-hint" id="cmpEmptyPrompt">Choose at least 2 moving companies above to see their side-by-side comparison cards.</p>

            <div class="d-none" id="comparisonTableContainer">
                <div class="cmp-results-bar">
                    <div>
                        <p class="cmp-kicker">Side-by-Side Comparison</p>
                        <h2 id="cmpResultsTitle">Comparing 2 Moving Companies</h2>
                    </div>
                    <button type="button" class="cmp-clear-link" onclick="resetAllSlots()">
                        <i class="fas fa-rotate-left" aria-hidden="true"></i> Clear all
                    </button>
                </div>

                <div class="cmp-cards-grid" id="comparisonCardsGrid"></div>
            </div>
        </div>
    </section>

    {{-- ========== COMPARISON GUIDE (simple) ========== --}}
    <section class="cmp-guide-sec" id="comparison-guide">
        <div class="container">
            <header class="cmp-guide-hero">
                <p class="cmp-kicker">Comparison Guide</p>
                <h2>How to Compare Moving Companies the Right Way</h2>
                <p>Relocating your household, apartment, or business is a major project. Use this step-by-step guide to vet licenses, decode estimates, spot red flags, and compare quotes with confidence.</p>
            </header>

            {{-- 01 Licensing — 3 text columns --}}
            <article class="cg" id="guide-licensing">
                <header class="cg-head">
                    <span class="cg-num">01</span>
                    <div>
                        <p class="cg-eye">Licensing &amp; FMCSA</p>
                        <h3>Vetting licensing and insurance</h3>
                        <p class="cg-lead">Never hire an unlicensed team — no matter how good the quote looks. Interstate and local moves follow different rules.</p>
                    </div>
                </header>
                <div class="cg-cols3">
                    <div class="cg-col">
                        <h4>Interstate</h4>
                        <p>Needs FMCSA authority, a <strong>USDOT</strong> number, and an <strong>MC</strong> number. Verify on the FMCSA safety portal before you book.</p>
                    </div>
                    <div class="cg-col">
                        <h4>Intrastate</h4>
                        <p>Local moves follow state DOT / PUC rules — from special permits to basic business registration. Always confirm local licensing.</p>
                    </div>
                    <div class="cg-col">
                        <h4>Insurance</h4>
                        <p><strong>Released Value</strong> (~$0.60/lb) is free. <strong>Full Value</strong> covers replacement — get clear written terms before moving day.</p>
                    </div>
                </div>
            </article>

            {{-- 02 Estimates — 3 plain columns --}}
            <article class="cg" id="guide-estimates">
                <header class="cg-head">
                    <span class="cg-num">02</span>
                    <div>
                        <p class="cg-eye">Estimate Types</p>
                        <h3>Know what your quote really means</h3>
                        <p class="cg-lead">Three estimate styles. Pick the wrong one and the price can jump on delivery day.</p>
                    </div>
                </header>
                <div class="cg-cols3">
                    <div class="cg-col">
                        <h4>Non-Binding</h4>
                        <p>Projected from estimated weight. Final cost can change. By federal rules, movers can’t demand more than 110% at delivery.</p>
                    </div>
                    <div class="cg-col">
                        <h4>Binding</h4>
                        <p>Firm total from your walkthrough inventory. Stays fixed unless you add items and get a new written estimate.</p>
                    </div>
                    <div class="cg-col is-accent">
                        <h4>Not-to-Exceed</h4>
                        <p>Sets a ceiling. Weigh less → pay less. Weigh more → you still don’t go above the cap. Most customer-friendly option.</p>
                    </div>
                </div>
            </article>

            {{-- 03 Services — numbered row --}}
            <article class="cg" id="guide-services">
                <header class="cg-head">
                    <span class="cg-num">03</span>
                    <div>
                        <p class="cg-eye">Service Models</p>
                        <h3>Match the move style to your life</h3>
                    </div>
                </header>
                <div class="cg-steps">
                    <div class="cg-step">
                        <span>01</span>
                        <h4>Full-Service</h4>
                        <p>Crew packs, loads, hauls, unloads, and reassembles. Lowest stress for busy families.</p>
                    </div>
                    <div class="cg-step">
                        <span>02</span>
                        <h4>Self-Service</h4>
                        <p>You rent the truck and handle labor (or hire labor-only). Lowest cost, most effort.</p>
                    </div>
                    <div class="cg-step">
                        <span>03</span>
                        <h4>Container</h4>
                        <p>Load a portable unit at home; the company hauls it. Flexible timing and mid-move storage.</p>
                    </div>
                </div>
            </article>

            {{-- 04 Red flags — open numbered list --}}
            <article class="cg" id="guide-red-flags">
                <header class="cg-head">
                    <span class="cg-num">04</span>
                    <div>
                        <p class="cg-eye">Spotting Red Flags</p>
                        <h3>Walk away if you see these</h3>
                        <p class="cg-lead">FMCSA logs thousands of complaints about operators who hold goods or demand cash on delivery.</p>
                    </div>
                </header>
                <ol class="cg-flags">
                    <li>
                        <em>01</em>
                        <div>
                            <strong>No survey</strong>
                            <p>Quotes based only on square footage rarely stick on moving day.</p>
                        </div>
                    </li>
                    <li>
                        <em>02</em>
                        <div>
                            <strong>Big cash deposit</strong>
                            <p>Reputable movers bill on delivery — not large cash upfront.</p>
                        </div>
                    </li>
                    <li>
                        <em>03</em>
                        <div>
                            <strong>Unmarked truck</strong>
                            <p>Professional crews arrive in branded vehicles and uniforms.</p>
                        </div>
                    </li>
                    <li>
                        <em>04</em>
                        <div>
                            <strong>Generic greeting</strong>
                            <p>Answers like “Movers” instead of the company name often signal a broker desk.</p>
                        </div>
                    </li>
                </ol>
            </article>

            {{-- 05 Costs — clean table --}}
            <article class="cg" id="guide-costs">
                <header class="cg-head">
                    <span class="cg-num">05</span>
                    <div>
                        <p class="cg-eye">Average Moving Costs</p>
                        <h3>Typical price ranges</h3>
                        <p class="cg-lead">National averages — use them to spot quotes that are realistic or suspiciously cheap.</p>
                    </div>
                </header>
                <div class="cg-table-wrap">
                    <table class="cmp-cost-tbl">
                        <thead>
                            <tr>
                                <th>Home Size</th>
                                <th>Local (&lt; 100 mi)</th>
                                <th>Long-Distance (1,000+ mi)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1 Bedroom</td>
                                <td>$300 – $600</td>
                                <td>$1,500 – $3,200</td>
                            </tr>
                            <tr>
                                <td>2–3 Bedroom</td>
                                <td>$800 – $1,600</td>
                                <td>$3,500 – $6,500</td>
                            </tr>
                            <tr>
                                <td>4+ Bedroom</td>
                                <td>$1,800 – $3,500</td>
                                <td>$6,000 – $10,500+</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="cg-note">Extra factors: summer peak · stairs / long-carry · pianos &amp; specialty items</p>
            </article>

            {{-- 06 Questions — 2-col numbered list --}}
            <article class="cg" id="guide-questions">
                <header class="cg-head">
                    <span class="cg-num">06</span>
                    <div>
                        <p class="cg-eye">Questions to Ask</p>
                        <h3>Your pre-hire interview</h3>
                        <p class="cg-lead">Ask every mover the same list, then compare answers side by side.</p>
                    </div>
                </header>
                <ol class="cg-qs">
                    <li><em>01</em> Licensed carrier or broker who outsources crews?</li>
                    <li><em>02</em> USDOT and MC registration numbers?</li>
                    <li><em>03</em> Binding, non-binding, or not-to-exceed quote?</li>
                    <li><em>04</em> What’s included in valuation — and full-value cost?</li>
                    <li><em>05</em> Fees for stairs, long carries, elevators, shuttles?</li>
                    <li><em>06</em> Delivery window — and late-delivery penalties?</li>
                    <li><em>07</em> Employees or subcontracted labor?</li>
                    <li><em>08</em> Payment methods and cancellation policy?</li>
                    <li><em>09</em> Fuel or travel fees outside this estimate?</li>
                    <li><em>10</em> How damage claims get resolved?</li>
                </ol>
            </article>
        </div>
    </section>

    {{-- ========== FAQs ========== --}}
    <section class="cmp-faq-sec" id="compare-faqs">
        <div class="container">
            <header class="cmp-guide-hero">
                <p class="cmp-kicker">FAQs</p>
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers before you request quotes or book a mover.</p>
            </header>

            <div class="cmp-faq-list">
                <details class="cmp-faq-item" open>
                    <summary>
                        <span class="cmp-faq-num">01</span>
                        <span class="cmp-faq-q">How do I compare moving company quotes effectively?</span>
                        <span class="cmp-faq-plus" aria-hidden="true"></span>
                    </summary>
                    <p>To compare quotes effectively, ensure all estimates are based on the same inventory list and service requirements. Request binding or binding-not-to-exceed estimates, verify the movers' USDOT and MC licensing numbers via the FMCSA, and read verified reviews detailing customer experiences.</p>
                </details>
                <details class="cmp-faq-item">
                    <summary>
                        <span class="cmp-faq-num">02</span>
                        <span class="cmp-faq-q">What is the difference between a binding and non-binding estimate?</span>
                        <span class="cmp-faq-plus" aria-hidden="true"></span>
                    </summary>
                    <p>A binding estimate guarantees the final price of the move based on the estimated inventory. A non-binding estimate is a general projection; the final cost is calculated based on the actual weight of the shipment and hours worked on moving day. A binding-not-to-exceed estimate ensures you pay no more than the quote, and less if your cargo weighs less.</p>
                </details>
                <details class="cmp-faq-item">
                    <summary>
                        <span class="cmp-faq-num">03</span>
                        <span class="cmp-faq-q">How can I verify if a moving company is licensed and insured?</span>
                        <span class="cmp-faq-plus" aria-hidden="true"></span>
                    </summary>
                    <p>All interstate movers must register with the Federal Motor Carrier Safety Administration (FMCSA) and hold an active USDOT number. You can verify licensing, insurance certificates, and safety records by inputting the USDOT number into the official FMCSA Mover Search Portal.</p>
                </details>
                <details class="cmp-faq-item">
                    <summary>
                        <span class="cmp-faq-num">04</span>
                        <span class="cmp-faq-q">What are common red flags when hiring a professional mover?</span>
                        <span class="cmp-faq-plus" aria-hidden="true"></span>
                    </summary>
                    <p>Common red flags include movers refusing to conduct a physical or virtual walk-through of your inventory, requesting a large cash deposit upfront, using unmarked rental trucks, lack of a physical office address, and failing to provide the federal "Your Rights and Responsibilities When You Move" booklet.</p>
                </details>
                <details class="cmp-faq-item">
                    <summary>
                        <span class="cmp-faq-num">05</span>
                        <span class="cmp-faq-q">Do moving companies charge extra fees for stairs or long carries?</span>
                        <span class="cmp-faq-plus" aria-hidden="true"></span>
                    </summary>
                    <p>Yes, many moving companies charge additional fees for access obstacles, such as climbing multiple flights of stairs (flight fees), carrying items a long distance from the truck to the door (long-carry fees), elevator reservations, or using a smaller shuttle truck for narrow driveways.</p>
                </details>
            </div>
        </div>
    </section>


</div>
@endsection

@section('custom_scripts')
<script>
    const allCompanies = {!! json_encode($companies) !!};
    let slotCount = 2;
    let selectedSlots = [null, null, null, null];

    function escHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }

    function buildStars(rating) {
        let html = '';
        const val = parseFloat(rating) || 0;
        for (let s = 1; s <= 5; s++) {
            if (val >= s) html += '<i class="fas fa-star text-warning"></i>';
            else if (val >= s - 0.5) html += '<i class="fas fa-star-half-alt text-warning"></i>';
            else html += '<i class="far fa-star text-secondary opacity-25"></i>';
        }
        return html;
    }

    function renderSelectBar() {
        const bar = document.getElementById('cmpSelectBar');
        const list = document.getElementById('cmpSelectList');
        const addBtn = document.getElementById('cmpAddMoreBtn');
        if (!list) return;
        if (bar) bar.dataset.slots = String(slotCount);

        let html = '';
        for (let i = 0; i < slotCount; i++) {
            const mover = selectedSlots[i];
            if (i === 1 && slotCount === 2) {
                html += '<span class="cmp-vs-circle" aria-hidden="true">VS</span>';
            }
            const iconHtml = mover
                ? (mover.logo
                    ? `<img width="72" height="72" title="${escHtml(mover.name)}" src="${escHtml(mover.logo)}" alt="${escHtml(mover.name)}">`
                    : `<span>${escHtml(mover.name.substring(0, 2).toUpperCase())}</span>`)
                : `<i class="fas fa-truck-moving" aria-hidden="true"></i>`;

            html += `
                <div class="cmp-dd-card ${mover ? 'is-picked' : ''}" id="cmp-dd-${i}">
                    <div class="cmp-dd-card-top">
                        <span class="cmp-dd-thumb">${iconHtml}</span>
                        <div class="cmp-dd-head-copy">
                            <label class="cmp-dd-label" for="cmp-input-${i}">Mover 0${i + 1}</label>
                            <small>${mover ? escHtml((mover.city ? mover.city + ', ' : '') + mover.state) : 'Select company'}</small>
                        </div>
                        ${i >= 2 ? `<button type="button" class="cmp-dd-remove-slot" onclick="removeMoverSlot(${i})" title="Remove slot" aria-label="Remove Mover ${i + 1}">&times;</button>` : ''}
                    </div>
                    <div class="cmp-dd-field">
                        <input
                            type="text"
                            id="cmp-input-${i}"
                            class="cmp-dd-input"
                            value="${mover ? escHtml(mover.name) : ''}"
                            placeholder="Choose a mover..."
                            autocomplete="off"
                            onfocus="openDropdown(${i})"
                            onclick="openDropdown(${i})"
                            oninput="filterDropdown(${i})"
                        >
                        ${mover
                            ? `<button type="button" class="cmp-dd-clear" onclick="clearSlot(${i})" aria-label="Clear Mover ${i + 1}"><i class="fas fa-times"></i></button>`
                            : `<i class="fas fa-chevron-down cmp-dd-caret" aria-hidden="true"></i>`
                        }
                        <div class="cmp-dropdown" id="cmp-results-${i}"></div>
                    </div>
                </div>
            `;
        }
        list.innerHTML = html;
        if (addBtn) addBtn.hidden = slotCount >= 4;
        if (typeof window.MoveSmothFitLogos === 'function') window.MoveSmothFitLogos(list);
    }

    function openDropdown(idx) {
        closeAllDropdowns();
        const input = document.getElementById(`cmp-input-${idx}`);
        if (input && selectedSlots[idx]) input.select();
        filterDropdown(idx, true);
    }

    function filterDropdown(idx, showAll = false) {
        const input = document.getElementById(`cmp-input-${idx}`);
        const dropdown = document.getElementById(`cmp-results-${idx}`);
        if (!input || !dropdown) return;

        const query = showAll ? '' : input.value.trim().toLowerCase();
        const takenIds = selectedSlots
            .map((m, i) => (m && i !== idx ? m.id : null))
            .filter(Boolean);

        const matches = allCompanies.filter(c => {
            if (takenIds.includes(c.id)) return false;
            if (!query) return true;
            const hay = `${c.name} ${c.city || ''} ${c.state || ''}`.toLowerCase();
            return hay.includes(query);
        }).slice(0, 15);

        dropdown.innerHTML = '';
        if (matches.length === 0) {
            dropdown.innerHTML = '<div class="p-3 text-muted small">No movers found.</div>';
        } else {
            matches.forEach(mover => {
                const item = document.createElement('div');
                item.className = 'cmp-drop-item';
                item.innerHTML = `
                    <div>
                        <div class="cmp-drop-name">${escHtml(mover.name)}</div>
                        <div class="cmp-drop-meta">${escHtml(mover.city ? mover.city + ', ' : '')}${escHtml(mover.state)}</div>
                    </div>
                    <span class="cmp-drop-rate"><i class="fas fa-star"></i> ${escHtml(mover.rating)}</span>
                `;
                item.onmousedown = (e) => {
                    e.preventDefault();
                    pickMover(idx, mover);
                };
                dropdown.appendChild(item);
            });
        }
        dropdown.style.display = 'block';
    }

    function closeAllDropdowns() {
        for (let i = 0; i < 4; i++) {
            const d = document.getElementById(`cmp-results-${i}`);
            if (d) d.style.display = 'none';
        }
    }

    document.addEventListener('click', function(e) {
        if (e.target.closest('.cmp-dd-field') || e.target.closest('.cmp-dropdown') || e.target.closest('.cmp-add-more')) {
            return;
        }
        closeAllDropdowns();
    });

    function pickMover(idx, mover) {
        selectedSlots[idx] = mover;
        closeAllDropdowns();
        renderSelectBar();
        updateComparisonTable();
    }

    function clearSlot(idx) {
        selectedSlots[idx] = null;
        renderSelectBar();
        updateComparisonTable();
    }

    function addMoverSlot() {
        if (slotCount >= 4) return;
        slotCount++;
        renderSelectBar();
        // Defer open so the Add button's click doesn't immediately close the new dropdown
        const newIdx = slotCount - 1;
        setTimeout(function () {
            const nextInput = document.getElementById(`cmp-input-${newIdx}`);
            if (!nextInput) return;
            nextInput.focus();
            openDropdown(newIdx);
        }, 10);
    }

    function removeMoverSlot(idx) {
        selectedSlots.splice(idx, 1);
        selectedSlots.push(null);
        slotCount = Math.max(2, slotCount - 1);
        renderSelectBar();
        updateComparisonTable();
    }

    function resetAllSlots() {
        selectedSlots = [null, null, null, null];
        slotCount = 2;
        renderSelectBar();
        updateComparisonTable();
    }

    function updateComparisonTable() {
        const container = document.getElementById('comparisonTableContainer');
        const grid = document.getElementById('comparisonCardsGrid');
        const emptyPrompt = document.getElementById('cmpEmptyPrompt');
        const resultsTitle = document.getElementById('cmpResultsTitle');

        const active = selectedSlots
            .slice(0, slotCount)
            .map((mover, slotIndex) => ({ mover, slotIndex }))
            .filter(item => item.mover !== null);

        if (active.length < 2) {
            container.classList.add('d-none');
            if (emptyPrompt) emptyPrompt.classList.remove('d-none');
            if (grid) grid.innerHTML = '';
            return;
        }

        if (emptyPrompt) emptyPrompt.classList.add('d-none');
        container.classList.remove('d-none');
        if (resultsTitle) resultsTitle.textContent = `Comparing ${active.length} Moving Companies`;

        const maxRating = Math.max(...active.map(item => parseFloat(item.mover.rating) || 0));

        grid.dataset.cols = String(active.length);
        grid.innerHTML = active.map(({ mover, slotIndex }) => {
            const ratingNum = parseFloat(mover.rating) || 0;
            const isTop = maxRating > 0 && ratingNum === maxRating;
            const loc = `${mover.city ? mover.city + ', ' : ''}${mover.state || 'US'}`;
            const logoHtml = mover.logo
                ? `<img width="72" height="72" title="${escHtml(mover.name)}" src="${escHtml(mover.logo)}" alt="${escHtml(mover.name)}">`
                : `<span>${escHtml(mover.name.substring(0, 2).toUpperCase())}</span>`;

            const services = [
                { label: 'Local', active: mover.services.local },
                { label: 'Interstate', active: mover.services.long },
                { label: 'Commercial', active: mover.services.commercial },
                { label: 'Residential', active: mover.services.residential },
                { label: 'Packing', active: mover.services.packing },
                { label: 'Storage', active: mover.services.storage }
            ];
            const activeServices = services.filter(s => s.active);
            const profileUrl = '/mover/' + escHtml(mover.slug);
            const contactUrl = '/contact-mover/' + escHtml(mover.slug);
            const servicesHtml = activeServices.length > 0
                ? activeServices.map(srv => `<span class="cmp-m-tag"><i class="fas fa-check"></i> ${srv.label}</span>`).join('')
                : `<a href="${profileUrl}" class="cmp-m-tag is-link">View services →</a>`;

            let websiteUrl = mover.website ? mover.website.trim() : '';
            if (websiteUrl && websiteUrl !== '#' && !websiteUrl.startsWith('http://') && !websiteUrl.startsWith('https://')) {
                websiteUrl = 'https://' + websiteUrl;
            }
            const webRow = (websiteUrl && websiteUrl !== '#')
                ? `<div class="cmp-m-row"><dt>Website</dt><dd><a href="${escHtml(websiteUrl)}" target="_blank" rel="noopener">Visit <i class="fas fa-arrow-up-right-from-square"></i></a></dd></div>`
                : '';
            return `
                <article class="cmp-match-col ${isTop ? 'is-winner' : ''}">
                    <div class="cmp-m-head">
                        <div class="cmp-m-topbar">
                            ${isTop ? '<span class="cmp-m-winner"><i class="fas fa-award"></i> Top Rated</span>' : `<span class="cmp-m-slot">#0${slotIndex + 1}</span>`}
                            <button type="button" class="cmp-m-close" onclick="clearSlot(${slotIndex})" aria-label="Remove ${escHtml(mover.name)}" title="Remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="cmp-m-logo">${logoHtml}</div>
                        <h3 class="cmp-m-name">${escHtml(mover.name)}</h3>
                        <p class="cmp-m-loc"><i class="fas fa-location-dot" aria-hidden="true"></i> ${escHtml(loc)}</p>
                        <div class="cmp-m-rating-pill">
                            <b>${escHtml(mover.rating)}</b>
                            <span class="cmp-m-stars">${buildStars(mover.rating)}</span>
                            <em>(${mover.reviews_count})</em>
                        </div>
                    </div>

                    <dl class="cmp-m-list">
                        <div class="cmp-m-row">
                            <dt>USDOT</dt>
                            <dd><span class="cmp-m-usdot"><i class="fas fa-circle-check"></i> ${escHtml(mover.usdot)}</span></dd>
                        </div>
                        ${webRow}
                        <div class="cmp-m-row cmp-m-row-srv">
                            <dt>Services</dt>
                            <dd><div class="cmp-m-tags">${servicesHtml}</div></dd>
                        </div>
                    </dl>

                    <div class="cmp-m-foot">
                        <a href="${contactUrl}" class="cmp-btn-quote">Get Free Quote <i class="fas fa-arrow-right"></i></a>
                        <a href="${profileUrl}" class="cmp-m-profile">View ${escHtml(mover.name)} profile</a>
                    </div>
                </article>
            `;
        }).join('');
        if (typeof window.MoveSmothFitLogos === 'function') window.MoveSmothFitLogos(grid);
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderSelectBar();
    });
</script>

@endsection
