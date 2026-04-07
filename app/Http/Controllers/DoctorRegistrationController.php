<?php

namespace App\Http\Controllers;

use App\Models\DoctorRegistration;
use Illuminate\Http\Request;

class DoctorRegistrationController extends Controller
{
    const QUOTA = [
        'Residential'     => 60,
        'Non-Residential' => 50,
    ];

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
            'hcp_segment'          => 'required|in:Residential,Non-Residential',
            'doctor_name'          => 'required',
            'doctor_phone'         => 'required|digits:10|unique:doctor_registrations,doctor_phone',
            'doctor_email'         => 'required|email|unique:doctor_registrations,doctor_email',
            'doctor_qualification' => 'required',
            'registration_state'   => 'required',
            'registration_number'  => 'required',
            'city'                 => 'required',
        ]);

        // Server-side quota guard
        $limit = self::QUOTA[$request->hcp_segment];
        $count = DoctorRegistration::where('team_code',     $request->team_code)
            ->where('activity_zone', $request->activity_zone)
            ->where('hcp_segment',   $request->hcp_segment)
            ->count();

        if ($count >= $limit) {
            return redirect()->back()->withInput()->withErrors([
                'hcp_segment' => "Slots for {$request->hcp_segment} in {$request->team_code} – {$request->activity_zone} are full ({$count}/{$limit}).",
            ]);
        }

        DoctorRegistration::create($request->all());

        return redirect()->back()->with('success', 'Doctor registered successfully!');
    }

    /**
     * Returns count for team_code + activity_zone + hcp_segment combination.
     * Response: { count: N }
     */
    public function checkQuota(Request $request)
    {
        $allowed = ['Residential', 'Non-Residential'];

        if (!in_array($request->input('hcp_segment'), $allowed)) {
            return response()->json(['count' => 0]);
        }

        $count = DoctorRegistration::where('team_code',     $request->input('team_code'))
            ->where('activity_zone', $request->input('activity_zone'))
            ->where('hcp_segment',   $request->input('hcp_segment'))
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Returns true = available, false = taken
     */
    public function checkUnique(Request $request)
    {
        $allowed = ['unique_number', 'doctor_phone', 'doctor_email'];
        $field   = $request->input('field');
        $value   = $request->input('value');

        if (!in_array($field, $allowed) || $value === null || $value === '') {
            return response()->json(false);
        }

        $exists = DoctorRegistration::where($field, $value)->exists();
        return response()->json(!$exists);
    }
}
