<?php

namespace App\Repositories\Eloquent;

use App\DTOs\FamilyTreeDTO;
use App\Models\FamilyTree;
use App\Repositories\Interfaces\FamilyTreeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentFamilyTreeRepository implements FamilyTreeRepositoryInterface
{
    public function all(): Collection
    {
        return FamilyTree::all();
    }

    public function find(int $id): ?FamilyTree
    {
        return FamilyTree::find($id);
    }

    public function create(FamilyTreeDTO $dto): FamilyTree
    {
        return FamilyTree::create($dto->toArray());
    }

    public function update(int $id, FamilyTreeDTO $dto): ?FamilyTree
    {
        $familyTree = $this->find($id);
        
        if (!$familyTree) {
            return null;
        }

        $familyTree->update($dto->toArray());
        
        return $familyTree->fresh();
    }

    public function delete(int $id): bool
    {
        $familyTree = $this->find($id);
        
        if (!$familyTree) {
            return false;
        }

        return $familyTree->delete();
    }
}

