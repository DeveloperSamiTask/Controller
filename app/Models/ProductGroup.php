<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductGroup extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public static function show()
    {
        $productGroups = self::all();

        $data = [];

        foreach ($productGroups as $row) {
            $data[] = [
                'id' => $row->id,
                'name' => $row->name
            ];
        }

        return $data;
    }

}
