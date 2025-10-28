<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{

    public $timestamps = false;
    protected $fillable = [
        'theme_name',
        'theme_redactions_made',
    ];

}
