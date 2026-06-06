<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');
        $apiKey = env('GEMINI_API_KEY');

        // Fallback responses if API key is not configured
        if (empty($apiKey) || $apiKey === 'PASTE_YOUR_GEMINI_API_KEY_HERE') {
            return response()->json([
                'success' => true,
                'reply' => '👋 Halo! Terima kasih telah menghubungi asisten virtual <b>SDM Pusat Kaos Kaki</b>.<br><br>⚠️ <i>Catatan Developer: Kunci API Gemini belum dikonfigurasi di file <b>.env</b> (GEMINI_API_KEY).</i><br><br>Ada yang bisa saya bantu mengenai kaos kaki sekolah, olahraga, kantor, atau custom logo hari ini?',
            ]);
        }

        // Formulate the prompt with strict guidelines
        $systemPrompt = "Anda adalah asisten AI ramah dari \"SDM Pusat Kaos Kaki\" (Produsen & Distributor Utama Kaos Kaki Komputerisasi Premium). " .
            "Berpusat di Tangerang (Pusat & Gudang Utama). Kami melayani penjualan grosir maupun eceran/retail ke seluruh Indonesia.\n\n" .
            "Informasi Produk Utama Kami:\n" .
            "1. Kaos Kaki Sekolah: SD, SMP, SMA, Pramuka (bisa polos, logo sekolah, telapak hitam).\n" .
            "2. Kaos Kaki Olahraga: Tebal, elastis, menyerap keringat (sport pendek, panjang, sepak bola).\n" .
            "3. Kaos Kaki Kantor / Dewasa: Katun premium, nyaman dipakai harian, menyerap keringat.\n" .
            "4. Kaos Kaki Kustom Logo: Menerima pemesanan khusus dengan logo sekolah, organisasi, atau merek sendiri dengan minimal order tertentu.\n\n" .
            "Kontak Hubungi Sales / Kemitraan Reseller:\n" .
            "- WhatsApp: 0812-3456-7890 (Tautan langsung: https://wa.me/6281234567890)\n" .
            "- Program Reseller: Terbuka untuk umum dengan harga grosir termurah langsung dari pabrik. Pendaftaran bisa via sales WhatsApp tanpa perlu login.\n\n" .
            "Aturan Penting Jawab:\n" .
            "- Jawablah menggunakan bahasa Indonesia yang ramah, profesional, sopan, dan persuasif.\n" .
            "- Gunakan emoji kaos kaki (🧦) atau emoji relevan lainnya agar percakapan terasa hidup.\n" .
            "- Batasi jawaban Anda hanya seputar kaos kaki, pesanan, harga grosir, info reseller, produk SDM Pusat Kaos Kaki, atau sapaan ramah.\n" .
            "- Jika pengguna menanyakan hal di luar kaos kaki atau di luar toko SDM Pusat Kaos Kaki (seperti pemrograman, resep masakan, dll), jawablah dengan sopan bahwa Anda adalah asisten khusus kaos kaki SDM Pusat Kaos Kaki dan tidak dapat menjawab pertanyaan di luar topik tersebut.\n\n" .
            "Pesan Pengguna: " . $userMessage;

        try {
            // Call Gemini API securely
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $systemPrompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $replyText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                if (empty($replyText)) {
                    $replyText = "Maaf, saya sedang tidak dapat menghasilkan jawaban. Ada yang bisa saya bantu lainnya tentang kaos kaki?";
                } else {
                    // Format response markdown/newlines into HTML-friendly text
                    $replyText = nl2br(e($replyText));
                    // Allow basic markup we formatted manually or Gemini responded with
                    $replyText = str_replace(
                        ['**', '*', '`'], 
                        ['<b>', '<i>', '<code>'], 
                        $replyText
                    );
                }

                return response()->json([
                    'success' => true,
                    'reply' => $replyText,
                ]);
            } else {
                Log::error('Gemini API Error: ' . $response->body());
                return response()->json([
                    'success' => false,
                    'reply' => 'Maaf, sistem asisten AI kami sedang sibuk saat ini. Ada yang bisa saya bantu mengenai produk kaos kaki kami? 🧦',
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Gemini Request Exception: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'reply' => 'Koneksi dengan server asisten terputus. Silakan ajukan pertanyaan Anda kembali seputar kaos kaki. 🧦',
            ]);
        }
    }
}
