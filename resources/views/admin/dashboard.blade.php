@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-700">
            Admin Dashboard
        </h1>
        <a href="{{ route('admin.documents') }}"
            class="bg-indigo-700 text-white px-4 py-2 rounded-lg
                  hover:bg-indigo-800 transition">
            Manage Documents
        </a>
    </div>

    {{-- Notificações --}}
    @if ($notifications->count() > 0)
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800
                    px-4 py-3 rounded mb-6">
            You have {{ $notifications->count() }} unread {{ Str::plural('notification', $notifications->count()) }}.
        </div>
    @endif

    {{-- Perguntas pendentes --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">
            Pending Questions
        </h2>

        @if ($pending->isEmpty())
            <p class="text-gray-400 text-center py-8">
                There are no pending questions. ✅
            </p>
        @else
            @foreach ($pending as $question)
                <div class="border border-gray-200 rounded-lg p-4 mb-4">

                    {{-- Info do estudante --}}
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-indigo-600">
                            {{ $question->student->name }}
                        </span>
                        <span class="text-xs text-gray-400">
                            {{ $question->created_at->diffForHumans() }}
                        </span>
                    </div>

                    {{-- Pergunta --}}
                    <p class="text-gray-700 mb-4">
                        {{ $question->question }}
                    </p>

                    {{-- Formulário de resposta --}}
                    <form method="POST" action="{{ route('admin.pending.answer', $question->id) }}">
                        @csrf
                        <textarea name="answer" rows="3" placeholder="Type your answer..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-2
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500
                                   mb-2"
                            required></textarea>
                        <button type="submit"
                            class="bg-indigo-700 text-white px-4 py-2 rounded-lg
                                   hover:bg-indigo-800 transition text-sm">
                            Send Answer
                        </button>
                    </form>

                </div>
            @endforeach
        @endif
    </div>

@endsection
