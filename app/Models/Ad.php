<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = [
        'title',
        'city',
        'description',
        'company_id',
        'category_id',
        'salary',
        'contract',
        'time',
        ];

    // l'annonce appartient a une entreprise
    // belongTo = recoit de

    use HasFactory;
    
    public function company() {
        return $this->belongsTo(Company::class);
    }

    public function applications() {
        return $this->hasMany(Application::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
