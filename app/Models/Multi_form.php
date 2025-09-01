<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Multi_form extends Model
{
    protected $fillable = [
         'name',
        'age',
        'country',
        'subject',
        'city',
        'number',
        'pincode',
     
    ];
}
