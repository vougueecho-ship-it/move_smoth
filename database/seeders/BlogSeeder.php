<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogFaq;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('is_admin', true)->value('id') ?? User::value('id') ?? 1;

        $categoryMap = [
            'moving-costs' => 'Moving Costs',
            'moving-tips' => 'Moving Tips',
            'packing-guides' => 'Packing Guides',
            'long-distance' => 'Long Distance',
            'checklist-planning' => 'Checklist & Planning',
        ];

        $categories = [];
        foreach ($categoryMap as $slug => $name) {
            $categories[$slug] = BlogCategory::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        $articles = [
            [
                'category' => 'moving-costs',
                'title' => 'How Much Does It Cost to Move in 2026? Complete Local & Long-Distance Breakdown',
                'slug' => 'how-much-does-it-cost-to-move',
                'meta_title' => 'How Much Does It Cost to Move in 2026? | Move Smooth',
                'meta_description' => 'See average local and long-distance moving costs in 2026 by home size, mileage, and add-on services, plus practical ways to save on your relocation.',
                'meta_keywords' => 'moving cost 2026, average moving cost, local movers hourly rate, long distance moving cost',
                'featured_image' => 'images/ms-hero-movers.jpg',
                'published_at' => now()->subDays(2),
                'content' => <<<'HTML'
<p>Budgeting for a move is much easier once you understand how licensed moving companies price local versus interstate relocations. In 2026, most U.S. households spend between <strong>$450 and $1,800 for a local move</strong> and between <strong>$2,200 and $6,800 for a long-distance move</strong>.</p>

<h2>Average Local Moving Costs (Under 100 Miles)</h2>
<p>Local moves within the same metro area are billed hourly based on crew size and truck capacity. Standard rates for a licensed 2-mover crew and truck average <strong>$100 to $180 per hour</strong>, with a 2- to 3-hour minimum.</p>
<table>
    <thead>
        <tr>
            <th>Home Size</th>
            <th>Recommended Crew</th>
            <th>Estimated Time</th>
            <th>Average Cost</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Studio / 1-Bedroom Apartment</strong></td>
            <td>2 Movers</td>
            <td>2–4 hours</td>
            <td><strong>$350 – $650</strong></td>
        </tr>
        <tr>
            <td><strong>2-Bedroom Home or Apartment</strong></td>
            <td>3 Movers</td>
            <td>4–6 hours</td>
            <td><strong>$700 – $1,250</strong></td>
        </tr>
        <tr>
            <td><strong>3-Bedroom House</strong></td>
            <td>3–4 Movers</td>
            <td>6–8 hours</td>
            <td><strong>$1,150 – $1,950</strong></td>
        </tr>
        <tr>
            <td><strong>4+ Bedroom Residence</strong></td>
            <td>4+ Movers</td>
            <td>8–10+ hours</td>
            <td><strong>$1,850 – $3,200+</strong></td>
        </tr>
    </tbody>
</table>

<h2>Average Long-Distance Moving Costs (Interstate)</h2>
<p>Crossing state lines changes the pricing formula entirely. FMCSA-regulated interstate carriers calculate rates primarily on <strong>total shipment weight (or cubic feet)</strong> and <strong>door-to-door mileage</strong>, plus seasonal demand.</p>
<table>
    <thead>
        <tr>
            <th>Home Size</th>
            <th>Estimated Shipment Weight</th>
            <th>Typical Mileage Range</th>
            <th>Average Interstate Cost</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>1-Bedroom Apartment</strong></td>
            <td>2,500 – 3,500 lbs</td>
            <td>500 – 1,500+ miles</td>
            <td><strong>$1,600 – $3,300</strong></td>
        </tr>
        <tr>
            <td><strong>2-Bedroom Home</strong></td>
            <td>5,000 – 6,500 lbs</td>
            <td>500 – 1,500+ miles</td>
            <td><strong>$2,900 – $5,400</strong></td>
        </tr>
        <tr>
            <td><strong>3-Bedroom House</strong></td>
            <td>7,500 – 9,500 lbs</td>
            <td>500 – 1,500+ miles</td>
            <td><strong>$4,200 – $7,400</strong></td>
        </tr>
        <tr>
            <td><strong>4+ Bedroom Residence</strong></td>
            <td>10,000 – 14,000+ lbs</td>
            <td>500 – 1,500+ miles</td>
            <td><strong>$6,500 – $10,800+</strong></td>
        </tr>
    </tbody>
</table>

<h2>5 Smart Ways to Lower Your Moving Bill</h2>
<ol>
    <li><strong>Declutter before your inventory walkthrough:</strong> Less weight and fewer boxes directly cut both hourly labor and interstate weight charges.</li>
    <li><strong>Book mid-week (Tuesday–Thursday):</strong> Weekend and month-end dates carry peak surcharges.</li>
    <li><strong>Compare at least 3 binding quotes:</strong> Always compare written Binding or Binding-Not-to-Exceed estimates from FMCSA-verified carriers.</li>
    <li><strong>Pack non-fragile items yourself:</strong> Save full-service packing for kitchens, artwork, and delicate electronics.</li>
    <li><strong>Reserve elevators and loading zones early:</strong> Avoiding long-carry and waiting-time fees can easily save $150–$400.</li>
</ol>
HTML,
            ],
            [
                'category' => 'moving-tips',
                'title' => 'How to Get Accurate Moving Quotes and Avoid Being Overcharged',
                'slug' => 'how-to-get-accurate-moving-quotes-and-avoid-being-overcharged',
                'meta_title' => 'How to Get Accurate Moving Quotes & Avoid Hidden Fees | Move Smooth',
                'meta_description' => 'Learn the difference between binding and non-binding moving quotes, how to verify USDOT credentials, and which red flags signal hidden fees.',
                'meta_keywords' => 'accurate moving quotes, binding moving estimate, avoid moving scams, USDOT verification',
                'featured_image' => 'images/compare-movers-vector.jpg',
                'published_at' => now()->subDays(5),
                'content' => <<<'HTML'
<p>Nothing ruins moving day faster than a final bill that doubles the original phone estimate. Getting an accurate moving quote comes down to giving every carrier the exact same inventory list and knowing which estimate type protects your budget.</p>

<h2>Binding vs. Non-Binding Estimates Explained</h2>
<p>Before signing any moving contract, confirm which of these three federal estimate categories your carrier is offering:</p>
<ul>
    <li><strong>Binding Estimate:</strong> Locks in a guaranteed flat price based on your listed inventory. As long as you do not add extra items or services, the price stays fixed.</li>
    <li><strong>Binding-Not-to-Exceed Estimate:</strong> The gold standard for consumers—if your shipment weighs less than projected, you pay less; if it weighs more, your price is capped at the written quote.</li>
    <li><strong>Non-Binding Estimate:</strong> A rough projection only. Your final bill can increase significantly once the truck is weighed.</li>
</ul>

<h2>Red Flags That Signal Hidden Moving Fees</h2>
<ul>
    <li><strong>No virtual or in-home survey:</strong> Reputable movers inspect your inventory via video or in person before quoting a 2+ bedroom home.</li>
    <li><strong>Large upfront cash deposits:</strong> Licensed carriers rarely demand more than 10–20% upfront, and accept credit cards.</li>
    <li><strong>Missing USDOT or MC number:</strong> Always verify active interstate authority on the FMCSA database before booking.</li>
</ul>

<h2>What to Ask Before Signing</h2>
<p>Confirm in writing whether stairs, long-carry distances (over 75 feet), elevator wait times, bulky items, and basic valuation protection are already included in your written estimate.</p>
HTML,
            ],
            [
                'category' => 'checklist-planning',
                'title' => 'The Ultimate 8-Week Moving Checklist: Week-by-Week Relocation Timeline',
                'slug' => 'ultimate-8-week-moving-checklist',
                'meta_title' => 'Ultimate 8-Week Moving Checklist & Timeline | Move Smooth',
                'meta_description' => 'Stay organized from 8 weeks out to moving day with our week-by-week moving checklist covering quotes, packing, utilities, and address changes.',
                'meta_keywords' => 'moving checklist, 8 week moving timeline, relocation planner, moving day guide',
                'featured_image' => 'images/about-story.jpg',
                'published_at' => now()->subDays(8),
                'content' => <<<'HTML'
<p>A stress-free move is built on pacing. Breaking your relocation into weekly milestones prevents last-minute packing chaos and helps you lock in better rates with top-rated movers.</p>

<h2>Weeks 8–6: Research, Declutter &amp; Book Movers</h2>
<ul>
    <li>Sort every room into Keep, Donate, Sell, and Toss piles.</li>
    <li>Request 3 written moving estimates and verify each carrier’s USDOT license.</li>
    <li>Lock in your moving date—especially if relocating between May and September.</li>
</ul>

<h2>Weeks 5–3: Supplies, Packing &amp; Paperwork</h2>
<ul>
    <li>Order double-walled moving boxes, packing paper, heavy tape, and color-coded room labels.</li>
    <li>Pack off-season clothing, books, guest rooms, and decor first.</li>
    <li>Submit your USPS mail forwarding request and schedule utility transfers (electricity, gas, water, internet).</li>
</ul>

<h2>Weeks 2–1: Final Confirmations &amp; Essentials Box</h2>
<ul>
    <li>Confirm arrival windows, building COI certificates, and parking permits with your mover.</li>
    <li>Defrost refrigerators 24–48 hours before moving day.</li>
    <li>Pack a dedicated <strong>First-Night Essentials Box</strong> with chargers, toiletries, medications, basic tools, and important documents.</li>
</ul>
HTML,
            ],
            [
                'category' => 'packing-guides',
                'title' => 'How to Pack Fragile Items Like a Pro: Dishes, Glassware, TVs & Artwork',
                'slug' => 'how-to-pack-fragile-items-like-a-pro',
                'meta_title' => 'How to Pack Fragile Items for Moving | Move Smooth',
                'meta_description' => 'Protect dishes, stemware, flat-screen TVs, and framed mirrors during a move using professional packing techniques and box layering.',
                'meta_keywords' => 'how to pack fragile items, packing dishes for moving, pack tv for moving, moving packing tips',
                'featured_image' => 'images/resource-hero-vector.jpg',
                'published_at' => now()->subDays(12),
                'content' => <<<'HTML'
<p>Most moving-day damage happens inside poorly cushioned boxes rather than from drops. Professional packers rely on tight cushioning, vertical stacking, and reinforced dish-pack boxes so nothing shifts in transit.</p>

<h2>Plates &amp; Dishes: Always Pack Vertically</h2>
<p>Never stack dinner plates flat on top of each other—vertical vibration during truck transit cracks the bottom plates first. Wrap each plate individually in clean packing paper and stand them <strong>on their edges like vinyl records</strong> inside a cushioned dish-pack box.</p>

<h2>Glassware &amp; Stemware</h2>
<ul>
    <li>Stuff crumpled packing paper inside every glass before wrapping the exterior.</li>
    <li>Use corrugated cell dividers for wine glasses and crystal stemware.</li>
    <li>Fill all empty gaps at the top of the box so the lid does not cave in when stacked.</li>
</ul>

<h2>Flat-Screen TVs, Mirrors &amp; Framed Art</h2>
<p>Tape a protective cardboard corner guard on every corner, wrap in anti-static bubble wrap, and slide into a dedicated telescoping TV or mirror carton. Always label both sides clearly with <strong>FRAGILE — KEEP UPRIGHT</strong>.</p>
HTML,
            ],
            [
                'category' => 'long-distance',
                'title' => 'Cross-Country Moving Guide: How to Choose an FMCSA-Licensed Interstate Carrier',
                'slug' => 'cross-country-moving-guide-fmcsa-carriers',
                'meta_title' => 'Cross-Country Moving Guide & FMCSA Carrier Checklist | Move Smooth',
                'meta_description' => 'Planning an out-of-state move? Learn how to vet FMCSA carriers vs brokers, understand delivery windows, and choose the right valuation coverage.',
                'meta_keywords' => 'cross country moving guide, FMCSA licensed movers, interstate moving tips, moving broker vs carrier',
                'featured_image' => 'images/movers-directory-vector.jpg',
                'published_at' => now()->subDays(16),
                'content' => <<<'HTML'
<p>Moving across state lines involves federal regulations, longer transit windows, and higher stakes for your household inventory. Knowing how to separate genuine interstate carriers from unvetted brokers is the single smartest step you can take.</p>

<h2>Carrier vs. Moving Broker: Know Who Owns the Truck</h2>
<p>A <strong>licensed carrier</strong> owns its trucks, employs trained crews, and takes direct legal responsibility for your belongings. A <strong>moving broker</strong> only sells your job to third-party haulers—often leading to surprise delivery delays and price disputes. Always ask directly: <em>“Will your own truck and uniformed crew handle both pickup and delivery?”</em></p>

<h2>Understanding Interstate Delivery Windows</h2>
<p>Cross-country shipments typically travel on consolidated semi-trailers, meaning carriers provide a <strong>delivery spread</strong> (commonly 5–14 days depending on mileage) rather than an exact single-hour appointment. If you need a guaranteed delivery date, ask about dedicated-truck or expedited shuttle options.</p>

<h2>Choosing Valuation Coverage</h2>
<ul>
    <li><strong>Released Value Protection (Free):</strong> Covers only $0.60 per pound per item—far below replacement value for electronics or furniture.</li>
    <li><strong>Full Value Protection:</strong> Requires the mover to repair, replace, or pay fair market value for any lost or damaged item.</li>
</ul>
HTML,
            ],
            [
                'category' => 'moving-costs',
                'title' => 'Local vs. Long-Distance Moving: Pricing, Licensing & Insurance Explained',
                'slug' => 'local-vs-long-distance-moving-explained',
                'meta_title' => 'Local vs Long-Distance Moving Explained | Move Smooth',
                'meta_description' => 'Compare local and long-distance moves side-by-side: how hourly rates differ from weight-based pricing, state vs FMCSA licensing, and timeline tips.',
                'meta_keywords' => 'local vs long distance moving, intrastate moving licensing, moving insurance guide',
                'featured_image' => 'images/house-property.jpg',
                'published_at' => now()->subDays(20),
                'content' => <<<'HTML'
<p>Even though both moves involve loading a truck and transporting furniture, local and long-distance relocations follow completely different rules for pricing, licensing, and scheduling.</p>

<h2>1. Distance &amp; Pricing Model</h2>
<p><strong>Local moves</strong> stay within the same state and typically under 50–100 miles, billed by the hour (crew size × hours worked + travel fee). <strong>Long-distance moves</strong> cross state lines (or exceed 100+ miles) and are priced by shipment weight, mileage, and accessorial services.</p>

<h2>2. Licensing Authorities</h2>
<p>Interstate movers must maintain active federal <strong>USDOT and MC numbers</strong> with the FMCSA. Local intrastate movers are regulated by state-level agencies (such as TxDMV in Texas or BHGS in California) and must carry active liability and cargo coverage.</p>

<h2>3. Scheduling &amp; Transit Time</h2>
<p>Most local moves wrap up in a single day, while interstate moves require multi-day transit planning, itemized bills of lading, and weight tickets. Comparing verified carriers in your exact category ensures you get apples-to-apples quotes from day one.</p>
HTML,
            ],
        ];

        $faqsBySlug = [
            'how-much-does-it-cost-to-move' => [
                [
                    'question' => 'What is the cheapest day and month to hire movers?',
                    'answer' => 'Mid-week dates (Tuesday through Thursday) during the off-peak season from October through April typically offer 15% to 25% lower moving rates compared to summer weekends and month-end dates.',
                ],
                [
                    'question' => 'Are packing supplies and furniture disassembly included in moving quotes?',
                    'answer' => 'Basic bed disassembly, moving blankets, and dollies are usually included in standard hourly and interstate quotes. Full packing labor, cardboard boxes, and specialty crating are normally billed as optional add-ons.',
                ],
                [
                    'question' => 'How much should I tip my moving crew?',
                    'answer' => 'A typical tip for good service is $20 to $40 per mover for a half-day local move, or $50 to $80+ per mover for a full-day or complex multi-story relocation.',
                ],
                [
                    'question' => 'How can I protect myself from unexpected moving day price hikes?',
                    'answer' => 'Always request a written Binding or Binding-Not-to-Exceed estimate after a virtual or in-home walkthrough, and verify the carrier’s active USDOT number on the FMCSA database before paying a deposit.',
                ],
            ],
            'how-to-get-accurate-moving-quotes-and-avoid-being-overcharged' => [
                [
                    'question' => 'Which type of moving estimate offers the strongest price protection?',
                    'answer' => 'A Binding-Not-to-Exceed estimate is the safest option for consumers: your final bill cannot go above the written quote for your listed inventory, and you pay less if the shipment weighs less.',
                ],
                [
                    'question' => 'How many moving quotes should I compare before booking?',
                    'answer' => 'Compare at least 3 written estimates from licensed, FMCSA-verified carriers using the exact same room-by-room inventory list so you can spot abnormally low or inflated bids.',
                ],
                [
                    'question' => 'How much deposit is normal for a legitimate moving company?',
                    'answer' => 'Most reputable local movers require zero or a small refundable hold, while licensed interstate carriers typically ask for 10% to 20% by credit card—never large cash or wire transfers.',
                ],
            ],
            'ultimate-8-week-moving-checklist' => [
                [
                    'question' => 'How far in advance should I book movers?',
                    'answer' => 'Book 4 to 6 weeks ahead for local moves and 6 to 8 weeks ahead for interstate or summer peak-season relocations to lock in preferred dates and better pricing.',
                ],
                [
                    'question' => 'When should I transfer utilities and update my address?',
                    'answer' => 'Schedule electricity, water, gas, and internet transfers 2 weeks before moving day, and submit your USPS change-of-address request at least 7 to 10 days prior.',
                ],
                [
                    'question' => 'What should go in my moving-day essentials bag?',
                    'answer' => 'Keep IDs, lease or closing paperwork, medications, phone chargers, basic toiletries, a change of clothes, and snacks with you personally rather than loading them onto the truck.',
                ],
            ],
        ];

        $defaultFaqs = [
            [
                'question' => 'How do I verify if a moving company is properly licensed?',
                'answer' => 'For interstate moves, search the company’s USDOT and MC numbers on the official FMCSA SAFER database. For local moves, check your state’s transportation or consumer affairs registry.',
            ],
            [
                'question' => 'Does basic moving coverage protect my furniture at full value?',
                'answer' => 'No. Standard Released Value Protection only covers $0.60 per pound per item. For high-value furniture and electronics, ask your carrier about Full Value Protection.',
            ],
            [
                'question' => 'Can I get free estimates from multiple movers at once?',
                'answer' => 'Yes. Use the Move Smooth Cost Calculator to enter your origin, destination, and home size and compare transparent estimates from verified local and long-distance movers.',
            ],
        ];

        foreach ($articles as $item) {
            $blog = Blog::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'meta_title' => $item['meta_title'],
                    'meta_description' => $item['meta_description'],
                    'meta_keywords' => $item['meta_keywords'],
                    'featured_image' => $item['featured_image'],
                    'category_id' => $categories[$item['category']]->id,
                    'user_id' => $authorId,
                    'content' => $item['content'],
                    'status' => 'published',
                    'published_at' => $item['published_at'],
                ]
            );

            $faqRows = $faqsBySlug[$item['slug']] ?? $defaultFaqs;
            foreach ($faqRows as $idx => $faq) {
                BlogFaq::updateOrCreate(
                    [
                        'blog_id' => $blog->id,
                        'order' => $idx + 1,
                    ],
                    [
                        'question' => $faq['question'],
                        'answer' => $faq['answer'],
                    ]
                );
            }
        }
    }
}

