<?php

namespace App\Services;

use App\DTOs\PersonDTO;
use App\Models\Person;
use App\Repositories\Interfaces\PersonRepositoryInterface;
use App\Repositories\Interfaces\FamilyTreeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PersonService
{
    public function __construct(
        private PersonRepositoryInterface $repository,
        private FamilyTreeRepositoryInterface $familyTreeRepository
    ) {}

    public function getAllPeople(): Collection
    {
        return $this->repository->all();
    }

    public function getPersonById(int $id): ?Person
    {
        return $this->repository->find($id);
    }

    public function getPeopleByFamilyTree(int $familyTreeId): Collection
    {
        // Validate family tree exists
        $familyTree = $this->familyTreeRepository->find($familyTreeId);
        
        if (!$familyTree) {
            throw ValidationException::withMessages([
                'family_tree_id' => ['The specified family tree does not exist.']
            ]);
        }

        return $this->repository->getByFamilyTree($familyTreeId);
    }

    public function createPerson(PersonDTO $dto): Person
    {
        try {
            DB::beginTransaction();

            // Validate family tree exists
            $familyTree = $this->familyTreeRepository->find($dto->familyTreeId);
            
            if (!$familyTree) {
                throw ValidationException::withMessages([
                    'family_tree_id' => ['The specified family tree does not exist.']
                ]);
            }

            // Validate gender
            if (!in_array($dto->gender, ['male', 'female', 'other'])) {
                throw ValidationException::withMessages([
                    'gender' => ['Gender must be one of: male, female, other.']
                ]);
            }

            // Validate dates
            if ($dto->dateOfBirth && $dto->dateOfDeath) {
                if (strtotime($dto->dateOfBirth) > strtotime($dto->dateOfDeath)) {
                    throw ValidationException::withMessages([
                        'date_of_birth' => ['Date of birth cannot be after date of death.']
                    ]);
                }
            }

            $person = $this->repository->create($dto);

            DB::commit();

            return $person;
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating person: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updatePerson(int $id, PersonDTO $dto): ?Person
    {
        try {
            DB::beginTransaction();

            $person = $this->repository->find($id);
            
            if (!$person) {
                return null;
            }

            // Validate family tree if being updated
            if ($dto->familyTreeId) {
                $familyTree = $this->familyTreeRepository->find($dto->familyTreeId);
                
                if (!$familyTree) {
                    throw ValidationException::withMessages([
                        'family_tree_id' => ['The specified family tree does not exist.']
                    ]);
                }
            }

            // Validate gender if being updated
            if ($dto->gender && !in_array($dto->gender, ['male', 'female', 'other'])) {
                throw ValidationException::withMessages([
                    'gender' => ['Gender must be one of: male, female, other.']
                ]);
            }

            // Validate dates
            $dateOfBirth = $dto->dateOfBirth ?? $person->date_of_birth?->format('Y-m-d');
            $dateOfDeath = $dto->dateOfDeath ?? $person->date_of_death?->format('Y-m-d');
            
            if ($dateOfBirth && $dateOfDeath) {
                if (strtotime($dateOfBirth) > strtotime($dateOfDeath)) {
                    throw ValidationException::withMessages([
                        'date_of_birth' => ['Date of birth cannot be after date of death.']
                    ]);
                }
            }

            $updatedPerson = $this->repository->update($id, $dto);

            DB::commit();

            return $updatedPerson;
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating person: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deletePerson(int $id): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->repository->delete($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting person: ' . $e->getMessage());
            throw $e;
        }
    }
}

