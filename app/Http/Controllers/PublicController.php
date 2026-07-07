<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\ContactSubmission;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        $products = Product::latest()->take(3)->get();
        
        $heroVideo = CompanySetting::getVal('hero_video_url', '/videos/headerberanda.mp4');
        $tagline = CompanySetting::getVal('tagline', 'SMART MOBILITY SOLUTIONS');
        $description = CompanySetting::getVal('company_description', 'PT Andalan Reka Karya menghadirkan solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) yang inovatif, andal, dan berkualitas untuk mendukung terciptanya infrastruktur transportasi yang aman, efisien, dan berkelanjutan di Indonesia.');

        return view('home', compact('products', 'heroVideo', 'tagline', 'description'));
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        $aboutText = CompanySetting::getVal('about_text');
        $vision = CompanySetting::getVal('vision');
        $mission = CompanySetting::getVal('mission');
        
        return view('about', compact('aboutText', 'vision', 'mission'));
    }

    /**
     * Display the products catalog.
     */
    public function products(Request $request)
    {
        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $products = $query->latest()->paginate(9);
        return view('products.index', compact('products'));
    }

    /**
     * Display a specific product details.
     */
    public function productShow(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        $address = CompanySetting::getVal('address', 'Jl. Sukarno-Hatta No. 123, Bandung, Jawa Barat, Indonesia');
        $email = CompanySetting::getVal('email', 'info@ark.co.id');
        $phone = CompanySetting::getVal('phone', '+62 22 1234 5678');
        $mapsEmbed = CompanySetting::getVal('maps_embed');

        return view('contact', compact('address', 'email', 'phone', 'mapsEmbed'));
    }

    /**
     * Handle contact form submission.
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Basic Rate Limiting to prevent spam (max 3 contact submissions per hour from IP)
        $ipKey = 'contact_submit|' . $request->ip();
        if (RateLimiter::tooManyAttempts($ipKey, 3)) {
            $seconds = RateLimiter::availableIn($ipKey);
            $minutes = ceil($seconds / 60);
            return back()->with('error', "Terlalu banyak mengirim pesan. Silakan coba lagi dalam {$minutes} menit.")
                         ->withInput();
        }

        ContactSubmission::create([
            'name' => $request->name,
            'email' => $request->email,
            'company' => $request->company,
            'message' => $request->message,
            'status' => 'unread',
        ]);

        RateLimiter::hit($ipKey, 3600); // 1 hour lockout

        return back()->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }
}
