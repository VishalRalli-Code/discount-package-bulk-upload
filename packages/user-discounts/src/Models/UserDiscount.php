<?php

namespace UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;

class UserDiscount extends Model
{
    protected $fillable = [
        'user_id',
        'discount_id',
        'used',
        'usage_cap'
    ];
}
