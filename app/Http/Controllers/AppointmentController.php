<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::where('user_id', $request->user()->id)
            ->orderBy('appointment_date')
            ->orderBy('time_slot')
            ->get();

        $services = [
            'Saç Kesimi',
            'Sakal Tıraşı',
            'Saç + Sakal',
            'Cilt Bakımı + Saç',
        ];

        $timeSlots = [
            '09:30',
            '11:00',
            '13:00',
            '14:30',
            '16:00',
            '17:30',
        ];

        return view('appointments.index', compact('appointments', 'services', 'timeSlots'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_name'     => ['required', 'string', 'max:100'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot'        => ['required', 'string', 'max:20'],
            'note'             => ['nullable', 'string', 'max:255'],
        ]);

        $exists = Appointment::where('appointment_date', $data['appointment_date'])
            ->where('time_slot', $data['time_slot'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['time_slot' => 'Seçilen tarih ve saat dolu, başka bir saat seçin.'])
                ->withInput();
        }

        Appointment::create([
            'user_id'          => $request->user()->id,
            'service_name'     => $data['service_name'],
            'appointment_date' => $data['appointment_date'],
            'time_slot'        => $data['time_slot'],
            'note'             => $data['note'] ?? null,
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Randevunuz oluşturuldu.');
    }

    public function destroy(Request $request, Appointment $appointment)
    {
        if ($appointment->user_id !== $request->user()->id) {
            abort(403);
        }

        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Randevunuz iptal edildi.');
    }
}
