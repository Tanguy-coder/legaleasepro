<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class RdvResource extends ResourceCollection
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "date" => Carbon::parse($this->date)->toIso8601String(),
            "auteur" => 1,//auth()->user()->id,
            "objet" => $request->objet,
            "client_id" => $request->client_id,
            "commentaire" => $request->commentaire,
        ];
    }
}
