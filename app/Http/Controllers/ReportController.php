<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Participant;
use App\Models\Section;
use App\Models\ReportType;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with(['participant', 'section', 'type'])
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $participants = Participant::all();
        $sections = Section::all();
        $types = ReportType::all();

        return view('reports.create', compact('participants', 'sections', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'title' => 'required',
            'section_id' => 'required|exists:sections,id',
            'report_type_id' => 'required|exists:report_types,id',
            'need_hotel' => 'nullable|boolean'
        ]);

        Report::create([
            'participant_id' => $request->participant_id,
            'title' => $request->title,
            'section_id' => $request->section_id,
            'report_type_id' => $request->report_type_id,
            'need_hotel' => $request->has('need_hotel')
        ]);

        return redirect()->route('reports.index')
            ->with('success', 'Баяндама сәтті қосылды!');
    }

    public function edit(Report $report)
    {
        $participants = Participant::all();
        $sections = Section::all();
        $types = ReportType::all();

        return view('reports.edit', compact('report', 'participants', 'sections', 'types'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'title' => 'required',
            'section_id' => 'required|exists:sections,id',
            'report_type_id' => 'required|exists:report_types,id',
        ]);

        $report->update([
            'participant_id' => $request->participant_id,
            'title' => $request->title,
            'section_id' => $request->section_id,
            'report_type_id' => $request->report_type_id,
            'need_hotel' => $request->has('need_hotel')
        ]);

        return redirect()->route('reports.index')
            ->with('success', 'Баяндама жаңартылды!');
    }

    public function destroy(Report $report)
    {
        $report->delete();

        return redirect()->route('reports.index')
            ->with('success', 'Баяндама жойылды!');
    }
}
