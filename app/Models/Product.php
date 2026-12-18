<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'store_id',
        'category_id',
        'sku',
        'name',
        'description',
        'unit',
        'stock',
        'minimum_stock',
        'purchase_price',
    ];

    protected $casts = [
        'stock' => 'integer',
        'minimum_stock' => 'integer',
        'purchase_price' => 'decimal:2',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionItems()
    {
        return $this->hasMany(StockTransactionItem::class);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'out_of_stock'; // Stok Habis
        }
        if ($this->stock <= $this->minimum_stock) {
            return 'low_stock'; // Stok Menipis
        }
        return 'safe_stock'; // Stok Aman
    }

    public function getStockStatusBadgeAttribute(): array
    {
        switch ($this->stock_status) {
            case 'out_of_stock':
                return [
                    'label' => 'Stok Habis',
                    'class' => 'sk-chip habis',
                    'color' => '#dc3545',
                ];
            case 'low_stock':
                return [
                    'label' => 'Stok Menipis',
                    'class' => 'sk-chip menipis',
                    'color' => '#ffc107',
                ];
            default:
                return [
                    'label' => 'Stok Aman',
                    'class' => 'sk-chip aman',
                    'color' => '#198754',
                ];
        }
    }
}

