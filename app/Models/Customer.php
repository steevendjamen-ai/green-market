<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Les champs que l'on autorise à remplir (Fillable)
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'loyalty_points',
        'preference',
        'notes'
    ];

    /**
     * Relation : Un client peut avoir plusieurs ventes (achats)
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}