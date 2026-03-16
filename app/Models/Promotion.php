<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'reward',
        'usage_limit',
        'used_count',
        'expires_at',
        'is_active'
    ];

    /**
     * Vérifie si le coupon est encore valide
     */
    public function isValid()
    {
        return $this->is_active && 
               $this->expires_at >= now() && 
               $this->used_count < $this->usage_limit;
    }
}