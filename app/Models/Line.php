<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Line extends Model
{
    use HasFactory;
    protected $table = 'lines';
    protected $fillable = ['code', 'family_code', 'name'];

    public static function show()
    {
        $families = self::all();

        $data = [];

        foreach ($families as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'family' =>  Family::find($row->family_code)->only(['code', 'name']),
                'name' => $row->name,
            ];
        }

        return $data;
    }


    public static function sltcfamily($categoryId)
    {
        return self::where('family_code', $categoryId)
            ->get(['code', 'name'])
            ->toArray();
    }
}
