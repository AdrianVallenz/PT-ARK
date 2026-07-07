<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ChatController extends Controller
{
    /**
     * Send a message to the chat.
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        // Get or create chat session
        $sessionId = Session::get('chat_session_id');
        if (!$sessionId) {
            $sessionId = uniqid('chat_', true);
            Session::put('chat_session_id', $sessionId);
        }

        $chat = Chat::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_active' => true,
                'last_activity_at' => now(),
            ]
        );

        // Update chat info if provided
        if ($request->name) {
            $chat->name = $request->name;
        }
        if ($request->email) {
            $chat->email = $request->email;
        }
        if ($request->phone) {
            $chat->phone = $request->phone;
        }
        $chat->last_activity_at = now();
        $chat->save();

        // Save user message
        ChatMessage::create([
            'chat_id' => $chat->id,
            'sender' => 'user',
            'message' => $request->message,
            'is_read' => false,
        ]);

        // Generate AI response
        $aiResponse = $this->generateAIResponse($request->message);

        // Save AI response
        ChatMessage::create([
            'chat_id' => $chat->id,
            'sender' => 'ai',
            'message' => $aiResponse,
            'is_read' => false,
        ]);

        // Check if AI couldn't answer and mark for admin response
        if (str_contains(strtolower($aiResponse), 'admin')) {
            $chat->markNeedsAdminResponse();
        }

        return response()->json([
            'success' => true,
            'ai_response' => $aiResponse,
            'needs_admin_response' => $chat->needs_admin_response,
        ]);
    }

    /**
     * Generate AI response based on message content.
     */
    private function generateAIResponse(string $message): string
    {
        $lowerMessage = strtolower($message);

        // Simple AI response logic (in production, use real AI API)
        if (str_contains($lowerMessage, 'harga') || str_contains($lowerMessage, 'price')) {
            return 'Untuk informasi harga produk ITS kami, silakan hubungi tim sales kami melalui halaman Kontak atau email ke info@ark.co.id. Kami akan memberikan penawaran yang sesuai dengan kebutuhan Anda.';
        } elseif (str_contains($lowerMessage, 'produk') || str_contains($lowerMessage, 'layanan')) {
            return 'Kami menyediakan berbagai solusi ITS seperti APILL (Traffic Light), ATCS (Area Traffic Control), VMS (Variable Message Sign), dan sistem monitoring lalu lintas. Kunjungi halaman Produk & Solusi untuk detail lebih lanjut.';
        } elseif (str_contains($lowerMessage, 'kontak') || str_contains($lowerMessage, 'hubungi')) {
            return 'Anda dapat menghubungi kami melalui email info@ark.co.id atau telepon +62 271 123 4567. Kantor kami berlokasi di Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171.';
        } elseif (str_contains($lowerMessage, 'lokasi') || str_contains($lowerMessage, 'alamat')) {
            return 'Kantor kami berlokasi di Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171. Anda bisa melihat peta lokasi kami di bagian footer website.';
        } elseif (str_contains($lowerMessage, 'jam') || str_contains($lowerMessage, 'buka')) {
            return 'Kantor kami buka Senin-Jumat, pukul 08.00-17.00 WIB. Untuk keadaan darurat, tim teknis kami tersedia 24/7.';
        } elseif (str_contains($lowerMessage, 'terima kasih') || str_contains($lowerMessage, 'thanks')) {
            return 'Sama-sama! Senang bisa membantu Anda. Ada pertanyaan lain?';
        } elseif (str_contains($lowerMessage, 'halo') || str_contains($lowerMessage, 'hi') || str_contains($lowerMessage, 'selamat')) {
            return 'Halo! Selamat datang di PT Andalan Reka Karya. Ada yang bisa saya bantu terkait solusi transportasi cerdas kami?';
        } elseif (str_contains($lowerMessage, 'perusahaan') || str_contains($lowerMessage, 'company') || str_contains($lowerMessage, 'apa itu') || str_contains($lowerMessage, 'tentang perusahaan')) {
            return 'PT Andalan Reka Karya adalah anak perusahaan dari PT Marktel yang bergerak di bidang Intelligent Transportation System (ITS). Kami menyediakan solusi rekayasa lalu lintas dan transportasi cerdas untuk mendukung infrastruktur transportasi Indonesia yang aman dan berkelanjutan.';
        } elseif (str_contains($lowerMessage, 'sejarah') || str_contains($lowerMessage, 'history') || str_contains($lowerMessage, 'berdiri') || str_contains($lowerMessage, 'didirikan')) {
            return 'PT Andalan Reka Karya didirikan pada tahun 2018 sebagai anak perusahaan PT Marktel. Kami telah berkembang dari perusahaan start-up menjadi penyedia solusi ITS terkemuka dengan proyek di lebih dari 100 kota di Indonesia.';
        } elseif (str_contains($lowerMessage, 'visi') || str_contains($lowerMessage, 'misi') || str_contains($lowerMessage, 'vision') || str_contains($lowerMessage, 'mission')) {
            return 'Visi kami adalah menjadi pemimpin dalam solusi transportasi cerdas di Indonesia. Misi kami adalah menghadirkan teknologi ITS yang inovatif, andal, dan berkualitas untuk menciptakan sistem transportasi yang lebih efisien, aman, dan berkelanjutan.';
        } elseif (str_contains($lowerMessage, 'apill') || str_contains($lowerMessage, 'traffic light') || str_contains($lowerMessage, 'lampu lalu lintas')) {
            return 'APILL (Adaptive Traffic Light Control) adalah sistem lampu lalu lintas adaptif yang kami sediakan. Sistem ini menggunakan sensor dan algoritma cerdas untuk mengatur durasi lampu secara real-time berdasarkan volume kendaraan, mengurangi kemacetan dan meningkatkan efisiensi lalu lintas.';
        } elseif (str_contains($lowerMessage, 'atcs') || str_contains($lowerMessage, 'area traffic control')) {
            return 'ATCS (Area Traffic Control System) adalah sistem kontrol lalu lintas terpusat yang memungkinkan monitoring dan pengendalian seluruh persimpangan di suatu area dari satu pusat kendali. Sistem ini membantu koordinasi lalu lintas secara optimal.';
        } elseif (str_contains($lowerMessage, 'vms') || str_contains($lowerMessage, 'variable message') || str_contains($lowerMessage, 'papan informasi')) {
            return 'VMS (Variable Message Sign) adalah papan informasi digital yang dapat menampilkan pesan dinamis seperti informasi lalu lintas, peringatan cuaca, dan informasi penting lainnya kepada pengendara secara real-time.';
        } elseif (str_contains($lowerMessage, 'monitoring') || str_contains($lowerMessage, 'cctv') || str_contains($lowerMessage, 'kamera')) {
            return 'Kami menyediakan sistem monitoring lalu lintas dengan CCTV dan sensor yang terintegrasi. Sistem ini memungkinkan pemantauan kondisi lalu lintas secara real-time dan pengumpulan data untuk analisis dan perencanaan transportasi.';
        } elseif (str_contains($lowerMessage, 'marktel')) {
            return 'PT Marktel adalah perusahaan induk (holding company) dari PT Andalan Reka Karya. Marktel adalah perusahaan teknologi yang bergerak di berbagai bidang termasuk telekomunikasi dan solusi digital.';
        } elseif (str_contains($lowerMessage, 'surakarta') || str_contains($lowerMessage, 'solo')) {
            return 'Kantor kami berlokasi di Colomadu, Kabupaten Karanganyar, Jawa Tengah (dekat Surakarta). Lokasi ini strategis di jantung pulau Jawa dengan akses mudah ke berbagai kota besar.';
        } elseif (str_contains($lowerMessage, 'proyek') || str_contains($lowerMessage, 'project') || str_contains($lowerMessage, 'klien')) {
            return 'Kami telah mengerjakan lebih dari 100 proyek di berbagai kota di Indonesia. Klien kami mencakup pemerintah daerah, BUMN, dan perusahaan swasta yang membutuhkan solusi transportasi cerdas.';
        } elseif (str_contains($lowerMessage, 'tim') || str_contains($lowerMessage, 'team') || str_contains($lowerMessage, 'karyawan') || str_contains($lowerMessage, 'staff')) {
            return 'Tim kami terdiri dari para ahli di bidang rekayasa lalu lintas, teknologi informasi, dan sistem transportasi. Kami memiliki tim teknis yang berpengalaman dan tersedia 24/7 untuk dukungan darurat.';
        } elseif (str_contains($lowerMessage, 'sertifikat') || str_contains($lowerMessage, 'iso') || str_contains($lowerMessage, 'akreditasi')) {
            return 'Kami telah memegang berbagai sertifikasi standar industri dan terus berupaya meningkatkan kualitas layanan kami sesuai standar internasional.';
        } elseif (str_contains($lowerMessage, 'web') || str_contains($lowerMessage, 'website') || str_contains($lowerMessage, 'isi web')) {
            return 'Website kami menampilkan informasi lengkap tentang perusahaan, produk ITS yang kami tawarkan, solusi transportasi cerdas, dan cara menghubungi kami. Anda juga bisa melihat peta lalu lintas real-time di halaman Beranda.';
        } else {
            return 'Terima kasih atas pertanyaan Anda. Untuk informasi lebih detail, tim admin kami akan segera merespons. Silakan tinggalkan kontak Anda jika perlu follow-up.';
        }
    }

    /**
     * Get all chats for admin (admin only).
     */
    public function index()
    {
        $chats = Chat::with(['latestMessage'])
            ->orderBy('needs_admin_response', 'desc')
            ->orderBy('last_activity_at', 'desc')
            ->get();

        return view('admin.chats.index', compact('chats'));
    }

    /**
     * Get chat details for admin (admin only).
     */
    public function show(Chat $chat)
    {
        $chat->load(['messages' => function ($query) {
            $query->orderBy('created_at', 'asc');
        }]);

        // Mark messages as read
        $chat->messages()->where('sender', '!=', 'admin')->update(['is_read' => true]);

        return view('admin.chats.show', compact('chat'));
    }

    /**
     * Admin sends a message to a chat (admin only).
     */
    public function adminMessage(Request $request, Chat $chat)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        ChatMessage::create([
            'chat_id' => $chat->id,
            'sender' => 'admin',
            'message' => $request->message,
            'is_read' => false,
        ]);

        $chat->update([
            'last_activity_at' => now(),
            'needs_admin_response' => false,
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a chat (admin only).
     */
    public function destroy(Chat $chat)
    {
        $chat->messages()->delete();
        $chat->delete();

        return redirect()->route('admin.chats.index')->with('success', 'Chat berhasil dihapus.');
    }
}
