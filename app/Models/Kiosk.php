<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;

class Kiosk extends Model
{
    use HasFactory;
    protected $table = 'kiosks';
    protected $fillable = ['module_id', 'name', 'description'];

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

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
        return $this->belongsToMany(Product::class)->withPivot('status', 'position')->orderBy('position');
    }

    // Relación con Recipe
    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'kiosk_id');
    }


    public static function slctKiosk($moduleId, $allowedKioskIds = [])
    {
        return self::where('module_id', $moduleId)
            ->whereIn('id', $allowedKioskIds)
            ->get(['id', 'name'])
            ->toArray();
    }


    public static function countKiosk($moduleId = null)
    {
        // Obtener los IDs de kioskos permitidos del usuario autenticado
        $allowedKiosks = explode(',', Auth::user()->kiosks_allowed);

        // Construir la consulta
        $query = self::select('kiosks.id', 'kiosks.name', 'kiosks.module_id', 'modules.table', 'modules.table_controller_count', 'modules.name as module_name')
            ->join('modules', 'modules.id', '=', 'kiosks.module_id')
            ->whereIn('kiosks.id', $allowedKiosks); // Filtrar por kioskos permitidos

        // Si se proporciona un moduleId, aplica el filtro adicional
        if ($moduleId) {
            $query->where('kiosks.module_id', $moduleId);
        }

        // Retorna los resultados como un conjunto de modelos Eloquent
        return $query->get();
    }
}
