
<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class serviceApointment extends Model
{
    // Define the service_appointment model //pivot table for appointments, services, forign key for employee id
    protected $table = ' appointment_service';
    protected $primaryKey = 'id';
    protected $fillable = [
        'appointment_id',
        'service_id',
        
    ];
}
