<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqAiController extends Controller
{
    /**
     * Merekomendasikan konsep desain, palet warna, tipografi, dan gaya video marketing
     * berdasarkan informasi produk & target audiens menggunakan Groq API.
     */
    public function askDesignRecommendation(Request $request)
    {
        $productName = $request->input('product_name', 'Produk');
        $description = $request->input('description', '');
        $targetAudience = $request->input('target_audience', 'Umum');
        $customQuestion = $request->input('custom_question', '');
        
        $apiKey = config('services.groq.api_key') ?: $request->input('api_key');

        if (!$apiKey) {
            return response()->json([
                'status' => 'need_key',
                'message' => 'API Key Groq belum disetel di file .env (GROQ_API_KEY) atau di formulir.',
                'fallback' => $this->getSmartFallback($productName, $description, $targetAudience),
            ]);
        }

        $systemPrompt = "Kamu adalah Creative Art Director & Video Marketing Strategist kelas dunia.
Tugasmu adalah menganalisis produk, target audiens, dan pertanyaan pengguna, lalu memberikan rekomendasi desain visual terbaik untuk video iklan (Remotion video).
Kamu HARUS menjawab HANYA dalam format JSON valid tanpa teks pengantar atau markdown block.

Struktur JSON yang wajib diikuti:
{
  \"summary\": \"Ringkasan konsep visual dalam 1-2 kalimat menarik.\",
  \"color_palette\": {
    \"background_color\": \"#HEX (warna background ideal)\",
    \"accent_color\": \"#HEX (warna aksen/badge/highlight yang menarik perhatian)\",
    \"font_color\": \"#HEX (warna teks utama yang kontras dan nyaman dibaca)\",
    \"reasoning\": \"Penjelasan singkat psikologi di balik pemilihan warna ini untuk produk terkait.\"
  },
  \"format_recommendation\": {
    \"template_style\": \"shopee|bold_kinetic|minimalist|corporate\",
    \"font_family\": \"sans|impact|serif\",
    \"music_vibe\": \"upbeat|chill|corporate|none\",
    \"scene_count\": \"3|4|5\",
    \"duration\": \"10|15|20|30\",
    \"format_reasoning\": \"Alasan pemilihan gaya template, tipografi, dan jumlah scene.\"
  },
  \"creative_hook\": {
    \"hook_text\": \"Kalimat hook pembuka 3 detik pertama yang sangat memikat untuk video ini.\",
    \"headline_text\": \"Kalimat headline penawaran utama.\",
    \"call_to_action\": \"Kalimat ajakan bertindak (CTA) penutup.\"
  },
  \"suno_music\": {
    \"style_title\": \"Judul gaya musik singkat (contoh: Upbeat Commercial Jingle)\",
    \"prompt\": \"Prompt gaya musik bahasa Inggris yang siap dicopy-paste ke Suno.ai untuk menghasilkan instrumental jingle (contoh: Upbeat commercial pop, catchy synth groove, acoustic drums, 120 bpm, cheerful advertising background music, instrumental)\",
    \"reasoning\": \"Alasan pemilihan gaya musik ini untuk menguatkan daya tarik produk.\"
  },
  \"ai_answer\": \"Jawaban khusus menjawab pertanyaan tambahan pengguna (jika ada).\"
}";

        $userPrompt = "Detail Produk:
- Nama Produk: {$productName}
- Deskripsi & Keunggulan: {$description}
- Target Audiens: {$targetAudience}
" . ($customQuestion ? "- Pertanyaan Spesifik Pengguna: {$customQuestion}\n" : "") . "
Berikan rekomendasi desain video marketing terbaik (warna background, warna aksen, warna font, gaya template, font, musik, dan jumlah scene) yang paling cocok secara psikologi pemasaran.";

        $modelsToTry = [];

        try {
            $listRes = Http::withToken($apiKey)->timeout(8)->get('https://api.groq.com/openai/v1/models');
            if ($listRes->successful()) {
                $rawModels = $listRes->json('data') ?? [];
                foreach ($rawModels as $m) {
                    $id = $m['id'] ?? '';
                    if ($id && !str_contains($id, 'whisper') && !str_contains($id, 'guard') && !str_contains($id, 'orpheus')) {
                        $modelsToTry[] = $id;
                    }
                }
                Log::info('Model Groq aktif terdeteksi: ' . json_encode($modelsToTry));
            }
        } catch (\Exception $ex) {
            Log::info('Gagal fetch model dinamis: ' . $ex->getMessage());
        }

        $modelsToTry = array_values(array_unique(array_merge($modelsToTry, [
            'qwen/qwen3.8-27b',
            'llama-3.1-8b-instant',
            'llama-3.3-70b-versatile',
            'llama-3.2-3b-preview',
            'llama-3.2-1b-preview',
            'gemma2-9b-it',
        ])));

        $lastError = 'Gagal menghubungi model Groq.';

        foreach ($modelsToTry as $model) {
            try {
                $payload = [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt]
                    ],
                    'temperature' => 0.7,
                ];

                if (str_contains($model, 'llama') || str_contains($model, 'qwen')) {
                    $payload['response_format'] = ['type' => 'json_object'];
                }

                $response = Http::withToken($apiKey)
                    ->timeout(20)
                    ->post('https://api.groq.com/openai/v1/chat/completions', $payload);

                if ($response->successful()) {
                    $content = $response->json('choices.0.message.content');
                    $data = json_decode($content, true);

                    if (!$data && preg_match('/\{[\s\S]*\}/', $content, $matches)) {
                        $data = json_decode($matches[0], true);
                    }

                    if ($data) {
                        return response()->json([
                            'status' => 'success',
                            'data' => $data,
                            'model_used' => $model,
                        ]);
                    }
                } else {
                    $lastError = $response->json('error.message') ?? $response->body();
                    Log::warning("Groq model {$model} error: {$lastError}");
                    continue;
                }
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Groq model {$model} exception: {$lastError}");
                continue;
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Groq API: ' . $lastError,
            'fallback' => $this->getSmartFallback($productName, $description, $targetAudience),
        ]);
    }

    /**
     * Fallback cerdas jika Groq API belum diisi kuncinya atau offline
     */
    private function getSmartFallback($productName, $description, $targetAudience)
    {
        return [
            'summary' => "Rekomendasi visual modern untuk {$productName} agar terlihat menonjol dan meningkatkan konversi audiens {$targetAudience}.",
            'color_palette' => [
                'background_color' => '#0F172A',
                'accent_color' => '#F59E0B',
                'font_color' => '#F8FAFC',
                'reasoning' => 'Background dark navy memberikan kesan modern & premium, dipadukan aksen amber/gold untuk memikat perhatian mata pada promo utama.'
            ],
            'format_recommendation' => [
                'template_style' => 'bold_kinetic',
                'font_family' => 'impact',
                'music_vibe' => 'upbeat',
                'scene_count' => '4',
                'duration' => '15',
                'format_reasoning' => 'Format 4 scene dari Hook, Masalah, Solusi, hingga CTA dalam durasi 15 detik sangat optimal untuk media sosial seperti TikTok dan Reels.'
            ],
            'creative_hook' => [
                'hook_text' => "Stop scroll! Ini alasan kenapa {$productName} wajib kamu miliki sekarang!",
                'headline_text' => 'Kualitas Terbaik dengan Penawaran Spesial!',
                'call_to_action' => 'Klaim Promo Spesial Sebelum Kehabisan!'
            ],
            'suno_music' => [
                'style_title' => 'Upbeat Commercial Pop',
                'prompt' => "Upbeat commercial jingle for {$productName}, energetic modern acoustic groove, lively rhythm, cheerful advertising background music, instrumental, 120 bpm",
                'reasoning' => 'Musik bertempo cepat dan ceria dari Suno AI menciptakan antusiasme audiens serta menjaga retensi penonton di 3 detik pertama video iklan.'
            ],
            'ai_answer' => 'Gunakan kontras tinggi antara teks dan latar belakang agar video mudah terbaca bahkan saat ditonton tanpa suara.'
        ];
    }

    /**
     * Men-generate naskah video marketing per babak (scene-by-scene script)
     * berdasarkan parameter produk, gaya bahasa, durasi, dan jumlah scene.
     */
    public function generateSceneScript(Request $request)
    {
        $productName = $request->input('product_name', 'Produk');
        $description = $request->input('description', '');
        $pricePromo = $request->input('price_promo', '');
        $targetAudience = $request->input('target_audience', 'Umum');
        $sceneCount = (int) $request->input('scene_count', 4);
        $duration = (int) $request->input('duration', 15);
        $languageStyle = $request->input('language_style', 'profesional');

        $apiKey = config('services.groq.api_key') ?: $request->input('api_key');

        if (!$apiKey) {
            return response()->json([
                'status' => 'need_key',
                'message' => 'API Key Groq belum disetel.',
                'scenes' => $this->getFallbackScenes($productName, $description, $pricePromo, $sceneCount, $duration),
            ]);
        }

        $systemPrompt = "Kamu adalah Head of Creative & Video Copywriter e-commerce profesional.
Tugasmu adalah membuat naskah video promosi singkat per babak (scene-by-scene script) yang siap di-render di Remotion.
Buat teks yang padat, berenergi tinggi, mudah dibaca cepat dalam beberapa detik, dan persuasif.
Jawab HANYA dalam format JSON valid tanpa teks pengantar atau markdown block.

Struktur JSON yang WAJIB diikuti:
{
  \"scenes\": [
    {
      \"scene_number\": 1,
      \"title\": \"HOOK PEMBUKA\",
      \"time_range\": \"0 - 3 Detik\",
      \"headline\": \"Teks hook pembuka yang bikin penasaran (maks 6 kata)\",
      \"description\": \"Teks penjelas / subheadline (maks 8 kata)\",
      \"badge\": \"LABEL PROMO / TAGLINE\"
    }
  ]
}";

        $userPrompt = "Detail Produk:
- Nama Produk / Brand: {$productName}
- Deskripsi & Keunggulan: {$description}
- Harga / Promo: {$pricePromo}
- Target Audiens: {$targetAudience}
- Jumlah Scene yang Dibutuhkan: TEPAT {$sceneCount} Scene
- Total Durasi: {$duration} Detik
- Gaya Bahasa: {$languageStyle}

Buatkan teks per babak untuk TEPAT {$sceneCount} scene:
1. Scene 1 harus HOOK PEMBUKA yang memikat di 3 detik pertama.
2. Scene berikutnya harus menjelaskan masalah / keunggulan produk.
3. Scene terakhir harus CALL TO ACTION (CTA) ajakan beli atau penawaran harga.";

        $modelsToTry = [];
        try {
            $listRes = Http::withToken($apiKey)->timeout(6)->get('https://api.groq.com/openai/v1/models');
            if ($listRes->successful()) {
                $rawModels = $listRes->json('data') ?? [];
                foreach ($rawModels as $m) {
                    $id = $m['id'] ?? '';
                    if ($id && !str_contains($id, 'whisper') && !str_contains($id, 'guard') && !str_contains($id, 'orpheus')) {
                        $modelsToTry[] = $id;
                    }
                }
            }
        } catch (\Exception $ex) {
        }

        $modelsToTry = array_values(array_unique(array_merge($modelsToTry, [
            'qwen/qwen3.8-27b',
            'llama-3.1-8b-instant',
            'llama-3.3-70b-versatile',
            'gemma2-9b-it'
        ])));

        foreach ($modelsToTry as $model) {
            try {
                $payload = [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt]
                    ],
                    'temperature' => 0.7,
                ];

                if (str_contains($model, 'llama') || str_contains($model, 'qwen')) {
                    $payload['response_format'] = ['type' => 'json_object'];
                }

                $response = Http::withToken($apiKey)->timeout(20)->post('https://api.groq.com/openai/v1/chat/completions', $payload);

                if ($response->successful()) {
                    $content = $response->json('choices.0.message.content');
                    $data = json_decode($content, true);

                    if (!$data && preg_match('/\{[\s\S]*\}/', $content, $matches)) {
                        $data = json_decode($matches[0], true);
                    }

                    if ($data && isset($data['scenes'])) {
                        return response()->json([
                            'status' => 'success',
                            'scenes' => $data['scenes'],
                            'model_used' => $model,
                        ]);
                    }
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return response()->json([
            'status' => 'fallback',
            'message' => 'Menggunakan template naskah terstruktur.',
            'scenes' => $this->getFallbackScenes($productName, $description, $pricePromo, $sceneCount, $duration),
        ]);
    }

    /**
     * Fallback naskah per scene jika Groq offline
     */
    private function getFallbackScenes($productName, $description, $pricePromo, $sceneCount, $duration)
    {
        $secPerScene = round($duration / $sceneCount, 1);
        $scenes = [];

        for ($i = 1; $i <= $sceneCount; $i++) {
            $start = round(($i - 1) * $secPerScene);
            $end = round($i * $secPerScene);
            $timeRange = "{$start} - {$end} Detik";

            if ($i === 1) {
                $scenes[] = [
                    'scene_number' => 1,
                    'title' => 'HOOK PEMBUKA',
                    'time_range' => $timeRange,
                    'headline' => "Mau Rasakan Kenikmatan {$productName}?",
                    'description' => "Cita rasa otentik yang bikin nagih sejak suapan pertama!",
                    'badge' => 'REKOMENDASI TERBAIK'
                ];
            } elseif ($i === $sceneCount) {
                $scenes[] = [
                    'scene_number' => $i,
                    'title' => 'CALL TO ACTION PENUTUP',
                    'time_range' => $timeRange,
                    'headline' => $pricePromo ? "Promo Spesial: {$pricePromo}" : "Pesan Sekarang Juga!",
                    'description' => 'Klik tombol di bawah sebelum promo berakhir!',
                    'badge' => 'ORDER SEKARANG'
                ];
            } else {
                $pointNum = $i - 1;
                $scenes[] = [
                    'scene_number' => $i,
                    'title' => "KEUNGGULAN UTAMA {$pointNum}",
                    'time_range' => $timeRange,
                    'headline' => "Bahan Segar & Resep Tradisional Pilihan",
                    'description' => $description ?: "Diracik khusus untuk kepuasan lidah Anda setiap hari.",
                    'badge' => "POIN {$pointNum}"
                ];
            }
        }

        return $scenes;
    }

    /**
     * Menulis ulang naskah satu babak secara spesifik tanpa mengubah babak lainnya.
     */
    public function generateSingleScene(Request $request)
    {
        $productName = $request->input('product_name', 'Produk');
        $description = $request->input('description', '');
        $pricePromo = $request->input('price_promo', '');
        $targetAudience = $request->input('target_audience', 'Umum');
        $languageStyle = $request->input('language_style', 'profesional');
        $sceneNumber = (int) $request->input('scene_number', 1);
        $totalScenes = (int) $request->input('total_scenes', 4);
        $currentHeadline = $request->input('current_headline', '');
        $currentDescription = $request->input('current_description', '');
        $currentBadge = $request->input('current_badge', '');

        $apiKey = config('services.groq.api_key') ?: $request->input('api_key');

        if (!$apiKey) {
            return response()->json([
                'status' => 'success',
                'scene' => $this->getFallbackSingleScene($productName, $description, $pricePromo, $sceneNumber, $totalScenes, $currentHeadline),
                'model_used' => 'fallback',
            ]);
        }

        $sceneContext = 'Keunggulan dan solusi produk';
        if ($sceneNumber === 1) {
            $sceneContext = 'Hook pembuka yang memikat dan memicu rasa penasaran penonton dalam 3 detik pertama';
        } elseif ($sceneNumber === $totalScenes) {
            $sceneContext = 'Call to action ajakan checkout atau penawaran promo penutup';
        }

        $systemPrompt = "Kamu adalah Creative Director dan Video Copywriter profesional.
Tugasmu adalah menulis variasi baru untuk TEPAT 1 babak naskah video promosi singkat.
Buat kalimat yang berenergi tinggi, ringkas, mudah dipahami seketika, dan sangat memikat.
PENTING: Jangan gunakan tanda kurung sama sekali dan jangan gunakan emoji apapun.
Jawab HANYA dalam format JSON valid tanpa teks pengantar dan tanpa markdown block.

Format JSON yang wajib diikuti:
{
  \"headline\": \"Teks naskah utama baru maksimal 6 kata\",
  \"description\": \"Teks penjelas baru maksimal 8 kata\",
  \"badge\": \"LABEL SINGKAT\"
}";

        $userPrompt = "Detail Produk:
- Nama Produk: {$productName}
- Deskripsi: {$description}
- Harga atau Promo: {$pricePromo}
- Target Audiens: {$targetAudience}
- Gaya Bahasa: {$languageStyle}

Fokus Babak:
- Babak {$sceneNumber} dari {$totalScenes} Babak
- Peran Babak: {$sceneContext}
- Referensi Naskah Sebelumnya: Headline '{$currentHeadline}', Deskripsi '{$currentDescription}'

Buatkan variasi naskah baru yang lebih segar dan persuasif untuk babak ini.";

        $modelsToTry = [];
        try {
            $listRes = Http::withToken($apiKey)->timeout(6)->get('https://api.groq.com/openai/v1/models');
            if ($listRes->successful()) {
                $rawModels = $listRes->json('data') ?? [];
                foreach ($rawModels as $m) {
                    $id = $m['id'] ?? '';
                    if ($id && !str_contains($id, 'whisper') && !str_contains($id, 'guard') && !str_contains($id, 'orpheus')) {
                        $modelsToTry[] = $id;
                    }
                }
            }
        } catch (\Exception $ex) {
        }

        $modelsToTry = array_values(array_unique(array_merge($modelsToTry, [
            'qwen/qwen3.8-27b',
            'llama-3.1-8b-instant',
            'llama-3.3-70b-versatile',
            'gemma2-9b-it'
        ])));

        foreach ($modelsToTry as $model) {
            try {
                $payload = [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt]
                    ],
                    'temperature' => 0.8,
                ];

                if (str_contains($model, 'llama') || str_contains($model, 'qwen')) {
                    $payload['response_format'] = ['type' => 'json_object'];
                }

                $response = Http::withToken($apiKey)->timeout(15)->post('https://api.groq.com/openai/v1/chat/completions', $payload);

                if ($response->successful()) {
                    $content = $response->json('choices.0.message.content');
                    $data = json_decode($content, true);

                    if (!$data && preg_match('/\{[\s\S]*\}/', $content, $matches)) {
                        $data = json_decode($matches[0], true);
                    }

                    if ($data && isset($data['headline'])) {
                        return response()->json([
                            'status' => 'success',
                            'scene' => [
                                'headline' => str_replace(['(', ')'], '', $data['headline']),
                                'description' => str_replace(['(', ')'], '', $data['description'] ?? ''),
                                'badge' => str_replace(['(', ')'], '', $data['badge'] ?? 'PILIHAN TERBAIK'),
                            ],
                            'model_used' => $model,
                        ]);
                    }
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return response()->json([
            'status' => 'success',
            'scene' => $this->getFallbackSingleScene($productName, $description, $pricePromo, $sceneNumber, $totalScenes, $currentHeadline),
            'model_used' => 'fallback',
        ]);
    }

    /**
     * Fallback cerdas untuk satu babak tanpa tanda kurung
     */
    private function getFallbackSingleScene($productName, $description, $pricePromo, $sceneNumber, $totalScenes, $currentHeadline = '')
    {
        if ($sceneNumber === 1) {
            $options = [
                ['headline' => "Inilah Alasan Kamu Wajib Punya {$productName}!", 'description' => 'Solusi tepat bikin hari makin percaya diri.', 'badge' => 'VIRAL SEKARANG'],
                ['headline' => 'Rahasia Tampil Maksimal Setiap Hari!', 'description' => 'Buktikan sendiri kenyamanan terbaiknya.', 'badge' => 'REKOMENDASI'],
                ['headline' => "Yakin Mau Lewatkan {$productName} Ini?", 'description' => 'Banyak yang puas dan repeat order.', 'badge' => 'BEST SELLER'],
            ];
            return $options[array_rand($options)];
        }

        if ($sceneNumber === $totalScenes) {
            $options = [
                ['headline' => $pricePromo ? "Ambil Promo {$pricePromo} Sekarang!" : 'Checkout Sekarang Sebelum Kehabisan!', 'description' => 'Stok terbatas, klik tautan sekarang juga.', 'badge' => 'ORDER SEKARANG'],
                ['headline' => 'Jangan Sampai Kehabisan Kesempatan Emas!', 'description' => 'Dapatkan penawaran harga terbaik hari ini.', 'badge' => 'PROMO SPESIAL'],
                ['headline' => 'Siap Upgrade Harimu? Beli Sekarang!', 'description' => 'Klik tombol dan dapatkan gratis ongkir.', 'badge' => 'KLIK SEKARANG'],
            ];
            return $options[array_rand($options)];
        }

        $options = [
            ['headline' => 'Kualitas Premium yang Terbukti Nyaman', 'description' => $description ?: 'Material pilihan dengan daya tahan maksimal.', 'badge' => 'KUALITAS TINGGI'],
            ['headline' => 'Desain Modern Bikin Kamu Makin Percaya Diri', 'description' => 'Cocok digunakan di berbagai suasana.', 'badge' => 'TREN TERKINI'],
            ['headline' => 'Performa Tangguh Tanpa Kompromi', 'description' => 'Kombinasi fungsi dan estetika sempurna.', 'badge' => 'UNGGULAN'],
        ];
        return $options[array_rand($options)];
    }

    /**
     * Membuat caption media sosial dan rekomendasi tagar otomatis untuk TikTok, Instagram, dan Shopee.
     */
    public function generateSocialCaption(Request $request)
    {
        $productName = $request->input('product_name', 'Produk');
        $description = $request->input('description', '');
        $pricePromo = $request->input('price_promo', '');
        $targetAudience = $request->input('target_audience', 'Umum');
        $scenes = $request->input('scenes', []);

        $apiKey = config('services.groq.api_key') ?: $request->input('api_key');

        if (!$apiKey) {
            return response()->json([
                'status' => 'success',
                'captions' => $this->getFallbackCaptions($productName, $description, $pricePromo),
                'model_used' => 'fallback',
            ]);
        }

        $systemPrompt = "Kamu adalah Social Media Specialist dan Copywriter profesional untuk TikTok, Instagram, dan Shopee.
Tugasmu adalah membuat caption postingan video promosi yang persuasif, viral, dan siap salin, lengkap dengan tagar populer yang relevan.
PENTING: Jangan gunakan tanda kurung sama sekali dan jangan gunakan emoji apapun.
Jawab HANYA dalam format JSON valid tanpa teks pengantar dan tanpa markdown block.

Format JSON yang wajib diikuti:
{
  \"tiktok\": \"Teks caption TikTok dengan hook singkat ajakan cek keranjang kuning dan tagar viral\",
  \"instagram\": \"Teks caption Instagram estetik dengan deskripsi produk ajakan cek bio dan tagar\",
  \"shopee\": \"Teks caption Shopee Video dengan info promo ajakan klaim voucher gratis ongkir dan tagar\"
}";

        $scenesSummary = '';
        if (is_array($scenes)) {
            foreach ($scenes as $s) {
                $num = $s['scene_number'] ?? '';
                $hl = $s['headline'] ?? '';
                $scenesSummary .= "Babak {$num}: {$hl}. ";
            }
        }

        $userPrompt = "Detail Produk:
- Nama Produk: {$productName}
- Deskripsi: {$description}
- Promo atau Harga: {$pricePromo}
- Target Audiens: {$targetAudience}
- Ringkasan Naskah Video: {$scenesSummary}

Buatkan caption lengkap untuk ketiga platform: TikTok, Instagram, dan Shopee.";

        $modelsToTry = [
            'qwen/qwen3.8-27b',
            'llama-3.1-8b-instant',
            'llama-3.3-70b-versatile',
            'gemma2-9b-it'
        ];

        foreach ($modelsToTry as $model) {
            try {
                $payload = [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt]
                    ],
                    'temperature' => 0.7,
                ];

                if (str_contains($model, 'llama') || str_contains($model, 'qwen')) {
                    $payload['response_format'] = ['type' => 'json_object'];
                }

                $response = Http::withToken($apiKey)->timeout(15)->post('https://api.groq.com/openai/v1/chat/completions', $payload);

                if ($response->successful()) {
                    $content = $response->json('choices.0.message.content');
                    $data = json_decode($content, true);

                    if (!$data && preg_match('/\{[\s\S]*\}/', $content, $matches)) {
                        $data = json_decode($matches[0], true);
                    }

                    if ($data && isset($data['tiktok'])) {
                        return response()->json([
                            'status' => 'success',
                            'captions' => [
                                'tiktok' => str_replace(['(', ')'], '', $data['tiktok']),
                                'instagram' => str_replace(['(', ')'], '', $data['instagram'] ?? ''),
                                'shopee' => str_replace(['(', ')'], '', $data['shopee'] ?? ''),
                            ],
                            'model_used' => $model,
                        ]);
                    }
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return response()->json([
            'status' => 'success',
            'captions' => $this->getFallbackCaptions($productName, $description, $pricePromo),
            'model_used' => 'fallback',
        ]);
    }

    /**
     * Fallback caption medsos dan tagar jika Groq offline
     */
    private function getFallbackCaptions($productName, $description, $pricePromo)
    {
        $cleanDesc = $description ? rtrim($description, '.') . '.' : 'Kualitas terbaik dengan kenyamanan maksimal setiap hari.';
        $promoLine = $pricePromo ? "Spesial hari ini promo {$pricePromo}!" : 'Dapatkan promo spesial terbatas hari ini!';
        $tagBase = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $productName));
        if (!$tagBase) $tagBase = 'produkviral';

        $tiktok = "Akhirnya ketemu juga yang dicari cari! {$cleanDesc} {$promoLine}\n\nYuk amankan sebelum kehabisan, langsung klik keranjang kuning sekarang juga ya!\n\n#{$tagBase} #racuntiktok #tiktokshop #spillproduk #produkviral #rekomendasiproduk #fypindonesia";

        $instagram = "Temukan kenyamanan dan tampilan terbaik bersama {$productName}. {$cleanDesc}\n\n{$promoLine} Persediaan terbatas untuk pemesanan minggu ini.\n\nPesan sekarang melalui tautan link di bio profil kami!\n\n#{$tagBase} #produkindonesia #kualitaspremium #onlineshopid #diskonspesial #gayahidup";

        $shopee = "Jangan sampai lolos promo {$productName}! {$cleanDesc} {$promoLine}\n\nKlaim voucher diskon dan gratis ongkir ekstra sekarang di Shopee Video!\n\n#{$tagBase} #shopeeid #shopeevideo #racunshopee #gratisongkir #promoshopee";

        return [
            'tiktok' => str_replace(['(', ')'], '', $tiktok),
            'instagram' => str_replace(['(', ')'], '', $instagram),
            'shopee' => str_replace(['(', ')'], '', $shopee),
        ];
    }
}
