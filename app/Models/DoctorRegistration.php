<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorRegistration extends Model
{
    //
    protected $fillable = [
        'unique_number',
        'team_code',
        'activity_zone',
        'hcp_segment',
        'doctor_name',
        'doctor_phone',
        'doctor_email',
        'doctor_qualification',
        'registration_state',
        'registration_number',
        'city'
    ];

}
