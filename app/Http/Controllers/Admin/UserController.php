<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use App\Models\Ad;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class UserController extends Controller
{
    public function index()
    {
        // 1. Vérification de la sécurité (Rôle Admin)
        $roleValue = is_object(Auth::user()->role) ? Auth::user()->role->value : Auth::user()->role;

        if ($roleValue !== 'admin') {
            abort(403, 'Accès non autorisé.');
        }

        $nombre_users = User::where('role', '!=', 'admin')->count();
        $nombre_recruiter = User::where('role', 'recruiter')->count();
        $nombre_candidate = User::where('role', 'candidate')->count();
        $nombre_ads = Ad::count();

        $users = User::paginate(10, ['*'], 'users_page');
        $company = Company::paginate(10, ['*'], 'companies_page');
        $ads = Ad::with('company')->paginate(10, ['*'], 'ads_page');

        return view('profils.admin', compact(
            'nombre_users', 'nombre_recruiter', 'nombre_candidate', 'nombre_ads', 
            'users', 'company', 'ads'
    ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(Request $request)
    {
        // Validation des champs...
        $validated = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|string|email:filter|max:255|unique:users',
            'password'     => 'required|string|min:8',
            'role'         => ['required', new Enum(UserRole::class)],
            'company_name' => 'nullable|required_if:role,' . UserRole::RECRUITER->value . '|string|max:255',
        ]);

        $companyId = null;

        // Création de l'utilisateur (avec hashage du mot de passe)
        if (!empty($validated['company_name'])) {
            $company = Company::firstOrCreate([
                'name' => trim($validated['company_name'])
            ]);
            $companyId = $company->id;
        }

        // Création de l'utilisateur
        User::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => $validated['role'],
            'company_id' => $companyId,
        ]);

        // Redirection vers le dashboard admin
        return redirect()->route('admin.dashboard')->with('success', 'Utilisateur créé avec succès !');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(Request $request)
    {
    // 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // 1. Validation des données
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email' => ['required','string','email','max:255',Rule::unique('users', 'email')->ignore($user->id)],
            'role'       => 'required|string|in:candidate,recruiter,admin',
            'password'   => 'nullable|string|min:6', // Le mot de passe devient optionnel lors de la modification
            'company_name' => 'nullable|required_if:role,' . UserRole::RECRUITER->value . '|string|max:255',
        ]);
        

        // 2. Préparation des données à mettre à jour
        $dataToUpdate = [
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'role'       => $validated['role'],
        ];

        // Si l'administrateur a rempli un nouveau mot de passe, on le hash et on l'ajoute
        if (!empty($validated['password'])) {
            $dataToUpdate['password'] = Hash::make($validated['password']);
        }

        // Création de l'utilisateur (avec hashage du mot de passe)
        if (!empty($validated['company_name'])) {
            $company = Company::firstOrCreate([
                'name' => trim($validated['company_name'])
            ]);
            $companyId = $company->id;
        }

        // 3. Mise à jour de l'utilisateur
        $user->update($dataToUpdate);

        return redirect()->route('admin.dashboard')->with('success', 'Utilisateur mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Optionnel : Empêcher l'administrateur connecté de se supprimer lui-même par erreur
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte administrateur.');
        }

        // Supprimer l'utilisateur
        $user->delete();

        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès !');
    }

}
