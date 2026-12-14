@extends('layouts.app')

@section('title', 'Document Management')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-700">
            Document Management
        </h1>
        <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:underline text-sm">
            ← Back to Dashboard
        </a>
    </div>

    {{-- Formulário de upload --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">
            Upload New Document
        </h2>

        <form method="POST" action="{{ route('admin.documents') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">
                    PDF File
                </label>
                <input type="file" name="document" accept=".pdf"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2
                           focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required>
                <p class="text-xs text-gray-400 mt-1">
                    PDF files only. Maximum size: 10MB.
                </p>
            </div>

            <button type="submit"
                class="bg-indigo-700 text-white px-4 py-2 rounded-lg
                       hover:bg-indigo-800 transition">
                Upload Document
            </button>

        </form>
    </div>

    {{-- Lista de documentos --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">
            Uploaded Documents
        </h2>

        @if ($documents->isEmpty())
            <p class="text-gray-400 text-center py-8">
                No documents uploaded yet.
            </p>
        @else
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left text-gray-500">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($documents as $document)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">

                            {{-- Nome --}}
                            <td class="py-3 font-medium text-gray-700">
                                {{ $document->name }}
                            </td>

                            {{-- Estado --}}
                            <td class="py-3">
                                @if ($document->status === 'indexed')
                                    <span
                                        class="bg-green-100 text-green-700
                                                 px-2 py-1 rounded text-xs">
                                        Indexed ✅
                                    </span>
                                @elseif($document->status === 'processing')
                                    <span
                                        class="bg-yellow-100 text-yellow-700
                                                 px-2 py-1 rounded text-xs">
                                        Processing ⏳
                                    </span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-700
                                                 px-2 py-1 rounded text-xs">
                                        Error ❌
                                    </span>
                                @endif
                            </td>

                            {{-- Data --}}
                            <td class="py-3 text-gray-400">
                                {{ $document->created_at->format('d/m/Y H:i') }}
                            </td>

                            {{-- Apagar --}}
                            <td class="py-3">
                                <form method="POST" action="{{ route('admin.documents.delete', $document->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs"
                                        onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

@endsection
