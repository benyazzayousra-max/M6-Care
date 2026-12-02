<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
    {
        $doctors = Doctor::where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('appointments.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'patient_phone' => 'required|string|max:30',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'nullable|string|max:2000',
        ]);

        $doctor = Doctor::where('is_available', true)
            ->findOrFail($validated['doctor_id']);

        $alreadyBooked = Appointment::where(
            'doctor_id',
            $doctor->id
        )
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->exists();

        if ($alreadyBooked) {
            return back()
                ->withInput()
                ->withErrors([
                    'appointment_time' =>
                        'Ce créneau est déjà réservé. Choisissez une autre heure.',
                ]);
        }

        $validated['status'] = 'pending';

        Appointment::create($validated);

        return redirect()
            ->route('appointments.create')
            ->with('success', 'Votre demande de rendez-vous a été enregistrée.');
    }
}
