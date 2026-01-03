<?php

namespace App\Http\Controllers;

use App\DTOs\RelationshipDTO;
use App\Http\Requests\CreateRelationshipRequest;
use App\Http\Requests\UpdateRelationshipRequest;
use App\Http\Resources\RelationshipResource;
use App\Services\RelationshipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RelationshipController extends Controller
{
    public function __construct(
        private RelationshipService $service
    ) {}

    public function index(): JsonResponse
    {
        $relationships = $this->service->getAllRelationships();

        return response()->json([
            'success' => true,
            'data' => RelationshipResource::collection($relationships),
            'message' => 'Relationships retrieved successfully'
        ]);
    }

    public function store(CreateRelationshipRequest $request): JsonResponse
    {
        try {
            $dto = RelationshipDTO::fromArray($request->validated());
            $relationship = $this->service->createRelationship($dto);

            return response()->json([
                'success' => true,
                'data' => new RelationshipResource($relationship),
                'message' => 'Relationship created successfully'
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function show(int $id): JsonResponse
    {
        $relationship = $this->service->getRelationshipById($id);

        if (!$relationship) {
            return response()->json([
                'success' => false,
                'message' => 'Relationship not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new RelationshipResource($relationship),
            'message' => 'Relationship retrieved successfully'
        ]);
    }

    public function update(UpdateRelationshipRequest $request, int $id): JsonResponse
    {
        try {
            $dto = RelationshipDTO::fromArray($request->validated());
            $relationship = $this->service->updateRelationship($id, $dto);

            if (!$relationship) {
                return response()->json([
                    'success' => false,
                    'message' => 'Relationship not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new RelationshipResource($relationship),
                'message' => 'Relationship updated successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->deleteRelationship($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Relationship not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Relationship deleted successfully'
        ]);
    }

    public function getByPerson(int $personId): JsonResponse
    {
        try {
            $relationships = $this->service->getRelationshipsByPerson($personId);

            return response()->json([
                'success' => true,
                'data' => RelationshipResource::collection($relationships),
                'message' => 'Relationships retrieved successfully'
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

