<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\Ad;
use App\Models\Application;

class ProfileController extends Controller
{
    /*Vérification de la sécurité (Rôle candidat / recruteur)*/
    public function index()
        {
            
            $roleValue = is_object(Auth::user()->role) ? Auth::user()->role->value : Auth::user()->role;

            if ($roleValue !== 'candidat') {
                abort(403, 'Accès non autorisé.');
            }
        }

    // Dashboard spécifique Recruteur
    public function recruiterDashboard()
        {
            $user = Auth::user();
            $roleValue = is_object($user->role) ? $user->role->value : $user->role;

            if ($roleValue !== 'recruiter') {
                abort(403, 'Accès non autorisé. Réservé aux recruteurs.');
            }

            $company = $user->company;
            $ads = [];

            if ($company) {
                $ads = Ad::where('company_id', $company->id)
                    ->with('applications')
                    ->latest()
                    ->get();
            }

            return view('profils.recruiter', compact('user', 'company', 'ads'));
        }

        // Dashboard spécifique Candidat
    public function candidateDashboard()
        {
            $user = Auth::user();
            $roleValue = is_object($user->role) ? $user->role->value : $user->role;

            if ($roleValue !== 'candidate') {
                abort(403, 'Accès non autorisé. Réservé aux candidats.');
            }

            $applications = Application::where('user_id', $user->id)
                ->with(['ad.company'])
                ->latest()
                ->get();

            return view('profils.candidate', compact('user', 'applications'));
        }

    /*MODIFICATION DU PROFIL*/
    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ];

        // Ajout de la règle pour le recruteur si l'entreprise existe
        if ($user->company) {
            $rules['company'] = 'required|string|max:255';
        }

        $validated = $request->validate($rules);

        // Mise à jour de l'entreprise si présente dans les données validées
        if ($user->company && isset($validated['company'])) {
            $user->company->update([
                'name' => $validated['company']
            ]);
        }

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
        ]);

        return back()->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    /*SUPRRESSION DU COMPTE UTILISATEUR*/
    public function destroy(Request $request)
    {
        $user = $request->user();

        Auth::logout(); // Déconnexion de l'utilisateur

        $user->delete();

        // Invalidation et régénération du token de session pour la sécurité
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Votre compte a été supprimé avec succès.');
    }
}

