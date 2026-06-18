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
            $response = Http::withToken(env('GROQ_API_KEY'))
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful assistant. Always format answers using headings, bullet points, short paragraphs, and code blocks when needed. Never return one long paragraph.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $request->message,
                        ],
                    ],
                ]);
            $answer = $response->json()['choices'][0]['message']['content'] ?? 'No response';
            Chat::create([
                'question' => $request->message,
                'answer'   => $answer,
            ]);
            return response()->json([
                'question' => $request->message,
                'answer'   => $answer,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function history()
    {
        return Chat::latest()->get();
    }
}
