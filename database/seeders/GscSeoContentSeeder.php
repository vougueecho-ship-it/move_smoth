<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\CityContent;
use App\Models\CityFaq;
use App\Models\State;
use App\Models\StateFaq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * GSC-driven SEO content for city/state pages (titles, H1, intros, FAQs).
 * Safe to re-run. Does not change CSS/layout.
 */
class GscSeoContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->purgeJunkCityContents();
            $this->seedCities();
            $this->seedStates();
        });
    }

    private function purgeJunkCityContents(): void
    {
        $junk = CityContent::whereIn('slug', [
            'metro-city-ca', 'capital-town-ca', 'sunnyvale-ca', 'riverside-ca',
            'metro-city-fl', 'capital-town-fl', 'sunnyvale-fl', 'riverside-fl',
            'metro-city-il', 'capital-town-il', 'sunnyvale-il', 'riverside-il',
            'metro-city-ny', 'capital-town-ny', 'sunnyvale-ny', 'riverside-ny',
            'metro-city-tx', 'capital-town-tx', 'sunnyvale-tx', 'riverside-tx',
        ])->get();

        foreach ($junk as $row) {
            CityFaq::where('city_id', $row->city_id)->delete();
            $row->delete();
        }
    }

    private function seedCities(): void
    {
        foreach ($this->cityPayloads() as $payload) {
            $state = State::where('code', strtoupper($payload['state_code']))->first();
            if (!$state) {
                $this->command?->warn("State missing: {$payload['state_code']}");
                continue;
            }

            $city = City::where('state_id', $state->id)
                ->where('name', $payload['name'])
                ->orderBy('id')
                ->first();

            if (!$city) {
                $city = City::create([
                    'state_id' => $state->id,
                    'name' => $payload['name'],
                    'zip_code' => $payload['zip'] ?? null,
                    'latitude' => $payload['lat'] ?? null,
                    'longitude' => $payload['lng'] ?? null,
                ]);
            }

            // Ensure slug uniqueness: clear slug from any other city_content
            CityContent::where('slug', $payload['slug'])
                ->where('city_id', '!=', $city->id)
                ->update(['slug' => $payload['slug'] . '-old-' . time()]);

            CityContent::updateOrCreate(
                ['city_id' => $city->id],
                [
                    'slug' => $payload['slug'],
                    'meta_title' => $payload['meta_title'],
                    'meta_description' => $payload['meta_description'],
                    'heading' => $payload['heading'],
                    'content' => $payload['content'],
                    'content_below' => $payload['content_below'] ?? null,
                    'is_active' => true,
                ]
            );

            CityFaq::where('city_id', $city->id)->delete();
            foreach ($payload['faqs'] as $i => $faq) {
                CityFaq::create([
                    'city_id' => $city->id,
                    'question' => $faq['q'],
                    'answer' => $faq['a'],
                    'order' => $i + 1,
                ]);
            }

            $this->command?->info("City SEO: /movers/{$payload['state_code']}/{$payload['slug']}");
        }
    }

    private function seedStates(): void
    {
        foreach ($this->statePayloads() as $payload) {
            $state = State::where('slug', $payload['slug'])->first();
            if (!$state) {
                $this->command?->warn("State slug missing: {$payload['slug']}");
                continue;
            }

            $state->update([
                'heading' => $payload['heading'],
                'meta_title' => $payload['meta_title'],
                'meta_description' => $payload['meta_description'],
                'content' => $payload['content'],
                'content_below' => $payload['content_below'] ?? $state->content_below,
                'is_active' => true,
            ]);

            StateFaq::where('state_id', $state->id)->delete();
            foreach ($payload['faqs'] as $i => $faq) {
                StateFaq::create([
                    'state_id' => $state->id,
                    'question' => $faq['q'],
                    'answer' => $faq['a'],
                    'order' => $i + 1,
                ]);
            }

            $this->command?->info("State SEO: /movers/{$payload['slug']}");
        }
    }

    private function cityIntro(string $city, string $stateName, string $stateCode, string $primary, string $extra = ''): string
    {
        $extraHtml = $extra !== '' ? '<p>' . $extra . '</p>' : '';

        return <<<HTML
<p>Looking for reliable <strong>{$primary}</strong>? Move Smooth helps you compare licensed, insured moving companies serving {$city}, {$stateName} ({$stateCode}). Check ratings, reviews, and USDOT details—then request free quotes without the sales pressure.</p>
<p>Whether you need a local apartment move, a full-service house relocation, or long-distance transport out of {$city}, our directory highlights movers who fit your timeline and budget. Use the free Moving Cost Calculator on this page for a quick estimate, then compare written quotes side by side.</p>
{$extraHtml}
HTML;
    }

    private function cityBelow(string $city): string
    {
        return <<<HTML
<p>Before you book, confirm licensing, insurance, and a written estimate that matches your inventory. Ask about stairs, elevators, parking, and packing options common in {$city}. Move Smooth makes it easier to shortlist trusted movers and move with confidence.</p>
HTML;
    }

    private function cityFaqs(string $city, string $stateName): array
    {
        return [
            [
                'q' => "How much do movers in {$city} cost?",
                'a' => "Local moves in {$city} often range from a few hundred dollars for small apartments to a few thousand for larger homes, depending on crew size, hours, stairs, and distance. Long-distance moves are usually priced by weight and mileage. Use the free calculator on this page, then compare written quotes from licensed movers.",
            ],
            [
                'q' => "Are {$city} moving companies licensed?",
                'a' => "Reputable movers serving {$city}, {$stateName} should carry active insurance and, for interstate work, a valid USDOT/FMCSA registration. Move Smooth highlights verification details so you can confirm credentials before you book.",
            ],
            [
                'q' => "How do I choose the best movers in {$city}?",
                'a' => "Compare recent reviews, insurance, local experience, and clear written estimates—not just the lowest bid. Ask how they handle building rules, parking, and fragile items. Request free quotes from multiple companies on this page to see the best fit.",
            ],
            [
                'q' => "Do movers in {$city} offer packing services?",
                'a' => "Many {$city} movers offer full or partial packing, plus materials like wardrobes and dish packs. Confirm what is included versus optional so your quote stays transparent.",
            ],
            [
                'q' => "How early should I book movers in {$city}?",
                'a' => "Peak weekends and end-of-month dates fill quickly. Booking 2–4 weeks ahead is a safe window for most {$city} moves; last-minute help may still be available depending on inventory and crew capacity.",
            ],
        ];
    }

    private function cityPayloads(): array
    {
        $items = [
            [
                'state_code' => 'ny', 'name' => 'Brooklyn', 'slug' => 'brooklyn', 'zip' => '11201', 'lat' => 40.6782, 'lng' => -73.9442,
                'primary' => 'Brooklyn movers',
                'meta_title' => 'Brooklyn Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Compare licensed Brooklyn movers with verified reviews. Local & long-distance options, clear pricing, and free quotes—find a trusted moving company in Brooklyn, NY.',
                'heading' => 'Best Brooklyn Movers for Local & Long-Distance Moves',
                'extra' => 'Brooklyn moves often involve walk-ups, elevator reservations, and tight street parking—choose movers who know the borough’s building rules and COI requirements.',
            ],
            [
                'state_code' => 'fl', 'name' => 'Miami', 'slug' => 'miami',
                'primary' => 'Miami movers',
                'meta_title' => 'Miami Movers 2026 — Compare Top Companies, Free Quotes',
                'meta_description' => 'Find trusted Miami movers for local and long-distance moves. Compare licensed companies, read reviews, and request free quotes—stress-free moving in Miami, FL.',
                'heading' => 'Trusted Miami Movers for Homes & Apartments',
                'extra' => 'From condo high-rises to family homes across Miami-Dade, compare movers who understand Florida summer heat, HOA rules, and seasonal demand.',
            ],
            [
                'state_code' => 'il', 'name' => 'Chicago', 'slug' => 'chicago', 'zip' => '60601', 'lat' => 41.8781, 'lng' => -87.6298,
                'primary' => 'Chicago movers',
                'meta_title' => 'Chicago Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Compare licensed Chicago movers for local and long-distance moves. Check ratings, insurance, and real reviews—then request free quotes from top Chicago moving companies.',
                'heading' => 'Best Chicago Movers for Local & Interstate Relocations',
                'extra' => 'Chicago high-rises often need elevator bookings and Certificates of Insurance—shortlist movers who coordinate with building management.',
            ],
            [
                'state_code' => 'ga', 'name' => 'Atlanta', 'slug' => 'atlanta',
                'primary' => 'Atlanta movers',
                'meta_title' => 'Atlanta Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Compare licensed Atlanta movers for local and long-distance moves. Read reviews, check insurance, and request free quotes from trusted moving companies in Atlanta, GA.',
                'heading' => 'Best Atlanta Movers for Homes & Apartments',
                'extra' => 'Whether you are moving inside the Perimeter or across Georgia, compare Atlanta movers on price transparency, reviews, and availability.',
            ],
            [
                'state_code' => 'ca', 'name' => 'Los Angeles', 'slug' => 'los-angeles',
                'primary' => 'Los Angeles movers',
                'meta_title' => 'Los Angeles Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Find trusted Los Angeles movers for local and long-distance moves. Compare licensed LA moving companies, reviews, and free quotes—move smarter in Los Angeles, CA.',
                'heading' => 'Best Los Angeles Movers for Local & Long-Distance Moves',
                'extra' => 'LA moves can mean freeway timing, apartment stairs, and building access windows—compare movers who plan logistics around your neighborhood.',
            ],
            [
                'state_code' => 'fl', 'name' => 'Jacksonville', 'slug' => 'jacksonville',
                'primary' => 'Jacksonville movers',
                'meta_title' => 'Jacksonville Movers 2026 — Compare Companies, Free Quotes',
                'meta_description' => 'Compare licensed Jacksonville movers for local and long-distance moves. Check ratings and request free quotes from trusted moving companies in Jacksonville, FL.',
                'heading' => 'Trusted Jacksonville Movers Near You',
                'extra' => 'From Northside to the Beaches, compare Jacksonville movers who offer clear estimates for apartments, houses, and interstate relocations.',
            ],
            [
                'state_code' => 'ga', 'name' => 'Augusta', 'slug' => 'augusta',
                'primary' => 'Augusta movers',
                'meta_title' => 'Augusta Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Compare licensed Augusta movers with verified reviews. Get free quotes for local and long-distance moving companies serving Augusta, GA.',
                'heading' => 'Best Augusta Movers for Local & Long-Distance Moves',
            ],
            [
                'state_code' => 'ca', 'name' => 'Fresno', 'slug' => 'fresno',
                'primary' => 'Fresno movers',
                'meta_title' => 'Fresno Movers 2026 — Compare Top Companies, Free Quotes',
                'meta_description' => 'Find trusted Fresno movers for local and long-distance moves. Compare licensed companies, reviews, and free quotes in Fresno, CA.',
                'heading' => 'Trusted Fresno Movers for Home Relocations',
            ],
            [
                'state_code' => 'il', 'name' => 'Naperville', 'slug' => 'naperville', 'zip' => '60540', 'lat' => 41.7508, 'lng' => -88.1535,
                'primary' => 'Naperville movers',
                'meta_title' => 'Naperville Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Naperville movers for local and long-distance moves. Read reviews and request free quotes from trusted moving companies in Naperville, IL.',
                'heading' => 'Best Naperville Movers Near You',
            ],
            [
                'state_code' => 'ca', 'name' => 'San Francisco', 'slug' => 'san-francisco',
                'primary' => 'San Francisco movers',
                'meta_title' => 'San Francisco Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed San Francisco movers for apartments and homes. Check reviews, insurance, and free quotes—trusted moving companies in San Francisco, CA.',
                'heading' => 'Best San Francisco Movers for Apartments & Homes',
                'extra' => 'SF moves often involve steep streets, parking permits, and walk-ups—choose movers experienced with city building rules.',
            ],
            [
                'state_code' => 'ny', 'name' => 'New York City', 'slug' => 'new-york-city', 'zip' => '10001', 'lat' => 40.7128, 'lng' => -74.0060,
                'primary' => 'New York City movers',
                'meta_title' => 'NYC Movers 2026 — Best Moving Companies, Free Quotes',
                'meta_description' => 'Compare licensed New York City movers for local and long-distance moves. Check reviews and request free quotes from trusted NYC moving companies.',
                'heading' => 'Best New York City Movers for Local & Interstate Moves',
                'extra' => 'NYC moves may require COIs, elevator bookings, and street-parking plans—compare movers who handle city logistics every day.',
            ],
            [
                'state_code' => 'il', 'name' => 'Aurora', 'slug' => 'aurora', 'zip' => '60505', 'lat' => 41.7606, 'lng' => -88.3201,
                'primary' => 'Aurora movers',
                'meta_title' => 'Aurora IL Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Aurora, IL movers for local and long-distance moves. Read reviews and request free quotes from trusted moving companies.',
                'heading' => 'Trusted Aurora Movers for Homes & Apartments',
            ],
            [
                'state_code' => 'ny', 'name' => 'Queens', 'slug' => 'queens', 'zip' => '11354', 'lat' => 40.7282, 'lng' => -73.7949,
                'primary' => 'Queens movers',
                'meta_title' => 'Queens Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Find trusted Queens movers for local and long-distance moves. Compare licensed companies, reviews, and free quotes in Queens, NY.',
                'heading' => 'Best Queens Movers for Local & Long-Distance Moves',
            ],
            [
                'state_code' => 'il', 'name' => 'Rockford', 'slug' => 'rockford', 'zip' => '61101', 'lat' => 42.2711, 'lng' => -89.0940,
                'primary' => 'Rockford movers',
                'meta_title' => 'Rockford Movers 2026 — Compare Companies, Free Quotes',
                'meta_description' => 'Compare licensed Rockford movers for local and long-distance moves. Check reviews and request free quotes from trusted moving companies in Rockford, IL.',
                'heading' => 'Trusted Rockford Movers Near You',
            ],
        ];

        $out = [];
        foreach ($items as $item) {
            $state = State::where('code', strtoupper($item['state_code']))->first();
            $stateName = $state?->name ?? strtoupper($item['state_code']);
            $out[] = [
                'state_code' => $item['state_code'],
                'name' => $item['name'],
                'slug' => $item['slug'],
                'zip' => $item['zip'] ?? null,
                'lat' => $item['lat'] ?? null,
                'lng' => $item['lng'] ?? null,
                'meta_title' => $item['meta_title'],
                'meta_description' => $item['meta_description'],
                'heading' => $item['heading'],
                'content' => $this->cityIntro($item['name'], $stateName, strtoupper($item['state_code']), $item['primary'], $item['extra'] ?? ''),
                'content_below' => $this->cityBelow($item['name']),
                'faqs' => $this->cityFaqs($item['name'], $stateName),
            ];
        }

        return $out;
    }

    private function statePayloads(): array
    {
        $defs = [
            'nevada' => [
                'primary' => 'movers in Nevada',
                'meta_title' => 'Nevada Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Nevada movers for local and long-distance moves. Check reviews and request free quotes from trusted moving companies across Nevada.',
                'heading' => 'Best Movers in Nevada for Local & Long-Distance Moves',
                'blurb' => 'From Las Vegas to Reno and everywhere in between, compare Nevada movers who handle desert heat, apartment high-rises, and interstate lanes.',
            ],
            'florida' => [
                'primary' => 'Florida movers',
                'meta_title' => 'Florida Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Compare licensed Florida movers statewide. Read reviews, check insurance, and request free quotes from trusted moving companies across Florida.',
                'heading' => 'Best Movers in Florida — Local & Long-Distance',
                'blurb' => 'Whether you are moving to Miami, Jacksonville, Tampa, or Orlando, compare Florida movers with clear pricing and verified credentials.',
            ],
            'illinois' => [
                'primary' => 'Illinois movers',
                'meta_title' => 'Illinois Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Illinois movers for local and long-distance moves. Check ratings and request free quotes from trusted moving companies in Illinois.',
                'heading' => 'Best Movers in Illinois for Homes & Apartments',
                'blurb' => 'From Chicago high-rises to suburban homes across Illinois, compare movers who understand winter weather windows and building access rules.',
            ],
            'new-york' => [
                'primary' => 'New York movers',
                'meta_title' => 'New York Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed New York movers for NYC and statewide moves. Read reviews and request free quotes from trusted moving companies in New York.',
                'heading' => 'Best Movers in New York — NYC & Statewide',
                'blurb' => 'Compare New York movers for borough apartments, upstate homes, and interstate relocations—with licensing and review details upfront.',
            ],
            'north-carolina' => [
                'primary' => 'North Carolina movers',
                'meta_title' => 'North Carolina Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed North Carolina movers for local and long-distance moves. Request free quotes from trusted moving companies across NC.',
                'heading' => 'Best Movers in North Carolina',
                'blurb' => 'From Charlotte to Raleigh and the coast, compare North Carolina movers for transparent estimates and reliable crews.',
            ],
            'california' => [
                'primary' => 'California movers',
                'meta_title' => 'California Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Compare licensed California movers for local and long-distance moves. Check reviews and request free quotes from trusted CA moving companies.',
                'heading' => 'Best Movers in California — Local & Long-Distance',
                'blurb' => 'Compare California movers from Los Angeles to San Francisco and the Central Valley—licensed carriers with clear quotes.',
            ],
            'texas' => [
                'primary' => 'Texas movers',
                'meta_title' => 'Texas Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Texas movers for local and long-distance moves. Read reviews and request free quotes from trusted moving companies across Texas.',
                'heading' => 'Best Movers in Texas for Homes & Apartments',
                'blurb' => 'From Dallas to Houston, Austin, and San Antonio, compare Texas movers who scale from apartment moves to full household relocations.',
            ],
            'georgia' => [
                'primary' => 'Georgia movers',
                'meta_title' => 'Georgia Movers 2026 — Top Rated Companies, Free Quotes',
                'meta_description' => 'Compare licensed Georgia movers for local and long-distance moves. Check ratings and request free quotes from trusted moving companies in Georgia.',
                'heading' => 'Best Movers in Georgia — Local & Interstate',
                'blurb' => 'Compare Georgia movers serving Atlanta and cities statewide with verified reviews and free quote requests.',
            ],
            'arizona' => [
                'primary' => 'Arizona movers',
                'meta_title' => 'Arizona Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Arizona movers for local and long-distance moves. Request free quotes from trusted moving companies across Arizona.',
                'heading' => 'Best Movers in Arizona',
                'blurb' => 'Compare Arizona movers who plan around summer heat and deliver clear estimates for local and interstate moves.',
            ],
            'oregon' => [
                'primary' => 'Oregon movers',
                'meta_title' => 'Oregon Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Oregon movers for local and long-distance moves. Check reviews and request free quotes from trusted moving companies in Oregon.',
                'heading' => 'Best Movers in Oregon for Local & Long-Distance Moves',
                'blurb' => 'From Portland to smaller Oregon cities, compare movers with transparent pricing and verified credentials.',
            ],
            'virginia' => [
                'primary' => 'Virginia movers',
                'meta_title' => 'Virginia Movers 2026 — Top Companies, Free Quotes',
                'meta_description' => 'Compare licensed Virginia movers for local and long-distance moves. Read reviews and request free quotes from trusted VA moving companies.',
                'heading' => 'Best Movers in Virginia',
                'blurb' => 'Compare Virginia movers for local apartment moves and interstate relocations with clear quotes and licensing details.',
            ],
        ];

        $out = [];
        foreach ($defs as $slug => $d) {
            $state = State::where('slug', $slug)->first();
            $name = $state?->name ?? ucwords(str_replace('-', ' ', $slug));
            $out[] = [
                'slug' => $slug,
                'heading' => $d['heading'],
                'meta_title' => $d['meta_title'],
                'meta_description' => $d['meta_description'],
                'content' => <<<HTML
<p>Looking for the best <strong>{$d['primary']}</strong>? Move Smooth helps you compare licensed, insured moving companies across {$name}. Review ratings, credentials, and customer feedback—then request free quotes from movers that fit your move.</p>
<p>{$d['blurb']}</p>
<p>Use the free Moving Cost Calculator for a quick estimate, then shortlist companies with written quotes. Whether you need hourly local help or a full interstate move, start with verified options on Move Smooth.</p>
HTML,
                'content_below' => <<<HTML
<p>Tip: confirm insurance, inventory details, and any building requirements before move day. Comparing multiple {$name} movers usually leads to better pricing and fewer surprises.</p>
HTML,
                'faqs' => [
                    [
                        'q' => "How much do movers in {$name} cost?",
                        'a' => "Local moves in {$name} typically depend on home size, crew hours, and access factors. Long-distance moves are usually based on weight and mileage. Get a free estimate with our calculator, then compare written quotes.",
                    ],
                    [
                        'q' => "Are moving companies in {$name} licensed?",
                        'a' => "Look for active insurance and, for interstate moves, USDOT/FMCSA registration. Move Smooth highlights verification details so you can hire with confidence.",
                    ],
                    [
                        'q' => "How do I find the best movers in {$name}?",
                        'a' => "Compare reviews, licensing, services offered, and transparent estimates. Request free quotes from multiple companies and avoid choosing on price alone.",
                    ],
                    [
                        'q' => "Do {$name} movers handle long-distance relocations?",
                        'a' => "Yes—many carriers listed for {$name} handle both in-state and interstate moves. Confirm coverage, timelines, and valuation options in your written estimate.",
                    ],
                    [
                        'q' => "How early should I book movers in {$name}?",
                        'a' => "Two to four weeks ahead is ideal for most moves, especially summer weekends and month-end dates when demand is highest across {$name}.",
                    ],
                ],
            ];
        }

        return $out;
    }
}
