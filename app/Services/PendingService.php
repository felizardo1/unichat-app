<?php

namespace App\Services;

use App\Models\Message;
use App\Models\PendingQuestion;
use App\Models\User;
use App\Notifications\QuestionAnsweredNotification;
use App\Notifications\NewPendingQuestionNotification;

class PendingService
{
    public function __construct(
        private ChromaService $chromaService
    ) {}

    // Escala a pergunta para o administrador (RF13)
    public function escalate(User $student, Message $message): void
    {
        // Cria a pergunta pendente
        $pending = PendingQuestion::create([
            'user_id' => $student->id,
            'message_id' => $message->id,
            'question' => $message->question,
            'status' => 'pending'
        ]);

        // Notifica todos os administradores
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new NewPendingQuestionNotification($pending));
        }
    }

    // Admin responde à pergunta pendente (RF10)
    public function answerQuestion(
        PendingQuestion $pending,
        User $admin,
        string $answer
    ): void {
        // Passo 1 — Atualiza a pergunta pendente
        $pending->update([
            'answer' => $answer,
            'answered_by' => $admin->id,
            'status' => 'answered'
        ]);

        // Passo 2 — Atualiza a mensagem original
        $pending->message->update([
            'answer' => $answer,
            'status' => 'answered',
            'answered_by' => 'admin'
        ]);

        // Passo 3 — Incorpora na base de conhecimento
        $this->updateKnowledge($pending);

        // Passo 4 — Notifica o estudante
        $this->notifyStudent($pending);
    }

    // Incorpora a resposta do admin no Chroma (RF15)
    private function updateKnowledge(PendingQuestion $pending): void
    {
        $this->chromaService->indexAdminAnswer(
            (string) $pending->id,
            $pending->question,
            $pending->answer
        );
    }

    // Notifica o estudante que a pergunta foi respondida (RF14)
    private function notifyStudent(PendingQuestion $pending): void
    {
        $pending->student->notify(
            new QuestionAnsweredNotification($pending)
        );
    }

    // Lista todas as perguntas pendentes para o admin (RF10)
    public function getPendingQuestions(): \Illuminate\Support\Collection
    {
        return PendingQuestion::where('status', 'pending')
            ->with('student')
            ->orderBy('created_at', 'asc')
            ->get();
    }
}
