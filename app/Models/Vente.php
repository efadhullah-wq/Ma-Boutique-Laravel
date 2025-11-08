<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // VSuccess/ Importer BelongsTo

class Vente extends Model
{
    use HasFactory;

    // VSuccess/ Champs autorisés au remplissage
    protected $fillable = [
        'product_id',
        'user_id',
        'quantity_sold',
        'unit_price',
        'total_price',
    ];

    /**
     * Obtenir le produit associé à cette vente.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Obtenir l'utilisateur (vendeur) qui a enregistré cette vente.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}