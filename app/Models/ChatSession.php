<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ChatSession extends Model
{
    use HasFactory;

    protected $table = 'chat_sessions';

    protected $fillable = [
        'user_id',
        'project_id',
        'persona_id',
        'title',
        'topology',
        'language',
        'status',
        'is_pinned',
        'user_story_count',
        'user_story_extracted_at',
        'ended_at',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'user_story_extracted_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    // ─────────────────────────────────────────────
    // Relasi
    // ─────────────────────────────────────────────

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function summaries(): HasMany
    {
        return $this->hasMany(ProjectSessionSummary::class, 'session_id');
    }

    public function latestSummary(): HasOne
    {
        return $this->hasOne(ProjectSessionSummary::class, 'session_id')
                    ->latestOfMany('turn_to');
    }

    // ─────────────────────────────────────────────
    // Helper
    // ─────────────────────────────────────────────

    /**
     * Cek apakah session ini bagian dari project.
     */
    public function isInProject(): bool
    {
        return $this->project_id !== null;
    }

    /** Bahasa percakapan yang valid ('id' | 'en'); selain itu dianggap 'id'. */
    public function chatLanguage(): string
    {
        return $this->language === 'en' ? 'en' : 'id';
    }
}