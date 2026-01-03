<?php

namespace App\DTOs;

class RelationshipDTO
{
    public function __construct(
        public ?int $personId = null,
        public ?int $relatedPersonId = null,
        public ?string $relationshipType = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            personId: $data['person_id'] ?? $data['personId'] ?? null,
            relatedPersonId: $data['related_person_id'] ?? $data['relatedPersonId'] ?? null,
            relationshipType: $data['relationship_type'] ?? $data['relationshipType'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'person_id' => $this->personId,
            'related_person_id' => $this->relatedPersonId,
            'relationship_type' => $this->relationshipType,
        ], fn($value) => $value !== null);
    }
}

