<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    use HasFactory;
    protected $table = 'families';
    protected $fillable = ['code', 'name', 'description'];

    public static function show()
    {
        $families = self::all();

        $data = [];

        foreach ($families as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'name' => $row->name,
                'description' => $row->description
            ];
        }

        return $data;
    }
    

}
