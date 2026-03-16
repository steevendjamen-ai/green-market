<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'price', 
        'stock', 
        'unit', 
        'category', 
        'store_id',
        'supplier_id', // Ajouté pour la traçabilité
        'image'        // Ajouté si tu veux gérer des photos plus tard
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
        return $this->hasMany(SaleDetail::class);
    }

    public function returns()
    {
        return $this->hasMany(ProductReturn::class);
    }

    // --- LOGIQUE MÉTIER ---

    /**
     * Retourne une classe CSS Tailwind selon l'état du stock.
     * Utilisation dans Blade : <span class="{{ $product->stock_status_color }}">
     */
    public function getStockStatusColorAttribute()
    {
        if ($this->stock <= 0) return 'text-rose-600 bg-rose-50';
        if ($this->stock <= 5) return 'text-orange-600 bg-orange-50';
        return 'text-emerald-600 bg-emerald-50';
    }

    public function averageRating()
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function reviews_count() 
    {
        return $this->reviews()->count();
    }

    /**
     * ALGORITHME DE PRÉVISION DE STOCK (Optimisé)
     */
    public function getStockForecast()
    {
        $recentSalesCount = $this->sales()
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('quantity');

        $recentReturnsCount = $this->returns()
            ->where('status', 'approved')
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('quantity');

        $netSales = max(0, $recentSalesCount - $recentReturnsCount);

        if ($netSales <= 0) {
            return [
                'days_left' => '∞', 
                'sales_per_day' => 0, 
                'status' => 'Stable',
                'color' => 'emerald'
            ];
        }

        $salesPerDay = $netSales / 30;
        $daysLeft = floor($this->stock / $salesPerDay);

        // Logique de seuils Green Market
        if ($daysLeft <= 3) {
            return ['days_left' => $daysLeft, 'sales_per_day' => round($salesPerDay, 2), 'status' => 'Critique', 'color' => 'rose'];
        }
        
        if ($daysLeft <= 7) {
            return ['days_left' => $daysLeft, 'sales_per_day' => round($salesPerDay, 2), 'status' => 'Alerte', 'color' => 'orange'];
        }

        return [
            'days_left' => $daysLeft,
            'sales_per_day' => round($salesPerDay, 2),
            'status' => 'Sain',
            'color' => 'emerald'
        ];
    }
}