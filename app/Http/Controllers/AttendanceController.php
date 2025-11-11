<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\School;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the attendance records.
     */
    public function index()
    {
        $school_id = session('school_id');
        $attendances = Attendance::where('school_id', $school_id)->get();
        $students = Student::where('school_id', $school_id)->get();
        return view('attendance.index', compact('attendances', 'students'));
    }

    /**
     * Show the form for creating a new attendance record.
     */
    public function create()
    {
        $school_id = session('school_id');
        $students = Student::where('school_id', $school_id)->get();
        return view('attendance.create', compact('students'));
    }

    /**
     * Store a newly created attendance record in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
        ]);

        $date = $request->input('date');
        $attendanceData = $request->input('attendance');
        $school_std_id = $request->input('school_std_id');
        $school_section_id = $request->input('school_section_id');
        $remarksData = $request->input('remarks', []);
        $recorded_by = Auth::id() ?? ($request->user()->id ?? null);

        DB::beginTransaction();
        try {
            foreach ($attendanceData as $studentId => $data) {
                if (is_array($data)) {
                    $status = $data['status'] ?? 'absent';
                    $remarks = $data['remarks'] ?? null;
                } else {
                    $status = $data ?? 'absent';
                    $remarks = $remarksData[$studentId] ?? null;
                }

                if (!in_array($status, ['present', 'absent', 'late', 'excused'])) {
                    $status = 'absent';
                }

                $student = Student::find($studentId);
                $std_id = $school_std_id ?? ($student->school_std_id ?? null);
                $section_id = $school_section_id ?? ($student->school_section_id ?? null);
                $school_id = session('school_id');

                Attendance::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'date' => $date,
                    ],
                    [
                        'school_id' => $school_id,
                        'school_std_id' => $std_id,
                        'school_section_id' => $section_id,
                        'status' => $status,
                        'remarks' => $remarks,
                        'recorded_by' => $recorded_by,
                    ]
                );
            }
            DB::commit();
            return redirect()->route('attendance.index')->with('success', 'Attendance saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to save attendance.']);
        }
    }

    /**
     * Store or update a single student's attendance via AJAX.
     */
    public function storeSingle(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer|exists:students,student_id',
            'status' => 'required|in:present,absent,late,excused',
            'date' => 'required|date',
        ]);
        
        $student_id = $request->input('student_id');
        $status = $request->input('status');
        $date = $request->input('date');
        $recorded_by = session('user_id');
        
        // Optionally, get school_std_id and school_section_id from student
        $student = Student::find($student_id);
        $school_std_id = 1;
        $school_section_id = 2;
        $school_id = session('school_id');
        try {
            Attendance::updateOrCreate(
                [
                    'student_id' => $student_id,
                    'date' => $date,
                ],
                [
                    'school_id' => $school_id,
                    'school_std_id' => $school_std_id,
                    'school_section_id' => $school_section_id,
                    'status' => $status,
                    'recorded_by' => $recorded_by,
                ]
            );
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to save attendance.']);
        }
    }

    /**
     * Store or update attendance for multiple students in bulk via AJAX.
     */
    public function storeBulk(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'student_ids' => 'required|array',
            'student_ids.*' => 'integer|exists:students,student_id',
        ]);

        $date = $request->input('date');
        $status = $request->input('status');
        $student_ids = $request->input('student_ids');
        $school_id = session('school_id');
        $recorded_by = session('user_id') ?? (Auth::id() ?? null);

        try {
            DB::beginTransaction();
            $students = Student::whereIn('student_id', $student_ids)->get()->keyBy('student_id');
            foreach ($student_ids as $student_id) {
                $student = $students->get($student_id);
                $school_std_id = 1;
                $school_section_id = 2;

                Attendance::updateOrCreate(
                    [
                        'student_id' => $student_id,
                        'date' => $date,
                    ],
                    [
                        'school_id' => $school_id,
                        'school_std_id' => $school_std_id,
                        'school_section_id' => $school_section_id,
                        'status' => $status,
                        'recorded_by' => $recorded_by,
                    ]
                );
            }
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => 'Failed to save bulk attendance.']);
        }
    }

    /**
     * Display the specified attendance record.
     */
    public function show($id)
    {
        $attendance = Attendance::with(['student', 'section', 'standard', 'recordedBy'])->findOrFail($id);
        return view('attendance.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified attendance record.
     */
    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);
        $school_id = session('school_id');
        $students = Student::where('school_id', $school_id)->get();
        return view('attendance.edit', compact('attendance', 'students'));
    }

    /**
     * Update the specified attendance record in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->status = $request->input('status');
        $attendance->remarks = $request->input('remarks');
        $attendance->recorded_by = Auth::id() ?? ($request->user()->id ?? $attendance->recorded_by);
        $attendance->save();

        return redirect()->route('attendance.index')->with('success', 'Attendance updated successfully.');
    }

    /**
     * Remove the specified attendance record from storage.
     */
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('attendance.index')->with('success', 'Attendance deleted successfully.');
    }
}
