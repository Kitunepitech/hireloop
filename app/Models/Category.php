<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // Une entreprise a plusieurs annonces
    // hasmany = envoie vers
    public function ads() {
        return $this->hasMany(Ad::class);
    }

}
