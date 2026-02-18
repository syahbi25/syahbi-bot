<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private $apiKey;
    private $apiUrl = 'https://api.groq.com/openai/v1';
    private $model = 'mixtral-8x7b-32768'; // Default model, bisa diganti dengan model lainnya

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
    }

    /**
     * Send message to Groq API dan dapatkan response
     * 
     * @param string $message User message
     * @param array $conversationHistory Conversation history for context
     * @return string|null AI response text
     */
    public function generateResponse(string $message, array $conversationHistory = []): ?string
    {
        if (!$this->apiKey) {
            Log::warning('Groq API key not configured');
            return null;
        }

        try {
            // Build messages array untuk API
            $messages = $this->buildMessages($message, $conversationHistory);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])
            ->timeout(30)
            ->post("{$this->apiUrl}/chat/completions", [
                'model' => $this->model,
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 1024,
                'top_p' => 1,
                'frequency_penalty' => 0,
                'presence_penalty' => 0,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['choices'][0]['message']['content'])) {
                    $aiResponse = trim($data['choices'][0]['message']['content']);
                    Log::info('Groq API response received', ['input' => $message, 'response_length' => strlen($aiResponse)]);
                    return $aiResponse;
                }
            } else {
                Log::error('Groq API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Groq Service Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return null;
    }

    /**
     * Build messages array untuk Groq API dengan context
     */
    private function buildMessages(string $userMessage, array $conversationHistory = []): array
    {
        $messages = [
            [
                'role' => 'system',
                'content' => 'Anda adalah assistant WhatsApp yang helpful, membantu, dan harmless. Berikan respons yang singkat dan natural dalam bahasa Indonesia. Batasi respons Anda kurang dari 1000 karakter untuk cocok dengan SMS WhatsApp.'
            ]
        ];

        // Add conversation history for context
        foreach ($conversationHistory as $msg) {
            $messages[] = [
                'role' => $msg['direction'] === 'incoming' ? 'user' : 'assistant',
                'content' => $msg['message'],
            ];
        }

        // Add current message
        $messages[] = [
            'role' => 'user',
            'content' => $userMessage,
        ];

        return $messages;
    }

    /**
     * Set model yang digunakan
     */
    public function setModel(string $model): self
    {
        $this->model = $model;
        return $this;
    }

    /**
     * Get list available Groq models
     */
    public static function getAvailableModels(): array
    {
        return [
            'mixtral-8x7b-32768' => 'Mixtral 8x7B (Fastest)',
            'llama-2-70b-4096' => 'Llama 2 70B',
            'gemma-7b-it' => 'Gemma 7B IT',
        ];
    }
}
