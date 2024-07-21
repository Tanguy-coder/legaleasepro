<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reglement extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function dossier():BelongsTo
    {
        return $this->belongsTo(Dossier::class);
    }
}
