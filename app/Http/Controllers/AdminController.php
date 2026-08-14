<?php

namespace App\Http\Controllers;

use App\Mail\InboxReplyMail;
use App\Models\CompanySetting;
use App\Models\ContactSubmission;
use App\Models\PartnerLogo;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProjectLocation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Show admin dashboard stats.
     */
    public function index()
    {
        $stats = [
            'products_count' => Product::count(),
            'unread_messages' => ContactSubmission::where('status', 'unread')->count(),
            'total_users' => User::count(),
            'messages_count' => ContactSubmission::count(),
        ];

        $recentSubmissions = ContactSubmission::latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard.admin', compact('stats', 'recentSubmissions', 'recentUsers'));
    }

    /**
     * List all products in admin dashboard.
     */
    public function products()
    {
        $products = Product::with('categories')->latest()->paginate(10);
        
        // Load parent categories with children for nested views
        $categories = ProductCategory::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with('children')
            ->get();
            
        // Flat categories list for modals and fast selections
        $allCategories = ProductCategory::orderBy('sort_order')->orderBy('name')->get();
        
        return view('dashboard.admin_products', compact('products', 'categories', 'allCategories'));
    }

    /**
     * Store new product.
     */
    public function productStore(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'features' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:10240'], // 10MB limit
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:10240'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['exists:product_categories,id'],
            'product_url' => ['required', 'url', 'max:500'],
            'pin_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($request->title);
        if (Product::where('slug', $slug)->exists()) {
            return back()->withErrors(['title' => 'Judul produk ini (atau yang serupa) sudah pernah didaftarkan. Gunakan judul lain yang unik.'])->withInput();
        }

        $pinOrder = (int) ($request->pin_order ?? 0);

        // Validate pin limit: max 6 pinned products per category
        if ($pinOrder > 0 && !empty($request->categories)) {
            foreach ($request->categories as $catId) {
                $pinnedCount = Product::whereHas('categories', fn($q) => $q->where('product_categories.id', $catId))
                    ->where('pin_order', '>', 0)
                    ->count();
                if ($pinnedCount >= 6) {
                    return back()->withErrors(['pin_order' => 'Batas maksimal 6 produk disematkan per kategori telah tercapai.'])->withInput();
                }
            }
        }

        $product = new Product();
        $product->title = $request->title;
        $product->description = $request->description;
        $product->features = $request->features;
        $product->slug = Str::slug($request->title);
        $product->product_url = $request->product_url;
        $product->pin_order = $pinOrder;

        $galleryPaths = [];
        $disk = CompanySetting::getVal('storage_disk', 'public');

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $idx => $imgFile) {
                if ($idx >= 10) break;
                try {
                    $path = $imgFile->store('products', $disk);
                } catch (\Exception $e) {
                    $path = $imgFile->store('products', 'public');
                }
                $galleryPaths[] = $path;
            }
        }

        if ($request->hasFile('image')) {
            try {
                $path = $request->file('image')->store('products', $disk);
            } catch (\Exception $e) {
                $path = $request->file('image')->store('products', 'public');
            }
            if (!in_array($path, $galleryPaths)) {
                array_unshift($galleryPaths, $path);
            }
        }

        if (!empty($galleryPaths)) {
            $galleryPaths = array_slice($galleryPaths, 0, 10);
            $product->image_url = $galleryPaths[0];
            $product->gallery = json_encode($galleryPaths);
        }

        $product->save();
        
        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        }

        return back()->with('success', 'Produk / Solusi berhasil ditambahkan.');
    }

    /**
     * Update product.
     */
    public function productUpdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'features' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:10240'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:10240'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['exists:product_categories,id'],
            'product_url' => ['required', 'url', 'max:500'],
            'pin_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($request->title);
        if (Product::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            return back()->withErrors(['title' => 'Judul produk ini (atau yang serupa) sudah digunakan oleh produk lain. Gunakan judul lain yang unik.'])->withInput();
        }

        $pinOrder = (int) ($request->pin_order ?? 0);

        // Validate pin limit: max 6 pinned products per category (excluding self)
        if ($pinOrder > 0 && !empty($request->categories)) {
            foreach ($request->categories as $catId) {
                $pinnedCount = Product::whereHas('categories', fn($q) => $q->where('product_categories.id', $catId))
                    ->where('pin_order', '>', 0)
                    ->where('id', '!=', $id)
                    ->count();
                if ($pinnedCount >= 6) {
                    return back()->withErrors(['pin_order' => 'Batas maksimal 6 produk disematkan per kategori telah tercapai.'])->withInput();
                }
            }
        }

        $product->title = $request->title;
        $product->description = $request->description;
        $product->features = $request->features;
        $product->slug = Str::slug($request->title);
        $product->product_url = $request->product_url;
        $product->pin_order = $pinOrder;

        $existingGallery = $request->input('existing_gallery', null);
        $galleryPaths = [];
        $disk = CompanySetting::getVal('storage_disk', 'public');

        if (is_array($existingGallery)) {
            foreach ($existingGallery as $extPath) {
                if (!empty($extPath) && is_string($extPath) && count($galleryPaths) < 10) {
                    $galleryPaths[] = $extPath;
                }
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imgFile) {
                if (count($galleryPaths) >= 10) break;
                if ($imgFile && $imgFile->isValid()) {
                    try {
                        $path = $imgFile->store('products', $disk);
                    } catch (\Exception $e) {
                        $path = $imgFile->store('products', 'public');
                    }
                    $galleryPaths[] = $path;
                }
            }
        }

        if ($request->hasFile('image') && count($galleryPaths) < 10) {
            try {
                $path = $request->file('image')->store('products', $disk);
            } catch (\Exception $e) {
                $path = $request->file('image')->store('products', 'public');
            }
            if (!in_array($path, $galleryPaths)) {
                array_unshift($galleryPaths, $path);
            }
        }

        if (!empty($galleryPaths)) {
            $galleryPaths = array_slice($galleryPaths, 0, 10);
            $product->image_url = $galleryPaths[0];
            $product->gallery = json_encode($galleryPaths);
        }

        $product->save();

        $product->categories()->sync($request->categories ?? []);

        return back()->with('success', 'Produk / Solusi berhasil diperbarui.');
    }

    /**
     * Delete product.
     */
    public function productDestroy($id)
    {
        $product = Product::findOrFail($id);
        $disk = CompanySetting::getVal('storage_disk', 'public');

        if ($product->image_url && Storage::disk($disk)->exists($product->image_url)) {
            Storage::disk($disk)->delete($product->image_url);
        }

        $product->delete();

        return back()->with('success', 'Produk / Solusi berhasil dihapus.');
    }

    /**
     * List contact inbox in admin dashboard.
     */
    public function inbox()
    {
        $submissions = ContactSubmission::latest()->paginate(10);
        return view('dashboard.admin_inbox', compact('submissions'));
    }

    /**
     * Toggle read status of a message.
     */
    public function inboxMarkRead($id)
    {
        $submission = ContactSubmission::findOrFail($id);
        $submission->status = $submission->status === 'unread' ? 'read' : 'unread';
        $submission->save();

        return back()->with('success', 'Status pesan berhasil diubah.');
    }

    /**
     * Reply to an inbox message via email.
     */
    public function inboxReply(Request $request, $id)
    {
        $submission = ContactSubmission::findOrFail($id);

        $request->validate([
            'reply_message' => ['required', 'string', 'max:5000'],
        ]);

        // Pastikan ada alamat email penerima
        if (!$submission->email) {
            return back()->withErrors(['reply_message' => 'Pengirim pesan tidak memiliki alamat email.']);
        }

        try {
            Mail::to($submission->email)
                ->send(new InboxReplyMail($submission, $request->reply_message));

            // Tandai sebagai sudah dibalas dan sudah dibaca
            $submission->update([
                'replied_at' => now(),
                'status' => 'read',
            ]);

            return back()->with('success', 'Balasan berhasil dikirim ke ' . $submission->email . '.');
        } catch (\Exception $e) {
            return back()->withErrors(['reply_message' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete message.
     */
    public function inboxDestroy($id)
    {
        $submission = ContactSubmission::findOrFail($id);
        $submission->delete();

        return back()->with('success', 'Pesan berhasil dihapus.');
    }

    /**
     * Show settings panel.
     */
    public function settings()
    {
        $settings = [
            'address' => CompanySetting::getVal('address'),
            'email' => CompanySetting::getVal('email'),
            'phone' => CompanySetting::getVal('phone'),
            'hero_video_url' => CompanySetting::getVal('hero_video_url'),
            'tagline' => CompanySetting::getVal('tagline'),
            'company_description' => CompanySetting::getVal('company_description'),
            'about_text' => CompanySetting::getVal('about_text'),
            'vision' => CompanySetting::getVal('vision'),
            'mission' => CompanySetting::getVal('mission'),
            'storage_disk' => CompanySetting::getVal('storage_disk', 'public'),
            'aws_bucket' => CompanySetting::getVal('aws_bucket'),
            'aws_region' => CompanySetting::getVal('aws_region'),
            'home_featured_product_1' => CompanySetting::getVal('home_featured_product_1'),
            'home_featured_product_2' => CompanySetting::getVal('home_featured_product_2'),
            'home_featured_product_3' => CompanySetting::getVal('home_featured_product_3'),
        ];

        $allProducts = Product::orderBy('title')->get();

        return view('dashboard.admin_settings', compact('settings', 'allProducts'));
    }

    /**
     * Update settings.
     */
    public function settingsUpdate(Request $request)
    {
        $request->validate([
            'address' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string'],
            'hero_video_url' => ['nullable', 'url'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'company_description' => ['nullable', 'string'],
            'about_text' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'storage_disk' => ['required', 'in:public,s3'],
            'aws_bucket' => ['nullable', 'required_if:storage_disk,s3', 'string'],
            'aws_region' => ['nullable', 'required_if:storage_disk,s3', 'string'],
            'home_featured_product_1' => ['nullable', 'exists:products,id'],
            'home_featured_product_2' => ['nullable', 'exists:products,id'],
            'home_featured_product_3' => ['nullable', 'exists:products,id'],
        ]);

        foreach ($request->except('_token') as $key => $value) {
            CompanySetting::setVal($key, $value);
        }

        return back()->with('success', 'Pengaturan perusahaan dan penyimpanan berhasil diperbarui.');
    }

    /**
     * List all partner logos in admin dashboard.
     */
    public function partners()
    {
        $logos = PartnerLogo::orderBy('order')->orderBy('id')->get();
        return view('dashboard.admin_partners', compact('logos'));
    }

    /**
     * Store new partner logo.
     */
    public function partnerStore(Request $request)
    {
        $request->validate([
            'name'           => ['nullable', 'string', 'max:100'],
            'category'       => ['nullable', 'string', 'in:instansi_pemerintah,mitra_swasta'],
            'logo'           => ['required', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'], // Max 5MB
            'secondary_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'],
            'subtitle'       => ['nullable', 'string', 'max:255'],
            'order'          => ['nullable', 'integer', 'min:0'],
            'is_active'      => ['nullable'],
            'url'            => ['nullable', 'url', 'max:255'],
        ]);

        // Compress main logo using helper
        $path = $this->compressAndSaveLogo($request->file('logo'));

        // Compress secondary logo if uploaded
        $secondaryPath = null;
        if ($request->hasFile('secondary_logo')) {
            $secondaryPath = $this->compressAndSaveLogo($request->file('secondary_logo'));
        }

        PartnerLogo::create([
            'name'                => $request->name,
            'category'            => $request->category ?? 'instansi_pemerintah',
            'logo_path'           => $path,
            'secondary_logo_path' => $secondaryPath,
            'subtitle'            => $request->subtitle,
            'caption'             => $request->subtitle,
            'order'               => $request->order ?? 0,
            'is_active'           => $request->has('is_active'),
            'url'                 => $request->url,
        ]);

        return back()->with('success', 'Logo partner berhasil ditambahkan.');
    }

    /**
     * Update partner logo.
     */
    public function partnerUpdate(Request $request, $id)
    {
        $logo = PartnerLogo::findOrFail($id);

        $request->validate([
            'name'           => ['nullable', 'string', 'max:100'],
            'category'       => ['nullable', 'string', 'in:instansi_pemerintah,mitra_swasta'],
            'logo'           => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'],
            'secondary_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'],
            'subtitle'       => ['nullable', 'string', 'max:255'],
            'order'          => ['nullable', 'integer', 'min:0'],
            'is_active'      => ['nullable'],
            'url'            => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('logo')) {
            if ($logo->logo_path && Storage::disk('public')->exists($logo->logo_path)) {
                Storage::disk('public')->delete($logo->logo_path);
            }
            $logo->logo_path = $this->compressAndSaveLogo($request->file('logo'));
        }

        if ($request->hasFile('secondary_logo')) {
            if ($logo->secondary_logo_path && Storage::disk('public')->exists($logo->secondary_logo_path)) {
                Storage::disk('public')->delete($logo->secondary_logo_path);
            }
            $logo->secondary_logo_path = $this->compressAndSaveLogo($request->file('secondary_logo'));
        }

        $logo->name       = $request->name;
        $logo->category   = $request->category ?? 'instansi_pemerintah';
        $logo->subtitle   = $request->subtitle;
        $logo->caption    = $request->subtitle;
        $logo->order      = $request->order ?? 0;
        $logo->is_active  = $request->has('is_active');
        $logo->url        = $request->url;
        $logo->save();

        return back()->with('success', 'Logo partner berhasil diperbarui.');
    }

    /**
     * Delete partner logo.
     */
    public function partnerDestroy($id)
    {
        $logo = PartnerLogo::findOrFail($id);

        if ($logo->logo_path && Storage::disk('public')->exists($logo->logo_path)) {
            Storage::disk('public')->delete($logo->logo_path);
        }

        if ($logo->secondary_logo_path && Storage::disk('public')->exists($logo->secondary_logo_path)) {
            Storage::disk('public')->delete($logo->secondary_logo_path);
        }

        $logo->delete();

        return back()->with('success', 'Logo partner berhasil dihapus.');
    }

    /**
     * View normal user dashboard.
     */
    public function userDashboard()
    {
        $user = auth()->user();
        // Get user's own submissions
        $submissions = ContactSubmission::where('email', $user->email)->latest()->get();
        return view('dashboard.user', compact('user', 'submissions'));
    }

    /**
     * Category CRUD: Store
     */
    public function categoryStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:product_categories,name'],
            'color' => ['nullable', 'string', 'max:7'],
            'parent_id' => ['nullable', 'exists:product_categories,id'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        ProductCategory::create([
            'name' => $request->name,
            'color' => $request->color ?? '#ef4444',
            'parent_id' => $request->parent_id,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Category CRUD: Update
     */
    public function categoryUpdate(Request $request, $id)
    {
        $category = ProductCategory::findOrFail($id);
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:product_categories,name,' . $id],
            'color' => ['nullable', 'string', 'max:7'],
            'parent_id' => ['nullable', 'exists:product_categories,id'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $category->update([
            'name' => $request->name,
            'color' => $request->color ?? '#ef4444',
            'parent_id' => $request->parent_id,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Category CRUD: Update Order in bulk
     */
    public function categoryUpdateOrder(Request $request)
    {
        $request->validate([
            'sort_order' => ['required', 'array'],
            'sort_order.*' => ['required', 'integer'],
        ]);

        foreach ($request->sort_order as $id => $order) {
            ProductCategory::where('id', $id)->update(['sort_order' => $order]);
        }

        return back()->with('success', 'Urutan kategori berhasil diperbarui.');
    }

    /**
     * Category CRUD: Destroy
     */
    public function categoryDestroy($id)
    {
        $category = ProductCategory::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Compress and save logo to avoid cropping issues and reduce size
     */
    private function compressAndSaveLogo($file, $maxWidth = 400, $maxHeight = 200)
    {
        $tempPath = $file->getRealPath();
        $mime = $file->getMimeType();
        
        // Skip SVG
        if (str_contains($mime, 'svg') || str_contains($mime, 'xml')) {
            return $file->store('partners', 'public');
        }

        try {
            list($origWidth, $origHeight) = getimagesize($tempPath);
            $ratio = $origWidth / $origHeight;
            
            $newWidth = $origWidth;
            $newHeight = $origHeight;
            
            if ($origWidth > $maxWidth || $origHeight > $maxHeight) {
                if ($origWidth / $maxWidth > $origHeight / $maxHeight) {
                    $newWidth = $maxWidth;
                    $newHeight = round($newWidth / $ratio);
                } else {
                    $newHeight = $maxHeight;
                    $newWidth = round($newHeight * $ratio);
                }
            }

            $imageSrc = null;
            if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
                $imageSrc = imagecreatefromjpeg($tempPath);
            } elseif ($mime === 'image/png') {
                $imageSrc = imagecreatefrompng($tempPath);
            } elseif ($mime === 'image/webp') {
                $imageSrc = imagecreatefromwebp($tempPath);
            } elseif ($mime === 'image/gif') {
                $imageSrc = imagecreatefromgif($tempPath);
            }

            if (!$imageSrc) {
                return $file->store('partners', 'public');
            }

            $imageDst = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($imageDst, false);
            imagesavealpha($imageDst, true);
            $transparent = imagecolorallocatealpha($imageDst, 255, 255, 255, 127);
            imagefilledrectangle($imageDst, 0, 0, $newWidth, $newHeight, $transparent);
            imagecopyresampled($imageDst, $imageSrc, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

            $filename = 'partners/' . Str::random(40) . '.png';
            $savePath = Storage::disk('public')->path($filename);

            if (!file_exists(dirname($savePath))) {
                mkdir(dirname($savePath), 0755, true);
            }

            imagepng($imageDst, $savePath, 7);
            imagedestroy($imageSrc);
            imagedestroy($imageDst);

            return $filename;
        } catch (\Exception $e) {
            return $file->store('partners', 'public');
        }
    }

    /**
     * List project locations (for the map).
     */
    public function projectLocations()
    {
        $locations = ProjectLocation::latest()->paginate(20);
        return view('dashboard.admin_project_locations', compact('locations'));
    }

    /**
     * Store new project location.
     */
    public function projectLocationStore(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:200'],
            'address'     => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'year'        => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'status'      => ['nullable', 'string', 'max:50'],
            'lat'         => ['nullable', 'numeric', 'between:-90,90'],
            'lng'         => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        // Use manual override if provided, otherwise geocode via Nominatim
        $lat = $request->filled('lat') ? (float) $request->lat : null;
        $lng = $request->filled('lng') ? (float) $request->lng : null;

        if (!$lat || !$lng) {
            // Geocode address server-side via Nominatim (OpenStreetMap)
            try {
                $url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' . urlencode($request->address);
                $ctx = stream_context_create(['http' => [
                    'header'  => "User-Agent: ARKWeb/1.0 (andalanrekakarya@gmail.com)\r\nAccept-Language: id,en\r\n",
                    'timeout' => 8,
                ]]);
                $resp = @file_get_contents($url, false, $ctx);
                if ($resp) {
                    $data = json_decode($resp, true);
                    if (!empty($data[0])) {
                        $lat = (float) $data[0]['lat'];
                        $lng = (float) $data[0]['lon'];
                    }
                }
            } catch (\Throwable $e) {
                // Geocoding failed — lat/lng will remain null; pin won't appear on map
            }
        }

        ProjectLocation::create([
            'name'        => $request->name,
            'address'     => $request->address,
            'lat'         => $lat,
            'lng'         => $lng,
            'description' => $request->description,
            'year'        => $request->year ?? date('Y'),
            'status'      => $request->status ?? 'Selesai',
        ]);

        $geoMsg = ($lat && $lng)
            ? " ✓ Koordinat: {$lat}, {$lng}"
            : ' ⚠ Geocoding gagal — pin tidak akan muncul di peta. Coba alamat lebih spesifik atau isi koordinat manual.';

        return back()->with('success', 'Lokasi project berhasil ditambahkan.' . $geoMsg);
    }

    /**
     * Delete project location.
     */
    public function projectLocationDestroy($id)
    {
        ProjectLocation::findOrFail($id)->delete();
        return back()->with('success', 'Lokasi project berhasil dihapus.');
    }
}

