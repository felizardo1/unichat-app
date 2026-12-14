<?php

namespace App\Http\Controllers;

use App\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct(
        private ChatService $chatService
    ) {}

    // Mostra a interface de chat (RF02, RF03)
    public function index()
    {
        return view('student.chat');
    }

    // Processa a pergunta do estudante
    public function sendMessage(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000'
        ]);

        $message = $this->chatService->handleQuestion(
            Auth::user(),
            $request->question
        );

        // Resposta diferente conforme o estado
        if ($message->isPending()) {
            return back()->with(
                'info',
                'Your question has been sent to the administrator. You will receive a notification once it is answered.'
            );
        }

        return back()->with('answer', $message->answer);
    }

    // Histórico de conversas (RF05)
    public function history()
    {
        $messages = $this->chatService->getHistory(Auth::user());
        return view('student.history', compact('messages'));
    }
}
