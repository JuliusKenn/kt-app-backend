<?php

namespace App\Repositories\Eloquent;

use App\DTOs\RelationshipDTO;
use App\Models\Relationship;
use App\Repositories\Interfaces\RelationshipRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentRelationshipRepository implements RelationshipRepositoryInterface
{
    public function all(): Collection
    {
        return Relationship::with(['person', 'relatedPerson'])->get();
    }

    public function find(int $id): ?Relationship
    {
        return Relationship::with(['person', 'relatedPerson'])->find($id);
    }

    public function create(RelationshipDTO $dto): Relationship
    {
        return Relationship::create($dto->toArray());
    }

    public function update(int $id, RelationshipDTO $dto): ?Relationship
    {
        $relationship = $this->find($id);
        
        if (!$relationship) {
            return null;
        }

        $relationship->update($dto->toArray());
        
        return $relationship->fresh(['person', 'relatedPerson']);
    }

    public function delete(int $id): bool
    {
        $relationship = $this->find($id);
        
        if (!$relationship) {
            return false;
        }

        return $relationship->delete();
    }

    public function getByPerson(int $personId): Collection
    {
        return Relationship::where('person_id', $personId)
            ->orWhere('related_person_id', $personId)
            ->with(['person', 'relatedPerson'])
            ->get();
    }

    public function exists(int $personId, int $relatedPersonId, string $relationshipType): bool
    {
        return Relationship::where('person_id', $personId)
            ->where('related_person_id', $relatedPersonId)
            ->where('relationship_type', $relationshipType)
            ->exists();
    }
}

