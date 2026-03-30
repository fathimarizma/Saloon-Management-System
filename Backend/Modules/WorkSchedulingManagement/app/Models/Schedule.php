<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class schedule extends Model
{
    // Define the schedule model
    protected $table = 'schedules';
    protected $primaryKey = 'id';
    protected $fillable = [
        'employee_id',
        'work_date',
        'start_time',
        'end_time',
    ];
}
