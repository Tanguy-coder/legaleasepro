<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Acteur extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function client():BelongsToMany
    {
        return $this->belongsToMany(Dossier::class);
    }
}
