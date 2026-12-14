<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniChat — @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    @auth
    <nav class="bg-indigo-700 text-white px-6 py-4 flex justify-between items-center">
        <span class="font-bold text-lg">🎓 UniChat</span>
        <div class="flex items-center gap-6">

            {{-- Menu do estudante --}}
            @if(auth()->user()->isStudent())
                <a href="{{ route('student.chat') }}"
                   class="hover:underline">Chat</a>
                <a href="{{ route('student.history') }}"
                   class="hover:underline">History</a>
            @endif

            {{-- Menu do administrador --}}
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="hover:underline">Dashboard</a>
                <a href="{{ route('admin.documents') }}"
                   class="hover:underline">Documents</a>
            @endif

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="bg-white text-indigo-700 px-3 py-1
                               rounded hover:bg-gray-100">
                    Log out
                </button>
            </form>
        </div>
    </nav>
    @endauth

    {{-- Mensagens de sucesso --}}
    @if(session('success'))
        <div class="max-w-3xl mx-auto mt-4 bg-green-100 border border-green-400
                    text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Mensagens de info --}}
    @if(session('info'))
        <div class="max-w-3xl mx-auto mt-4 bg-blue-100 border border-blue-400
                    text-blue-700 px-4 py-3 rounded">
            {{ session('info') }}
        </div>
    @endif

    {{-- Mensagens de erro --}}
    @if($errors->any())
        <div class="max-w-3xl mx-auto mt-4 bg-red-100 border border-red-400
                    text-red-700 px-4 py-3 rounded">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Conteúdo da página --}}
    <main class="max-w-3xl mx-auto mt-8 px-4">
        @yield('content')
    </main>

</body>
</html>
