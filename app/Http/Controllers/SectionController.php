<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::paginate(10);
        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        return view('sections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'is_plenary' => 'nullable|boolean'
        ]);

        Section::create([
            'name' => $request->name,
            'is_plenary' => $request->has('is_plenary')
        ]);

        return redirect()->route('sections.index')
            ->with('success', 'Секция сәтті қосылды!');
    }

    public function edit(Section $section)
    {
        return view('sections.edit', compact('section'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'name' => 'required',
            'is_plenary' => 'nullable|boolean'
        ]);

        $section->update([
            'name' => $request->name,
            'is_plenary' => $request->has('is_plenary')
        ]);

        return redirect()->route('sections.index')
            ->with('success', 'Секция жаңартылды!');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')
            ->with('success', 'Секция жойылды!');
    }
}
