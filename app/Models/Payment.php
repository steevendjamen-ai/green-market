<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être remplis massivement.
     * C'est ici qu'on autorise Laravel à écrire dans ces colonnes.
     */
    protected $fillable = [
        'transaction_id',
        'order_reference',
        'amount',
        'currency',
        'phone_number',
        'payment_method',
        'status',
        'api_response',
    ];

    /**
     * Optionnel : Si tu veux lier le paiement à une commande spécifique
     * (Si tu as une table 'orders')
     */
    public function order()
    {
        // return $this->belongsTo(Order::class, 'order_reference', 'reference');
    }
}