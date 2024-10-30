<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitMeasurement extends Model
{
    use HasFactory;
    protected $table = 'unit_measures';
    protected $fillable = ['code', 'name'];


    public static function show()
    {
        $measures = self::all();

        $data = [];

        foreach ($measures as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'name' => $row->name
            ];
        }

        return $data;
    }
}
