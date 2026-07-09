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

        if (str_contains($lowerMessage, 'harga') || str_contains($lowerMessage, 'price') || str_contains($lowerMessage, 'biaya') || str_contains($lowerMessage, 'ongkos')) {
            return 'Informasi terkait harga dan pembiayaan solusi ITS kami sangat bergantung pada lingkup proyek, spesifikasi perangkat keras (seperti kapasitas Solar Cell, jenis sensor radar/kamera AI), serta kompleksitas integrasi sistem. Silakan isi formulir di halaman Kontak, atau kirim email langsung ke sales kami di info@ark.co.id. Tim sales kami akan segera merumuskan penawaran komersial (Quotation) terbaik untuk Anda.';
        } elseif (str_contains($lowerMessage, 'produk') || str_contains($lowerMessage, 'layanan') || str_contains($lowerMessage, 'fitur') || str_contains($lowerMessage, 'alat')) {
            return 'Kami menyediakan berbagai solusi Intelligent Transportation System (ITS) terintegrasi, antara lain:\n1. **APILL Cerdas (Smart Traffic Light)**: Mengatur durasi lampu secara adaptif menggunakan sensor radar atau kamera berbasis AI.\n2. **ATCS (Area Traffic Control System)**: Pusat kendali lalu lintas terintegrasi untuk pemantauan real-time kota.\n3. **VMS Digital (Variable Message Sign)**: Papan informasi jalan tol digital dinamis dengan sistem CMS cloud.\n4. **Sistem Monitoring IoT**: Sensor loop induktif, klasifikasi kendaraan otomatis, dan monitoring kecepatan.\nSilakan jelajahi halaman Produk untuk info spesifikasi lengkap.';
        } elseif (str_contains($lowerMessage, 'kontak') || str_contains($lowerMessage, 'hubungi') || str_contains($lowerMessage, 'telepon') || str_contains($lowerMessage, 'email') || str_contains($lowerMessage, 'alamat') || str_contains($lowerMessage, 'lokasi') || str_contains($lowerMessage, 'kantor') || str_contains($lowerMessage, 'posisi') || str_contains($lowerMessage, 'tempat')) {
            return 'Anda dapat menghubungi kantor pusat kami di:\n- **Alamat**: Jl. Duren No.94b, Griyan, Baturan, Kec. Colomadu, Kabupaten Karanganyar, Jawa Tengah 57171 (dekat Surakarta).\n- **Telepon**: +62 271 123 4567\n- **Email**: info@ark.co.id\n- **Jam Operasional**: Senin - Jumat, 08.00 - 17.00 WIB. Tim teknis support proyek kami selalu siaga 24/7.';
        } elseif (str_contains($lowerMessage, 'jam') || str_contains($lowerMessage, 'buka') || str_contains($lowerMessage, 'operasional')) {
            return 'Kantor kami buka setiap hari Senin - Jumat, pukul 08.00 - 17.00 WIB. Namun untuk monitoring sistem dan dukungan darurat bagi instansi mitra (CCTV, ATCS, APILL), tim teknis lapangan kami siaga penuh 24 jam sehari, 7 hari seminggu.';
        } elseif (str_contains($lowerMessage, 'terima kasih') || str_contains($lowerMessage, 'thanks') || str_contains($lowerMessage, 'makasih') || str_contains($lowerMessage, 'suwun')) {
            return 'Sama-sama! Senang bisa membantu Anda. Jika ada hal lain yang ingin Anda tanyakan seputar rekayasa lalu lintas atau sistem ITS kami, jangan ragu untuk bertanya lagi.';
        } elseif (str_contains($lowerMessage, 'halo') || str_contains($lowerMessage, 'hi') || str_contains($lowerMessage, 'selamat') || str_contains($lowerMessage, 'pagi') || str_contains($lowerMessage, 'siang') || str_contains($lowerMessage, 'sore') || str_contains($lowerMessage, 'malam')) {
            return 'Halo! Selamat datang di layanan asisten virtual PT Andalan Reka Karya. Ada yang bisa saya bantu terkait solusi rekayasa lalu lintas dan Intelligent Transportation System (ITS) kami?';
        } elseif (str_contains($lowerMessage, 'perusahaan') || str_contains($lowerMessage, 'company') || str_contains($lowerMessage, 'apa itu') || str_contains($lowerMessage, 'tentang')) {
            return 'PT Andalan Reka Karya (ARK) adalah anak perusahaan resmi dari PT Marktel yang bergerak di bidang Intelligent Transportation System (ITS). Kami berfokus pada penyusunan perangkat keras dan perangkat lunak cerdas untuk manajemen lalu lintas jalan perkotaan dan jalan tol di seluruh Indonesia guna mewujudkan mobilitas yang aman, lancar, dan efisien.';
        } elseif (str_contains($lowerMessage, 'sejarah') || str_contains($lowerMessage, 'history') || str_contains($lowerMessage, 'berdiri') || str_contains($lowerMessage, 'didirikan') || str_contains($lowerMessage, 'journey')) {
            return 'PT Andalan Reka Karya didirikan pada tahun 2018 sebagai wujud komitmen PT Marktel dalam melahirkan anak perusahaan yang fokus khusus pada solusi integrasi transportasi pintar (ITS) dan rekayasa lalu lintas. Kami kini telah dipercaya untuk memasang dan mengelola sistem transportasi di lebih dari 100 kota di Indonesia.';
        } elseif (str_contains($lowerMessage, 'visi') || str_contains($lowerMessage, 'misi')) {
            return 'Visi kami adalah menjadi pelopor utama penyedia teknologi transportasi pintar terintegrasi di Indonesia yang meningkatkan keselamatan dan efisiensi berkendara. Misi kami meliputi pengembangan hardware-software berstandar nasional, membantu pemerintah menanggulangi kemacetan, serta menjaga kepatuhan TKDN dalam negeri.';
        } elseif (str_contains($lowerMessage, 'apill') || str_contains($lowerMessage, 'traffic light') || str_contains($lowerMessage, 'lampu lalu lintas') || str_contains($lowerMessage, 'merah')) {
            return 'Sistem APILL (Alat Pemberi Isyarat Lalu Lintas) adaptif kami menggunakan radar pendeteksi panjang antrean kendaraan dan kamera kecerdasan buatan (AI). Sistem secara otomatis menghitung durasi hijau optimum sesuai kepadatan jalan, serta terintegrasi dengan koordinasi lampu hijau beruntun (Green Wave) antar persimpangan.';
        } elseif (str_contains($lowerMessage, 'atcs') || str_contains($lowerMessage, 'area traffic')) {
            return 'ATCS (Area Traffic Control System) kami mengintegrasikan seluruh persimpangan jalan kota ke dalam server terpusat. Dilengkapi dengan deteksi otomatis pelanggaran lalu lintas (E-TLE friendly), pelacakan nomor kendaraan, penghitungan volume kendaraan otomatis, serta live streaming kamera pemantau untuk respon cepat manajemen jalan.';
        } elseif (str_contains($lowerMessage, 'vms') || str_contains($lowerMessage, 'variable message') || str_contains($lowerMessage, 'papan informasi') || str_contains($lowerMessage, 'led')) {
            return 'VMS (Variable Message Sign) kami menggunakan modul LED luar ruangan (outdoor) berkepadatan tinggi yang tahan air dan panas ekstrim. Dikelola secara cloud menggunakan software CMS berbasis web, sehingga operator jalan tol atau dinas perhubungan dapat memperbarui info kemacetan, kecelakaan, atau pengalihan jalan secara instan.';
        } elseif (str_contains($lowerMessage, 'monitoring') || str_contains($lowerMessage, 'cctv') || str_contains($lowerMessage, 'kamera') || str_contains($lowerMessage, 'sensor')) {
            return 'Kami merancang sistem monitoring lalu lintas berbasis Internet of Things (IoT) yang mencakup CCTV cerdas (computer vision), sensor radar, dan loop induktif. Data real-time disajikan dalam dashboard visual untuk analisis kecepatan rata-rata, volume kendaraan, dan deteksi kemacetan dini.';
        } elseif (str_contains($lowerMessage, 'marktel') || str_contains($lowerMessage, 'induk')) {
            return 'PT Andalan Reka Karya adalah anak perusahaan resmi dari **PT Marktel**, produsen sistem telekomunikasi dan elektronik lalu lintas terkemuka di Indonesia. Kolaborasi ini menjamin pasokan hardware lokal bersertifikasi Kemenhub dengan TKDN tinggi serta dukungan layanan purna jual yang andal.';
        } elseif (str_contains($lowerMessage, 'surakarta') || str_contains($lowerMessage, 'solo') || str_contains($lowerMessage, 'karanganyar') || str_contains($lowerMessage, 'colomadu')) {
            return 'Kantor operasional kami berada di Colomadu, Kabupaten Karanganyar, Jawa Tengah (wilayah Solo Raya / Surakarta). Kami sangat bangga melayani kebutuhan infrastruktur jalan pintar di daerah Surakarta dan sekitarnya, serta terus melakukan ekspansi proyek ke seluruh Indonesia.';
        } elseif (str_contains($lowerMessage, 'proyek') || str_contains($lowerMessage, 'project') || str_contains($lowerMessage, 'klien') || str_contains($lowerMessage, 'kerjasama') || str_contains($lowerMessage, 'mitra')) {
            return 'Kami bekerja sama erat dengan Dinas Perhubungan (Dishub) tingkat kota, kabupaten, dan provinsi, Kementerian Perhubungan (Kemenhub) RI, serta Badan Usaha Jalan Tol (BUJT) swasta maupun BUMN. Kami telah menyelesaikan lebih dari 100 instalasi sistem pintar di seluruh Indonesia.';
        } elseif (str_contains($lowerMessage, 'sertifikat') || str_contains($lowerMessage, 'iso') || str_contains($lowerMessage, 'sni') || str_contains($lowerMessage, 'standar')) {
            return 'Seluruh produk lampu isyarat (APILL), kontroler ATCS, dan papan VMS kami telah memenuhi spesifikasi teknis resmi dari Kementerian Perhubungan, memiliki sertifikasi Standar Nasional Indonesia (SNI), serta diproduksi di bawah manajemen mutu ISO 9051.';
        } elseif (str_contains($lowerMessage, 'web') || str_contains($lowerMessage, 'website') || str_contains($lowerMessage, 'fitur web')) {
            return 'Website kami menampilkan informasi lengkap mengenai rekayasa transportasi, profil tim, modul ATCS, live monitoring data, dan peta lalu lintas Surakarta. Anda juga dapat menggunakan formulir kontak untuk berkonsultasi mengenai kebutuhan proyek Anda.';
        } else {
            return 'Terima kasih atas pesan Anda. Terkait pertanyaan spesifik Anda, silakan ajukan secara resmi melalui email ke info@ark.co.id, atau tim admin kami akan segera menanggapi langsung chat ini apabila Anda meninggalkan kontak nama, email, atau nomor telepon aktif.';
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
