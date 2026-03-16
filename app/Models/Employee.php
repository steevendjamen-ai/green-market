<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model {
    // Liste des champs que Laravel a le droit d'écrire en base
    protected $fillable = [
        'first_name', 
        'last_name', 
        'role', 
        'phone', 
        'email', 
        'store_id'
    ];

    // Relation : Un employé appartient à une boutique
    public function store() {
        return $this->belongsTo(Store::class);
    }
}