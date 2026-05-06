<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'supplier_id',
        'stock_in',
        'stock_out',
        'quantity',
        'unit_cost'
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }


    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function getBatchNumberAttribute()
    {
        $date = $this->created_at ? $this->created_at->format('Ymd') : now()->format('Ymd');
        return 'B' . $date . '-' . $this->id;
    }
}