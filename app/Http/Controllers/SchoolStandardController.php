<?php

namespace App\Http\Controllers;

use App\Models\SchoolStandard;
use Illuminate\Http\Request;

class SchoolStandardController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = $request->query('school_id');
        $query = SchoolStandard::query();
        if ($schoolId) {
            $query->where('school_id', $schoolId);
        }
        $standards = $query->orderBy('sequence_no')->orderBy('standard_name')->get();
        return response()->json(['status' => true, 'data' => $standards]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_id' => 'required|exists:schools,school_id',
            'standard_name' => 'required|string|max:100',
            'sequence_no' => 'nullable|integer|min:1',
            'status' => 'boolean',
        ]);
        if (!isset($validated['sequence_no'])) {
            $next = SchoolStandard::where('school_id', $validated['school_id'])->max('sequence_no');
            $validated['sequence_no'] = $next ? ($next + 1) : 1;
        }
        $standard = SchoolStandard::create($validated);
        return response()->json(['status' => true, 'message' => 'Standard created', 'data' => $standard], 201);
    }

    public function show($id)
    {
        $standard = SchoolStandard::where('std_id', $id)->firstOrFail();
        return response()->json(['status' => true, 'data' => $standard]);
    }

    public function update(Request $request, $id)
    {
        $standard = SchoolStandard::where('std_id', $id)->firstOrFail();
        $validated = $request->validate([
            'standard_name' => 'sometimes|required|string|max:100',
            'sequence_no' => 'nullable|integer|min:1',
            'status' => 'boolean',
        ]);
        $standard->update($validated);
        return response()->json(['status' => true, 'message' => 'Standard updated', 'data' => $standard]);
    }

    public function destroy($id)
    {
        $standard = SchoolStandard::where('std_id', $id)->firstOrFail();
        $standard->delete();
        return response()->json(['status' => true, 'message' => 'Standard deleted']);
    }

    public function toggle($id)
    {
        $standard = SchoolStandard::where('std_id', $id)->firstOrFail();
        $standard->status = !$standard->status;
        $standard->save();
        return response()->json(['status' => true, 'message' => 'Status updated', 'data' => $standard]);
    }

    public function page()
    {
        return view('standards.index');
    }
}


