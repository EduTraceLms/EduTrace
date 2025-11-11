<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the academic years.
     */
    public function index()
    {
        // Use the model's primary key and field names
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('AcademicYears.index', compact('academicYears'));
    }

    /**
     * Show the form for creating a new academic year.
     */
    public function create()
    {
        return view('AcademicYears.create');
    }

    /**
     * Store a newly created academic year in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_id'  => 'required|integer',
            'year_tag'   => 'required|string|max:100|unique:academic_years,year_tag',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|boolean',
        ]);

        // If status is set to active, make all others inactive
        if ($validated['status']) {
            AcademicYear::where('status', true)->update(['status' => false]);
        }

        AcademicYear::create($validated);

        return redirect()->route('AcademicYears.index')->with('success', 'Academic year created successfully.');
    }

    /**
     * Show the form for editing the specified academic year.
     */
    public function edit($id)
    {
        $academicYear = AcademicYear::findOrFail($id);
        return view('AcademicYears.edit', compact('academicYear'));
    }

    /**
     * Update the specified academic year in storage.
     */
    public function update(Request $request, $id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        $validated = $request->validate([
            'school_id'  => 'required|integer',
            'year_tag'   => 'required|string|max:100|unique:academic_years,year_tag,' . $academicYear->academic_id . ',academic_id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|boolean',
        ]);

        // If status is set to active, make all others inactive
        if ($validated['status']) {
            AcademicYear::where('academic_id', '!=', $academicYear->academic_id)
                ->where('status', true)
                ->update(['status' => false]);
        }

        $academicYear->update($validated);

        return redirect()->route('AcademicYears.index')->with('success', 'Academic year updated successfully.');
    }

    /**
     * Remove the specified academic year from storage.
     */
    public function destroy($id)
    {
        $academicYear = AcademicYear::findOrFail($id);
        $academicYear->delete();

        return redirect()->route('AcademicYears.index')->with('success', 'Academic year deleted successfully.');
    }
}
