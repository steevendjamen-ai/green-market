<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = ['name', 'phone', 'address'];

    // Relation : Une boutique possède plusieurs produits (HasMany)
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}