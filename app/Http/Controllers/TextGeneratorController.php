<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TextGeneratorController extends Controller
{

//       public function generateText(Request $request)

// {

//        $prompt = $request->input('prompt');

//         // 2) مفتاح Gemini من .env
//         $apiKey = env('GEMINI_API_KEY');

//         // 3) رابط API الرسمي
//         $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;
//         // https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent

//         // 4) نرسل الطلب
//         $response = Http::post($url, [
//             "contents" => [
//                 [
//                     "parts" => [
//                         ["text" => $prompt]
//                     ]
//                 ]
//             ]
//         ]);

//         // 5) نرجع الرد
//         return $response->json();
//     }

    public function textGenerator(Request $request)
{
    $prompt = $request->input('prompt');

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . env('GEMINI_API_KEY');

    $response = Http::post($url, [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ]);

    return $response->json();
}

public function autoTag(Request $request)
{
    $prompt = $request->input('prompt');
    $apiKey = env('GEMINI_API_KEY');

    // رابط API الصحيح
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=$apiKey";

    // الطلب
    $response = Http::withHeaders([
        'Content-Type' => 'application/json'
    ])->post($url, [
        "contents" => [
            [
                "parts" => [
                    ["text" => "Extract only SEO tags from this text in JSON array: " . $prompt]
                ]
            ]
        ]
    ]);

    return $response->json();
}

public function chat(Request $request)
{
    $message = $request->input('message');

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . env('GEMINI_API_KEY');

    $response = Http::post($url, [
        "contents" => [
            [
                "parts" => [
                    ["text" => "You are a helpful AI assistant. User said: " . $message]
                ]
            ]
        ]
    ]);

    return $response->json();
}

public function searchSuggestions(Request $request)
{
    $query = $request->input('query');

    $prompt = "Generate 7 smart search suggestions based on this word: '{$query}'. Only return a list.";

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . env('GEMINI_API_KEY');

    $response = Http::post($url, [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ]
    ]);

    return $response->json();
}

















































}
// $prompt = $request->input('prompt');
//         $apiKey = env('GEMINI_API_KEY');
//         // 3) رابط API الرسمي
//         $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;
//         // https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent
//         $response=Http::withHeaders([
//             'Content-Type=> application/json'
//         ])->post($url,[
//              "contents" => [
//                 [
//                     "parts" => [
//                         ["text" => $prompt]
//                     ]
//                 ]
//             ]

//         ]);
//          return $response->json();
