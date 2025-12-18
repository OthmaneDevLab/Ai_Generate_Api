<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AutoTagService
{
    public static function generateTags($text)
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . env('GEMINI_API_KEY');

        $response = Http::post($url, [
            "contents" => [
                [
                    "parts" => [
                        ["text" => "Extract 3 to 5 short SEO tags from this text and return ONLY JSON array: $text"]
                    ]
                ]
            ]
        ]);

        // تحويل النص JSON
        $raw = $response->json()['candidates'][0]['content']['parts'][0]['text'];

        // Gemini كيخرج JSON داخل ``` → خاصنا نحيدوهم
        $raw = str_replace("```json", "", $raw);
        $raw = str_replace("```", "", $raw);

        return json_decode(trim($raw), true);
    }
}
