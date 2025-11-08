<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price_at_sale',
    ];
    
    // Relation vers la transaction
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // Relation vers le produit vendu
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}