<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
     protected $table = 'registration';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'city',
        'user_type'
    ];

    protected $hidden = [
        'password',
    ];
}
