<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    // Sesuaikan dengan kolom di tabel chat_messages Anda
    // Berdasarkan struktur Fase 1: id, session_id, role, turn_number, message, is_deleted, created_at
    protected $fillable = ['session_id', 'role', 'message', 'turn_number'];
}