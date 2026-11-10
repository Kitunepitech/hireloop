<?php

namespace App\Http\Controllers\Api;

use App\Models\Ad;
use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Enums\UserRole;
use Illuminate\Http\JsonResponse;


class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Accès refusé. Authentification requise.'
            ],401);
        }

        if ($user->role === UserRole::CANDIDATE) {
            // Voit uniquement ses candidatures
            $applications = Application::with(['ad.company', 'ad.category'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } elseif ($user->role === UserRole::RECRUITER) {
            // Voit les candidatures liées aux annonces de son entreprise
            $applications = Application::with(['user', 'ad'])
                ->whereHas('ad', function ($query) use ($user) {
                    $query->where('company_id', $user->company_id);
                })
                ->latest()
                ->get();
        } else {
            // L'administrateur voit toutes les candidatures
            $applications = Application::with(['user', 'ad.company'])->latest()->get();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $applications,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Ad $ad): JsonResponse
    {
        $user = $request->user();

        // 1. Vérification d'authentification
        if (!$user) {
            return response()->json([
                'message' => 'Accès refusé. Authentification requise.'
            ], 401);
        }

        // 2. Empêcher les recruteurs/admins de postuler si réservé aux candidats
        if ($user->role !== UserRole::CANDIDATE) {
            return response()->json([
                'message' => 'Seuls les candidats peuvent postuler aux annonces.'
            ], 403);
        }

        // 3. Vérifier si le candidat a déjà postulé à cette annonce
        $alreadyApplied = Application::where('user_id', $user->id)
            ->where('ad_id', $ad->id)
            ->exists();

        if ($alreadyApplied) {
            return response()->json([
                'message' => 'Vous avez déjà postulé à cette annonce.'
            ], 422);
        }

        // 4. Validation des données de candidature
        $validatedData = $request->validate([
            'message' => 'nullable|string|max:2000',
        ]);

        // 5. Création de la candidature
        $application = Application::create([
            'user_id' => $user->id,
            'ad_id'   => $ad->id,
            'message' => $validatedData['message'] ?? null,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Candidature envoyée avec succès !',
            'data'    => $application->load(['ad.company'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Application $application): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Accès refusé. Authentification requise.'
            ], 401);
        }

        // Vérification des droits de lecture : auteur de la candidature, recruteur de l'entreprise ou Admin
        $isOwner = $application->user_id === $user->id;
        $isCompanyRecruiter = $user->role === UserRole::RECRUITER && $application->ad->company_id === $user->company_id;
        $isAdmin = $user->role === UserRole::ADMIN;

        if (!$isOwner && !$isCompanyRecruiter && !$isAdmin) {
            return response()->json([
                'message' => 'Accès non autorisé à cette candidature.'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $application->load(['user', 'ad.company', 'ad.category']),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Application $application): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Accès refusé. Authentification requise.'
            ], 401);
        }

        $isOwner = $application->user_id === $user->id;
        $isAdmin = $user->role === UserRole::ADMIN;

        if (!$isOwner && !$isAdmin) {
            return response()->json([
                'message' => 'Vous n\'êtes pas autorisé à supprimer cette candidature.'
            ], 403);
        }

        $application->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Candidature supprimée avec succès.'
        ], 200);
    }
}
