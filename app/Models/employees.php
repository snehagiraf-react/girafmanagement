<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employees extends Model
{
    //
    protected $fillable = [
        'name',
        'email',
        'phone',
        'position',
        'department',
        'hire_date',
        'address',
        'password'
    ];
}
