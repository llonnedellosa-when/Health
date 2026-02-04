<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

     protected $table = 'inventory';

    protected $fillable = [
        'item_code',
        'item_name',
        'brand',
        'category',
        'current_stock',
        'minimum_stock',
        'unit',
        'unit_price',
        'expiry_date',
        'storage_location'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'unit_price' => 'decimal:2',
    ];
}