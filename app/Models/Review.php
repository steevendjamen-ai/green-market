<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être enregistrés massivement (Mass Assignment).
     */
    protected $fillable = [
        'product_id',
        'customer_id',
        'rating',
        'comment'
    ];

    /**
     * Relation : Un avis appartient à un produit spécifique.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relation : Un avis est rédigé par un client spécifique.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}