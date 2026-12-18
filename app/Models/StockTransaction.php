<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'user_id',
        'transaction_number',
        'type', // 'in', 'out', 'adjustment'
        'transaction_date',
        'reference_number',
        'supplier_or_recipient',
        'reason',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'date',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(StockTransactionItem::class);
    }

    public static function generateTransactionNumber(string $type, int $storeId): string
    {
        $prefix = match ($type) {
            'in' => 'IN',
            'out' => 'OUT',
            'adjustment' => 'ADJ',
            default => 'TRX',
        };

        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return "{$prefix}-S{$storeId}-{$date}-{$random}";
    }
}

