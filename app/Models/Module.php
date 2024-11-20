<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Module extends Model
{
    use HasFactory;
    protected $table = 'modules';
    protected $fillable = ['code', 'name', 'table'];


    public function products()
    {
        return $this->hasManyThrough(Product::class, 'kiosk_product');
    }

    public static function show()
    {
        $modules = self::all();

        $data = [];

        foreach ($modules as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'name' => $row->name
            ];
        }

        return $data;
    }

    public static function countModule($moduleId = null)
    {
        // Obtener los IDs de kioskos permitidos del usuario autenticado
        $allowedKiosks = explode(',', Auth::user()->kiosks_allowed);

        // Construir la consulta
        $query = self::select('modules.id', 'modules.name', 'modules.table') // `self` ya representa la tabla `modules`
            ->join('kiosks', 'kiosks.module_id', '=', 'modules.id') // Relacionar con kiosks
            ->whereIn('kiosks.id', $allowedKiosks) // Filtrar por kioskos permitidos
            ->distinct(); // Evitar duplicados de módulos

        // Si se proporciona un moduleId, aplica el filtro adicional
        if ($moduleId) {
            $query->where('modules.id', $moduleId);
        }

        // Retorna los resultados como un conjunto de modelos Eloquent
        return $query->get();
    }
}
