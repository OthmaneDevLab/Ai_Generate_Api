<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Post;

class PostController extends Controller
{
    // ============================
    // 1) إرجاع جميع البوستات
    // ============================
    public function index()
    {
        return Post::all();
    }

    // ============================
    // 2) إنشاء بوست + Auto-tagging
    // ============================
    public function store(Request $request)
    {
        // ✔ 1) Validation بسيط
        $data = $request->validate([
            'title'   => 'required|string',
            'content' => 'required|string',
        ]);

        // ----------------------------------------------------------
        // ✔ 2) توليد Tags أوتوماتيكياً باستعمال Google Gemini
        // ----------------------------------------------------------

        $prompt = "Extract 5 short SEO tags from this text. Return ONLY a clean JSON array of strings, nothing else.Text: " . $data['content'];

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=". env('GEMINI_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json'
        ])->post($url, [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ]
        ]);

        // ✔ استخراج النص لي رجّعو Gemini
        $result = $response->json();

        // كيكون داخل قواعد مختلفة، لذا نلقطو النص
        $rawText = $result['candidates'][0]['content']['parts'][0]['text'] ?? "[]";

        // Gemini غالباً كيرجع Markdown داخل ````json
        $clean = str_replace(["```json", "```", "`"], "", $rawText);

        // نحولو JSON → Array
        $tags = json_decode(trim($clean), true);

        // إذا وقع خطأ، خليه []
        // if (!is_array($result)) {
        //     $tags = [];
        // }

        // ----------------------------------------------------------
        // ✔ 3) إنشاء Post داخل database
        // ----------------------------------------------------------
        $post = Post::create([
            'title'     => $data['title'],
            'content'   => $data['content'],
            'auto_tags' => $tags, // ← هنا السحر
        ]);

        return response()->json([
            "message" => "Post created with AI auto-tags",
            "post"    => $post
        ]);
    }
}
