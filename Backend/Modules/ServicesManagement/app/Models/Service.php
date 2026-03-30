<?php

namespace Modules\ServicesManagement\app\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'name',
        'category',
        'image',
        'duration',
        'price',
        'discount',
        'description',
        'status',
        'employee_id'
    ];
}
