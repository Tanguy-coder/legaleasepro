<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    // public function nationalite(){
    //     return $this->belongsTo(Nationalite::class);
    // }

    public function audiences() : HasMany
    {
        return $this->hasMany(Audience::class);
    }

    public function dossiers() : HasMany
    {
        return $this->hasMany(Dossier::class);
    }
}
