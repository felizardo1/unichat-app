<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;

class DocumentService
{
    public function __construct(
        private ChromaService $chromaService
    ) {}

    // Faz upload e processa o PDF (RF09, RF12)
    public function upload(User $admin, UploadedFile $file): Document
    {
        // Passo 1 — Guarda o ficheiro no servidor
        $path = $file->store('documents', 'local');

        // Passo 2 — Cria o registo na base de dados
        $document = Document::create([
            'uploaded_by' => $admin->id,
            'name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'processing'
        ]);

        // Passo 3 — Processa e indexa no Chroma
        $this->processDocument($document);

        return $document->fresh();
    }

    // Extrai texto, divide em chunks e indexa no Chroma
    private function processDocument(Document $document): void
    {
        try {
            // Passo 1 — Extrai o texto do PDF
            $text = $this->extractText($document->file_path);

            if (empty($text)) {
                $document->update(['status' => 'failed']);
                return;
            }



            // Passo 2 — Divide em chunks de 500 palavras
            $chunks = $this->splitIntoChunks($text, 500);

            // Passo 3 — Indexa no Chroma
            $indexed = $this->chromaService->indexDocument(
                (string) $document->id,
                $chunks,
                [
                    'document_name' => $document->name,
                    'document_id' => $document->id
                ]
            );



            // Passo 4 — Atualiza o estado do documento
            $document->update([
                'status' => $indexed ? 'indexed' : 'failed'
            ]);

        } catch (\Exception $e) {

            $document->update(['status' => 'failed']);
            \Log::error('Document processing failed: ' . $e->getMessage());
            throw $e;
        }
    }

    // Extrai o texto do PDF usando PdfParser
    private function extractText(string $filePath): string
    {
        $parser = new Parser();
        $pdf = $parser->parseFile(
            Storage::path($filePath)
        );

        return $pdf->getText();
    }

    // Divide o texto em chunks de N palavras
    private function splitIntoChunks(string $text, int $chunkSize): array
    {
        // Limpa espaços desnecessários
        $text = preg_replace('/\s+/', ' ', trim($text));

        $words = explode(' ', $text);
        $chunks = [];

        // Agrupa as palavras em blocos de $chunkSize
        foreach (array_chunk($words, $chunkSize) as $chunk) {
            $chunks[] = implode(' ', $chunk);
        }

        return $chunks;
    }

    // Lista todos os documentos (para o painel do admin)
    public function getAllDocuments(): \Illuminate\Support\Collection
    {
        return Document::orderBy('created_at', 'desc')->get();
    }

    // Apaga um documento
    public function delete(Document $document): void
    {
        // Remove o ficheiro do servidor
        Storage::delete($document->file_path);

        // Remove o registo da base de dados
        $document->delete();
    }
}
