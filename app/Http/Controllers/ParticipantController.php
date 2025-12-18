<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\City;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class ParticipantController extends Controller
{

    public function exportPdf()
    {
        $participants = Participant::with('city')->get();

        $pdf = Pdf::loadView('participants.pdf', compact('participants'));

        return $pdf->download('participants.pdf');
    }

    public function index()
    {
        $participants = Participant::with('city')->paginate(10);
        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        $cities = City::all();
        return view('participants.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'surname' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'city_id' => 'required|exists:cities,id',
        ]);

        Participant::create($request->all());
        return redirect()->route('participants.index')
            ->with('success', 'Қатысушы сәтті қосылды!');
    }

    public function edit(Participant $participant)
    {
        $cities = City::all();
        return view('participants.edit', compact('participant', 'cities'));
    }

    public function update(Request $request, Participant $participant)
    {
        $request->validate([
            'surname' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'city_id' => 'required|exists:cities,id',
        ]);

        $participant->update($request->all());

        return redirect()->route('participants.index')
            ->with('success', 'Қатысушы мәліметтері жаңартылды!');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();
        return redirect()->route('participants.index')
            ->with('success', 'Қатысушы жойылды!');
    }
}
