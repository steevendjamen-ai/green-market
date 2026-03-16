<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être remplis massivement.
     * Cela permet d'utiliser Notification::create([...]) en toute sécurité.
     */
    protected $fillable = [
        'title',
        'message',
        'type',
        'recipients_count',
        'status'
    ];

    /**
     * Optionnel : Un Helper pour formater l'icône selon le type dans tes vues
     */
    public function getIconAttribute()
    {
        return $this->type === 'SMS' ? 'fas fa-comment-alt' : 'fas fa-envelope';
    }
}