<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class services extends Model
{
    // Define the services model
    protected $table = 'services';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
    ];
}
