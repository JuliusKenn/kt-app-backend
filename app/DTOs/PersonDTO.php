<?php

namespace App\DTOs;

class PersonDTO
{
    public function __construct(
        public ?int $familyTreeId = null,
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $gender = null,
        public ?string $dateOfBirth = null,
        public ?string $dateOfDeath = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            familyTreeId: $data['family_tree_id'] ?? $data['familyTreeId'] ?? null,
            firstName: $data['first_name'] ?? $data['firstName'] ?? null,
            lastName: $data['last_name'] ?? $data['lastName'] ?? null,
            gender: $data['gender'] ?? null,
            dateOfBirth: $data['date_of_birth'] ?? $data['dateOfBirth'] ?? null,
            dateOfDeath: $data['date_of_death'] ?? $data['dateOfDeath'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'family_tree_id' => $this->familyTreeId,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'gender' => $this->gender,
            'date_of_birth' => $this->dateOfBirth,
            'date_of_death' => $this->dateOfDeath,
        ], fn($value) => $value !== null);
    }
}

