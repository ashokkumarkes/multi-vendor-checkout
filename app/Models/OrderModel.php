<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{
    protected $guarded = [];
    public function items()
    {
        return $this->hasMany(OrderItemModel::class, 'order_id');
    }

    public function payment()
    {
        return $this->hasOne(PaymentModel::class, 'order_id');
    }
}
