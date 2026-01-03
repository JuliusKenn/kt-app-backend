<?php

namespace App\Http\Controllers;

use App\DTOs\PersonDTO;
use App\Http\Requests\CreatePersonRequest;
use App\Http\Requests\UpdatePersonRequest;
use App\Http\Resources\PersonResource;
use App\Services\PersonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function __construct(
        private PersonService $service
    ) {}

    public function index(): JsonResponse
    {
        $people = $this->service->getAllPeople();

        return response()->json([
            'success' => true,
            'data' => PersonResource::collection($people),
            'message' => 'People retrieved successfully'
        ]);
    }

    public function store(CreatePersonRequest $request): JsonResponse
    {
        $dto = PersonDTO::fromArray($request->validated());
        $person = $this->service->createPerson($dto);

        return response()->json([
            'success' => true,
            'data' => new PersonResource($person),
            'message' => 'Person created successfully'
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $person = $this->service->getPersonById($id);

        if (!$person) {
            return response()->json([
                'success' => false,
                'message' => 'Person not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new PersonResource($person),
            'message' => 'Person retrieved successfully'
        ]);
    }

    public function update(UpdatePersonRequest $request, int $id): JsonResponse
    {
        $dto = PersonDTO::fromArray($request->validated());
        $person = $this->service->updatePerson($id, $dto);

        if (!$person) {
            return response()->json([
                'success' => false,
                'message' => 'Person not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new PersonResource($person),
            'message' => 'Person updated successfully'
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->deletePerson($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Person not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Person deleted successfully'
        ]);
    }

    public function getByFamilyTree(int $familyTreeId): JsonResponse
    {
        try {
            $people = $this->service->getPeopleByFamilyTree($familyTreeId);

            return response()->json([
                'success' => true,
                'data' => PersonResource::collection($people),
                'message' => 'People retrieved successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ], 422);
        }
    }
}

