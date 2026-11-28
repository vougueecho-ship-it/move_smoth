@extends('layouts.master')

@section('title', 'Compare Best Moving Companies | Free Moving Quotes')
@section('meta_description', 'Compare licensed local and long-distance moving companies. Check ratings, reviews, USDOT registrations, phone numbers, and request quotes instantly.')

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
    "name": "Move Smooth Mover Comparison Tool",
    "url": "{{ url()->current() }}",
    "applicationCategory": "BusinessApplication",
    "operatingSystem": "All",
    "description": "Interactive moving company comparison tool to evaluate rates, ratings, and services of over 1,000 licensed movers in the US."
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
<link href="{{ asset('css/pages/compare_movers.css') }}?v=cmp14" rel="stylesheet">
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

    {{-- ========== INTERACTIVE CHAPTER GUIDE ========== --}}
    <section class="cmp-guide-sec" id="comparison-guide">
        <div class="container">
            <header class="cmp-sec-head">
                <p class="cmp-kicker">Comparison Guide</p>
                <h2>How to Compare Moving Companies the Right Way</h2>
                <p>Relocating your household, apartment, or business is a major project. Use this step-by-step guide to vet licenses, decode estimates, spot red flags, and compare quotes with confidence.</p>
            </header>

            <div class="cmp-guide-shell" id="cmpGuideShell">
                <nav class="cmp-chapter-nav" role="tablist" aria-label="Comparison guide chapters">
                    <button type="button" class="cmp-chapter-btn is-active" data-ch-tab="0" role="tab" aria-selected="true"><span>01</span> Licensing &amp; FMCSA</button>
                    <button type="button" class="cmp-chapter-btn" data-ch-tab="1" role="tab" aria-selected="false"><span>02</span> Estimate Types</button>
                    <button type="button" class="cmp-chapter-btn" data-ch-tab="2" role="tab" aria-selected="false"><span>03</span> Service Models</button>
                    <button type="button" class="cmp-chapter-btn" data-ch-tab="3" role="tab" aria-selected="false"><span>04</span> Spotting Red Flags</button>
                    <button type="button" class="cmp-chapter-btn" data-ch-tab="4" role="tab" aria-selected="false"><span>05</span> Average Moving Costs</button>
                    <button type="button" class="cmp-chapter-btn" data-ch-tab="5" role="tab" aria-selected="false"><span>06</span> 10 Questions to Ask</button>
                </nav>

                <div class="cmp-chapter-stage">
                    <article class="cmp-chapter-panel is-active" data-ch-panel="0">
                        <h3>1. Vetting Licensing and Insurance (USDOT &amp; FMCSA Requirements)</h3>
                        <p>Licensing and regulatory compliance represent the absolute baseline of security when selecting a relocation partner. You should never hire an unlicensed team, regardless of how attractive their pricing quote seems. Interstate moves (crossing state lines) and local intrastate moves (within the same state borders) operate under distinct federal and local jurisdictions.</p>
                        <ul>
                            <li><strong>Interstate Moving Regulations:</strong> Any company crossing state lines must hold active operational authority granted by the <strong>Federal Motor Carrier Safety Administration (FMCSA)</strong>. They are required to have a registered <strong>USDOT Number</strong> and a valid <strong>MC (Motor Carrier) Number</strong>. You can verify a company's registration history, operating status, and safety history by checking their USDOT number on the official FMCSA safety portal.</li>
                            <li><strong>Intrastate Moving Regulations:</strong> Local moves are regulated by state-specific agencies, such as a state Department of Transportation, Public Utilities Commission, or consumer protection bureau. Licensing requirements range from specific state permits to simple business registration. Make sure you check local authority licenses for same-city moving services.</li>
                            <li><strong>Insurance Coverages:</strong> Standard consumer protection mandates two types of cargo protection. The standard plan is <strong>Released Value Protection</strong>, which is free and covers cargo at a minimal rate (typically $0.60 per pound per item). The premium option is <strong>Full Value Protection</strong>, which holds the mover liable for the replacement value of lost or broken items. Ensure your provider offers clear terms for these coverages.</li>
                        </ul>
                    </article>

                    <article class="cmp-chapter-panel" data-ch-panel="1">
                        <h3>2. Understanding Moving Estimates: Binding, Non-Binding, and Binding-Not-to-Exceed</h3>
                        <p>When you receive quotes from multiple companies, the estimates will fall under three standard categories. Understanding the legal difference between them protects you from unexpected price hikes when the truck arrives at your new home.</p>
                        <p>A <strong>Non-Binding Estimate</strong> is a preliminary cost estimate based on the projected weight of your shipment and any ancillary services requested. It is not a contract, and the final price can be higher or lower depending on the actual weight of the shipment on moving day. By federal law, movers cannot demand more than 110% of the non-binding estimate at delivery, but they can bill you for the remaining balance later.</p>
                        <p>A <strong>Binding Estimate</strong> is a firm agreement that guarantees the total moving cost based on the exact inventory list compiled during the walkthrough. If you add items on moving day, the company can write a new estimate, but otherwise, the price cannot change. This is ideal for fixed budgeting.</p>
                        <p>A <strong>Binding-Not-to-Exceed Estimate</strong> (sometimes called a guaranteed price plan) represents the most consumer-friendly option. It sets a maximum ceiling price for the relocation based on your inventory. If your shipment weighs less than estimated, you pay a lower amount, but if it weighs more, you do not pay extra.</p>
                    </article>

                    <article class="cmp-chapter-panel" data-ch-panel="2">
                        <h3>3. Service Type Analysis: Full-Service vs. Self-Service vs. Container Shipping</h3>
                        <p>Choosing the correct logistics framework depends on your budget, timeframe, and physical capacity. Vetting service models helps align expectation with reality:</p>
                        <ul>
                            <li><strong>Full-Service Movers:</strong> The company handles the heavy lifting, packing, loading, transport, unloading, and furniture assembly. This is the most stress-free option, ideal for families and busy professionals.</li>
                            <li><strong>Self-Service / Rental Trucks:</strong> You rent a moving truck (e.g. U-Haul) and handle the loading, driving, and unloading yourself, or hire labor-only crews. This is highly budget-friendly but requires significant labor and risk management.</li>
                            <li><strong>Container Moving:</strong> You rent portable storage containers (like PODS or U-Pack) that are dropped off at your house. You load them, and the container company transports them to your destination. This provides flexible timelines and intermediate storage.</li>
                        </ul>
                    </article>

                    <article class="cmp-chapter-panel" data-ch-panel="3">
                        <h3>4. Spotting Rogue Movers and Red Flags</h3>
                        <p>The FMCSA receives thousands of consumer complaints yearly regarding rogue operators who hold goods hostage or demand cash to release cargo. Watch out for these standard warnings during the comparison process:</p>
                        <ul>
                            <li><strong>No Physical Survey:</strong> Refusing to perform a virtual or physical inspection of your inventory before giving a binding estimate is a major warning sign. Online quotes given solely based on square footage are rarely binding.</li>
                            <li><strong>High Upfront Deposits:</strong> Reputable moving companies do not demand large cash deposits before the move. Payments are usually made upon delivery or split with standard credit card systems.</li>
                            <li><strong>Unmarked Rental Trucks:</strong> Vetted professional movers arrive in clean, branded company vehicles. If a crew shows up in a generic rented truck without uniform, double-check their credentials.</li>
                            <li><strong>Generic Phone Greetings:</strong> When calling, listen for generic answers like "Movers" instead of the registered company name. Professional agencies use consistent branding.</li>
                        </ul>
                    </article>

                    <article class="cmp-chapter-panel" data-ch-panel="4">
                        <h3>5. Moving Cost Factors &amp; Average Distance Pricing Structure</h3>
                        <p>Understanding standard cost averages helps evaluate if a received quote is realistic or suspiciously cheap. The table below represents estimated national average pricing categories:</p>
                        <table class="cmp-cost-tbl">
                            <thead>
                                <tr>
                                    <th>Home Size</th>
                                    <th>Local Move (Under 100 Miles)</th>
                                    <th>Long-Distance Move (1,000+ Miles)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1 Bedroom Apartment</td>
                                    <td>$300 – $600</td>
                                    <td>$1,500 – $3,200</td>
                                </tr>
                                <tr>
                                    <td>2–3 Bedroom House</td>
                                    <td>$800 – $1,600</td>
                                    <td>$3,500 – $6,500</td>
                                </tr>
                                <tr>
                                    <td>4+ Bedroom House</td>
                                    <td>$1,800 – $3,500</td>
                                    <td>$6,000 – $10,500+</td>
                                </tr>
                            </tbody>
                        </table>
                        <p>Additional cost variables include time of year (summer peak season represents higher demand), accessibility factors (walk-up stairs, long-carry distances), special item handling (pianos, pool tables), and packing material supply costs.</p>
                    </article>

                    <article class="cmp-chapter-panel" data-ch-panel="5">
                        <h3>6. 10 Questions to Ask Before Hiring a Moving Company</h3>
                        <p>Ensure you conduct a final interview with your selected relocation provider using these questions:</p>
                        <ol>
                            <li>Are you a licensed moving carrier or an independent broker? (Brokers do not own trucks; they outsource to local crews).</li>
                            <li>What is your USDOT number and MC registration number?</li>
                            <li>Is the quote you provided binding, non-binding, or binding-not-to-exceed?</li>
                            <li>What standard valuation coverage is included, and how much does it cost to upgrade to full value protection?</li>
                            <li>Do you charge extra for stairs, long carries, elevator access, or narrow street shuttle services?</li>
                            <li>What is your delivery timeframe window, and what are the penalties if my cargo arrives late?</li>
                            <li>Do you use sub-contracted labor, or are all crew members direct, background-checked employees?</li>
                            <li>What payment methods do you accept, and what is your deposit and cancellation policy?</li>
                            <li>Are there any potential fuel surcharges or travel fees not written in this estimate?</li>
                            <li>How do you handle dispute resolution and damage claims?</li>
                        </ol>
                    </article>

                    <div class="cmp-chapter-foot">
                        <button type="button" class="cmp-ch-pager" id="cmpChPrev"><i class="fas fa-arrow-left" aria-hidden="true"></i> Previous</button>
                        <button type="button" class="cmp-ch-pager" id="cmpChNext">Next chapter <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== FAQs ========== --}}
    <section class="cmp-faq-sec" id="compare-faqs">
        <div class="container">
            <header class="cmp-sec-head">
                <p class="cmp-kicker">FAQs</p>
                <h2>Frequently Asked Questions</h2>
            </header>

            <div class="cmp-faq-grid">
                <details class="cmp-faq-item" open>
                    <summary>
                        <span class="cmp-faq-num">01</span>
                        <span class="cmp-faq-q">How do I compare moving company quotes effectively?</span>
                        <span class="cmp-faq-plus" aria-hidden="true"></span>
                    </summary>
                    <p>To compare quotes effectively, ensure all estimates are based on the same inventory list and service requirements. Request binding or binding-not-to-exceed estimates, verify the movers' USDOT and MC licensing numbers via the FMCSA, and read verified reviews detailing customer experiences.</p>
                </details>

                <details class="cmp-faq-item" open>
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
                    ? `<img src="${escHtml(mover.logo)}" alt="${escHtml(mover.name)}">`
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
        if (typeof window.MoveSmoothFitLogos === 'function') window.MoveSmoothFitLogos(list);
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
                ? `<img src="${escHtml(mover.logo)}" alt="${escHtml(mover.name)}">`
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
            const servicesHtml = activeServices.length > 0
                ? activeServices.map(srv => `<span class="cmp-m-tag"><i class="fas fa-check"></i> ${srv.label}</span>`).join('')
                : `<a href="/mover/${escHtml(mover.slug)}" class="cmp-m-tag is-link">View services →</a>`;

            let websiteUrl = mover.website ? mover.website.trim() : '';
            if (websiteUrl && websiteUrl !== '#' && !websiteUrl.startsWith('http://') && !websiteUrl.startsWith('https://')) {
                websiteUrl = 'https://' + websiteUrl;
            }
            const webRow = (websiteUrl && websiteUrl !== '#')
                ? `<div class="cmp-m-row"><dt>Website</dt><dd><a href="${escHtml(websiteUrl)}" target="_blank" rel="noopener">Visit <i class="fas fa-arrow-up-right-from-square"></i></a></dd></div>`
                : '';
            const phoneVal = mover.phone && mover.phone !== 'N/A'
                ? `<a href="tel:${escHtml(mover.phone)}">${escHtml(mover.phone)}</a>`
                : '<span class="text-muted">Not listed</span>';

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
                        <div class="cmp-m-row">
                            <dt>Phone</dt>
                            <dd>${phoneVal}</dd>
                        </div>
                        ${webRow}
                        <div class="cmp-m-row cmp-m-row-srv">
                            <dt>Services</dt>
                            <dd><div class="cmp-m-tags">${servicesHtml}</div></dd>
                        </div>
                    </dl>

                    <div class="cmp-m-foot">
                        <a href="/contact-mover/${escHtml(mover.slug)}" class="cmp-btn-quote">Get Free Quote <i class="fas fa-arrow-right"></i></a>
                        <a href="/mover/${escHtml(mover.slug)}" class="cmp-m-profile">View Profile</a>
                    </div>
                </article>
            `;
        }).join('');
        if (typeof window.MoveSmoothFitLogos === 'function') window.MoveSmoothFitLogos(grid);
    }

    // Initialize dropdown bar + chapter guide switcher
    document.addEventListener('DOMContentLoaded', function() {
        renderSelectBar();
        const shell = document.getElementById('cmpGuideShell');
        if (!shell) return;
        const tabs = Array.from(shell.querySelectorAll('[data-ch-tab]'));
        const panels = Array.from(shell.querySelectorAll('[data-ch-panel]'));
        const prev = document.getElementById('cmpChPrev');
        const next = document.getElementById('cmpChNext');
        let idx = 0;

        function setChapter(n) {
            idx = (n + tabs.length) % tabs.length;
            tabs.forEach((t, i) => {
                const on = i === idx;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            panels.forEach((p, i) => p.classList.toggle('is-active', i === idx));
        }

        tabs.forEach((t, i) => t.addEventListener('click', () => setChapter(i)));
        if (prev) prev.addEventListener('click', () => setChapter(idx - 1));
        if (next) next.addEventListener('click', () => setChapter(idx + 1));
    });
</script>
@endsection
