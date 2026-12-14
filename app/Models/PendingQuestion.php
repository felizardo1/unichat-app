<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingQuestion extends Model
{
    protected $fillable = [
        'user_id',
        'message_id',
        'answered_by',
        'question',
        'answer',
        'status'
    ];

    // Pertence ao estudante que perguntou
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Pertence à mensagem original
    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    // Pertence ao admin que respondeu
    public function admin()
    {
        return $this->belongsTo(User::class, 'answered_by');
    }

    // Verifica se ainda está pendente
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
