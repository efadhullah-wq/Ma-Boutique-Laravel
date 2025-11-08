<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_amount',
    ];

    public function user()
    {
        // La vente appartient au vendeur
        return $this->belongsTo(User::class); 
    }

    public function items()
    {
        // Une vente a plusieurs articles
        return $this->hasMany(SaleItem::class);
    }
}