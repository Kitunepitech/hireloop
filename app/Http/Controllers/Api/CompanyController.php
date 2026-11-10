<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Enums\UserRole;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $company = Company::with(['ads'])->latest()->get();

        return response()->json([
            'status' => 'success',
            'data'   => $company,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        {
            $user = $request->user();

            // 1. SÉCURITÉ
            if (!$user || !in_array($user->role, [UserRole::ADMIN, UserRole::RECRUITER])) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Accès refusé. Seuls les recruteurs et administrateurs peuvent créer une entreprise.'
                    ], 403);
                }
                abort(403, 'Accès refusé.');
            }

            // 2. VALIDATION
            $validated = $request->validate([
                'company_name' => 'required|string|max:255|unique:companies,name',
            ]);

            // 3. CRÉATION
            $company = Company::create([
                'name' => trim($validated['company_name'])
            ]);

            // 4. RÉPONSE API (JSON)
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Entreprise créée avec succès',
                    'data' => $company->load(['ads'])
                ], 201);
            }

            // 5. RÉPONSE WEB (Redirection)
            return redirect()->route('admin.dashboard')->with('success', 'Entreprise créée avec succès !');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => $company()
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        // 1. VÉRIFICATION DE SÉCURITÉ
        $user = $request->user();
        $roleValue = is_object($user?->role) ? $user->role->value : $user?->role;

        if (!$user || $roleValue !== UserRole::ADMIN->value) {
            abort(403, 'Accès refusé. Seuls les administrateurs peuvent modifier une entreprise.');
        }

        // 2. VALIDATION
        // Note : unique:companies,name,{$company->id} permet de garder le même nom sans déclencher d'erreur d'unicité
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies', 'name')->ignore($company->id),
            ],
        ]);

        // 3. MISE À JOUR
        $company->update([
            'name' => trim($validated['name']),
        ]);

        // 4. REDIRECTION AVEC MESSAGE
        return redirect()->route('admin.dashboard')->with('success', 'Entreprise mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Company $company)
    {
        $user = $request->user();
        $roleValue = is_object($user?->role) ? $user?->role->value : $user?->role;

        if (!$user || $roleValue !== UserRole::ADMIN->value) {
            return redirect()->back()->with('error', 'Accès refusé.');
        }

        // 1. Supprime d'abord toutes les annonces de cette entreprise
        $company->ads()->delete();

        // 2. Ensuite, supprime l'entreprise sans erreur SQL
        $company->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Entreprise et ses annonces supprimées avec succès !');
    }
}
