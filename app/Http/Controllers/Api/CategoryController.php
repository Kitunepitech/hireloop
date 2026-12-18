<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $category =Category::all();

        return response()->json([
            'status' => 'success',
            'data'   => $category,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || ($user->role !== UserRole::RECRUITER && $user->role !== UserRole::ADMIN)) {
            return response()->json([
                'message' => 'Accès refusé. Seuls les recruteurs et admin peuvent publier une catégorie.'
            ],403);
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Catégorie créée avec succès',
            'data' => $category
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): JsonResponse
    {

        return response()->json([
            'status'=>'success',
            'data' => $category,
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category): JsonResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== UserRole::ADMIN) {
            return response()->json([
                'message' => 'Accès refusé. Seuls les administrateurs peuvent modifier une catégorie.'
            ], 403);
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($validatedData);
            return response()->json([
                'status' => 'success',
                'message'=> 'Categorie mise à jour avec succès.',
                'data'  => $category
            ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Category $category): JsonResponse
    {
        $user = $request->user();

        if (!$user || $user->role !== UserRole::ADMIN) {
            return response()->json([
                'message' => 'Accès refusé. Seuls les administrateurs peuvent supprimer une catégorie.'
            ],403);
        }

        $category->delete();

        return response()->json([
            'status' => 'success',
            'message'=> 'Catégorie supprimée avec succès.'
        ],200);
    }
}
