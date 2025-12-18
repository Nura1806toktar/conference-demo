<?php

namespace App\Http\Controllers;

use App\Models\ReportType;
use Illuminate\Http\Request;

class ReportTypeController extends Controller
{
    public function index()
    {
        $types = ReportType::paginate(10);
        return view('report_types.index', compact('types'));
    }

    public function create()
    {
        return view('report_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required'
        ]);

        ReportType::create($request->all());

        return redirect()->route('report-types.index')
            ->with('success', 'Қатысу түрі сәтті қосылды!');
    }

    public function edit(ReportType $reportType)
    {
        return view('report_types.edit', ['type' => $reportType]);
    }

    public function update(Request $request, ReportType $reportType)
    {
        $request->validate([
            'type' => 'required'
        ]);

        $reportType->update($request->all());

        return redirect()->route('report-types.index')
            ->with('success', 'Қатысу түрі жаңартылды!');
    }

    public function destroy(ReportType $reportType)
    {
        $reportType->delete();

        return redirect()->route('report-types.index')
            ->with('success', 'Қатысу түрі жойылды!');
    }
}
