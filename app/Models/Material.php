<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'type', 
        'price'
    ];

    
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('required_quantity')
                    ->withTimestamps();
    }

    /**
     * Deduct given quantity from available stocks (FIFO).
     *
     * @param int $needed
     * @throws \Exception if not enough stock available
     */
    public function deductStock(int $needed)
    {
        $needed = (int) $needed;
        if ($needed <= 0) {
            return;
        }

        $stocks = $this->stocks()->where('quantity', '>', 0)->orderBy('created_at')->get();

        foreach ($stocks as $stock) {
            if ($needed <= 0) break;

            $available = (int) $stock->quantity;
            $toDeduct = min($available, $needed);

            $stock->quantity = $stock->quantity - $toDeduct;
            $stock->stock_out = ($stock->stock_out ?? 0) + $toDeduct;
            $stock->save();

            $needed -= $toDeduct;
        }

        if ($needed > 0) {
            throw new \Exception('Insufficient stock for material: ' . $this->name);
        }
    }
}