<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trainer extends Model
{
    protected $table = 'trainers';

    protected $primaryKey = 'trainer_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'trainer_first_name',
        'trainer_last_name',
        'trainer_telephone',
        'trainer_trade',
    ];

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'trainer_id', 'trainer_id');
    }

    public function fullName(): string
    {
        return trim($this->trainer_first_name.' '.$this->trainer_last_name);
    }
}
