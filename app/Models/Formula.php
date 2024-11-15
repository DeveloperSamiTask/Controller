<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formula extends Model
{
    use HasFactory;

    protected $table = 'recipe_ingredient';
    protected $fillable = ['recipe_id', 'product_id', 'quantity'];

    // Relación con Product
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Relación con Recipe
    public function recipe()
    {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }
}
