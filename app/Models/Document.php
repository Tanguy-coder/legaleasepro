<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function versions():HasMany
    {
        return $this->hasMany(Version::class);
    }

    public function dossier(){
        return $this->belongsTo(Dossier::class);
    }
}
