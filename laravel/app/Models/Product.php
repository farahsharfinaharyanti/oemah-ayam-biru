<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'unit_description',
        'price',
        'image',
        'is_active',
    ];

    public function stock()
    {
        return $this->hasOne(Stock::class);
    }
}