<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Trait indispensable pour la gestion des tokens API

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Les attributs autorisés pour l'assignation en masse (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'company_id',
    ];

    /**
     * Les attributs masqués dans les réponses JSON de l'API.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Le trystage / typage automatique des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class, // Transtype la colonne role vers l'Enum PHP UserRole
        ];
    }

    /* =========================================================================
     | RELATIONS ELOQUENT
     | ========================================================================= */

    /**
     * Relation : Un utilisateur (ex: recruteur) peut appartenir à une entreprise.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Relation : Un utilisateur (candidat) peut soumettre plusieurs candidatures.
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}