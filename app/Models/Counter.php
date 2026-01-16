<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    // Add this line
    protected $fillable = ['id', 'value'];
}
