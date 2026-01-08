<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    protected $fillable = [
        'uuid',
        'filename',
        'total_chunks',
        'uploaded_chunks',
        'checksum',
        'completed'
    ];
}
