<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'description',
        'price', 
        'stock', 
        'unit', 
        'category',
        'store_id',
        'supplier_id', 
        'image'        
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    // --- RELATIONS ---

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function sales()
    {
        // Relation indispensable pour calculer les prévisions basées sur les ventes réelles
        return $this->hasMany(SaleDetail::class);
    }

    // --- LOGIQUE IA & PRÉVISIONS ---

    /**
     * Algorithme de calcul de rupture de stock.
     * Utilisé par l'interface "IA & Prévisions".
     */
    public function getStockForecast()
    {
        // 1. On récupère le volume des ventes des 30 derniers jours
        $recentSales = $this->sales()
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('quantity') ?? 0;

        // Si aucune vente, on évite la division par zéro
        if ($recentSales <= 0) {
            return [
                'days_left' => '∞', 
                'status' => 'Stable',
                'color' => 'emerald',
                'sales_per_day' => 0
            ];
        }

        // 2. Moyenne de sortie journalière (Vitesse de vente)
        $salesPerDay = $recentSales / 30;

        // 3. Estimation des jours restants avant stock épuisé
        $daysLeft = floor($this->stock / $salesPerDay);

        // 4. Préparation des données pour la vue Blade
        $data = [
            'sales_per_day' => round($salesPerDay, 2),
            'days_left' => $daysLeft . ' jours'
        ];

        // 5. Logique des alertes visuelles
        if ($daysLeft <= 3) {
            return array_merge($data, ['status' => 'Critique', 'color' => 'rose']);
        }
        
        if ($daysLeft <= 7) {
            return array_merge($data, ['status' => 'Alerte', 'color' => 'orange']);
        }

        return array_merge($data, ['status' => 'Sain', 'color' => 'emerald']);
    }

    // --- ACCESSEURS (Getters pour faciliter l'affichage) ---

    public function getImageUrlAttribute()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-product.png'); 
    }

    public function getStockBadgeAttribute()
    {
        if ($this->stock <= 0) return 'bg-rose-100 text-rose-600';
        if ($this->stock <= 10) return 'bg-orange-100 text-orange-600';
        return 'bg-emerald-100 text-emerald-600';
    }

    public function averageRating()
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }
}