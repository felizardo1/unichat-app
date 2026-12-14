@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow p-8 mt-16">

    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-indigo-700">🎓 UniChat</h1>
        <p class="text-gray-500 mt-2">Smart Academic Assistant</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">
                Email
            </label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="email@institution.com"
                required
            >
        </div>

        {{-- Password --}}
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-1">
                Password
            </label>
            <input
                type="password"
                name="password"
                class="w-full border border-gray-300 rounded-lg px-4 py-2
                       focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="••••••••"
                required
            >
        </div>

        {{-- Botão --}}
        <button
            type="submit"
            class="w-full bg-indigo-700 text-white py-2 rounded-lg
                   hover:bg-indigo-800 transition font-medium">
            Sign in
        </button>

    </form>
</div>
@endsection
