<?php

namespace App\Repositories\Interfaces;

use App\DTOs\PersonDTO;
use App\Models\Person;
use Illuminate\Database\Eloquent\Collection;

interface PersonRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Person;
    public function create(PersonDTO $dto): Person;
    public function update(int $id, PersonDTO $dto): ?Person;
    public function delete(int $id): bool;
    public function getByFamilyTree(int $familyTreeId): Collection;
}

