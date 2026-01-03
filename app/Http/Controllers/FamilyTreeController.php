<?php

namespace App\Http\Controllers;

use App\DTOs\FamilyTreeDTO;
use App\Http\Requests\CreateFamilyTreeRequest;
use App\Http\Requests\UpdateFamilyTreeRequest;
use App\Http\Resources\FamilyTreeResource;
use App\Services\FamilyTreeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilyTreeController extends Controller
{
    public function __construct(
        private FamilyTreeService $service
    ) {}

    public function index(): JsonResponse
    {
        $familyTrees = $this->service->getAllFamilyTrees();

        return response()->json([
            'success' => true,
            'data' => FamilyTreeResource::collection($familyTrees),
            'message' => 'Family trees retrieved successfully'
        ]);
    }

    public function store(CreateFamilyTreeRequest $request): JsonResponse
    {
        $dto = FamilyTreeDTO::fromArray($request->validated());
        $familyTree = $this->service->createFamilyTree($dto);

        return response()->json([
            'success' => true,
            'data' => new FamilyTreeResource($familyTree),
            'message' => 'Family tree created successfully'
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $familyTree = $this->service->getFamilyTreeById($id);

        if (!$familyTree) {
            return response()->json([
                'success' => false,
                'message' => 'Family tree not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new FamilyTreeResource($familyTree),
            'message' => 'Family tree retrieved successfully'
        ]);
    }

    public function update(UpdateFamilyTreeRequest $request, int $id): JsonResponse
    {
        $dto = FamilyTreeDTO::fromArray($request->validated());
        $familyTree = $this->service->updateFamilyTree($id, $dto);

        if (!$familyTree) {
            return response()->json([
                'success' => false,
                'message' => 'Family tree not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new FamilyTreeResource($familyTree),
            'message' => 'Family tree updated successfully'
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->deleteFamilyTree($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Family tree not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Family tree deleted successfully'
        ]);
    }
}

