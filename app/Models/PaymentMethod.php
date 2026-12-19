<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'method_name',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}