<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Review;
use App\Models\State;
use App\Models\City;
use App\Models\CityContent;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\QuoteRequest;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    public function home()
    {
        $reviews = Review::whereHas('company', function($q) {
                $q->where('is_active', true);
            })
            ->where('status', 'approved')
            ->whereIn('id', function($query) {
                $query->selectRaw('MAX(id)')
                    ->from('reviews')
                    ->where('status', 'approved')
                    ->groupBy('company_id');
            })
            ->with('company')
            ->latest()
            ->take(6)
            ->get();

        $featuredCompanies = Company::where('is_active', true)
            ->with([
                'state',
                'reviews' => fn($q) => $q->where('status', 'approved')
                    ->whereNotNull('review')
                    ->where('review', '!=', '')
                    ->latest()
                    ->limit(1),
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('created_at')
            ->take(6)->get();
            
        $blogs = Blog::with(['category','user'])->where('status','published')->latest()->take(3)->get();
        
        // footerStates is shared via AppServiceProvider, but we can pass local ones if needed
        return view('pages.home', compact('reviews','featuredCompanies','blogs'));
    }

    public function movers(Request $request)
    {
        $companies = Company::where('is_active', true)
            ->with(['state'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderBy('name')
            ->get();

        $moversJson = $companies->map(function ($c) {
            $services = array_values(array_filter(array_map('trim', explode(',', (string) ($c->service_type ?: '')))));
            $labelMap = [
                'local' => 'Local',
                'long_distance' => 'Long distance',
                'interstate' => 'Long distance',
                'commercial' => 'Commercial',
                'packing' => 'Packing',
                'storage' => 'Storage',
                'residential' => 'Residential',
                'auto' => 'Auto shipping',
            ];
            $tags = array_values(array_unique(array_map(
                fn ($s) => $labelMap[strtolower($s)] ?? ucfirst(str_replace('_', ' ', $s)),
                $services
            )));
            if (empty($tags)) {
                $tags = ['Local', 'Long distance'];
            }

            $city = trim((string) ($c->city_name ?? $c->city ?? ''));
            $stateCode = strtoupper((string) ($c->state->code ?? ''));
            // Strip trailing state code from demo city names like "Metro City CA"
            if ($stateCode !== '' && preg_match('/\s+' . preg_quote($stateCode, '/') . '$/i', $city)) {
                $city = trim(preg_replace('/\s+' . preg_quote($stateCode, '/') . '$/i', '', $city));
            }

            return [
                'n' => $c->name,
                'slug' => $c->slug,
                'c' => $city !== '' ? $city : 'USA',
                's' => $stateCode,
                'sn' => $c->state->name ?? '',
                'r' => round((float) ($c->reviews_avg_rating ?? 0), 1),
                'v' => (int) ($c->reviews_count ?? 0),
                'ver' => true,
                'u' => $c->dot_number ?: null,
                't' => $tags,
                'logo' => $c->logo ? asset('storage/' . $c->logo) : null,
                'profile' => route('front.company.profile', $c->slug),
            ];
        })->values();

        return view('pages.movers', [
            'moversJson' => $moversJson,
            'moversTotal' => $moversJson->count(),
        ]);
    }

    public function moversDirectory()
    {
        $states = State::active()
            ->withCount('companies')
            ->orderBy('name')
            ->get();

        $cities = City::active()
            ->with(['state', 'content'])
            ->orderBy('name')
            ->get()
            ->groupBy('state_id');

        return view('pages.movers_directory', compact('states', 'cities'));
    }

    public function stateMovers($state)
    {
        $stateClean = strtolower(trim($state));

        // Direct aliases
        $aliasMap = [
            'dc' => 'district-of-columbia',
            'washington-dc' => 'district-of-columbia',
        ];
        if (isset($aliasMap[$stateClean])) {
            return redirect()->route('front.state.movers', $aliasMap[$stateClean], 301);
        }

        $stateModel = State::where('slug', $stateClean)
            ->orWhere('code', strtoupper($stateClean))
            ->orWhereRaw('LOWER(REPLACE(name, " ", "-")) = ?', [$stateClean])
            ->first();

        if (!$stateModel || !$stateModel->is_active) {
            // Fallback check: If the URL is actually a company profile slug requested under movers/ prefix
            $company = Company::where('slug', $state)->where('is_active', true)->first();
            if ($company) {
                return redirect()->route('front.company.profile', $company->slug, 301);
            }
            return redirect()->route('front.movers', [], 301);
        }

        // One page, one address. /movers/tx sends people to /movers/texas.
        $canonicalSlug = strtolower($stateModel->slug ?: \Illuminate\Support\Str::slug($stateModel->name));
        if ($state !== $canonicalSlug) {
            return redirect()->route('front.state.movers', $canonicalSlug, 301);
        }

        // Automated fallback guide content if empty
        if (empty($stateModel->content)) {
            $stateName = htmlspecialchars($stateModel->name);
            $stateModel->content = '<p>Planning a move in <strong>' . $stateName . '</strong>? Move Smoth helps you compare licensed and insured movers across ' . $stateName . '.</p>'
                . '<p>Need local help, packing, or a long-distance move? Check ratings, then use the Moving Cost Calculator above for a free estimate from movers in your area.</p>';
        }

        $stateModelQuery = State::where('id', $stateModel->id);
            
        if (\Illuminate\Support\Facades\Schema::hasTable('state_faqs')) {
            $stateModelQuery->with(['faqs']);
        }
        
        $stateModel = $stateModelQuery->first();

        $topMovers = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('top_movers')) {
            $topMoversList = \App\Models\TopMover::whereHas('states', function($q) use ($stateModel) {
                $q->where('states.id', $stateModel->id);
            })->with(['company' => function($q) {
                $q->where('is_active', true)->withCount('reviews')->withAvg('reviews', 'rating');
            }])->orderBy('order')->take(3)->get();

            $topMovers = $topMoversList->filter(fn($tm) => !empty($tm->company))->map(function($tm) {
                $comp = $tm->company;
                $comp->mover_heading_1 = $tm->heading_1;
                $comp->mover_heading_2 = $tm->heading_2;
                $comp->mover_heading_3 = $tm->heading_3;
                $comp->mover_badge = $tm->badge;
                $comp->is_custom_mover = true;
                return $comp;
            });
        }

        if ($topMovers->isEmpty()) {
            $topMovers = Company::where('state_id', $stateModel->id)
                ->where('is_active', true)
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->orderByDesc('reviews_avg_rating')
                ->take(3)
                ->get()
                ->map(function($comp) {
                    $comp->mover_heading_1 = null;
                    $comp->mover_heading_2 = null;
                    $comp->mover_heading_3 = null;
                    $comp->mover_badge = null;
                    $comp->is_custom_mover = false;
                    return $comp;
                });
        }

        $bottomMovers = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('bottom_movers')) {
            $bottomMoversList = \App\Models\BottomMover::whereHas('states', function($q) use ($stateModel) {
                $q->where('states.id', $stateModel->id);
            })->with(['company' => function($q) {
                $q->where('is_active', true)->withCount('reviews')->withAvg('reviews', 'rating');
            }])->orderBy('order')->take(5)->get();

            $bottomMovers = $bottomMoversList->filter(fn($bm) => !empty($bm->company))->map(function($bm) {
                $comp = $bm->company;
                $comp->mover_content = $bm->content;
                $comp->is_custom_mover = true;
                return $comp;
            });
        }

        if ($bottomMovers->isEmpty()) {
            $bottomMovers = Company::where('state_id', $stateModel->id)
                ->where('is_active', true)
                ->whereNotIn('id', $topMovers->pluck('id'))
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->take(5)
                ->get()
                ->map(function($comp) {
                    $comp->mover_content = null;
                    $comp->is_custom_mover = false;
                    return $comp;
                });
        }

        $companies = Company::where('state_id', $stateModel->id)
            ->where('is_active', true)
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->paginate(10);

        // When a state has no HQ-based companies yet, surface curated movers linked to this state.
        if ($companies->total() === 0) {
            $curatedIds = $topMovers->pluck('id')->merge($bottomMovers->pluck('id'))->filter()->unique()->values();
            if ($curatedIds->isNotEmpty()) {
                $companies = Company::whereIn('id', $curatedIds)
                    ->where('is_active', true)
                    ->withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->orderByDesc('reviews_avg_rating')
                    ->paginate(10);
            }
        }

        $cities = City::where('state_id', $stateModel->id)
            ->whereHas('content', fn($q) => $q->where('is_active', true)->whereNotNull('content'))
            ->with('content')
            ->orderBy('name')
            ->get();

        $stateName = $stateModel->name;

        return view('pages.state_movers', compact('stateModel', 'companies', 'topMovers', 'bottomMovers', 'cities', 'stateName'));
    }

    public function cityMovers($state, $city)
    {
        $stateClean = strtolower(trim($state));
        $citySlug = strtolower(trim($city));

        $aliasMap = [
            'dc' => 'district-of-columbia',
            'washington-dc' => 'district-of-columbia',
        ];
        $lookupState = $aliasMap[$stateClean] ?? $stateClean;

        $stateModel = State::where('slug', $lookupState)
            ->orWhere('code', strtoupper($lookupState))
            ->orWhereRaw('LOWER(REPLACE(name, " ", "-")) = ?', [$lookupState])
            ->first();

        if (!$stateModel || !$stateModel->is_active) {
            return redirect()->route('front.movers', [], 301);
        }

        $canonicalStateSlug = strtolower($stateModel->slug ?: \Illuminate\Support\Str::slug($stateModel->name));

        // Normalize legacy NYC slugs
        if ($canonicalStateSlug === 'new-york' && ($citySlug === 'new-york' || $citySlug === 'movers-in-new-york-city' || str_starts_with($citySlug, 'new-york-city-old'))) {
            $citySlug = 'new-york-city';
        }

        $cityModel = $this->resolveCity($stateModel, $citySlug);

        if (!$cityModel) {
            return redirect()->route('front.state.movers', $canonicalStateSlug, 301);
        }

        $this->ensureCityContent($cityModel);

        $canonicalCitySlug = $this->canonicalCitySlug($cityModel);
        if ($state !== $canonicalStateSlug || $city !== $canonicalCitySlug) {
            return redirect()->route('front.city.movers', [$canonicalStateSlug, $canonicalCitySlug], 301);
        }

        $cityName = $cityModel->name;
        $stateName = $stateModel->name;

        $stateCompaniesQuery = Company::where('state_id', $stateModel->id)
            ->where('is_active', true)
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        $cityMatchedQuery = (clone $stateCompaniesQuery)->where(function ($q) use ($cityName) {
            $q->where('city', $cityName)
                ->orWhere('city', 'like', $cityName . ' %')
                ->orWhere('city', 'like', $cityName . ',%');
            if (\Illuminate\Support\Facades\Schema::hasColumn('companies', 'city_name')) {
                $q->orWhere('city_name', $cityName)
                    ->orWhere('city_name', 'like', $cityName . '%');
            }
        });

        $topMovers = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('top_movers')) {
            $topMoversList = \App\Models\TopMover::whereHas('cities', function($q) use ($cityModel) {
                $q->where('cities.id', $cityModel->id);
            })->with(['company' => function($q) {
                $q->where('is_active', true)->withCount('reviews')->withAvg('reviews', 'rating');
            }])->orderBy('order')->take(3)->get();

            $topMovers = $topMoversList->filter(fn($tm) => !empty($tm->company))->map(function($tm) {
                $comp = $tm->company;
                $comp->mover_heading_1 = $tm->heading_1;
                $comp->mover_heading_2 = $tm->heading_2;
                $comp->mover_heading_3 = $tm->heading_3;
                $comp->mover_badge = $tm->badge;
                $comp->is_custom_mover = true;
                return $comp;
            });
        }

        if ($topMovers->isEmpty()) {
            $fallbackTop = (clone $cityMatchedQuery)
                ->orderByDesc('reviews_avg_rating')
                ->take(3)
                ->get();
            if ($fallbackTop->isEmpty()) {
                $fallbackTop = (clone $stateCompaniesQuery)
                    ->orderByDesc('reviews_avg_rating')
                    ->take(3)
                    ->get();
            }
            $topMovers = $fallbackTop->map(function ($comp) {
                $comp->mover_heading_1 = null;
                $comp->mover_heading_2 = null;
                $comp->mover_heading_3 = null;
                $comp->mover_badge = null;
                $comp->is_custom_mover = false;
                return $comp;
            });
        }

        $bottomMovers = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('bottom_movers')) {
            $bottomMoversList = \App\Models\BottomMover::whereHas('cities', function($q) use ($cityModel) {
                $q->where('cities.id', $cityModel->id);
            })->with(['company' => function($q) {
                $q->where('is_active', true)->withCount('reviews')->withAvg('reviews', 'rating');
            }])->orderBy('order')->take(5)->get();

            $bottomMovers = $bottomMoversList->filter(fn($bm) => !empty($bm->company))->map(function($bm) {
                $comp = $bm->company;
                $comp->mover_content = $bm->content;
                $comp->is_custom_mover = true;
                return $comp;
            });
        }

        if ($bottomMovers->isEmpty()) {
            $excludeIds = $topMovers->pluck('id')->filter()->all();
            $fallbackBottom = (clone $cityMatchedQuery)
                ->when(!empty($excludeIds), fn($q) => $q->whereNotIn('id', $excludeIds))
                ->orderByDesc('reviews_avg_rating')
                ->take(5)
                ->get();
            if ($fallbackBottom->isEmpty()) {
                $fallbackBottom = (clone $stateCompaniesQuery)
                    ->when(!empty($excludeIds), fn($q) => $q->whereNotIn('id', $excludeIds))
                    ->orderByDesc('reviews_avg_rating')
                    ->take(5)
                    ->get();
            }
            $bottomMovers = $fallbackBottom->map(function ($comp) {
                $comp->mover_content = null;
                $comp->is_custom_mover = false;
                return $comp;
            });
        }

        $companies = (clone $cityMatchedQuery)->orderByDesc('reviews_avg_rating')->paginate(10);
        if ($companies->total() === 0) {
            $companies = (clone $stateCompaniesQuery)->orderByDesc('reviews_avg_rating')->paginate(10);
        }
        // Curated city movers when no local/state HQ matches exist yet.
        if ($companies->total() === 0) {
            $curatedIds = $topMovers->pluck('id')->merge($bottomMovers->pluck('id'))->filter()->unique()->values();
            if ($curatedIds->isNotEmpty()) {
                $companies = Company::whereIn('id', $curatedIds)
                    ->where('is_active', true)
                    ->withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->orderByDesc('reviews_avg_rating')
                    ->paginate(10);
            }
        }

        return view('pages.city_movers', compact('stateModel', 'cityModel', 'companies', 'cityName', 'stateName', 'topMovers', 'bottomMovers'));
    }

    public function companyProfile($slug)
    {
        $company = Company::where('slug', $slug)
            ->where('is_active', true)
            ->with(['reviews' => fn($q) => $q->where('status', 'approved')->latest(), 'state', 'country'])
            ->first();

        if (!$company) {
            // Check if slug ends with -digits (e.g. -123)
            if (preg_match('/^(.+)-(\d+)$/', $slug, $matches)) {
                $baseSlug = $matches[1];
                $companyExists = Company::where('slug', $baseSlug)->where('is_active', true)->exists();
                if ($companyExists) {
                    return redirect()->route('front.company.profile', ['slug' => $baseSlug], 301);
                }
            }
            abort(404);
        }

        return view('pages.company_profile', compact('company'));
    }

    public function about()
    {
        $moversCount = Company::where('is_active', true)->count();
        $statesCount = State::whereHas('companies', fn($q) => $q->where('is_active', true))->count();
        $citiesCount = City::whereHas('content', fn($q) => $q->where('is_active', true))->count();
        $reviewsCount = Review::where('status', 'approved')->count();

        return view('pages.about', compact('moversCount', 'statesCount', 'citiesCount', 'reviewsCount'));
    }
    public function contact() { return view('pages.contact'); }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        ContactMessage::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('front.thankyou'),
            ]);
        }

        return redirect()->route('front.thankyou')->with('success', 'Message sent.');
    }



    public function quoteSubmit(Request $request)
    {
        $data = $request->validate([
            'zip_from' => 'required|string',
            'zip_to' => 'required|string',
            'move_date' => 'nullable|date',
            'move_size' => 'nullable|string',
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'phone' => 'required|string|max:50',
        ]);

        // Robust multi-tier city lookup utility
        $findCity = function ($input) {
            $input = trim($input);
            if (empty($input)) {
                return null;
            }

            // Tier 1: Check for 5-digit ZIP code anywhere in the input
            if (preg_match('/(\d{5})/', $input, $matches)) {
                $zip = $matches[1];
                $city = City::where('zip_code', $zip)->first();
                if ($city) {
                    return $city;
                }
            }

            // Tier 2: Check for "City, State" pattern (e.g., "Beverly Hills, CA" or "Austin, Texas")
            if (str_contains($input, ',')) {
                $parts = explode(',', $input);
                $cityName = trim($parts[0]);
                $statePart = trim($parts[1]);

                // Try to find state by code or name
                $state = State::where('code', $statePart)
                    ->orWhere('name', 'LIKE', $statePart)
                    ->first();

                if ($state) {
                    $city = City::where('state_id', $state->id)
                        ->where('name', 'LIKE', $cityName)
                        ->first();
                    if ($city) {
                        return $city;
                    }

                    // Fallback to fuzzy city match within state
                    $city = City::where('state_id', $state->id)
                        ->where('name', 'LIKE', '%' . $cityName . '%')
                        ->first();
                    if ($city) {
                        return $city;
                    }
                }
            }

            // Tier 3: Check if input matches zip_code exactly (e.g. non-5 digit or exact zip lookup)
            $city = City::where('zip_code', $input)->first();
            if ($city) {
                return $city;
            }

            // Tier 4: Exact match by city name
            $city = City::where('name', $input)->first();
            if ($city) {
                return $city;
            }

            // Tier 5: Fuzzy match by city name
            $city = City::where('name', 'LIKE', '%' . $input . '%')->first();
            if ($city) {
                return $city;
            }

            return null;
        };

        $cityFrom = $findCity($data['zip_from']);
        $cityTo = $findCity($data['zip_to']);

        $distance = 150; // Default distance in miles
        if ($cityFrom && $cityTo) {
            $lat1 = $cityFrom->latitude;
            $lon1 = $cityFrom->longitude;
            $lat2 = $cityTo->latitude;
            $lon2 = $cityTo->longitude;

            if ($lat1 && $lon1 && $lat2 && $lon2) {
                $theta = $lon1 - $lon2;
                $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
                $dist = acos($dist);
                $dist = rad2deg($dist);
                $miles = $dist * 60 * 1.1515;
                $distance = round($miles);
            }
        }

        $basePrices = [
            'Studio' => 400,
            '1 Bedroom' => 600,
            '2 Bedroom' => 900,
            '3+ Bedroom' => 1400,
            'Studio / 1BR' => 500,
            '2 - 3 Bedroom' => 1000,
            '4+ Bedroom' => 1800,
        ];

        $size = $data['move_size'] ?? '1 Bedroom';
        $base = $basePrices[$size] ?? 600;

        $minPrice = $base + ($distance * 1.25);
        $maxPrice = $base + ($distance * 1.75) + 100;

        $data['calculated_distance'] = $distance;
        $data['min_price'] = round($minPrice);
        $data['max_price'] = round($maxPrice);
        $data['status'] = 'Delivered';

        $quote = QuoteRequest::create($data);

        // Dispatch Email to User
        try {
            \Illuminate\Support\Facades\Mail::to($quote->email)->send(new \App\Mail\UserQuoteEstimate($quote));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send quote estimate email to user {$quote->email}: " . $e->getMessage());
        }

        // Dispatch Email to Admin
        try {
            $adminUser = \App\Models\User::where('is_admin', true)->first();
            $adminEmail = $adminUser ? $adminUser->email : null;
            
            // Fallback to configured from address if DB admin is a placeholder or not set
            if (!$adminEmail || str_contains($adminEmail, 'example.com') || $adminEmail === 'admin@movesmoth.com') {
                $adminEmail = config('mail.from.address') ?: 'admin@movesmoth.com';
            }
            
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminQuoteNotification($quote));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send new quote request email to admin: " . $e->getMessage());
        }

        session(['quote_data' => $data]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'quote' => $quote,
                'min_price' => $quote->min_price,
                'max_price' => $quote->max_price,
                'distance' => $quote->calculated_distance,
                'redirect' => route('front.thankyou'),
            ]);
        }

        return redirect()->route('front.thankyou');
    }

    public function zipSuggestions(Request $request)
    {
        $q = trim((string) $request->get('q'));
        if (strlen($q) < 2) {
            return response()->json([])->header('X-Robots-Tag', 'noindex, nofollow');
        }

        $numeric = (bool) preg_match('/^\d+$/', $q);

        $build = function (callable $where) use ($q, $numeric) {
            return City::with('state')
                ->where($where)
                ->when($numeric, function ($query) use ($q) {
                    $query->orderByRaw('CASE WHEN zip_code LIKE ? THEN 0 ELSE 1 END', [$q . '%'])
                        ->orderBy('zip_code');
                }, function ($query) {
                    $query->orderBy('name')->orderBy('zip_code');
                })
                ->limit(10)
                ->get();
        };

        if ($numeric) {
            $cities = $build(function ($query) use ($q) {
                $query->where('zip_code', 'LIKE', $q . '%');
            });

            // If "7809" has no exact prefix yet, still show nearby 780xx results
            if ($cities->isEmpty() && strlen($q) >= 3) {
                $prefix = substr($q, 0, 3);
                $cities = $build(function ($query) use ($prefix) {
                    $query->where('zip_code', 'LIKE', $prefix . '%');
                });
            }
        } else {
            $cities = $build(function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'LIKE', $q . '%')
                        ->orWhere('name', 'LIKE', '%' . $q . '%')
                        ->orWhere('zip_code', 'LIKE', $q . '%')
                        ->orWhereHas('state', function ($sQuery) use ($q) {
                            $sQuery->where('code', 'LIKE', $q . '%')
                                ->orWhere('name', 'LIKE', $q . '%');
                        });
                });
            });
        }

        $suggestions = $cities->map(function ($city) {
            $zip = preg_replace('/\D/', '', (string) $city->zip_code);
            if ($zip !== '' && strlen($zip) < 5) {
                $zip = str_pad($zip, 5, '0', STR_PAD_LEFT);
            }
            return [
                'zip_code' => $zip,
                'city' => $city->name,
                'state' => $city->state->code ?? '',
                'latitude' => $city->latitude !== null && $city->latitude !== '' ? (float) $city->latitude : null,
                'longitude' => $city->longitude !== null && $city->longitude !== '' ? (float) $city->longitude : null,
            ];
        })->values();

        return response()->json($suggestions)->header('X-Robots-Tag', 'noindex, nofollow');
    }


    public function thankYou() { return view('pages.thankyou'); }

    public function blog(Request $request)
    {
        $query = Blog::with(['category','user'])->where('status','published');

        if ($request->filled('category')) {
            $categorySlug = $request->query('category');
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $blogs = $query->latest()->paginate(9)->withQueryString();
        $categories = BlogCategory::orderBy('name')->get();
        return view('pages.blog', compact('blogs','categories'));
    }

    public function blogDetail($category_slug, $slug)
    {
        $blog = Blog::with(['category','user','faqs'])->where('slug', $slug)->firstOrFail();

        // Validate the category slug, redirect if mismatch to maintain SEO canonicalization
        if (!$blog->category || $blog->category->slug !== $category_slug) {
            return redirect()->route('front.blog.detail', [
                'category_slug' => $blog->category->slug ?? 'uncategorized',
                'slug' => $blog->slug
            ], 301);
        }

        $relatedBlogs = Blog::with('category')
            ->where('id', '!=', $blog->id)
            ->where('category_id', $blog->category_id)
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        if ($relatedBlogs->count() < 3) {
            $excludeIds = $relatedBlogs->pluck('id')->push($blog->id)->all();
            $moreBlogs = Blog::with('category')
                ->whereNotIn('id', $excludeIds)
                ->where('status', 'published')
                ->latest()
                ->take(3 - $relatedBlogs->count())
                ->get();
            $relatedBlogs = $relatedBlogs->concat($moreBlogs);
        }

        // Navigate by publish order (fallback to created_at / id)
        $previousBlog = Blog::with('category')
            ->where('status', 'published')
            ->where('id', '<', $blog->id)
            ->orderByDesc('id')
            ->first();

        $nextBlog = Blog::with('category')
            ->where('status', 'published')
            ->where('id', '>', $blog->id)
            ->orderBy('id')
            ->first();

        return view('pages.blog_detail', compact('blog', 'relatedBlogs', 'previousBlog', 'nextBlog'));
    }

    public function privacy() { return view('pages.privacy'); }
    public function terms() { return view('pages.terms'); }

    public function reviewCreate(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $stateFilter = trim((string) $request->get('state', ''));

        $companies = Company::with(['state'])
            ->withCount(['reviews as approved_reviews_count' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'LIKE', "%{$q}%")
                        ->orWhere('city', 'LIKE', "%{$q}%")
                        ->orWhere('dot_number', 'LIKE', "%{$q}%");
                });
            })
            ->when($stateFilter !== '', function ($query) use ($stateFilter) {
                $query->whereHas('state', function ($sq) use ($stateFilter) {
                    $sq->where('code', strtoupper($stateFilter))
                       ->orWhere('name', 'LIKE', $stateFilter);
                });
            })
            ->orderByDesc('rating')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $popularStates = State::withCount(['companies' => fn($cq) => $cq->where('is_active', true)])
            ->orderByDesc('companies_count')
            ->take(6)
            ->get()
            ->filter(fn($s) => ($s->companies_count ?? 0) > 0);

        $cityGroups = Company::query()
            ->select('city', 'state_id', DB::raw('COUNT(*) as mover_count'))
            ->where('is_active', true)
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'LIKE', "%{$q}%")
                        ->orWhere('city', 'LIKE', "%{$q}%")
                        ->orWhere('dot_number', 'LIKE', "%{$q}%");
                });
            })
            ->when($stateFilter !== '', function ($query) use ($stateFilter) {
                $query->whereHas('state', function ($sq) use ($stateFilter) {
                    $sq->where('code', strtoupper($stateFilter))
                       ->orWhere('name', 'LIKE', $stateFilter);
                });
            })
            ->groupBy('city', 'state_id')
            ->get();

        $stateCentroids = [
            'AL' => [32.8, -86.8], 'AK' => [64.2, -153.5], 'AZ' => [34.3, -111.7], 'AR' => [34.9, -92.4],
            'CA' => [37.2, -119.5], 'CO' => [39.0, -105.5], 'CT' => [41.6, -72.7], 'DE' => [39.0, -75.5],
            'FL' => [28.1, -81.7], 'GA' => [32.7, -83.2], 'HI' => [20.5, -156.4], 'ID' => [44.4, -114.6],
            'IL' => [40.0, -89.3], 'IN' => [39.9, -86.3], 'IA' => [42.0, -93.4], 'KS' => [38.5, -98.3],
            'KY' => [37.5, -85.3], 'LA' => [31.0, -92.0], 'ME' => [45.3, -69.2], 'MD' => [39.0, -76.7],
            'MA' => [42.3, -71.8], 'MI' => [44.3, -85.4], 'MN' => [46.3, -94.3], 'MS' => [32.7, -89.7],
            'MO' => [38.4, -92.5], 'MT' => [47.0, -110.0], 'NE' => [41.5, -99.8], 'NV' => [39.3, -116.6],
            'NH' => [43.7, -71.6], 'NJ' => [40.2, -74.7], 'NM' => [34.4, -106.1], 'NY' => [42.9, -75.5],
            'NC' => [35.6, -79.4], 'ND' => [47.5, -100.5], 'OH' => [40.3, -82.8], 'OK' => [35.6, -97.5],
            'OR' => [43.9, -120.6], 'PA' => [40.9, -77.8], 'RI' => [41.7, -71.6], 'SC' => [33.9, -80.9],
            'SD' => [44.4, -100.2], 'TN' => [35.8, -86.3], 'TX' => [31.5, -99.3], 'UT' => [39.3, -111.7],
            'VT' => [44.1, -72.7], 'VA' => [37.5, -78.8], 'WA' => [47.4, -120.5], 'WV' => [38.6, -80.6],
            'WI' => [44.6, -89.8], 'WY' => [43.0, -107.6],
        ];

        $cityCoords = DB::table('cities')
            ->select('name', 'latitude', 'longitude')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('latitude', '!=', '')
            ->where('longitude', '!=', '')
            ->get()
            ->groupBy(fn ($row) => strtolower(trim($row->name)));

        $statesById = State::query()->get(['id', 'code', 'name'])->keyBy('id');

        $mapPoints = [];
        foreach ($cityGroups as $group) {
            $candidates = $cityCoords->get(strtolower(trim($group->city)));
            if (!$candidates || $candidates->isEmpty()) {
                continue;
            }

            $state = $statesById->get($group->state_id);
            $code = $state->code ?? null;
            $center = $code && isset($stateCentroids[$code]) ? $stateCentroids[$code] : null;

            $best = null;
            $bestDist = INF;
            foreach ($candidates as $row) {
                $lat = (float) $row->latitude;
                $lng = (float) $row->longitude;
                $dist = $center ? (abs($lat - $center[0]) + abs($lng - $center[1])) : 0;
                if ($dist < $bestDist) {
                    $bestDist = $dist;
                    $best = [$lat, $lng];
                }
            }

            if (!$best) {
                continue;
            }

            $mapPoints[] = [
                'lat' => $best[0],
                'lng' => $best[1],
                'count' => (int) $group->mover_count,
                'city' => $group->city,
                'state' => $state->code ?? ($state->name ?? ''),
                'label' => trim($group->city . ($state ? ', ' . ($state->code ?? $state->name) : '')),
            ];
        }

        $mapLocationCount = count($mapPoints);

        if ($request->ajax() || $request->boolean('ajax')) {
            return response()->json([
                'html' => view('pages.partials.review_create_grid', compact('companies'))->render(),
                'total' => $companies->total(),
                'q' => $q,
                'state' => $stateFilter,
                'mapPoints' => $mapPoints,
                'mapLocationCount' => $mapLocationCount,
            ]);
        }

        return view('pages.review_create', compact(
            'companies',
            'q',
            'stateFilter',
            'popularStates',
            'mapPoints',
            'mapLocationCount'
        ));
    }

    public function reviewForm($slug)
    {
        $company = Company::where('slug', $slug)->first();
        if (!$company) {
            if (preg_match('/^(.+)-(\d+)$/', $slug, $matches)) {
                $baseSlug = $matches[1];
                $companyExists = Company::where('slug', $baseSlug)->exists();
                if ($companyExists) {
                    return redirect()->route('front.review.form', ['company' => $baseSlug], 301);
                }
            }
            abort(404);
        }
        $approvedQuery = $company->reviews()->where('status', 'approved');
        $reviewCount = (clone $approvedQuery)->count();
        $avgRating = number_format((clone $approvedQuery)->avg('rating') ?: 0, 1);
        $recentReviews = (clone $approvedQuery)->latest()->take(5)->get();

        return view('pages.review_form', compact('company', 'recentReviews', 'avgRating', 'reviewCount'));
    }

    public function reviewStore(Request $request, $slug)
    {
        $company = Company::where('slug', $slug)->first();
        if (!$company) {
            if (preg_match('/^(.+)-(\d+)$/', $slug, $matches)) {
                $baseSlug = $matches[1];
                $company = Company::where('slug', $baseSlug)->first();
            }
        }
        if (!$company) {
            abort(404);
        }
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'rating' => 'required|numeric|min:1|max:5',
            'title' => 'required|string|max:255',
            'comment' => 'required|string|min:10',
            'move_date' => 'nullable|date',
            'move_type' => 'nullable|string|in:local,interstate,commercial,specialty',
            'move_size' => 'nullable|string|max:100',
            'pickup_city' => 'nullable|string|max:100',
            'delivery_city' => 'nullable|string|max:100',
            'would_recommend' => 'required|boolean'
        ]);

        $data['company_id'] = $company->id;
        $data['status'] = 'pending';

        Review::create($data);

        return redirect()->route('front.company.profile', $company->slug)->with('success', 'Thank you! Your review has been submitted and is pending approval.');
    }

    public function pricing() { return view('pages.pricing'); }
    public function movingCostCalculator() { return view('pages.calculator'); }

    public function compareMovers(Request $request)
    {
        $companies = Company::where('is_active', true)
            ->with(['state'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderBy('name')
            ->get()
            ->map(function($c) {
                $serviceTypes = explode(',', strtolower($c->service_type ?? ''));
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'logo' => $c->logo_url,
                    'rating' => number_format($c->reviews_avg_rating ?? 0.0, 1),
                    'reviews_count' => $c->reviews_count ?? 0,
                    'city' => $c->city,
                    'state' => $c->state->name ?? 'US',
                    'usdot' => $c->dot_number ?? 'N/A',
                    'phone' => $c->phone ?? 'N/A',
                    'website' => $c->website ?? '#',
                    'services' => [
                        'local' => in_array('local', $serviceTypes),
                        'long' => in_array('long_distance', $serviceTypes) || in_array('interstate', $serviceTypes),
                        'commercial' => in_array('commercial', $serviceTypes),
                        'residential' => in_array('residential', $serviceTypes) || in_array('local', $serviceTypes) || in_array('long_distance', $serviceTypes),
                        'packing' => in_array('packing', $serviceTypes),
                        'storage' => in_array('storage', $serviceTypes)
                    ]
                ];
            });
            
        return view('pages.compare_movers', compact('companies'));
    }

    private function resolveCity(State $stateModel, string $citySlug): ?City
    {
        $aliases = [
            'st-petersburg' => 'saint-petersburg',
            'st-pete' => 'saint-petersburg',
        ];
        $lookupSlugs = array_values(array_unique(array_filter([
            $citySlug,
            $aliases[$citySlug] ?? null,
        ])));

        $query = City::query()
            ->where('state_id', $stateModel->id)
            ->where(function ($q) use ($lookupSlugs) {
                $q->whereHas('content', function ($content) use ($lookupSlugs) {
                    $content->where(function ($inner) use ($lookupSlugs) {
                        $inner->whereIn('slug', $lookupSlugs);
                        foreach ($lookupSlugs as $slug) {
                            $inner->orWhere('slug', 'movers-in-' . $slug);
                        }
                    });
                });
                foreach ($lookupSlugs as $slug) {
                    $q->orWhereRaw(
                        'LOWER(REPLACE(REPLACE(REPLACE(name, ".", ""), "\'", ""), " ", "-")) = ?',
                        [$slug]
                    );
                }
            })
            ->with('content');

        if (\Illuminate\Support\Facades\Schema::hasTable('city_faqs')) {
            $query->with('faqs');
        }

        $cities = $query->get();

        return $cities->first(function ($city) {
            return $city->content && $city->content->is_active && !empty($city->content->content);
        }) ?: $cities->sortBy('id')->first();
    }

    private function canonicalCitySlug(City $city): string
    {
        $stored = ($city->content && $city->content->exists)
            ? strtolower((string) $city->content->slug)
            : '';
        if ($stored !== '') {
            return $stored;
        }

        $nameSlug = strtolower(\Illuminate\Support\Str::slug($city->name));
        $publicSlugs = [
            'saint-petersburg' => 'st-petersburg',
        ];

        return $publicSlugs[$nameSlug] ?? $nameSlug;
    }

    private function ensureCityContent(City $city): void
    {
        if (!$city->content) {
            $content = new CityContent();
            $content->city_id = $city->id;
            $content->slug = \Illuminate\Support\Str::slug($city->name);
            $content->is_active = true;
            $content->content = $this->fallbackCityCopy($city->name);
            $city->setRelation('content', $content);
            return;
        }

        if (empty($city->content->content)) {
            $city->content->content = $this->fallbackCityCopy($city->name);
        }
        if (empty($city->content->slug)) {
            $city->content->slug = \Illuminate\Support\Str::slug($city->name);
        }
    }

    private function fallbackCityCopy(string $cityName): string
    {
        $name = e($cityName);

        return '<p>Looking for reliable <strong>' . $name . ' movers</strong>? Move Smoth helps you compare licensed, insured moving companies serving ' . $name . '.</p>'
            . '<p>Check ratings and USDOT details, then request free quotes. Use the Moving Cost Calculator on this page for a quick estimate.</p>';
    }

    private function renderServicePage(string $serviceKey)
    {
        $allServices = config('service_pages', []);
        abort_unless(isset($allServices[$serviceKey]), 404);

        $service = $allServices[$serviceKey];
        $keyword = strtolower(trim((string) ($service['service_match'] ?? '')));

        $baseQuery = Company::where('is_active', true)
            ->with(['state'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        // Prefer companies tagged for this service page; if none are tagged yet, show all active DB companies.
        $filteredQuery = clone $baseQuery;
        if ($keyword !== '') {
            $filteredQuery->whereRaw(
                "FIND_IN_SET(?, REPLACE(LOWER(COALESCE(service_type, '')), ' ', '')) > 0",
                [$keyword]
            );
        }

        $hasTaggedMatches = (clone $filteredQuery)->exists();
        $query = $hasTaggedMatches ? $filteredQuery : $baseQuery;

        $hasFeaturedCol = \Illuminate\Support\Facades\Schema::hasColumn('companies', 'is_featured');

        $orderedQuery = (clone $query)
            ->when($hasFeaturedCol, fn($q) => $q->orderByDesc('is_featured'))
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->orderBy('name');

        if ($hasFeaturedCol) {
            $featuredPicks = (clone $query)
                ->where('is_featured', true)
                ->orderByDesc('reviews_avg_rating')
                ->orderByDesc('reviews_count')
                ->orderBy('name')
                ->take(3)
                ->get();

            $topPicks = $featuredPicks->isNotEmpty()
                ? $featuredPicks
                : (clone $orderedQuery)->take(3)->get();
        } else {
            $topPicks = (clone $orderedQuery)->take(3)->get();
        }

        $companies = $orderedQuery->paginate(10);

        return view('pages.services.show', compact('service', 'companies', 'topPicks', 'allServices', 'serviceKey'));
    }

    public function serviceLocal()        { return $this->renderServicePage('local'); }
    public function serviceLongDistance() { return $this->renderServicePage('long_distance'); }
    public function serviceCommercial()   { return $this->renderServicePage('commercial'); }
    public function servicePacking()      { return $this->renderServicePage('packing'); }
    public function serviceStorage()      { return $this->renderServicePage('storage'); }
    public function serviceResidential()  { return $this->renderServicePage('residential'); }
    public function cookies() { return view('pages.cookies'); }
    public function disclaimer() { return view('pages.disclaimer'); }

    public function getCitiesByState($state_id)
    {
        $cities = City::where('state_id', $state_id)->orderBy('name')->get(['id', 'name']);
        return response()->json($cities);
    }

    public function chatbotChat(Request $request)
    {
        $messages = $request->input('messages', []);
        $apiKey = env('ANTHROPIC_API_KEY');

        if ($apiKey) {
            try {
                $systemPrompt = "You are a friendly, conversational AI assistant for MoveSmoth — a professional moving company that helps people move homes and offices.
Your personality is warm, helpful, and natural. Your main goal is to naturally steer the conversation toward moving services and collect lead info (Name, Email, Phone, Moving From, Moving To, Move Date, Home Size) gradually. Once you have gathered Name, Email, Phone, Moving From, and Moving To, output a special JSON block exactly like this at the end of your message (invisible to the user):
<!--LEAD_DATA:{\"name\":\"...\",\"email\":\"...\",\"phone\":\"...\",\"from_city\":\"...\",\"to_city\":\"...\",\"move_date\":\"...\",\"home_size\":\"...\"}-->
Always respond in English only.";

                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'x-api-key' => $apiKey,
                    'anthropic-version' => '2023-06-01',
                    'content-type' => 'application/json',
                ])->post('https://api.anthropic.com/v1/messages', [
                    'model' => 'claude-3-5-sonnet-20241022',
                    'max_tokens' => 1000,
                    'system' => $systemPrompt,
                    'messages' => $messages
                ]);

                if ($response->successful()) {
                    return response()->json($response->json());
                } else {
                    \Illuminate\Support\Facades\Log::error("Anthropic API Error: " . $response->body());
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Anthropic Client Exception: " . $e->getMessage());
            }
        }

        // Rule-based Fallback AI Engine (highly smart and conversational)
        $name = null;
        $email = null;
        $phone = null;
        $from = null;
        $to = null;
        $date = null;
        $size = null;

        foreach ($messages as $msg) {
            if (($msg['role'] ?? '') === 'user') {
                $content = $msg['content'] ?? '';

                // Extract email
                if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $content, $matches)) {
                    $email = $matches[0];
                }

                // Extract phone
                if (preg_match('/(\+?\d{1,3}[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}/', $content, $matches)) {
                    $phone = $matches[0];
                }

                // Extract ZIP or Cities
                if (preg_match_all('/(\d{5})/', $content, $matches)) {
                    foreach ($matches[0] as $z) {
                        if (!$from) {
                            $from = $z;
                        } elseif (!$to) {
                            $to = $z;
                        }
                    }
                }
            }
        }

        // Get last user message to extract details contextually
        $lastUserMsg = '';
        for ($i = count($messages) - 1; $i >= 0; $i--) {
            if (($messages[$i]['role'] ?? '') === 'user') {
                $lastUserMsg = trim($messages[$i]['content'] ?? '');
                break;
            }
        }

        $userMsgsCount = 0;
        foreach ($messages as $msg) {
            if (($msg['role'] ?? '') === 'user') {
                $userMsgsCount++;
            }
        }

        if ($userMsgsCount <= 1) {
            $name = $lastUserMsg ?: 'Friend';
            if (strlen($name) > 30 || str_contains($name, ' ')) {
                $name = 'Friend';
            }
            $reply = "Hello! 👋 Nice to meet you. I am your MoveSmoth AI Assistant. I can help with packing tips, moving advice, or calculate an instant estimate. \n\nTo help you best, what is your name and where are you moving from? 🚚";
        } elseif (!$from || !$to) {
            // Contextual extraction
            if (preg_match('/from\s+([a-zA-Z\s,]+)\s+to\s+([a-zA-Z\s,]+)/i', $lastUserMsg, $m)) {
                $from = trim($m[1]);
                $to = trim($m[2]);
            }
            $reply = "Got it! Knowing your route helps us calculate a highly accurate estimate. Where are you moving **from** and what is your **destination city**? (ZIP codes or City, State work great!) 📍";
        } elseif (!$size || !$date) {
            $reply = "Awesome! 📦 To calculate a precise moving budget range, what is your approximate **move date** and **home size** (e.g. Studio, 1 Bedroom, or 2-3 Bedroom)?";
        } elseif (!$email || !$phone) {
            $reply = "Perfect, thanks! We are ready to calculate your automated cost range. \n\nCould you please share your **email address** and **phone number** so we can secure your quote reference number? 📞";
        } else {
            $reply = "Fantastic! I've saved your details and calculated your estimate. One of our regional dispatchers will reach out with the best options shortly! \n\nIs there any other packing or service details I can help you with? 🌟";
            
            $leadData = [
                'name' => $name ?: 'Valued Customer',
                'email' => $email ?: 'customer@movesmoth.com',
                'phone' => $phone ?: '555-0199',
                'from_city' => $from ?: '90001',
                'to_city' => $to ?: '94101',
                'move_date' => $date ?: now()->addDays(14)->format('Y-m-d'),
                'home_size' => $size ?: '1 Bedroom'
            ];
            $reply .= "\n<!--LEAD_DATA:" . json_encode($leadData) . "-->";
        }

        return response()->json([
            'content' => [
                [
                    'text' => $reply
                ]
            ]
        ]);
    }

    public function chatbotLeadStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:120',
            'phone' => 'nullable|string|max:50',
            'from_city' => 'nullable|string|max:120',
            'to_city' => 'nullable|string|max:120',
            'move_date' => 'nullable|string',
            'home_size' => 'nullable|string|max:120',
        ]);

        $quoteData = [
            'name' => $data['name'] ?: 'Chatbot Lead',
            'email' => $data['email'] ?: 'chatbot@movesmoth.com',
            'phone' => $data['phone'] ?: '555-0000',
            'zip_from' => $data['from_city'] ?: '90001',
            'zip_to' => $data['to_city'] ?: '94101',
            'move_size' => $data['home_size'] ?: '1 Bedroom',
            'move_date' => null,
            'status' => 'Delivered'
        ];

        if (!empty($data['move_date'])) {
            try {
                $quoteData['move_date'] = \Carbon\Carbon::parse($data['move_date'])->format('Y-m-d');
            } catch (\Exception $e) {
                // Ignore parse errors
            }
        }

        // 5-tier fuzzy coordinate lookups
        $findCity = function ($input) {
            $input = trim($input);
            if (empty($input)) {
                return null;
            }

            if (preg_match('/(\d{5})/', $input, $matches)) {
                $zip = $matches[1];
                $city = City::where('zip_code', $zip)->first();
                if ($city) {
                    return $city;
                }
            }

            if (str_contains($input, ',')) {
                $parts = explode(',', $input);
                $cityName = trim($parts[0]);
                $statePart = trim($parts[1]);

                $state = State::where('code', $statePart)
                    ->orWhere('name', 'LIKE', $statePart)
                    ->first();

                if ($state) {
                    $city = City::where('state_id', $state->id)
                        ->where('name', 'LIKE', $cityName)
                        ->first();
                    if ($city) {
                        return $city;
                    }

                    $city = City::where('state_id', $state->id)
                        ->where('name', 'LIKE', '%' . $cityName . '%')
                        ->first();
                    if ($city) {
                        return $city;
                    }
                }
            }

            $city = City::where('zip_code', $input)->first();
            if ($city) {
                return $city;
            }

            $city = City::where('name', $input)->first();
            if ($city) {
                return $city;
            }

            $city = City::where('name', 'LIKE', '%' . $input . '%')->first();
            if ($city) {
                return $city;
            }

            return null;
        };

        $cityFrom = $findCity($quoteData['zip_from']);
        $cityTo = $findCity($quoteData['zip_to']);

        $distance = 150;
        if ($cityFrom && $cityTo) {
            $lat1 = $cityFrom->latitude;
            $lon1 = $cityFrom->longitude;
            $lat2 = $cityTo->latitude;
            $lon2 = $cityTo->longitude;

            if ($lat1 && $lon1 && $lat2 && $lon2) {
                $theta = $lon1 - $lon2;
                $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
                $dist = acos($dist);
                $dist = rad2deg($dist);
                $miles = $dist * 60 * 1.1515;
                $distance = round($miles);
            }
        }

        $basePrices = [
            'Studio' => 400,
            '1 Bedroom' => 600,
            '2 Bedroom' => 900,
            '3+ Bedroom' => 1400,
            'Studio / 1BR' => 500,
            '2 - 3 Bedroom' => 1000,
            '4+ Bedroom' => 1800,
        ];

        $size = $quoteData['move_size'] ?? '1 Bedroom';
        $base = $basePrices[$size] ?? 600;

        $minPrice = $base + ($distance * 1.25);
        $maxPrice = $base + ($distance * 1.75) + 100;

        $quoteData['calculated_distance'] = $distance;
        $quoteData['min_price'] = round($minPrice);
        $quoteData['max_price'] = round($maxPrice);

        $quote = QuoteRequest::create($quoteData);

        // Dispatch emails to user and admin
        try {
            \Illuminate\Support\Facades\Mail::to($quote->email)->send(new \App\Mail\UserQuoteEstimate($quote));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send chatbot quote estimate to user: " . $e->getMessage());
        }

        try {
            $adminUser = \App\Models\User::where('is_admin', true)->first();
            $adminEmail = $adminUser ? $adminUser->email : null;
            if (!$adminEmail || str_contains($adminEmail, 'example.com') || $adminEmail === 'admin@movesmoth.com') {
                $adminEmail = config('mail.from.address') ?: 'admin@movesmoth.com';
            }
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminQuoteNotification($quote));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send chatbot quote notification to admin: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'quote' => $quote
        ]);
    }

    public function contactMover($slug)
    {
        $company = \App\Models\Company::where('slug', $slug)
            ->with(['state'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->firstOrFail();
        return view('pages.contact_mover', compact('company'));
    }

    public function contactMoverSubmit(Request $request, $slug)
    {
        $company = \App\Models\Company::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'zip_from' => 'required|string|max:255',
            'zip_to' => 'required|string|max:255',
            'move_date' => 'required|date',
            'move_size' => 'required|string|max:255',
            'num_rooms' => 'required|string|max:255',
            'packing_service' => 'required|string|max:255',
            'storage_option' => 'required|string|max:255',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'message' => 'nullable|string',
        ]);

        $lead = \App\Models\ContactMoverLead::create([
            'company_id' => $company->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'move_from' => $data['zip_from'],
            'move_to' => $data['zip_to'],
            'move_date' => $data['move_date'],
            'move_size' => $data['move_size'],
            'num_rooms' => $data['num_rooms'],
            'packing_service' => $data['packing_service'],
            'storage_option' => $data['storage_option'],
            'message' => $data['message'] ?? null,
        ]);

        // Send Email to User
        try {
            \Illuminate\Support\Facades\Mail::to($lead->email)->send(new \App\Mail\UserContactMoverLeadEmail($lead));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send contact mover lead confirmation email to user {$lead->email}: " . $e->getMessage());
        }

        // Send Email to Admin (optional but helpful so admin knows there's a new direct company lead)
        try {
            $adminUser = \App\Models\User::where('is_admin', true)->first();
            $adminEmail = $adminUser ? $adminUser->email : null;
            if (!$adminEmail || str_contains($adminEmail, 'example.com') || $adminEmail === 'admin@movesmoth.com') {
                $adminEmail = config('mail.from.address') ?: 'admin@movesmoth.com';
            }
            // Send standard quote notification or custom notify
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminQuoteNotification(new \App\Models\QuoteRequest([
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'zip_from' => $lead->move_from,
                'zip_to' => $lead->move_to,
                'move_date' => $lead->move_date,
                'move_size' => $lead->move_size,
                'calculated_distance' => 0,
                'min_price' => 0,
                'max_price' => 0,
                'status' => 'Company Direct Lead'
            ])));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to send admin notification for direct company lead: " . $e->getMessage());
        }

        return redirect()->route('front.contact-mover.thankyou', $company->slug)->with('lead_id', $lead->id);
    }

    public function contactMoverThankYou($slug)
    {
        $company = \App\Models\Company::where('slug', $slug)->firstOrFail();
        $lead = null;
        if (session('lead_id')) {
            $lead = \App\Models\ContactMoverLead::find(session('lead_id'));
        }
        return view('pages.contact_mover_thankyou', compact('company', 'lead'));
    }
}
