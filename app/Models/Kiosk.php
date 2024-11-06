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
        return $this->belongsToMany(Product::class)->withPivot('status');
    }

    public static function slctKiosk($moduleId)
    {
        return self::where('module_id', $moduleId)
            ->get(['id', 'name'])
            ->toArray();
    }
}
