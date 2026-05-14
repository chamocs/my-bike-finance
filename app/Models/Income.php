<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'amount' => 'decimal:2',
        'broker_payment' => 'decimal:2',
        'profit' => 'decimal:2',
        'date' => 'date',
    ];
}
