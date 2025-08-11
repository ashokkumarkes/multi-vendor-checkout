<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartModel extends Model
{
    protected $guarded = [];
    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_model_id');
    }
    
    public function vendor()
    {
        return $this->product->vendor();
    }
}
