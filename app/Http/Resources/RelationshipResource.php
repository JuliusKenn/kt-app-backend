<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RelationshipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'person_id' => $this->person_id,
            'related_person_id' => $this->related_person_id,
            'relationship_type' => $this->relationship_type,
            'person' => $this->whenLoaded('person', function () {
                return new PersonResource($this->person);
            }),
            'related_person' => $this->whenLoaded('relatedPerson', function () {
                return new PersonResource($this->relatedPerson);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

