<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentServiceEmployee extends Model
{
    // Define the table name and fillable fields
    protected $table = 'appointment_service_employee';
    protected $primaryKey = 'id';
    protected $fillable = [
        'appointment_id',
        'service_id',
        'employee_id',
    ];
}
