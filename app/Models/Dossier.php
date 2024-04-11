<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dossier extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function client():BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function documents():HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function acteurs():BelongsToMany
    {
        return $this->belongsToMany(Acteur::class);
    }


    public function categorieDossier():BelongsTo
    {
        return $this->belongsTo(CategorieDossier::class);
    }
}
