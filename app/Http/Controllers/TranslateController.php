<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TranslateController extends Controller
{
    /**
     * Translate text using Google Translate API (Free endpoint)
     */
    public function translate(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'from' => 'required|string',
            'to' => 'required|string',
        ]);

        $text = $request->input('text');
        $from = $request->input('from');
        $to = $request->input('to');

        try {
            // Using free Google Translate endpoint
            $url = 'https://translate.googleapis.com/translate_a/element.js';
            $client = new \GuzzleHttp\Client();
            
            // Alternative: Use a simple approach with Google Translate API
            $translatedText = $this->translateText($text, $from, $to);

            return response()->json([
                'success' => true,
                'original' => $text,
                'translated' => $translatedText,
                'from' => $from,
                'to' => $to,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Translation failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Translate multiple texts at once
     */
    public function translateBatch(Request $request)
    {
        $request->validate([
            'texts' => 'required|array',
            'from' => 'required|string',
            'to' => 'required|string',
        ]);

        $texts = $request->input('texts');
        $from = $request->input('from');
        $to = $request->input('to');

        try {
            $translations = [];
            foreach ($texts as $text) {
                $translations[] = $this->translateText($text, $from, $to);
            }

            return response()->json([
                'success' => true,
                'translations' => $translations,
                'from' => $from,
                'to' => $to,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Batch translation failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simple translation using a free service
     * This uses a basic approach - for production, consider using Google Translate API or similar
     */
    private function translateText($text, $from, $to)
    {
        // Language code mapping for MyMemory API
        $langMap = [
            'id' => 'id',
            'en' => 'en',
            'zh' => 'zh-CN',
            'de' => 'de',
            'es' => 'es',
            'fr' => 'fr',
        ];

        $fromLang = $langMap[$from] ?? $from;
        $toLang = $langMap[$to] ?? $to;

        // If source and target are the same, return original
        if ($fromLang === $toLang) {
            return $text;
        }

        try {
            // Clean text for better translation
            $cleanText = trim($text);
            if (strlen($cleanText) === 0) {
                return $text;
            }

            // Using MyMemory Translation API (free, no API key required)
            // Handle special characters and encoding
            $response = Http::timeout(10)
                ->get('https://api.mymemory.translated.net/get', [
                    'q' => $cleanText,
                    'langpair' => $fromLang . '|' . $toLang,
                ])
                ->json();

            if ($response['responseStatus'] === 200 && isset($response['responseData']['translatedText'])) {
                $translated = $response['responseData']['translatedText'];
                
                // Return the translation, or original if it's the same
                return ($translated !== $cleanText) ? $translated : $text;
            }

            // Fallback: return original text if translation fails
            return $text;
        } catch (\Exception $e) {
            // If API fails, return original text
            \Log::warning('Translation error: ' . $e->getMessage());
            return $text;
        }
    }
}
