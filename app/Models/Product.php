<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $fillable = ['sku', 'sku_starsoft', 'description', 'unit_measure', 'category_code', 'family_code', 'line_code', 'group_code', 'parafait_description', 'description_book'];


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_code');
    }

    public function family()
    {
        return $this->belongsTo(Family::class, 'family_code');
    }

    public function line()
    {
        return $this->belongsTo(Line::class, 'line_code');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_code');
    }
    public function measure()
    {
        return $this->belongsTo(UnitMeasurement::class, 'unit_measure', 'code');
    }

    public function kiosks()
    {
        return $this->belongsToMany(Kiosk::class, 'kiosk_product')
                    ->withPivot('module_id');
    }

    public static function show()
    {
        $products = self::all();

        $data = [];

        foreach ($products as $row) {
            $data[] = [
                'id' => $row->id,
                'sku' => $row->sku,
                'sku_starsoft' => $row->sku_starsoft,
                'description' => $row->description,
                'measure' => optional($row->measure)->name,
                'measure_code' => $row->unit_measure,
                'category' => optional($row->category)->name,
                'category_code' => $row->category_code,
                'family' => optional($row->family)->name,
                'family_code' => $row->family_code,
                'line' => optional($row->line)->name,
                'line_code' => $row->line_code,
                'group' => optional($row->group)->name,
                'group_code' => $row->group_code,
                'd_parafait' => $row->parafait_description,
                'd_book' => $row->description_book,
            ];
        }

        return $data;
    }
}
