<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table='products';

    protected $fillable=[

        'itemname',
        'description',
        'category_id',
        'quantity',
        'unitprice',
        'total_stock_value',
        'status',


    ];


    public function category(){

        return $this->hasOne(Category::class);
    }
}
