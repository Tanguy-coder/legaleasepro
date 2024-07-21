<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DossierResource extends JsonResource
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
            'libelle' => $this->libelle,
            'maitre' => $this->en_charge,
            'montant' => $this->montant,
            'reste' => $this->reste,
            'etape' => $this->etape,
            'description' => $this->description,
            'client' => $this->client->nom . ' ' . $this->client->prenom,
            'categorie' => $this->categorieDossier->libelle,
            'echeance' => Carbon::parse($this->echeance)->format('d M, Y'),
            'duree_reste' => $this->duree_reste,
            'date_archivage' => Carbon::parse($this->date_archivage)->format('d M, Y'),
            'cree' => Carbon::parse($this->date_entree)->format('d M, Y') ,
        ];
    }
}
