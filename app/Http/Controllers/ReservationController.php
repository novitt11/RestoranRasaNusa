<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('user')->get();
        return view('staff.reservations.index', compact('reservations'));
    }

    public function edit(Reservation $reservation)
    {
        return view('staff.reservations.edit', compact('reservation'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $reservation->update($request->only('status'));

        return redirect()->route('staff.reservations.index')->with('success', 'Reservation status updated successfully.');
    }

    public function create()
    {
        return view('user.reservation');
    }

    public function store(Request $request)
    {
        $request->validate([
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|date_format:H:i',
            'total_guest' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
        ]);

        Reservation::create([
            'user_id' => Auth::id(),
            'reservation_date' => $request->reservation_date,
            'reservation_time' => $request->reservation_time,
            'total_guest' => $request->total_guest,
            'note' => $request->note,
            'status' => 'pending',
        ]);

        return redirect()->route('user.home')->with('success', 'Reservasi berhasil dibuat!');
    }

    public function userReservations()
    {
        $reservations = Reservation::where('user_id', Auth::id())
            ->whereIn('status', ['accepted', 'rejected'])
            ->orderBy('reservation_date', 'desc')
            ->get();

        return view('user.reservations', compact('reservations'));
    }
}
