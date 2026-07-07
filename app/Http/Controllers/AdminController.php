<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\ContactSubmission;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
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
        $products = Product::latest()->paginate(10);
        return view('dashboard.admin_products', compact('products'));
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
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'], // limit 3MB
        ]);

        $product = new Product();
        $product->title = $request->title;
        $product->description = $request->description;
        $product->features = $request->features;
        $product->slug = Str::slug($request->title);

        if ($request->hasFile('image')) {
            // Get disk from company settings (default to public, can be s3 or other cloud storage)
            $disk = CompanySetting::getVal('storage_disk', 'public');
            
            // Validate that we can store in cloud if configured
            try {
                $path = $request->file('image')->store('products', $disk);
                $product->image_url = $path;
            } catch (\Exception $e) {
                // Fallback to local if cloud fails
                $path = $request->file('image')->store('products', 'public');
                $product->image_url = $path;
            }
        }

        $product->save();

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
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $product->title = $request->title;
        $product->description = $request->description;
        $product->features = $request->features;
        $product->slug = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $disk = CompanySetting::getVal('storage_disk', 'public');
            
            // Delete old image
            if ($product->image_url && Storage::disk($disk)->exists($product->image_url)) {
                Storage::disk($disk)->delete($product->image_url);
            }

            try {
                $path = $request->file('image')->store('products', $disk);
                $product->image_url = $path;
            } catch (\Exception $e) {
                $path = $request->file('image')->store('products', 'public');
                $product->image_url = $path;
            }
        }

        $product->save();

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
        ];

        return view('dashboard.admin_settings', compact('settings'));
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
        ]);

        foreach ($request->except('_token') as $key => $value) {
            CompanySetting::setVal($key, $value);
        }

        return back()->with('success', 'Pengaturan perusahaan dan penyimpanan berhasil diperbarui.');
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
}
