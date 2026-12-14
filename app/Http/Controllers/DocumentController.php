<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function __construct(
        private DocumentService $documentService
    ) {}

    // Mostra o painel de documentos
    public function index()
    {
        $documents = $this->documentService->getAllDocuments();
        return view('admin.documents', compact('documents'));
    }

    // Processa o upload do PDF (RF09)
    public function upload(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf|max:10240'
        ]);

        
        $document = $this->documentService->upload(
            Auth::user(),
            $request->file('document')
        );

        if ($document->hasFailed()) {
            return back()->withErrors([
                'document' => 'The file could not be processed. Please check that the PDF is not corrupted.'
            ]);
        }

        return back()->with(
            'success',
            'Document uploaded and indexed successfully.'
        );
    }

    // Apaga um documento
    public function delete(Document $document)
    {
        $this->documentService->delete($document);
        return back()->with('success', 'Document deleted successfully.');
    }
}
