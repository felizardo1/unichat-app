@extends('layouts.app')

@section('title', 'Chat')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-700">
            Academic Assistant
        </h1>
        {{-- Notificações --}}
        <a href="{{ route('student.notifications') }}"
           class="relative bg-white border border-gray-200 px-4 py-2
                  rounded-lg text-sm text-gray-600 hover:bg-gray-50">
            🔔 Notifications
        </a>
    </div>

    {{-- Resposta da IA --}}
    @if(session('answer'))
        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 mb-6">
            <p class="text-xs text-indigo-400 font-medium mb-1">
                Assistant Response
            </p>
            <p class="text-gray-700">{{ session('answer') }}</p>
        </div>
    @endif

    {{-- Histórico da sessão --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6 min-h-64">
        <h2 class="text-sm font-medium text-gray-400 mb-4">
            Conversation
        </h2>

        @if(!session('answer') && !session('info'))
            <p class="text-gray-300 text-center py-12">
                Ask your first question below 👇
            </p>
        @endif

    </div>

    {{-- Formulário de pergunta --}}
    <div class="bg-white rounded-xl shadow p-6">
        <form method="POST" action="{{ route('student.message') }}">
            @csrf

            <div class="flex gap-3">
                <input
                    type="text"
                    name="question"
                    placeholder="Type your question..."
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-3
                           focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required
                    autofocus
                >
                <button
                    type="submit"
                    class="bg-indigo-700 text-white px-6 py-3 rounded-lg
                           hover:bg-indigo-800 transition font-medium">
                    Send
                </button>
            </div>

        </form>
    </div>

@endsection
