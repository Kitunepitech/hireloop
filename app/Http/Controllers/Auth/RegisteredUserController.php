<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // 1. Validation de la requête d'inscription
        $request->validate([
            'first_name'   => ['required', 'string', 'max:255'],
            'last_name'    => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
            'role'         => ['required', 'string', 'in:candidate,recruiter,admin'],
            
            // Obligatoire uniquement si le rôle sélectionné est "recruiter"
            'company_name' => ['required_if:role,recruiter', 'nullable', 'string', 'max:255'],
        ]);

        $companyId = null;

        // 2. Gestion de la société si l'utilisateur est un recruteur
        if ($request->role === UserRole::RECRUITER->value && $request->filled('company_name')) {
            // firstOrCreate évite de recréer l'entreprise si elle existe déjà en BDD
            $company = Company::firstOrCreate([
                'name' => $request->company_name,
            ]);

            $companyId = $company->id;
        }

        // 3. Création de l'utilisateur
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'company_id' => $companyId,
        ]);

        event(new Registered($user));

        // 4. Redirigez vers la page de connexion avec un message de succès
        return redirect()->route('login')->with('success', 'Compte créé avec succès. Veuillez vous connecter.');
    }
}