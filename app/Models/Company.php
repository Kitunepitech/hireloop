<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name'];

    // Une entreprise a plusieurs annonces
    // hasmany = envoie vers
    public function ads() {
        return $this->hasMany(Ad::class);
    }

    public function users() {
        return $this->hasMany(User::class);
    }

}
