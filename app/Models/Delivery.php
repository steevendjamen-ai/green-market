<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'sale_id',
        'tracking_number',
        'driver_name',
        'driver_phone',
        'delivery_address',
        'city',
        'route_itinerary',
        'delivery_cost',
        'notes',
        'status',
        'estimated_arrival',
        'delivered_at'
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs (Cast).
     */
    protected $casts = [
        'estimated_arrival' => 'datetime',
        'delivered_at' => 'datetime',
        'delivery_cost' => 'decimal:2',
    ];

    /**
     * Relation : Une livraison appartient à une vente.
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Accesseur pour obtenir un badge de statut stylisé (Optionnel pour Blade).
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending'   => 'En attente',
            'shipped'   => 'En cours de route',
            'delivered' => 'Livré',
            'failed'    => 'Échec livraison',
            'cancelled' => 'Annulé',
            default     => 'Inconnu',
        };
    }

    /**
     * Scope : Filtrer uniquement les livraisons en cours.
     */
    public function scopeInTransit($query)
    {
        return $query->where('status', 'shipped');
    }

    /**
     * Logique : Vérifier si la livraison est en retard.
     */
    public function isLate()
    {
        if ($this->status === 'delivered' || !$this->estimated_arrival) {
            return false;
        }
        return now()->greaterThan($this->estimated_arrival);
    }
}