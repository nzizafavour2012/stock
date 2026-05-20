<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductIn extends Model
{
    protected $table = 'product_in';

    protected $primaryKey = 'product_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'specification',
        'unit_of_measurement',
        'quantity',
        'unit_price',
        'total_price',
        'in_date',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'in_date' => 'date',
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function storekeeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'product_id', 'product_id');
    }
}
