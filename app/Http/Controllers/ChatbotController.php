<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class ChatBotController extends Controller
{
    public function reply(Request $request)
    {
        \Log::error("CHATBOT REQUEST MASUK");

        try {
            $client = new Client();

            $response = $client->post('https://api.groq.com/openai/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        ['role' => 'user', 'content' => $request->message]
                    ]
                ]
            ]);

            $data = json_decode($response->getBody(), true);

            return response()->json([
                'reply' => $data['choices'][0]['message']['content']
            ]);

        } catch (\Exception $e) {
            \Log::error("CHATBOT ERROR: " . $e->getMessage());
            return response()->json(['reply' => 'Error: '.$e->getMessage()], 500);
        }
    }
}
