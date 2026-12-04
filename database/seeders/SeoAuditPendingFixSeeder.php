<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Company;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SeoAuditPendingFixSeeder extends Seeder
{
    public function run(): void
    {
        $this->replaceBrandSpelling();
        $this->shortenCostGuideMeta();
        $this->ensureHoustonCityContent();
        $this->deactivateOldCitySlugs();
        $this->seedCuratedMoversForPriorityMarkets();
    }

    private function replaceBrandSpelling(): void
    {
        $targets = [
            'states' => ['content', 'content_below', 'heading', 'meta_title', 'meta_description'],
            'city_contents' => ['content', 'content_below', 'heading', 'meta_title', 'meta_description'],
            'blogs' => ['content', 'title', 'meta_title', 'meta_description'],
            'companies' => ['description', 'meta_title', 'meta_description'],
            'state_faqs' => ['question', 'answer'],
            'city_faqs' => ['question', 'answer'],
        ];

        foreach ($targets as $table => $cols) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($cols as $col) {
                if (!Schema::hasColumn($table, $col)) {
                    continue;
                }
                DB::update("UPDATE {$table} SET {$col} = REPLACE({$col}, 'Move Smooth', 'Move Smoth') WHERE {$col} LIKE ?", ['%Move Smooth%']);
                DB::update("UPDATE {$table} SET {$col} = REPLACE({$col}, '**', '') WHERE {$col} LIKE ?", ['%**%']);
            }
        }
    }

    private function shortenCostGuideMeta(): void
    {
        if (!Schema::hasTable('blogs')) {
            return;
        }

        $desc = 'See 2026 average moving costs for local and long-distance moves, fee breakdowns, and ways to save—then get free quotes on Move Smoth.';
        DB::table('blogs')
            ->where('slug', 'like', '%how-much-does-it-cost%')
            ->update(['meta_description' => $desc, 'updated_at' => now()]);
    }

    private function ensureHoustonCityContent(): void
    {
        if (!Schema::hasTable('city_contents') || !Schema::hasTable('cities')) {
            return;
        }

        $texasId = State::where('slug', 'texas')->value('id');
        if (!$texasId) {
            return;
        }

        $houston = City::where('state_id', $texasId)->where('name', 'Houston')->first();
        if (!$houston) {
            return;
        }

        $content = '<p>Looking for reliable <strong>Houston movers</strong>? Move Smoth helps you compare licensed, insured moving companies serving Houston, Texas (TX). Check ratings, reviews, and USDOT details—then request free quotes without the sales pressure.</p><p>Whether you need a local apartment move, a full-service house relocation, or long-distance transport out of Houston, our directory highlights movers who fit your timeline and budget. Use the free Moving Cost Calculator on this page for a quick estimate, then compare written quotes side by side.</p><p>From downtown high-rises to suburban homes across Harris County, compare movers who understand Houston traffic, summer heat, and building access rules.</p>';
        $below = '<p>Before you book, confirm licensing, insurance, and a written estimate that matches your inventory. Ask about stairs, elevators, parking, and packing options common in Houston. Move Smoth lists verified movers so you can compare options with clearer data.</p>';

        $payload = [
            'city_id' => $houston->id,
            'slug' => 'houston',
            'meta_title' => 'Houston Movers 2026 — Top Companies, Free Quotes',
            'meta_description' => 'Compare licensed Houston movers for local and long-distance moves. Check reviews and request free quotes from trusted moving companies in Houston, TX.',
            'heading' => 'Best Houston Movers for Local & Long-Distance Moves',
            'content' => $content,
            'content_below' => $below,
            'is_active' => 1,
            'updated_at' => now(),
        ];

        $existing = DB::table('city_contents')->where('city_id', $houston->id)->orWhere('slug', 'houston')->first();
        if ($existing) {
            DB::table('city_contents')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('city_contents')->insert($payload);
        }
    }

    private function deactivateOldCitySlugs(): void
    {
        if (!Schema::hasTable('city_contents')) {
            return;
        }

        DB::table('city_contents')
            ->where('slug', 'like', '%old%')
            ->update(['is_active' => 0, 'updated_at' => now()]);
    }

    private function seedCuratedMoversForPriorityMarkets(): void
    {
        if (!Schema::hasTable('top_movers') || !Schema::hasTable('bottom_movers')) {
            return;
        }

        $pool = Company::where('is_active', true)
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->orderBy('name')
            ->take(24)
            ->get();

        if ($pool->isEmpty()) {
            return;
        }

        DB::table('top_mover_city')->delete();
        DB::table('top_mover_state')->delete();
        DB::table('bottom_mover_city')->delete();
        DB::table('bottom_mover_state')->delete();
        DB::table('top_movers')->delete();
        DB::table('bottom_movers')->delete();

        $stateTargets = ['texas', 'illinois', 'washington'];
        $cityTargets = [
            ['illinois', 'chicago'],
            ['washington', 'seattle'],
            ['washington', 'vancouver'],
            ['texas', 'houston'],
        ];
        $badges = ['Best Overall', 'Top Rated', 'Best Value', 'Editor Pick', 'Trusted Local'];

        $order = 1;
        foreach ($pool->take(12) as $i => $comp) {
            $tmId = DB::table('top_movers')->insertGetId([
                'company_id' => $comp->id,
                'order' => $order++,
                'badge' => $badges[$i % count($badges)],
                'heading_1' => 'Licensed & Insured',
                'heading_2' => 'Transparent Estimates',
                'heading_3' => 'Verified Reviews',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($stateTargets as $slug) {
                $sid = State::where('slug', $slug)->value('id');
                if ($sid) {
                    DB::table('top_mover_state')->insertOrIgnore(['top_mover_id' => $tmId, 'state_id' => $sid]);
                }
            }

            foreach ($cityTargets as [$ss, $cs]) {
                $st = State::where('slug', $ss)->first();
                if (!$st) {
                    continue;
                }
                $city = City::where('state_id', $st->id)->whereHas('content', fn ($q) => $q->where('slug', $cs))->first()
                    ?: City::where('state_id', $st->id)->where('name', 'like', ucwords(str_replace('-', ' ', $cs)) . '%')->first();
                if ($city) {
                    DB::table('top_mover_city')->insertOrIgnore(['top_mover_id' => $tmId, 'city_id' => $city->id]);
                }
            }
        }

        $order = 1;
        foreach ($pool->slice(3, 15) as $comp) {
            $bmId = DB::table('bottom_movers')->insertGetId([
                'company_id' => $comp->id,
                'order' => $order++,
                'content' => '<p>' . e($comp->name) . ' is a Move Smoth listed moving company with verified profile details. Compare ratings, credentials, and request a free quote for your move.</p>',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($stateTargets as $slug) {
                $sid = State::where('slug', $slug)->value('id');
                if ($sid) {
                    DB::table('bottom_mover_state')->insertOrIgnore(['bottom_mover_id' => $bmId, 'state_id' => $sid]);
                }
            }

            foreach ($cityTargets as [$ss, $cs]) {
                $st = State::where('slug', $ss)->first();
                if (!$st) {
                    continue;
                }
                $city = City::where('state_id', $st->id)->whereHas('content', fn ($q) => $q->where('slug', $cs))->first()
                    ?: City::where('state_id', $st->id)->where('name', 'Houston')->first();
                if ($city) {
                    DB::table('bottom_mover_city')->insertOrIgnore(['bottom_mover_id' => $bmId, 'city_id' => $city->id]);
                }
            }
        }
    }
}
