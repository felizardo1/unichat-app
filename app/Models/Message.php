<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'user_id',
        'question',
        'answer',
        'status',
        'answered_by'
    ];

    // Uma mensagem pertence a um utilizador
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Verifica se a mensagem está pendente
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // Verifica se foi respondida pela IA
    public function isAnsweredByAI(): bool
    {
        return $this->answered_by === 'ai';
    }
}
