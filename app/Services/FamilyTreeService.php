<?php

namespace App\Services;

use App\DTOs\FamilyTreeDTO;
use App\Models\FamilyTree;
use App\Repositories\Interfaces\FamilyTreeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FamilyTreeService
{
    public function __construct(
        private FamilyTreeRepositoryInterface $repository
    ) {}

    public function getAllFamilyTrees(): Collection
    {
        return $this->repository->all();
    }

    public function getFamilyTreeById(int $id): ?FamilyTree
    {
        return $this->repository->find($id);
    }

    public function createFamilyTree(FamilyTreeDTO $dto): FamilyTree
    {
        try {
            DB::beginTransaction();

            $familyTree = $this->repository->create($dto);

            DB::commit();

            return $familyTree;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating family tree: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateFamilyTree(int $id, FamilyTreeDTO $dto): ?FamilyTree
    {
        try {
            DB::beginTransaction();

            $familyTree = $this->repository->update($id, $dto);

            DB::commit();

            return $familyTree;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating family tree: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteFamilyTree(int $id): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->repository->delete($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting family tree: ' . $e->getMessage());
            throw $e;
        }
    }
}

