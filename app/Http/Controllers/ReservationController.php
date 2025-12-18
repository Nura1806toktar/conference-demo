<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Participant;
use App\Models\Hotel;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['participant', 'hotel'])->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $participants = Participant::all();
        $hotels = Hotel::all();
        return view('reservations.create', compact('participants', 'hotels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'hotel_id' => 'required|exists:hotels,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        Reservation::create($request->all());

        return redirect()->route('reservations.index')
            ->with('success', 'Брондау сәтті жасалды!');
    }

    public function edit(Reservation $reservation)
    {
        $participants = Participant::all();
        $hotels = Hotel::all();

        return view('reservations.edit', compact('reservation', 'participants', 'hotels'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'hotel_id' => 'required|exists:hotels,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        $reservation->update($request->all());

        return redirect()->route('reservations.index')
            ->with('success', 'Брондау жаңартылды!');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Брондау жойылды!');
    }
}
