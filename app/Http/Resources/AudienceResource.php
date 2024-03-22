<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AudienceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client' => $this->client->nom . ' ' . $this->client->prenom,
            'debut' => Carbon::parse($this->heure_debut)->format('H:i'),
            'fin' => Carbon::parse($this->heure_fin)->format('H:i'),
            'resume' => $this->resume,
            'date' => Carbon::parse($this->date)->format('d-m-Y'),
        ];
    }

}
