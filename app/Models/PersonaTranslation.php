<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonaTranslation extends Model
{
    protected $table = 'persona_translations';

    protected $fillable = [
        'persona_id', 'language',
        'description', 'description_hash',
        'content', 'content_hash',
    ];
}