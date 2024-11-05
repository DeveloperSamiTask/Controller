<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    protected $table = 'modules';
    protected $fillable = ['code', 'name'];

    public function kiosks()
    {
        return $this->hasManyThrough(Kiosk::class, 'kiosk_product');
    }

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

}
