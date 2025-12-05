<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;

class ChatBotController extends Controller
{
    public function reply(Request $request)
    {
        \Log::error("CHATBOT REQUEST MASUK");

        try {
            $client = OpenAI::client(env('OPENAI_API_KEY'));

            // API terbaru → tidak boleh lagi pakai chat()->create
            $response = $client->responses()->create([
                'model' => 'gpt-4o-mini',
                'input' => $request->message
            ]);

            // Cara membaca output baru
            $reply = $response->output[0]->content[0]->text ?? 'Tidak ada respon';

            return response()->json([
                'reply' => $reply
            ]);

        } catch (\Exception $e) {
            \Log::error("CHATBOT ERROR: " . $e->getMessage());
            return response()->json([
                'reply' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
