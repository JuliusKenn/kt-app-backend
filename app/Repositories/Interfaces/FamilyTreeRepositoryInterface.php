<?php

namespace App\Repositories\Interfaces;

use App\DTOs\FamilyTreeDTO;
use App\Models\FamilyTree;
use Illuminate\Database\Eloquent\Collection;

interface FamilyTreeRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?FamilyTree;
    public function create(FamilyTreeDTO $dto): FamilyTree;
    public function update(int $id, FamilyTreeDTO $dto): ?FamilyTree;
    public function delete(int $id): bool;
}

