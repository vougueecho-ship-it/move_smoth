<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ReadabilityCopyFixSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedStateCopy();
        $this->seedGeorgiaGuide();
    }

    private function seedStateCopy(): void
    {
        $states = [
            'pennsylvania' => [
                'heading' => 'Trusted Moving Companies in Pennsylvania',
                'meta_description' => 'Compare licensed movers in Pennsylvania. Check ratings and request free quotes from verified PA moving companies.',
                'content' => <<<'HTML'
<p>Looking for movers in <strong>Pennsylvania</strong>?</p>
<p>Move Smoth helps you compare licensed and insured movers across PA. Whether you are leaving a Philly apartment or a Pittsburgh house, start with ratings and free quotes.</p>
<h3>Philadelphia, Pittsburgh, and beyond</h3>
<p>Our PA network covers:</p>
<ul>
<li><strong>Philadelphia:</strong> Apartment moves, elevator bookings, and city loading rules.</li>
<li><strong>Pittsburgh:</strong> Home moves, packing help, and storage options.</li>
<li><strong>Harrisburg &amp; Allentown:</strong> Local and long-distance crews with clear estimates.</li>
</ul>
<p>Use the calculator above for a free planning estimate, then compare written quotes side by side.</p>
HTML,
            ],
            'tennessee' => [
                'heading' => 'Trusted Moving Companies in Tennessee',
                'meta_description' => 'Compare licensed movers in Tennessee. Check ratings and request free quotes from verified TN moving companies.',
                'content' => <<<'HTML'
<p>Looking for movers in <strong>Tennessee</strong>?</p>
<p>Move Smoth helps you compare licensed movers across TN. Moving in Nashville, Memphis, or Knoxville? Check reviews first, then request free quotes.</p>
<h3>Nashville, Memphis, and Knoxville</h3>
<p>Our TN network covers:</p>
<ul>
<li><strong>Nashville:</strong> Apartment and home moves with careful packing options.</li>
<li><strong>Memphis:</strong> Local crews, long-distance hauls, and storage help.</li>
<li><strong>Knoxville &amp; Chattanooga:</strong> Family moves with clear written estimates.</li>
</ul>
<p>Get a free cost range above, then compare movers that fit your date and budget.</p>
HTML,
            ],
            'colorado' => [
                'heading' => 'Trusted Moving Companies in Colorado',
                'meta_description' => 'Compare licensed movers in Colorado. Check ratings and request free quotes from verified Colorado moving companies.',
                'content' => <<<'HTML'
<p>Looking for the best movers in <strong>Colorado</strong>?</p>
<p>Moving to or within Colorado? Move Smoth connects you with licensed movers for Denver apartments, Colorado Springs homes, and Boulder condos.</p>
<h3>Denver, Colorado Springs, Boulder, and beyond</h3>
<p>Mountain roads and fast weather changes make planning important. Our Colorado movers can help with:</p>
<ul>
<li><strong>Denver Metro:</strong> Full-service apartment moves and building access rules.</li>
<li><strong>Colorado Springs:</strong> Family home moves, military moves, and storage.</li>
<li><strong>Boulder &amp; Fort Collins:</strong> Student moves, packing help, and loading support.</li>
</ul>
<p>Ask for cargo protection and written estimates. Use the free calculator above to start.</p>
HTML,
            ],
            'south-carolina' => [
                'heading' => 'Trusted Moving Companies in South Carolina',
                'meta_description' => 'Compare licensed movers in South Carolina. Check ratings and request free quotes from verified SC moving companies.',
                'content' => <<<'HTML'
<p>Looking for movers in <strong>South Carolina</strong>?</p>
<p>Move Smoth helps you compare licensed and insured movers across SC. Moving in Charleston, Columbia, or Greenville? Review ratings, then request free quotes.</p>
<h3>Charleston, Columbia, and Greenville</h3>
<p>Our SC network covers:</p>
<ul>
<li><strong>Charleston:</strong> Historic-home care, apartment moves, and coastal delivery timing.</li>
<li><strong>Columbia:</strong> Local and long-distance moves with clear pricing.</li>
<li><strong>Greenville:</strong> Family home moves and packing support.</li>
</ul>
<p>Use the calculator above for a free estimate, then compare movers side by side.</p>
HTML,
            ],
            'michigan' => [
                'heading' => 'Trusted Moving Companies in Michigan',
                'meta_description' => 'Compare licensed movers in Michigan. Check ratings and request free quotes from verified Michigan moving companies.',
                'content' => <<<'HTML'
<p>Looking for the best movers in <strong>Michigan</strong>?</p>
<p>Moving within Michigan? Move Smoth helps you compare vetted movers for Detroit lofts, Grand Rapids houses, and Ann Arbor apartments.</p>
<h3>Detroit, Grand Rapids, and Ann Arbor</h3>
<p>Our Michigan network covers:</p>
<ul>
<li><strong>Detroit Metro:</strong> Home and office moves with careful loading.</li>
<li><strong>Grand Rapids:</strong> House moves, packing supplies, and senior-move support.</li>
<li><strong>Ann Arbor:</strong> Student apartment moves, fragile packing, and short-term storage.</li>
</ul>
<p>Choose movers with active credentials. Request a free quote above to compare rates.</p>
HTML,
            ],
        ];

        foreach ($states as $slug => $payload) {
            $state = State::where('slug', $slug)->first();
            if (!$state) {
                $this->command?->warn("State not found: {$slug}");
                continue;
            }

            $state->update([
                'heading' => $payload['heading'],
                'meta_description' => $payload['meta_description'],
                'content' => $payload['content'],
            ]);

            $this->command?->info("Updated readable copy: /movers/{$slug}");
        }
    }

    private function seedGeorgiaGuide(): void
    {
        $category = BlogCategory::firstOrCreate(
            ['slug' => 'state-move-guides'],
            ['name' => 'State Move Guides']
        );

        $author = User::where('is_admin', true)->first()
            ?? User::query()->first();

        $content = <<<'HTML'
<p>Planning a move to Georgia? This guide covers taxes, cost of living, regions, move logistics, and a simple timeline.</p>

<p>People move to Georgia for jobs in Atlanta, coastal living in Savannah, or quieter mountain towns. Costs are often lower than many big coastal cities. Still, traffic, summer heat, and building rules can slow a move. Use this guide to plan ahead for 2025 and 2026.</p>

<h2>1. Taxes and cost of living</h2>
<p>Georgia’s cost of living is often about 5% to 7% below the U.S. average. That helps families, remote workers, and retirees stretch a budget.</p>

<h3>State tax basics</h3>
<p>Georgia now uses a flat income tax of 5.49%. The rate is set to fall toward 4.99% by 2029. Property taxes average near 0.9%. Many homeowners can use a homestead exemption. Social Security is not taxed by the state. People age 62+ may exclude up to $65,000 of retirement income per person.</p>

<table>
<thead>
<tr>
<th>Expense</th>
<th>Georgia average</th>
<th>U.S. average</th>
<th>Difference</th>
</tr>
</thead>
<tbody>
<tr>
<td>Median home price</td>
<td>$320,000</td>
<td>$412,000</td>
<td>About 22% lower</td>
</tr>
<tr>
<td>Average rent</td>
<td>$1,450</td>
<td>$1,700</td>
<td>About 15% lower</td>
</tr>
<tr>
<td>State income tax</td>
<td>5.49% flat</td>
<td>Varies</td>
<td>Simple flat rate</td>
</tr>
<tr>
<td>Property tax rate</td>
<td>0.90%</td>
<td>1.11%</td>
<td>About 19% lower</td>
</tr>
</tbody>
</table>

<h2>2. Pick a region that fits you</h2>
<p>Georgia has very different areas. Choose based on work, schools, and lifestyle.</p>

<h3>Metro Atlanta</h3>
<p>More than 6 million people live in metro Atlanta. Midtown, Buckhead, Alpharetta, Roswell, and Sandy Springs draw many jobs and strong school options.</p>

<h3>Coastal Georgia</h3>
<p>Savannah and the Golden Isles offer slower days, historic streets, and beach access. This area suits creatives, hospitality workers, and retirees.</p>

<h3>Central and South Georgia</h3>
<p>Macon, Augusta, and Columbus often have lower home prices. Augusta is known for medical and cyber work. Columbus sits near Fort Moore. Macon has deep music roots.</p>

<h3>North Georgia</h3>
<p>Blue Ridge towns like Dahlonega and Ellijay offer hiking, orchards, and cabin living for nature lovers.</p>

<h2>3. Plan the logistics</h2>
<p>Weather, traffic, and building rules can add cost if you ignore them.</p>

<h3>Atlanta traffic</h3>
<p>I-285, I-85, I-75, and GA 400 get very busy at rush hour. Hourly crews stuck in traffic cost more. Aim for mid-day delivery (10 AM–3 PM) or weekend mornings when you can.</p>

<h3>Summer heat</h3>
<p>Summer days often hit the upper 90s with high humidity. Keep heat-sensitive items cooler—electronics, vinyl, art, and leather. Start early, around 7:30 or 8:00 AM.</p>

<h3>HOA and high-rise rules</h3>
<p>Many suburbs need HOA approval for truck parking and move hours. Some ban Sunday moves. Midtown and Buckhead high-rises often need a freight elevator booking and a COI (often $1 million) before move day.</p>

<h2>4. Simple Georgia move timeline</h2>
<ul>
<li><strong>8 weeks before:</strong> Get written estimates from three licensed movers. Check USDOT or GA credentials.</li>
<li><strong>6 weeks before:</strong> Book elevators or ask your HOA about parking and move hours.</li>
<li><strong>4 weeks before:</strong> Pack non-essentials. Keep jewelry and important papers with you.</li>
<li><strong>2 weeks before:</strong> Set up Georgia Power, water, and internet.</li>
<li><strong>Move day:</strong> Offer water for the crew, do a final walkthrough, and read the bill of lading before you sign.</li>
<li><strong>After you arrive:</strong> Get a Georgia license and register your car within 30 days at DDS / your county tag office.</li>
</ul>

<h2>Conclusion</h2>
<p>Georgia can offer strong jobs, coastal towns, and family suburbs with a lower cost of living. Plan for traffic, heat, and building rules. Compare licensed Georgia movers, then book with a clear written estimate.</p>

<h2>Frequently asked questions</h2>
<p><strong>Is Georgia tax-friendly?</strong><br>Often yes. It has a flat income tax (5.49%, planned to drop toward 4.99%), lower-than-average property taxes, a homestead exemption, and no state tax on Social Security.</p>
<p><strong>What is the cost of living?</strong><br>Usually about 5% to 7% below the national average. Atlanta is closer to national housing costs. Cities like Augusta, Columbus, and Macon are often cheaper.</p>
<p><strong>How do I handle a hot summer move?</strong><br>Start early. Use climate-controlled transport for heat-sensitive items when needed.</p>
<p><strong>Vehicle rules for new residents?</strong><br>Get a Georgia license and register your vehicle within 30 days. Bring proof of ownership and Georgia insurance. You may owe Title Ad Valorem Tax (TAVT).</p>
<p><strong>Are schools strong?</strong><br>Many northern Atlanta suburbs have highly rated districts, including parts of Fulton, Cobb, and Gwinnett counties.</p>
<p><strong>What industries are big in Georgia?</strong><br>Logistics, trade, film/TV, biomedical research, cyber security, and major employers like Coca-Cola, Delta, and Home Depot.</p>
HTML;

        Blog::updateOrCreate(
            ['slug' => 'moving-to-georgia-the-ultimate-relocation-guide'],
            [
                'title' => 'Moving to Georgia: The Ultimate 2026 Relocation Guide',
                'meta_title' => 'Moving to Georgia Guide 2026 | Costs, Taxes & Tips',
                'meta_description' => 'Moving to Georgia? See taxes, cost of living, regions, traffic tips, and a simple move timeline for 2026.',
                'meta_keywords' => 'moving to georgia, georgia relocation, georgia cost of living, atlanta movers',
                'category_id' => $category->id,
                'user_id' => $author?->id,
                'content' => $content,
                'status' => 'published',
                'published_at' => Carbon::parse('2026-05-30'),
            ]
        );

        $this->command?->info('Updated readable Georgia guide: /state-move-guides/moving-to-georgia-the-ultimate-relocation-guide');
    }
}
