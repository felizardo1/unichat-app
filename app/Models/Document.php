<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'uploaded_by',
        'name',
        'file_path',
        'status'
    ];

    // Um documento pertence a um administrador
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Verifica se já foi indexado no Chroma
    public function isIndexed(): bool
    {
        return $this->status === 'indexed';
    }

    // Verifica se falhou o processamento
    public function hasFailed(): bool
    {
        return $this->status === 'failed';
    }
}
