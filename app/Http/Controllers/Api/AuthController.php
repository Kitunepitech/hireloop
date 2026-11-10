<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class AuthController extends Controller
{
    /**
     * Inscription d'un nouvel utilisateur (Candidat ou Recruteur)
     */
    public function register(Request $request): JsonResponse
    {
            $validated = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|string|email:filter|max:255|unique:users',
            'password'     => 'required|string|min:8|confirmed',
            'role'         => ['required', new Enum(UserRole::class)],
            'company_name' => 'nullable|required_if:role,' . UserRole::RECRUITER->value . '|string|max:255', // Optionnel pour les recruteurs
        ]);

        $companyId = null;

        // Si le rôle est Recruteur et qu'un nom d'entreprise est fourni
        if (!empty($validated['company_name'])) {
            $company = Company::firstOrCreate([
                'name' => trim($validated['company_name'])
            ]);
            $companyId = $company->id;
        }

        // Création de l'utilisateur
        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => $validated['role'],
            'company_id' => $companyId,
        ]);

        $redirectUrl = match ($user->role) {
            UserRole::ADMIN => '/admin/dashboard',
            UserRole::RECRUITER => '/recruiter/dashboard',
            default     => '/candidate/dashboard', // Par défaut pour CANDIDATE
        };

        // Création du nouveau token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Définir l'URL de redirection en fonction du rôle
        $redirectUrl = match ($user->role) {
            UserRole::ADMIN => '/admin/dashboard',
            UserRole::RECRUITER => '/recruiter/dashboard',
            default     => '/candidate/dashboard', // Par défaut pour CANDIDATE
        };

        return response()->json([
            'status'   => 'success',
            'message'  => 'Connexion réussie.',
            'redirect' => $redirectUrl, // On transmet l'URL au front
            'data'     => [
                'user'  => $user->load('company'),
                'token' => $token,
        ]
    ], 200);
    }

    /**
     * Connexion et génération du token Sanctum
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Identifiants incorrects.'
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        // Supprime les anciens tokens si tu souhaites une seule session active
        $user->tokens()->delete();

        // Création du nouveau token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Définir l'URL de redirection en fonction du rôle
        $redirectUrl = match ($user->role) {
            UserRole::ADMIN => '/admin/dashboard',
            UserRole::RECRUITER => '/recruiter/dashboard',
            default     => '/candidate/dashboard', // Par défaut pour CANDIDATE
        };

        return response()->json([
            'status'   => 'success',
            'message'  => 'Connexion réussie.',
            'redirect' => $redirectUrl, // On transmet l'URL au front
            'data'     => [
                'user'  => $user->load('company'),
                'token' => $token,
        ]
    ], 200);
    }

    /**
     * Déconnexion (Révocation du token actuel)
     */
    public function logout(Request $request): JsonResponse
    {
        // Révoque le token qui a servi à authentifier la requête
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Déconnexion réussie.'
        ], 200);
    }

    /**
     * Récupérer le profil de l'utilisateur connecté
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => $request->user()->load('company')
        ], 200);
    }

}