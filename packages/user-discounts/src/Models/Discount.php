<?php

namespace UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'code',
        'percentage',
        'active',
        'expires_at'
    ];
}
