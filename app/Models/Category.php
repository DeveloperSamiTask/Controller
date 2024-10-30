<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = ['code', 'name'];


    public static function show()
    {
        $categories = self::all();

        $data = [];

        foreach ($categories as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'name' => $row->name
            ];
        }

        return $data;
    }
}
