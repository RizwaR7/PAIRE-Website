<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectSessionSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'session_id',
        'summary',
        'turn_from',
        'turn_to',
        'turn_count',
    ];

    protected $casts = [
        'turn_from' => 'integer',
        'turn_to' => 'integer',
        'turn_count' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ChatSession::class, 'session_id');
    }
}