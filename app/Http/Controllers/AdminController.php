<?php

namespace App\Http\Controllers;

use App\Exports\DoctorRegistrationExport;
use App\Models\DoctorRegistration;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.doctors.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $totalDoctor = DoctorRegistration::count();

        return view('admin.dashboard', compact('totalDoctor'));
    }

    // ─── Doctor / Employee List ───────────────────────────────────────────────
    public function doctors(Request $request)
    {
        $doctors = DoctorRegistration::when($request->search, function ($q) use ($request) {
            $q->where('doctor_name', 'like', '%' . $request->search . '%')
                ->orWhere('doctor_phone', 'like', '%' . $request->search . '%')
                ->orWhere('doctor_email', 'like', '%' . $request->search . '%')
                ->orWhere('unique_number', 'like', '%' . $request->search . '%')
                ->orWhere('team_code', 'like', '%' . $request->search . '%')
                ->orWhere('activity_zone', 'like', '%' . $request->search . '%')
                ->orWhere('hcp_segment', 'like', '%' . $request->search . '%')
                ->orWhere('doctor_qualification', 'like', '%' . $request->search . '%')
                ->orWhere('registration_state', 'like', '%' . $request->search . '%')
                ->orWhere('registration_number', 'like', '%' . $request->search . '%')
                ->orWhere('city', 'like', '%' . $request->search . '%');
        })
            ->latest()
            ->paginate(10);

        return view('admin.doctors', compact('doctors'));
    }

    // ─── Delete ───────────────────────────────────────────────────────────────
    public function doctors_destroy($id)
    {
        $doctor = DoctorRegistration::findOrFail($id);
        $doctor->delete();

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor deleted successfully');
    }

    // ─── Export ───────────────────────────────────────────────────────────────
    public function doctors_export(Request $request)
    {
        return Excel::download(
            new DoctorRegistrationExport($request->search),
            'DoctorRegistrations.xlsx'
        );
    }
}
