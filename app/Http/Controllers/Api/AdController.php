<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class AdController extends Controller
{
    /**
     * Display a listing of the resource.
     * Liste les annonces avec leurs relations
     */
    public function index(): JsonResponse
    {
        // Récupère les annonces triées par la plus récente avec les relations
        $ads = Ad::with(['company', 'category'])->latest()->get();

        return response()->json([
            'status' => 'success',
            'data'   => $ads,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Ad $ad)
    {
        // 1. VÉRIFICATION DE L'UTILISATEUR ET DU RÔLE
        $user = $request->user();
        $roleValue = is_object($user?->role) ? $user->role->value : $user?->role;

        if (!$user || !in_array($roleValue, [UserRole::RECRUITER->value, UserRole::ADMIN->value])) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Accès refusé. Seuls les recruteurs et administrateurs peuvent publier une annonce.'], 403);
            }
            return redirect()->back()->with('error', 'Accès refusé.');
        }

        // 2. VALIDATION DES DONNÉES (Gère les noms des champs du formulaire)
        $validatedData = $request->validate([
            'title'           => 'required|string|max:255',
            'city'            => 'required|string|max:255',
            'description'     => 'required|string',
            'salary'          => 'nullable|string|max:255',
            'contract'        => 'required|string|max:255',
            'time'            => 'required|string|max:255',
            'company_id'      => 'nullable|exists:companies,id', // Requis pour l'Admin, ignoré pour le Recruteur
            'category_id'     => 'nullable|exists:categories,id', // Optionnel si géré
        ]);

        // 3. DETERMINATION DU COMPANY_ID SELON LE RÔLE
        if ($roleValue === UserRole::ADMIN->value) {
            // Pour l'Admin : doit fournir un company_id via le formulaire
            if (empty($validatedData['company_id'])) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'Veuillez sélectionner une entreprise pour cette annonce.'], 422);
                }
                return redirect()->back()->with('error', 'Veuillez sélectionner une entreprise.')->withInput();
            }
        } else {
            // Pour le Recruteur : on prend obligatoirement l'entreprise associée à son compte
            if (!$user->company_id || !$user->company()->exists()) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'Aucune entreprise associée à votre compte.'], 422);
                }
                return redirect()->back()->with('error', 'Aucune entreprise associée à votre compte recruteur.')->withInput();
            }
            $validatedData['company_id'] = $user->company_id;
        }

        try {
        // 3. Tentative de création
        Ad::create($validatedData);

        return redirect()->route('admin.dashboard')->with('success', 'Annonce créée avec succès !');

    } catch (\Exception $e) {
        // Si la base de données refuse l'insertion, on affiche l'erreur exacte à l'écran
        dd("Erreur lors de la création en BDD : " . $e->getMessage());
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(Ad $ad): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => $ad->load(['company', 'category'])
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ad $ad): RedirectResponse
    {
        $user = $request->user();

        // Vérification des droits
        if (!$user || ($user->role !== UserRole::RECRUITER && $user->role !== UserRole::ADMIN)) {
            return response()->json([
                'message' => 'Accès refusé. Seuls les recruteurs et administrateurs peuvent modifier une annonce.'
            ], 403);
        }

        // Validation des données du formulaire
        $validatedData = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'city'        => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
            'salary'      => 'sometimes|string|max:255',
            'contract'    => 'sometimes|string|max:255',
            'time'        => 'sometimes|string|max:255',
        ]);

        // Mise à jour de l'annonce récupérée automatiquement par Laravel
        $ad->update($validatedData);

        return redirect()->route('admin.dashboard')->with('success', 'Annonce modifiée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Ad $ad): RedirectResponse
    {
        $user = $request->user();

        // Récupération propre de la valeur du rôle (compatible Enum / String)
        $roleValue = is_object($user?->role) ? $user->role->value : $user?->role;

        // 1. VÉRIFICATION DU RÔLE DE BASE
        if (!$user || !in_array($roleValue, [UserRole::RECRUITER->value, UserRole::ADMIN->value])) {
            abort(403, 'Accès refusé. Seuls les recruteurs et administrateurs peuvent supprimer une annonce.');
        }

        // 2. VÉRIFICATION DE PROPRIÉTÉ (Si c'est un recruteur)
        if ($roleValue === UserRole::RECRUITER->value && $ad->company_id !== $user->company_id) {
            abort(403, 'Accès refusé. Vous ne pouvez supprimer que les annonces de votre entreprise.');
        }

        // 3. SUPPRESSION
        $ad->delete();

        // 4. REDIRECTION
        return redirect()->back()->with('success', 'Annonce supprimée avec succès !');
    }
}