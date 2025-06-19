<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovementCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description'];

    public function movementTypes()
    {
        return $this->hasMany(MovementType::class, 'category_id');
    }
}
