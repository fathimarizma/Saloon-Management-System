<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class appointment extends Model
{
    // Define the appointment model
    protected $table = 'appointments';
    protected $primaryKey = 'id';
    protected $fillable = [
        'customer_id',
        'appointment_date',
        'appointment_time',
        'status',
    ];
}
