<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\ContactSubmission;
use App\Models\PartnerLogo;
use App\Models\Product;
use App\Mail\ContactAutoReplyMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Fetch featured products for home page chosen by admin in Website Settings
        $p1Id = CompanySetting::getVal('home_featured_product_1');
        $p2Id = CompanySetting::getVal('home_featured_product_2');
        $p3Id = CompanySetting::getVal('home_featured_product_3');

        $featuredIds = array_filter([$p1Id, $p2Id, $p3Id]);

        if (!empty($featuredIds)) {
            $featuredProducts = Product::whereIn('id', $featuredIds)
                ->get()
                ->sortBy(function ($model) use ($featuredIds) {
                    return array_search($model->id, $featuredIds);
                })
                ->values();

            if ($featuredProducts->count() < 3) {
                $remainingCount = 3 - $featuredProducts->count();
                $existingIds = $featuredProducts->pluck('id')->toArray();
                $fillProducts = Product::whereNotIn('id', $existingIds)
                    ->latest()
                    ->take($remainingCount)
                    ->get();
                $products = $featuredProducts->concat($fillProducts);
            } else {
                $products = $featuredProducts;
            }
        } else {
            $products = Product::latest()->take(3)->get();
        }
        $partnerLogos    = PartnerLogo::active()->get();
        $governmentLogos = PartnerLogo::active()->government()->get();
        $privateLogos    = PartnerLogo::active()->private()->get();
        $teamMembers     = \App\Models\TeamMember::where('is_active', true)->orderBy('order')->orderBy('id')->get();

        $heroVideo   = CompanySetting::getVal('hero_video_url', '/videos/headerberanda.mp4');
        $tagline     = CompanySetting::getVal('tagline', 'SMART MOBILITY SOLUTIONS');
        $description = CompanySetting::getVal('company_description', 'PT Andalan Reka Karya menghadirkan solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) yang inovatif, andal, dan berkualitas untuk mendukung terciptanya infrastruktur transportasi yang aman, efisien, dan berkelanjutan di Indonesia.');

        // Dynamic Counters from database
        $cityCount    = \App\Models\CooperationCity::count();
        $companyCount = \App\Models\CooperationCompany::count();
        $systemCount  = \App\Models\CooperationSystem::count();

        // City Coordinates Registry for Indonesia
        $cityCoordsRegistry = [
            'Semarang'          => ['lat' => -6.9667, 'lng' => 110.4167, 'province' => 'Jawa Tengah'],
            'Surakarta'         => ['lat' => -7.5666, 'lng' => 110.8166, 'province' => 'Jawa Tengah'],
            'Solo'              => ['lat' => -7.5666, 'lng' => 110.8166, 'province' => 'Jawa Tengah'],
            'Bandung'           => ['lat' => -6.9175, 'lng' => 107.6191, 'province' => 'Jawa Barat'],
            'Surabaya'          => ['lat' => -7.2575, 'lng' => 112.7521, 'province' => 'Jawa Timur'],
            'Denpasar'          => ['lat' => -8.6705, 'lng' => 115.2126, 'province' => 'Bali'],
            'Badung'            => ['lat' => -8.5833, 'lng' => 115.1833, 'province' => 'Bali'],
            'Jakarta'           => ['lat' => -6.2088, 'lng' => 106.8456, 'province' => 'DKI Jakarta'],
            'Jakarta Selatan'   => ['lat' => -6.2615, 'lng' => 106.8106, 'province' => 'DKI Jakarta'],
            'Jakarta Pusat'     => ['lat' => -6.1805, 'lng' => 106.8284, 'province' => 'DKI Jakarta'],
            'Jakarta Barat'     => ['lat' => -6.1683, 'lng' => 106.7589, 'province' => 'DKI Jakarta'],
            'Jakarta Utara'     => ['lat' => -6.1384, 'lng' => 106.8640, 'province' => 'DKI Jakarta'],
            'Jakarta Timur'     => ['lat' => -6.2250, 'lng' => 106.9004, 'province' => 'DKI Jakarta'],
            'Medan'             => ['lat' => 3.5952,  'lng' => 98.6722,  'province' => 'Sumatera Utara'],
            'Yogyakarta'        => ['lat' => -7.7956, 'lng' => 110.3695, 'province' => 'DI Yogyakarta'],
            'Sleman'            => ['lat' => -7.7156, 'lng' => 110.3556, 'province' => 'DI Yogyakarta'],
            'Makassar'          => ['lat' => -5.1477, 'lng' => 119.4327, 'province' => 'Sulawesi Selatan'],
            'Balikpapan'        => ['lat' => -1.2379, 'lng' => 116.8529, 'province' => 'Kalimantan Timur'],
            'Samarinda'         => ['lat' => -0.5022, 'lng' => 117.1536, 'province' => 'Kalimantan Timur'],
            'Bogor'             => ['lat' => -6.5971, 'lng' => 106.8060, 'province' => 'Jawa Barat'],
            'Bekasi'            => ['lat' => -6.2383, 'lng' => 106.9756, 'province' => 'Jawa Barat'],
            'Tangerang'         => ['lat' => -6.1783, 'lng' => 106.6300, 'province' => 'Banten'],
            'Tangerang Selatan' => ['lat' => -6.2886, 'lng' => 106.7179, 'province' => 'Banten'],
            'Palembang'         => ['lat' => -2.9761, 'lng' => 104.7754, 'province' => 'Sumatera Selatan'],
            'Pekanbaru'         => ['lat' => 0.5071,  'lng' => 101.4478, 'province' => 'Riau'],
            'Padang'            => ['lat' => -0.9471, 'lng' => 100.4172, 'province' => 'Sumatera Barat'],
            'Pontianak'         => ['lat' => -0.0263, 'lng' => 109.3425, 'province' => 'Kalimantan Barat'],
            'Banjarmasin'       => ['lat' => -3.3186, 'lng' => 114.5944, 'province' => 'Kalimantan Selatan'],
            'Manado'            => ['lat' => 1.4748,  'lng' => 124.8428, 'province' => 'Sulawesi Utara'],
            'Jayapura'          => ['lat' => -2.5489, 'lng' => 140.7197, 'province' => 'Papua'],
            'Bandar Lampung'    => ['lat' => -5.4500, 'lng' => 105.2667, 'province' => 'Lampung'],
            'Banda Aceh'        => ['lat' => 5.5483,  'lng' => 95.3238,  'province' => 'Aceh'],
            'Malang'            => ['lat' => -7.9666, 'lng' => 112.6326, 'province' => 'Jawa Timur'],
            'Cirebon'           => ['lat' => -6.7320, 'lng' => 108.5523, 'province' => 'Jawa Barat'],
            'Magelang'          => ['lat' => -7.4706, 'lng' => 110.2178, 'province' => 'Jawa Tengah'],
            'Tegal'             => ['lat' => -6.8694, 'lng' => 109.1402, 'province' => 'Jawa Tengah'],
            'Pekalongan'        => ['lat' => -6.8886, 'lng' => 109.6753, 'province' => 'Jawa Tengah'],
            'Kediri'            => ['lat' => -7.8480, 'lng' => 112.0178, 'province' => 'Jawa Timur'],
            'Madiun'            => ['lat' => -7.6298, 'lng' => 111.5239, 'province' => 'Jawa Timur'],
            'Probolinggo'       => ['lat' => -7.7543, 'lng' => 113.2159, 'province' => 'Jawa Timur'],
            'Mataram'           => ['lat' => -8.5833, 'lng' => 116.1167, 'province' => 'Nusa Tenggara Barat'],
            'Kupang'            => ['lat' => -10.1772,'lng' => 123.6070, 'province' => 'Nusa Tenggara Timur'],
        ];

        // Build City Map Data sourcing directly from CooperationCity with lat/lng
        $cityMapData = [];
        $coopCities = \App\Models\CooperationCity::whereNotNull('lat')->whereNotNull('lng')->get();

        foreach ($coopCities as $c) {
            $installedSystems = \App\Models\CooperationSystem::where('location', 'like', "%{$c->city}%")->get();
            $sysNames = $installedSystems->pluck('name')->toArray();
            $cityMapData[] = [
                'city'           => $c->city,
                'province'       => $c->province,
                'lat'            => (float)$c->lat,
                'lng'            => (float)$c->lng,
                'system_count'   => count($sysNames),
                'sample_systems' => !empty($sysNames) ? array_slice($sysNames, 0, 5) : [],
            ];
        }

        return view('home', compact(
            'products', 'partnerLogos', 'governmentLogos', 'privateLogos', 'teamMembers', 
            'heroVideo', 'tagline', 'description', 
            'cityCount', 'companyCount', 'systemCount', 'cityMapData'
        ));
    }

    /**
     * Display partner cities list with filter & search.
     */
    public function kotaKerjasama(Request $request)
    {
        $search   = $request->input('search');
        $province = $request->input('province');

        $query = \App\Models\CooperationCity::query();

        if (!empty($province)) {
            $query->where('province', $province);
        }

        $allCities = $query->orderBy('province')->orderBy('city')->get();

        if (!empty($search)) {
            $searchLower = strtolower($search);
            $allCities = $allCities->filter(function ($item) use ($searchLower) {
                if (str_contains(strtolower($item->city), $searchLower)) return true;
                if (str_contains(strtolower($item->province), $searchLower)) return true;

                // Check partner companies
                foreach ($item->partner_companies as $company) {
                    if (str_contains(strtolower($company->name), $searchLower)) return true;
                }

                // Check raw partner institution
                if (is_array($item->partner_institution)) {
                    foreach ($item->partner_institution as $inst) {
                        if (is_string($inst) && str_contains(strtolower($inst), $searchLower)) return true;
                    }
                } elseif (is_string($item->partner_institution)) {
                    if (str_contains(strtolower($item->partner_institution), $searchLower)) return true;
                }

                return false;
            });
        }

        $cities = $allCities->map(function ($item) {
            $installedSystems = $item->installed_systems;
            return [
                'id'                  => $item->id,
                'city'                => $item->city,
                'province'            => $item->province,
                'partner_companies'   => $item->partner_companies,
                'partner_institution' => $item->partner_institution,
                'installed_year'      => $item->installed_year,
                'installed_systems'   => $installedSystems,
                'system_count'        => $installedSystems->count(),
            ];
        })->values()->all();

        $provinces = \App\Models\CooperationCity::select('province')
            ->distinct()->orderBy('province')->pluck('province')->all();

        return view('stats.cities', compact('cities', 'provinces', 'search', 'province'));
    }

    /**
     * Display partner companies list with filter & search.
     */
    public function perusahaanKerjasama(Request $request)
    {
        $search   = $request->input('search');
        $category = $request->input('category');

        $query = \App\Models\CooperationCompany::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('projects', 'like', "%{$search}%");
            });
        }

        if (!empty($category)) {
            $query->where('category', $category);
        }

        $companies = $query->orderBy('category')->orderBy('name')->get()->map(function ($item) {
            return [
                'id'                => $item->id,
                'name'              => $item->name,
                'category'          => $item->category,
                'projects'          => $item->projects,
                'status'            => $item->status,
                'cooperation_since' => $item->cooperation_since,
                'cooperation_until' => $item->cooperation_until,
            ];
        })->all();

        $categories = \App\Models\CooperationCompany::select('category')
            ->distinct()->orderBy('category')->pluck('category')->all();

        return view('stats.companies', compact('companies', 'categories', 'search', 'category'));
    }

    /**
     * Display installed ITS systems list with filter & search.
     */
    public function sistemTerpasang(Request $request)
    {
        $search   = $request->input('search');
        $category = $request->input('category');

        $query = \App\Models\CooperationSystem::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('installed_date', 'like', "%{$search}%");
            });
        }

        if (!empty($category)) {
            $query->where('category', $category);
        }

        $systems = $query->orderBy('installed_date', 'desc')->get()->map(function ($item) {
            return [
                'id'             => $item->id,
                'name'           => $item->name,
                'category'       => $item->category,
                'location'       => $item->location,
                'installed_date' => $item->installed_date,
            ];
        })->all();

        // Get categories dynamically from SystemCategory DB table with fallback to CooperationSystem table
        $dbCategories = \App\Models\SystemCategory::orderBy('sort_order')->orderBy('name')->pluck('name')->all();
        $usedCategories = \App\Models\CooperationSystem::select('category')
            ->distinct()->orderBy('category')->pluck('category')->all();

        $categories = array_values(array_unique(array_merge($dbCategories, $usedCategories)));

        return view('stats.systems', compact('systems', 'categories', 'search', 'category'));
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        $aboutText = CompanySetting::getVal('about_text');
        $vision    = CompanySetting::getVal('vision');
        $mission   = CompanySetting::getVal('mission');

        return view('about', compact('aboutText', 'vision', 'mission'));
    }

    /**
     * Display the products catalog.
     */
    public function products(Request $request)
    {
        $query = Product::with('categories');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Multi-select categories filter (can contain parent and child slugs): categories[] = [slug1, slug2, ...]
        $selectedSlugs = $request->input('categories', []);
        $selectedParent = $request->input('category', '');

        if (!empty($selectedSlugs)) {
            // Resolve slugs to categories
            $selectedCategories = \App\Models\ProductCategory::whereIn('slug', $selectedSlugs)->get();
            
            $categoryIds = [];
            foreach ($selectedCategories as $cat) {
                $categoryIds[] = $cat->id;
                // If it is a parent category, query and include all its children's IDs
                if ($cat->parent_id === null) {
                    $childrenIds = $cat->children()->pluck('id')->toArray();
                    $categoryIds = array_merge($categoryIds, $childrenIds);
                }
            }
            $categoryIds = array_unique($categoryIds);

            if (!empty($categoryIds)) {
                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('product_categories.id', $categoryIds);
                });
            }
        } elseif (!empty($selectedParent)) {
            // Backward-compatible single parent category select
            $category = \App\Models\ProductCategory::where('slug', $selectedParent)->first();
            if ($category) {
                $categoryIds = [$category->id];
                $childrenIds = $category->children()->pluck('id')->toArray();
                $categoryIds = array_merge($categoryIds, $childrenIds);

                $query->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('product_categories.id', $categoryIds);
                });
            }
        }

        // Sort products: pinned products first (by pin_order), then by latest
        $products = $query->orderByRaw('CASE WHEN pin_order > 0 THEN pin_order ELSE 999 END')
                         ->latest()
                         ->paginate(9);

        // Load parent categories with their sorted child categories eagerly
        $categories = \App\Models\ProductCategory::with(['children' => function ($q) {
                $q->orderBy('sort_order')->orderBy('name');
            }])
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('products.index', compact('products', 'categories', 'selectedSlugs', 'selectedParent'));
    }

    /**
     * Display a specific product details.
     */
    public function productShow(Product $product)
    {
        $product->load('categories.parent');
        return view('products.show', compact('product'));
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        $address   = CompanySetting::getVal('address', 'Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171, Indonesia');
        $email     = CompanySetting::getVal('email', 'andalanrekakarya@gmail.com');
        $phone     = CompanySetting::getVal('phone', '+62 271 123 4567');
        $mapsEmbed = CompanySetting::getVal('maps_embed');

        return view('contact', compact('address', 'email', 'phone', 'mapsEmbed'));
    }

    /**
     * Handle contact form submission.
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'string', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Basic Rate Limiting – max 3 submissions per hour per IP
        $ipKey = 'contact_submit|' . $request->ip();
        if (RateLimiter::tooManyAttempts($ipKey, 3)) {
            $seconds = RateLimiter::availableIn($ipKey);
            $minutes = ceil($seconds / 60);
            return back()->with('error', "Terlalu banyak mengirim pesan. Silakan coba lagi dalam {$minutes} menit.")
                         ->withInput();
        }

        $submission = ContactSubmission::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'company' => $request->company,
            'message' => $request->message,
            'status'  => 'unread',
        ]);

        try {
            Mail::to($submission->email)->send(new ContactAutoReplyMail($submission));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal mengirim auto-reply email: ' . $e->getMessage());
        }

        RateLimiter::hit($ipKey, 3600); // 1 hour lockout

        return back()->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }
}
