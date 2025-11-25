<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customerName',
        'email',
        'phone',
        'address',
        'totalAmount',
        'items',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}
