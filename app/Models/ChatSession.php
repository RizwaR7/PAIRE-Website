<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama tabel di database Anda
    // Jika tabelnya bernama 'chat_sessions', biarkan null.
    // Jika bernama 'sessions', ubah menjadi protected $table = 'sessions';
    protected $table = 'chat_sessions';

    protected $fillable = [
        'user_id', 
        'persona_id', 
        'title', 
        'topology', 
        'status', 
        'is_pinned'
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    public function messages()
    {
        // Sesuaikan foreign key 'session_id' dengan kolom di tabel chat_messages Anda
        return $this->hasMany(ChatMessage::class, 'session_id');
    }
}