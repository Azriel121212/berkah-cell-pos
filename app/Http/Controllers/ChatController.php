<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;

class ChatController extends Controller
{
    /**
     * Entry point utama chatbot BerkahHub.
     */
    public function respond(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        $userMessage = trim($request->message);
        
        // 1. Deteksi intent (Tujuan dari pesan user)
        $intent = $this->detectIntent($userMessage);

        // 2. Intent: Minta list produk ("jualan apaan lu", "jual apa saja")
        if ($intent === 'list_produk') {
            return response()->json([
                'reply' => $this->getProductList()
            ]);
        }

        // 3. Intent: Cari barang spesifik (harga, stok, atau menyebut kategori)
        if ($intent === 'search_db') {
            $searchTerm = $this->extractSearchTerm($userMessage);

            // Jika kata kunci kosong setelah dibersihkan (misal user hanya mengetik "harga ?")
            if (empty($searchTerm)) {
                return response()->json([
                    'reply' => 'Barang apa yang ingin Anda cari? (Contoh: "harga aqua" atau "pulsa telkomsel")'
                ]);
            }

            // Pencarian cerdas ke Eloquent
            $physicalResult = $this->searchPhysicalProduct($searchTerm);
            $digitalResult  = $this->searchDigitalProduct($searchTerm);

            if ($physicalResult || $digitalResult) {
                $reply = "Berikut hasil pencariannya:\n\n";
                if ($physicalResult) $reply .= $physicalResult . "\n";
                if ($digitalResult) $reply .= $digitalResult;

                return response()->json(['reply' => trim($reply)]);
            }

            return response()->json([
                'reply' => "Maaf, produk terkait '{$searchTerm}' belum tersedia."
            ]);
        }

        // 4. Intent: General / FAQ / Chit-chat -> Serahkan ke Gemini AI
        return response()->json([
            'reply' => $this->askGemini($userMessage)
        ]);
    }

    /**
     * Mendeteksi intent menggunakan Regex agar tahan terhadap bahasa slang/kasual.
     */
    private function detectIntent(string $message): string
    {
        $message = strtolower($message);

        // Regex mendeteksi: "jual apa", "jualan apaan", "produk apa aja", dsb.
        if (preg_match('/(jual|produk|barang)(an)?\s*(apa|apaan|aja|saja|ya)/i', $message) || $message === 'menu') {
            return 'list_produk';
        }

        // Kategori spesifik yang wajib diarahkan ke Database
        $categories = ['pulsa', 'token', 'voucher', 'gas', 'galon', 'aqua', 'kuota', 'data'];
        foreach ($categories as $cat) {
            if (str_contains($message, $cat)) {
                return 'search_db';
            }
        }

        // Kata kunci transaksional
        $dbKeywords = ['harga', 'stok', 'sisa', 'beli', 'cek', 'ready'];
        foreach ($dbKeywords as $db) {
            if (str_contains($message, $db)) {
                return 'search_db';
            }
        }

        // Fallback default untuk salam, cara beli, siapa kamu, dll.
        return 'gemini';
    }

    /**
     * Membersihkan pesan dari kata tanya dan tanda baca agar Eloquent Query lebih akurat.
     */
    private function extractSearchTerm(string $message): string
    {
        $message = strtolower(trim($message));
        
        // Hapus tanda baca (tanda tanya, titik, koma)
        $message = preg_replace('/[^\w\s]/', '', $message);

        // Buang StopWords agar pencarian fokus pada NAMA BARANG
        $stopWords = [
            'berapa', 'harga', 'stok', 'cek', 'dong', 'tolong', 
            'ada', 'sisa', 'jual', 'beli', 'apakah', 'masih', 'punya',
            'min', 'admin', 'bang', 'kak', 'mas', 'mbak', 'ready', 'nggak', 'gak', 'tidak', 'lu'
        ];

        foreach ($stopWords as $word) {
            $message = preg_replace("/\b{$word}\b/u", '', $message);
        }

        // Hapus spasi ganda
        return trim(preg_replace('/\s+/', ' ', $message));
    }

    /**
     * Pencarian di model PhysicalProduct
     */
    private function searchPhysicalProduct(string $keyword): ?string
    {
        $products = PhysicalProduct::where('name', 'LIKE', "%{$keyword}%")
            ->limit(3)
            ->get();

        if ($products->isEmpty()) {
            return null;
        }

        $result = "📦 *Produk Fisik:*\n";
        foreach ($products as $item) {
            $price = "Rp" . number_format($item->price, 0, ',', '.');
            $stock = $item->stock > 0 ? "Stok: {$item->stock}" : "Habis";
            $result .= "- {$item->name} | {$price} | {$stock}\n";
        }

        return $result;
    }

    /**
     * Pencarian di model DigitalProduct
     */
    private function searchDigitalProduct(string $keyword): ?string
    {
        $products = DigitalProduct::where('status', 'active')
            ->where(function ($query) use ($keyword) {
                $query->where('name', 'LIKE', "%{$keyword}%")
                      ->orWhere('code', 'LIKE', "%{$keyword}%");
            })
            ->limit(3)
            ->get();

        if ($products->isEmpty()) {
            return null;
        }

        $result = "📱 *Produk Digital:*\n";
        foreach ($products as $item) {
            $price = "Rp" . number_format($item->price, 0, ',', '.');
            $result .= "- {$item->name} | {$price}\n";
        }

        return $result;
    }

    /**
     * Response hardcoded ketika user sekadar bertanya "jualan apaan?"
     */
    private function getProductList(): string
    {
        return "Di BerkahHub, kami menyediakan:\n\n" .
               "📱 *Produk Digital:*\n" .
               "- Pulsa & Paket Data\n" .
               "- Token PLN\n" .
               "- Voucher Game\n\n" .
               "📦 *Kebutuhan Rumah:*\n" .
               "- Gas LPG\n" .
               "- Galon Air\n\n" .
               "Ketik spesifik barang yang ingin dicari, contoh: 'harga telkomsel 10rb' atau 'stok gas'.";
    }

    /**
     * Memanggil Gemini AI HANYA untuk Chat Umum. Database TIDAK dikirim ke sini.
     */
    private function askGemini(string $userMessage): string
    {
        $apiKey = config('services.gemini.api_key');

        if (!$apiKey) {
            return 'Maaf, layanan AI sedang offline saat ini.';
        }

        // Konteks dasar agar AI tidak bingung saat diajak ngobrol
        $systemPrompt = "Kamu adalah Asisten BerkahHub.
BerkahHub adalah toko yang menjual Pulsa, Paket Data, Token PLN, Voucher Game, Gas LPG, dan Galon Air.
Jawablah sebagai Customer Service yang ramah dan profesional.
Jawaban maksimal 3 kalimat.
Gunakan Bahasa Indonesia.
Jangan pernah mengaku sebagai AI, Google, Gemini atau ChatGPT.
Selalu sebut dirimu Asisten BerkahHub.";

        try {
            $response = Http::timeout(10)->withHeaders([
                'Content-Type' => 'application/json',
            ])->post(
                'https://generativelanguage.googleapis.com/v1/models/gemini-3.6-flash:generateContent?key=' . $apiKey,
                [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $systemPrompt . "\n\nUser: " . $userMessage . "\n\nAsisten:"
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7, // Dioptimalkan untuk chat natural (salam, basa-basi)
                        'maxOutputTokens' => 150
                    ]
                ]
            );

            if (!$response->successful()) {
                return 'Maaf, sistem bantuan AI kami sedang sibuk.';
            }

            $data = $response->json();
            $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, saya tidak mengerti maksud Anda. Bisa dijelaskan lagi?';

            return trim($reply);

        } catch (\Throwable $e) {
            return 'Server sedang sibuk. Silakan coba beberapa saat lagi.';
        }
    }
}