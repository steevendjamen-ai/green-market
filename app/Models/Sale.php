<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    // Autorise TOUTES les colonnes pour éviter les erreurs d'intégrité
    protected $guarded = []; 

    public function product() {
        return $this->belongsTo(Product::class);
    }
}