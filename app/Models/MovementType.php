<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovementType extends Model
{
    use HasFactory;
    protected $fillable = ['category_id', 'name'];

    public function category()
    {
        return $this->belongsTo(MovementCategory::class, 'category_id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }
}
