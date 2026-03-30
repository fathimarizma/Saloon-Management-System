<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class payment extends Model
{
    // Define the payment model
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $fillable = [
        'appointment_id',
        'amount',
        'payment_method',
        'payment_date',
    ];
}
