<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        try {

            $message = $request->message;
            $context = '';

            /*
            |--------------------------------------------------------------------------
            | Realtime Search
            |--------------------------------------------------------------------------
            */
            if ($this->needsRealtimeData($message)) {

                $tavilyData = $this->searchWeb($message);

                if (!empty($tavilyData['results'])) {
                    foreach ($tavilyData['results'] as $result) {

                        $context .=
                            "Source: Web Search\n" .
                            "Title: " . ($result['title'] ?? '') . "\n" .
                            "Content: " . ($result['content'] ?? '') . "\n\n";
                    }
                }

                $newsData = $this->getNews($message);

                if (!empty($newsData['articles'])) {
                    foreach ($newsData['articles'] as $article) {

                        $context .=
                            "Source: News\n" .
                            "Title: " . ($article['title'] ?? '') . "\n" .
                            "Description: " . ($article['description'] ?? '') . "\n\n";
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Chat History
            |--------------------------------------------------------------------------
            */
            $history = Chat::latest()
                ->take(10)
                ->get()
                ->reverse();

            $messages = [
                [
                    'role' => 'system',
                    'content' => '
You are an advanced AI assistant.

Rules:
- Answer in markdown format.
- Use headings.
- Use bullet points.
- Use tables when useful.
- Use code blocks for code.
- If search context exists, use it.
- If search context is empty, answer from your knowledge.
- Be concise but helpful.
'
                ]
            ];

            foreach ($history as $chat) {

                $messages[] = [
                    'role' => 'user',
                    'content' => $chat->question
                ];

                $messages[] = [
                    'role' => 'assistant',
                    'content' => $chat->answer
                ];
            }

            $messages[] = [
                'role' => 'user',
                'content' => "
Search Context:

{$context}

Current Question:

{$message}
"
            ];

            /*
            |--------------------------------------------------------------------------
            | GROQ API
            |--------------------------------------------------------------------------
            */
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post(
                'https://api.groq.com/openai/v1/chat/completions',
                [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => $messages,
                    'temperature' => 0.7,
                ]
            );

            if (!$response->successful()) {

                return response()->json([
                    'success' => false,
                    'error' => $response->body(),
                ], 500);
            }

            $answer = $response->json()['choices'][0]['message']['content']
                ?? 'No response generated';

            /*
            |--------------------------------------------------------------------------
            | Save Chat
            |--------------------------------------------------------------------------
            */
            Chat::create([
                'question' => $message,
                'answer' => $answer,
            ]);

            return response()->json([
                'success' => true,
                'question' => $message,
                'answer' => $answer,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Chat History
    |--------------------------------------------------------------------------
    */
    public function history()
    {
        return Chat::latest()->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Tavily Search
    |--------------------------------------------------------------------------
    */
    private function searchWeb($query)
    {
        try {

            $response = Http::post(
                'https://api.tavily.com/search',
                [
                    'api_key' => env('TAVILY_API_KEY'),
                    'query' => $query,
                    'search_depth' => 'advanced',
                    'include_answer' => true, 
                    'max_results' => 5,
                ]
            );

            return $response->json();
        } catch (\Exception $e) {

            return [];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | News API
    |--------------------------------------------------------------------------
    */
    private function getNews($query)
    {
        try {

            $response = Http::get(
                'https://newsapi.org/v2/everything',
                [
                    'q' => $query,
                    'pageSize' => 5,
                    'sortBy' => 'publishedAt',
                    'apiKey' => env('NEWS_API_KEY'),
                ]
            );

            return $response->json();
        } catch (\Exception $e) {

            return [];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Realtime Query Detection
    |--------------------------------------------------------------------------
    */
    private function needsRealtimeData($message)
    {
        $message = strtolower($message);

        $keywords = [
            // Time-related
            'latest',
            'today',
            'current',
            'recent',
            'now',
            'tonight',
            'this week',
            'this month',
            'right now',
            'live',
            '2024',
            '2025',
            '2026',

            // News
            'news',
            'update',
            'updates',
            'happening',
            'announced',
            'launched',

            // Finance
            'price',
            'stock',
            'bitcoin',
            'crypto',
            'market',
            'rate',
            'dollar',
            'rupee',
            'gold',
            'silver',
            'sensex',
            'nifty',

            // Sports
            'ipl',
            'score',
            'match',
            'cricket',
            'football',
            'fifa',
            'world cup',
            'champion',
            'tournament',

            // Weather
            'weather',
            'temperature',
            'rain',
            'forecast',

            // Tech
            'released',
            'new model',
            'chatgpt',
            'gemini',
            'claude',
        ];

        foreach ($keywords as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }

        return false;
    }
}
