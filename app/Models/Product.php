<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // VSuccess/ Autoriser ces champs à être remplis massivement
    protected $fillable = [
        'name',
        'category_id', // VSuccess/ NOUVEAU
        'description',
        'price',
        'stock',
        // ... autres champs
    ];

    // Relation: Un produit appartient à une seule catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}