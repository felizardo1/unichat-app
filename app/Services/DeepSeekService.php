<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DeepSeekService
{
    private string $apiKey = '';
    private string $apiUrl = 'https://api.deepseek.com/v1/chat/completions';
    private string $embeddingUrl = 'https://api.deepseek.com/v1/embeddings';

    public function __construct()
    {
        $this->apiKey = config('services.deepseek.key', '');
    }

    // Gera uma resposta com base no contexto e na pergunta
    public function generateAnswer(string $question, array $context): string|null
    {
        $contextText = implode("\n\n", $context);

        // Regras fixas vão na mensagem de sistema (mais peso para o modelo)
        $systemPrompt = "You are an academic assistant for the institution.
Answer ONLY based on the provided context.
If you don't know the answer, say that you don't know.
Answers must be well structured; when listing items, put each item on a new line.
Don't use phrases like \"according to the text\"; answer as if it were your own knowledge, while staying friendly and professional.

LANGUAGE RULE (mandatory): You MUST always write your answer in English.
The context and the question may be written in Portuguese or another language;
if so, translate the relevant information and answer in English anyway.
Never answer in Portuguese.";

        $userPrompt = "Context:\n{$contextText}\n\n"
                    . "Question: {$question}\n\n"
                    . "Remember: write the answer in English only.";

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type'  => 'application/json'
        ])->post($this->apiUrl, [
            'model'       => 'deepseek-chat',
            'max_tokens'  => 1000,
            'temperature' => 0.3,
            'messages'    => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt]
            ]
        ]);

        if ($response->failed()) {
            \Log::error('DeepSeek generateAnswer failed: ' . $response->body());
            return null;
        }

        return $response->json('choices.0.message.content');
    }

    // Gera embeddings para um texto
    public function generateEmbedding(string $text): array|null
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type'  => 'application/json'
        ])->post($this->embeddingUrl, [
            'model' => 'deepseek-embedding',
            'input' => $text
        ]);

        if ($response->failed()) {
            \Log::error('DeepSeek embedding failed: ' . $response->body());
            return null;
        }

        return $response->json('data.0.embedding');
    }
}
