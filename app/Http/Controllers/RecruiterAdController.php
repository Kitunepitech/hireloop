<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Category;
use App\Enums\UserRole;
use Illuminate\Http\Request;

class RecruiterAdController extends Controller
{
    /* Donne les catégories à la page de création d'annonce */
    public function create()
    {
        $categories = Category::all();
        return view('profils.ads_form', compact('categories'));
    }

    /* ENREGISTREMENT D'UNE NOUVELLE ANNONCE */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Vérification des permissions
        if (!$user || ($user->role !== UserRole::RECRUITER && $user->role !== UserRole::ADMIN)) {
            abort(403, 'Accès non autorisé.');
        }

        // Vérification de l'association à une entreprise
        if (!$user->company_id) {
            return back()->withInput()->withErrors(['company' => 'Aucune entreprise n\'est associée à votre compte.']);
        }

        // Validation des champs
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'city'        => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'salary'      => 'required|string|max:255',
            'contract'    => 'required|string|max:255',
            'time'        => 'required|string|max:255',
        ]);

        // Association de l'entreprise de l'utilisateur
        $validatedData['company_id'] = $user->company_id;

        // Création de l'annonce
        Ad::create($validatedData);

        return redirect()->route('recruiter.dashboard')
                        ->with('success', 'Votre annonce a été publiée avec succès !');
    }

    /* AFFICHAGE DES ANNONCES ET CANDIDATS */
    public function recruiterDashboard(Ad $ad)
    {
        $user = auth()->user();

        // Vérification des permissions
        if (!$user || ($user->role !== UserRole::RECRUITER && $user->role !== UserRole::ADMIN)) {
            abort(403, 'Accès non autorisé.');
        }

        // Sécurité : vérifier que l'annonce appartient bien à l'entreprise du recruteur connecté (sauf si Admin)
        if ($user->role !== UserRole::ADMIN && $ad->company_id !== $user->company_id) {
            abort(403, 'Vous n\'avez pas les droits sur cette annonce.');
        }

        // Charge les candidatures et leurs candidats
        $ad->load(['category', 'applications.user']);

        $categories = Category::all();

        return view('ads.recruiter-show', compact('ad', 'categories'));
    }

    /* MODIFICATION ANNONCE */
    public function update(Request $request, Ad $ad)
    {
        $user = auth()->user();

        if (!$user || ($user->role !== UserRole::RECRUITER && $user->role !== UserRole::ADMIN)) {
            abort(403, 'Accès non autorisé.');
        }

        if ($user->role !== UserRole::ADMIN && $ad->company_id !== $user->company_id) {
            abort(403, 'Vous n\'avez pas les droits sur cette annonce.');
        }

        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'city'        => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'salary'      => 'required|string|max:255',
            'contract'    => 'required|string|max:255',
            'time'        => 'required|string|max:255',
        ]);

        $ad->update($validatedData);

        return back()->with('success', 'L\'annonce a été mise à jour avec succès.');
    }

    /* SUPPRESSION ANNONCE */
    public function destroy(Ad $ad)
    {
        $user = auth()->user();

        if (!$user || ($user->role !== UserRole::RECRUITER && $user->role !== UserRole::ADMIN)) {
            abort(403, 'Accès non autorisé.');
        }

        if ($user->role !== UserRole::ADMIN && $ad->company_id !== $user->company_id) {
            abort(403, 'Vous n\'avez pas les droits sur cette annonce.');
        }

        $ad->delete();

        return redirect()->route('recruiter.dashboard')->with('success', 'L\'annonce a été supprimée avec succès.');
    }
}