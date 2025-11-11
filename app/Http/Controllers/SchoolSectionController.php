<?php

namespace App\Http\Controllers;

use App\Models\SchoolSection;
use App\Models\SchoolStandard;
use Illuminate\Http\Request;

class SchoolSectionController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $request->query('school_id');
        $standardId = $request->query('standard_id');
        $onlyActive = $request->boolean('only_active', true);
        $query = SchoolSection::query();
        if ($schoolId) $query->where('school_id', $schoolId);
        if ($standardId) $query->where('standard_id', $standardId);
        if ($onlyActive) $query->where('status', true);
        $sections = $query->orderBy('sequence_no')->orderBy('section_name')->get();
        return response()->json(['status' => true, 'data' => $sections]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_id' => 'required|exists:schools,school_id',
            'standard_id' => 'required|exists:school_standards,std_id',
            'section_name' => 'required|string|max:100',
            'sequence_no' => 'nullable|integer|min:1',
            'status' => 'boolean',
        ]);
        if (!isset($validated['sequence_no'])) {
            $next = SchoolSection::where('school_id', $validated['school_id'])
                ->where('standard_id', $validated['standard_id'])
                ->max('sequence_no');
            $validated['sequence_no'] = $next ? ($next + 1) : 1;
        }
        $section = SchoolSection::create($validated);
        return response()->json(['status' => true, 'message' => 'Section created', 'data' => $section], 201);
    }

    public function show($id)
    {
        $section = SchoolSection::findOrFail($id);
        return response()->json(['status' => true, 'data' => $section]);
    }

    public function update(Request $request, $id)
    {
        $section = SchoolSection::findOrFail($id);
        $validated = $request->validate([
            'section_name' => 'sometimes|required|string|max:100',
            'sequence_no' => 'nullable|integer|min:1',
            'status' => 'boolean',
        ]);
        $section->update($validated);
        return response()->json(['status' => true, 'message' => 'Section updated', 'data' => $section]);
    }

    public function destroy($id)
    {
        $section = SchoolSection::findOrFail($id);
        $section->delete();
        return response()->json(['status' => true, 'message' => 'Section deleted']);
    }

    public function page()
    {
        return view('sections.index');
    }
}


