<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOut extends Model
{
    protected $table = 'stock_out';

    protected $fillable = [
        'product_id',
        'trainer_id',
        'user_id',
        'out_date',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'out_date' => 'date',
            'quantity' => 'decimal:2',
        ];
    }

    public function productIn(): BelongsTo
    {
        return $this->belongsTo(ProductIn::class, 'product_id', 'product_id');
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class, 'trainer_id', 'trainer_id');
    }

    public function storekeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
