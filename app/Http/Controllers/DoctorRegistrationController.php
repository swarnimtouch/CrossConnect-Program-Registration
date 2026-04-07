<?php

namespace App\Http\Controllers;
use App\Models\DoctorRegistration;
use Illuminate\Http\Request;

class DoctorRegistrationController extends Controller
{
    public function create()
    {
        return view('doctor.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'unique_number'        => 'required|unique:doctor_registrations,unique_number',
            'team_code'            => 'required',
            'activity_zone'        => 'required',
            'hcp_segment'          => 'required',
            'doctor_name'          => 'required',
            'doctor_phone'         => 'required|digits:10|unique:doctor_registrations,doctor_phone',
            'doctor_email'         => 'required|email|unique:doctor_registrations,doctor_email',
            'doctor_qualification' => 'required',
            'registration_state'   => 'required',
            'registration_number'  => 'required',
            'city'                 => 'required',
        ]);

        DoctorRegistration::create($request->all());

        return redirect()->back()->with('success', 'Doctor registered successfully!');
    }

    /**
     * Check uniqueness for a given field + value.
     * Accepts both JSON body and form-data.
     * Returns: true  = value is AVAILABLE (not taken)
     *          false = value is TAKEN (already exists)
     */
    public function checkUnique(Request $request)
    {
        // Support both JSON and form-data payloads
        $field = $request->input('field');
        $value = $request->input('value');

        // Allowed fields to prevent arbitrary column queries
        $allowed = ['unique_number', 'doctor_phone', 'doctor_email'];

        if (!in_array($field, $allowed) || $value === null || $value === '') {
            return response()->json(false);
        }

        $exists = DoctorRegistration::where($field, $value)->exists();

        // true  = not exists = available
        // false = exists     = taken
        return response()->json(!$exists);
    }
}
