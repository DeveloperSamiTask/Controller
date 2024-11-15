<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $table = 'recipes';
    protected $fillable = ['kiosk_id', 'name'];

    // Relación con Kiosk
    public function kiosk()
    {
        return $this->belongsTo(Kiosk::class, 'kiosk_id');
    }

    // Relación con RecipeIngredient
    public function ingredients()
    {
        return $this->hasMany(Formula::class, 'recipe_id');
    }


    public static function show()
    {
        $recipes = self::all();

        $data = [];

        foreach ($recipes as $row) {
            $data[] = [
                'id' => $row->id,
                'kioskId' => $row->kiosk_id,
                'kiosk' =>  optional($row->kiosk)->name,
                'name' => $row->name,
            ];
        }

        return $data;
    }
}
