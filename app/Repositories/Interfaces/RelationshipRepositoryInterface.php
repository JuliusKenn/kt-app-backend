<?php

namespace App\Repositories\Interfaces;

use App\DTOs\RelationshipDTO;
use App\Models\Relationship;
use Illuminate\Database\Eloquent\Collection;

interface RelationshipRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Relationship;
    public function create(RelationshipDTO $dto): Relationship;
    public function update(int $id, RelationshipDTO $dto): ?Relationship;
    public function delete(int $id): bool;
    public function getByPerson(int $personId): Collection;
    public function exists(int $personId, int $relatedPersonId, string $relationshipType): bool;
}

