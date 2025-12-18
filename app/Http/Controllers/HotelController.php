<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::paginate(10);
        return view('hotels.index', compact('hotels'));
    }

    public function create()
    {
        return view('hotels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'city' => 'required'
        ]);

        Hotel::create($request->all());

        return redirect()->route('hotels.index')
            ->with('success', 'Қонақ үй сәтті қосылды!');
    }

    public function edit(Hotel $hotel)
    {
        return view('hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $request->validate([
            'name' => 'required',
            'city' => 'required'
        ]);

        $hotel->update($request->all());

        return redirect()->route('hotels.index')
            ->with('success', 'Қонақ үй жаңартылды!');
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();

        return redirect()->route('hotels.index')
            ->with('success', 'Қонақ үй жойылды!');
    }
}
