@extends('layouts.app')

@section('title', 'History')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-700">
            Conversation History
        </h1>
        <a href="{{ route('student.chat') }}"
           class="text-indigo-600 hover:underline text-sm">
            ← Back to Chat
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        @if($messages->isEmpty())
            <p class="text-gray-400 text-center py-12">
                You haven't asked any questions yet.
            </p>
        @else
            @foreach($messages as $message)
                <div class="border-b border-gray-100 py-4 last:border-0">

                    {{-- Pergunta --}}
                    <div class="flex justify-between items-start mb-2">
                        <p class="font-medium text-gray-700">
                            {{ $message->question }}
                        </p>
                        <span class="text-xs text-gray-400 ml-4 shrink-0">
                            {{ $message->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    {{-- Resposta --}}
                    @if($message->isPending())
                        <span class="text-xs bg-yellow-100 text-yellow-700
                                     px-2 py-1 rounded">
                            ⏳ Pending — awaiting administrator response
                        </span>
                    @else
                        <div class="bg-indigo-50 rounded-lg p-3 mt-2">
                            <p class="text-xs text-indigo-400 mb-1">
                                Answered by:
                                {{ $message->answered_by === 'ai' ? '🤖 AI' : '👤 Administrator' }}
                            </p>
                            <p class="text-gray-700 text-sm">
                                {{ $message->answer }}
                            </p>
                        </div>
                    @endif

                </div>
            @endforeach
        @endif

    </div>

@endsection
