<?php

namespace Modules\CustomerManagement\app\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Define the customer model
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'registered_date',
        'status',
    ];
}
