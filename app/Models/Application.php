<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'ad_id',
        'message'];

    // La candidature appartient à un candidat (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // La candidature concerne une annonce
    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
