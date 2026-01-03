<?php

namespace App\Services;

use App\DTOs\RelationshipDTO;
use App\Models\Relationship;
use App\Repositories\Interfaces\RelationshipRepositoryInterface;
use App\Repositories\Interfaces\PersonRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class RelationshipService
{
    public function __construct(
        private RelationshipRepositoryInterface $repository,
        private PersonRepositoryInterface $personRepository
    ) {}

    public function getAllRelationships(): Collection
    {
        return $this->repository->all();
    }

    public function getRelationshipById(int $id): ?Relationship
    {
        return $this->repository->find($id);
    }

    public function getRelationshipsByPerson(int $personId): Collection
    {
        // Validate person exists
        $person = $this->personRepository->find($personId);
        
        if (!$person) {
            throw ValidationException::withMessages([
                'person_id' => ['The specified person does not exist.']
            ]);
        }

        return $this->repository->getByPerson($personId);
    }

    public function createRelationship(RelationshipDTO $dto): Relationship
    {
        try {
            DB::beginTransaction();

            // Validate relationship type
            if (!in_array($dto->relationshipType, ['parent', 'child', 'spouse'])) {
                throw ValidationException::withMessages([
                    'relationship_type' => ['Relationship type must be one of: parent, child, spouse.']
                ]);
            }

            // Validate persons exist
            $person = $this->personRepository->find($dto->personId);
            $relatedPerson = $this->personRepository->find($dto->relatedPersonId);
            
            if (!$person) {
                throw ValidationException::withMessages([
                    'person_id' => ['The specified person does not exist.']
                ]);
            }

            if (!$relatedPerson) {
                throw ValidationException::withMessages([
                    'related_person_id' => ['The specified related person does not exist.']
                ]);
            }

            // Prevent self-relationship
            if ($dto->personId === $dto->relatedPersonId) {
                throw ValidationException::withMessages([
                    'related_person_id' => ['A person cannot have a relationship with themselves.']
                ]);
            }

            // Prevent duplicate relationships
            if ($this->repository->exists($dto->personId, $dto->relatedPersonId, $dto->relationshipType)) {
                throw ValidationException::withMessages([
                    'relationship' => ['This relationship already exists.']
                ]);
            }

            // Prevent circular relationships
            $this->validateNoCircularRelationship($dto->personId, $dto->relatedPersonId, $dto->relationshipType);

            // Validate parent/child constraints
            $this->validateParentChildConstraints($dto->personId, $dto->relatedPersonId, $dto->relationshipType);

            $relationship = $this->repository->create($dto);

            DB::commit();

            return $relationship;
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating relationship: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateRelationship(int $id, RelationshipDTO $dto): ?Relationship
    {
        try {
            DB::beginTransaction();

            $relationship = $this->repository->find($id);
            
            if (!$relationship) {
                return null;
            }

            // Validate relationship type if being updated
            if ($dto->relationshipType && !in_array($dto->relationshipType, ['parent', 'child', 'spouse'])) {
                throw ValidationException::withMessages([
                    'relationship_type' => ['Relationship type must be one of: parent, child, spouse.']
                ]);
            }

            // Validate persons if being updated
            $personId = $dto->personId ?? $relationship->person_id;
            $relatedPersonId = $dto->relatedPersonId ?? $relationship->related_person_id;
            $relationshipType = $dto->relationshipType ?? $relationship->relationship_type;

            $person = $this->personRepository->find($personId);
            $relatedPerson = $this->personRepository->find($relatedPersonId);
            
            if (!$person) {
                throw ValidationException::withMessages([
                    'person_id' => ['The specified person does not exist.']
                ]);
            }

            if (!$relatedPerson) {
                throw ValidationException::withMessages([
                    'related_person_id' => ['The specified related person does not exist.']
                ]);
            }

            // Prevent self-relationship
            if ($personId === $relatedPersonId) {
                throw ValidationException::withMessages([
                    'related_person_id' => ['A person cannot have a relationship with themselves.']
                ]);
            }

            // Prevent duplicate relationships (excluding current one)
            if ($this->repository->exists($personId, $relatedPersonId, $relationshipType)) {
                $existing = $this->repository->all()->firstWhere(function ($rel) use ($personId, $relatedPersonId, $relationshipType) {
                    return $rel->person_id === $personId 
                        && $rel->related_person_id === $relatedPersonId 
                        && $rel->relationship_type === $relationshipType
                        && $rel->id !== $id;
                });

                if ($existing) {
                    throw ValidationException::withMessages([
                        'relationship' => ['This relationship already exists.']
                    ]);
                }
            }

            // Prevent circular relationships
            $this->validateNoCircularRelationship($personId, $relatedPersonId, $relationshipType, $id);

            // Validate parent/child constraints
            $this->validateParentChildConstraints($personId, $relatedPersonId, $relationshipType);

            $updatedRelationship = $this->repository->update($id, $dto);

            DB::commit();

            return $updatedRelationship;
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating relationship: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteRelationship(int $id): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->repository->delete($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting relationship: ' . $e->getMessage());
            throw $e;
        }
    }

    private function validateNoCircularRelationship(int $personId, int $relatedPersonId, string $relationshipType, ?int $excludeId = null): void
    {
        // Check if creating this relationship would create a circular reference
        // For example: A is parent of B, and B is parent of A
        $reverseType = $this->getReverseRelationshipType($relationshipType);
        
        if ($reverseType) {
            $reverseExists = $this->repository->all()->first(function ($rel) use ($relatedPersonId, $personId, $reverseType, $excludeId) {
                return $rel->person_id === $relatedPersonId 
                    && $rel->related_person_id === $personId 
                    && $rel->relationship_type === $reverseType
                    && $rel->id !== $excludeId;
            });

            if ($reverseExists) {
                throw ValidationException::withMessages([
                    'relationship' => ['This relationship would create a circular reference.']
                ]);
            }
        }
    }

    private function validateParentChildConstraints(int $personId, int $relatedPersonId, string $relationshipType): void
    {
        // Additional business rules for parent/child relationships
        if ($relationshipType === 'parent') {
            // A person cannot be their own parent
            // This is already handled by self-relationship check, but adding explicit validation
            
            // Check if person is already a child of related person (would create circular)
            $existingChild = $this->repository->all()->first(function ($rel) use ($relatedPersonId, $personId) {
                return $rel->person_id === $relatedPersonId 
                    && $rel->related_person_id === $personId 
                    && $rel->relationship_type === 'parent';
            });

            if ($existingChild) {
                throw ValidationException::withMessages([
                    'relationship' => ['This relationship would create a circular parent-child relationship.']
                ]);
            }
        }

        if ($relationshipType === 'child') {
            // Check if related person is already a child of person (would create circular)
            $existingParent = $this->repository->all()->first(function ($rel) use ($personId, $relatedPersonId) {
                return $rel->person_id === $personId 
                    && $rel->related_person_id === $relatedPersonId 
                    && $rel->relationship_type === 'parent';
            });

            if ($existingParent) {
                throw ValidationException::withMessages([
                    'relationship' => ['This relationship would create a circular parent-child relationship.']
                ]);
            }
        }
    }

    private function getReverseRelationshipType(string $relationshipType): ?string
    {
        return match ($relationshipType) {
            'parent' => 'child',
            'child' => 'parent',
            'spouse' => 'spouse',
            default => null,
        };
    }
}

