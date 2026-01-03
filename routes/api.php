<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FamilyTreeController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\RelationshipController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes are protected by Firebase Authentication middleware
| Only Super Admin users can access these endpoints
|
*/

// Family Trees
Route::prefix('family-trees')->group(function () {
    Route::get('/', [FamilyTreeController::class, 'index']);
    Route::post('/', [FamilyTreeController::class, 'store']);
    Route::get('/{id}', [FamilyTreeController::class, 'show']);
    Route::put('/{id}', [FamilyTreeController::class, 'update']);
    Route::delete('/{id}', [FamilyTreeController::class, 'destroy']);
});

// People
Route::prefix('people')->group(function () {
    Route::get('/', [PersonController::class, 'index']);
    Route::post('/', [PersonController::class, 'store']);
    Route::get('/{id}', [PersonController::class, 'show']);
    Route::put('/{id}', [PersonController::class, 'update']);
    Route::delete('/{id}', [PersonController::class, 'destroy']);
    Route::get('/family-tree/{familyTreeId}', [PersonController::class, 'getByFamilyTree']);
});

// Relationships
Route::prefix('relationships')->group(function () {
    Route::get('/', [RelationshipController::class, 'index']);
    Route::post('/', [RelationshipController::class, 'store']);
    Route::get('/{id}', [RelationshipController::class, 'show']);
    Route::put('/{id}', [RelationshipController::class, 'update']);
    Route::delete('/{id}', [RelationshipController::class, 'destroy']);
    Route::get('/person/{personId}', [RelationshipController::class, 'getByPerson']);
});

