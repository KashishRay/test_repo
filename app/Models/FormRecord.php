<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormRecord extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phonenumber',
        'gender',
        'hobby',
    ];
}