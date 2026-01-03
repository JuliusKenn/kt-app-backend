<?php

namespace App\Repositories\Eloquent;

use App\DTOs\PersonDTO;
use App\Models\Person;
use App\Repositories\Interfaces\PersonRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentPersonRepository implements PersonRepositoryInterface
{
    public function all(): Collection
    {
        return Person::all();
    }

    public function find(int $id): ?Person
    {
        return Person::with(['familyTree', 'relationships.relatedPerson'])->find($id);
    }

    public function create(PersonDTO $dto): Person
    {
        return Person::create($dto->toArray());
    }

    public function update(int $id, PersonDTO $dto): ?Person
    {
        $person = $this->find($id);
        
        if (!$person) {
            return null;
        }

        $person->update($dto->toArray());
        
        return $person->fresh(['familyTree', 'relationships.relatedPerson']);
    }

    public function delete(int $id): bool
    {
        $person = $this->find($id);
        
        if (!$person) {
            return false;
        }

        return $person->delete();
    }

    public function getByFamilyTree(int $familyTreeId): Collection
    {
        return Person::where('family_tree_id', $familyTreeId)
            ->with(['relationships.relatedPerson'])
            ->get();
    }
}

