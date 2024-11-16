<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kiosk extends Model
{
    use HasFactory;
    protected $table = 'kiosks';
    protected $fillable = ['module_id', 'name', 'description'];



    public static function show()
    {
        $kiosks = self::all();

        $data = [];

        foreach ($kiosks as $row) {
            $data[] = [
                'id' => $row->id,
                'module' =>  Module::find($row->module_id)->only(['id', 'name']),
                'name' => $row->name,
                'description' => $row->description
            ];
        }

        return $data;
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('status', 'position');
    }

    // Relación con Recipe
    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'kiosk_id');
    }


    public static function slctKiosk($moduleId)
    {
        return self::where('module_id', $moduleId)
            ->get(['id', 'name'])
            ->toArray();
    }

    public static function countKiosk($moduleId = null)
    {
        // Realiza la consulta con un JOIN para obtener el campo 'table' de 'modules'
        $query = self::select('kiosks.id', 'kiosks.name', 'kiosks.module_id', 'modules.table')
            ->join('modules', 'modules.id', '=', 'kiosks.module_id');

        // Si se proporciona un moduleId, aplica el filtro where
        if ($moduleId) {
            $query->where('kiosks.module_id', $moduleId);
        }

        // Retorna los resultados como un conjunto de modelos Eloquent
        return $query->get();
    }
}
