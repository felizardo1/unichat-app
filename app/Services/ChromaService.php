<?php

namespace App\Services;

use App\Models\DocumentChunk;
use Illuminate\Support\Facades\DB;

class ChromaService
{
    // Procura contexto relevante para a pergunta (substitui Chroma)
    public function search(string $question, int $results = 3): array
    {
        $chunks = DocumentChunk::whereRaw(
            'MATCH(content) AGAINST(? IN BOOLEAN MODE)',
            [$question]
        )
        ->orderByRaw(
            'MATCH(content) AGAINST(? IN BOOLEAN MODE) DESC',
            [$question]
        )
        ->limit($results)
        ->pluck('content')
        ->toArray();

        // Fallback com LIKE se FULLTEXT não encontrar nada
        if (empty($chunks)) {
            $words = explode(' ', $question);
            $query = DocumentChunk::query();

            foreach ($words as $word) {
                if (strlen($word) > 3) {
                    $query->orWhere('content', 'LIKE', "%{$word}%");
                }
            }

            $chunks = $query->limit($results)->pluck('content')->toArray();
        }

        return $chunks;
    }

    // Indexa um documento no MySQL (RF12)
    public function indexDocument(
        string $documentId,
        array $chunks,
        array $metadata = []
    ): bool {
        try {
            foreach ($chunks as $chunk) {
                DocumentChunk::create([
                    'document_id' => (int) $documentId,
                    'content'     => $chunk,
                    'metadata'    => $metadata
                ]);
            }
            return true;
        } catch (\Exception $e) {
            \Log::error('indexDocument failed: ' . $e->getMessage());
            return false;
        }
    }

    // Indexa uma resposta do administrador (RF15)
    public function indexAdminAnswer(
        string $questionId,
        string $question,
        string $answer
    ): bool {
        try {
            DocumentChunk::create([
                'document_id' => null,
                'content'     => "Q: {$question} A: {$answer}",
                'metadata'    => ['source' => 'admin_answer']
            ]);
            return true;
        } catch (\Exception $e) {
            \Log::error('indexAdminAnswer failed: ' . $e->getMessage());
            return false;
        }
    }
}
