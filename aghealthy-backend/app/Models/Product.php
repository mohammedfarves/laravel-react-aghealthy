<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'productName',
        'packName',
        'weight',
        'proteinIntake',
        'availableDay',
        'availableTime',
        'singleOrder',
        'weeklySubscription',
        'monthlySubscription',
        'imagePath',
        'ingredients',
        'discounts',
        'description',
    ];

    protected $casts = [
        'availableDay' => 'array',
        'ingredients' => 'array',
        'discounts' => 'array',
    ];
}
