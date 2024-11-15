<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;
    protected $table = 'groups';
    protected $fillable = ['code', 'family_code', 'line_code', 'name'];

    public static function show()
    {
        $lines = self::all();

        $data = [];

        foreach ($lines as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'family' =>  Family::find($row->family_code)->only(['code', 'name']),
                'line' =>  Line::find($row->line_code)->only(['code', 'name']),
                'name' => $row->name,
            ];
        }

        return $data;
    }

    public static function sltcline($lineCode)
    {
        $groups = self::where('line_code', $lineCode)->get();
        $data = [];
        foreach ($groups as $row) {
            $data[] = [
                'code' => $row->code,
                'name' => $row->name,
            ];
        }
        return $data;
    }
}
