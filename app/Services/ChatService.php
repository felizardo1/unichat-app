<?php

namespace App\Services;

use App\Models\Message;
use App\Models\User;

class ChatService
{
    public function __construct(
        private ChromaService $chromaService,
        private DeepSeekService $deepSeekService,
        private PendingService $pendingService
    ) {}

    public function handleQuestion(User $student, string $question): Message
    {
        // Cria a mensagem imediatamente como pendente
        $message = Message::create([
            'user_id' => $student->id,
            'question' => $question,
            'status' => 'pending'
        ]);

        try {
            // Passo 1 — Procura contexto no Chroma
            $context = $this->chromaService->search($question);

            // Passo 2 — Sem contexto, escala para o administrador
            if (empty($context)) {
                $this->pendingService->escalate($student, $message);
                return $message;
            }

            // Passo 3 — Gera resposta com a DeepSeek API
            $answer = $this->deepSeekService->generateAnswer(
                $question,
                $context
            );

            // Passo 4 — API falhou, escala para o administrador
            if (!$answer) {
                $this->pendingService->escalate($student, $message);
                return $message->fresh();
            }

            // Passo 5 — Guarda a resposta com sucesso
            $message->update([
                'answer' => $answer,
                'status' => 'answered',
                'answered_by' => 'ai'
            ]);

        } catch (\Exception $e) {
            // Qualquer erro inesperado, escala para o administrador
            $this->pendingService->escalate($student, $message);
        }

        return $message->fresh();
    }

    // Histórico de mensagens do estudante (RF05)
    public function getHistory(User $student): \Illuminate\Support\Collection
    {
        return Message::where('user_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
