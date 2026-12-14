<?php

namespace App\Http\Controllers;

use App\Models\PendingQuestion;
use App\Services\PendingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class PendingController extends Controller
{
    public function __construct(
        private PendingService $pendingService
    ) {}

    // Painel do admin — lista pendentes (RF10)
    public function index()
    {
        $pending = $this->pendingService->getPendingQuestions();

        // Notificações do admin
        $notifications = Auth::user()
            ->unreadNotifications;

        return view('admin.dashboard', compact(
            'pending',
            'notifications'
        ));
    }

    // Admin responde à pergunta (RF10, RF15)
    public function answer(Request $request, PendingQuestion $pending)
    {
        $request->validate([
            'answer' => 'required|string'
        ]);

        $this->pendingService->answerQuestion(
            $pending,
            Auth::user(),
            $request->answer
        );

        // Marca a notificação como lida
        Auth::user()
            ->unreadNotifications
            ->where('data->pending_id', $pending->id)
            ->markAsRead();

        return back()->with(
            'success',
            'Answer sent and knowledge base updated.'
        );
    }

    // Notificações do estudante (RF04, RF14)
    public function notifications()
    {
        $notifications = Auth::user()->unreadNotifications;

        // Marca todas como lidas
        Auth::user()->unreadNotifications->markAsRead();

        return response()->json($notifications);
    }
}
