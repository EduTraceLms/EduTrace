<?php

namespace App\Http\Controllers;

use App\Models\ReportCard;
use App\Models\ReportCardSubject;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\SchoolStandard;
use App\Models\SchoolSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReportCardController extends Controller
{
    /**
     * Display a listing of all students.
     */
    public function index(Request $request)
    {
        // Get all students, optionally with filters or search
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        // Optional: filter by class/standard/section if needed
        if ($request->filled('school_standard_id')) {
            $query->where('school_standard_id', $request->school_standard_id);
        }
        if ($request->filled('school_section_id')) {
            $query->where('school_section_id', $request->school_section_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->with(['schoolStandard', 'schoolSection'])->orderBy('first_name')->paginate(15);

        // Provide filter options from related models
        $standards = SchoolStandard::orderBy('standard_name')->get();
        $sections = SchoolSection::orderBy('section_name')->get();

        return view('report_cards.students_index', compact(
            'students',
            'standards',
            'sections'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academicYears = AcademicYear::orderBy('academic_id', 'desc')->get();
        $standards = SchoolStandard::orderBy('standard_name')->get();
        $sections = SchoolSection::orderBy('section_name')->get();
        $students = Student::all();

        return view('report_cards.create', compact(
            'academicYears', 
            'standards', 
            'sections', 
            'students'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'school_standard_id' => 'required|exists:school_standards,id',
            'school_section_id' => 'required|exists:school_sections,id',
            'term' => 'required|string|max:255',
            'attendance_percentage' => 'required|numeric|min:0|max:100',
            'remarks' => 'nullable|string|max:1000',
            'subjects' => 'required|array|min:1',
            'subjects.*.subject_name' => 'required|string|max:255',
            'subjects.*.subject_code' => 'nullable|string|max:50',
            'subjects.*.total_marks' => 'required|numeric|min:0',
            'subjects.*.obtained_marks' => 'required|numeric|min:0',
            'subjects.*.remarks' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Calculate totals
            $totalMarks = collect($request->subjects)->sum('total_marks');
            $obtainedMarks = collect($request->subjects)->sum('obtained_marks');
            $percentage = $totalMarks > 0 ? ($obtainedMarks / $totalMarks) * 100 : 0;

            // Create report card
            $reportCard = ReportCard::create([
                'student_id' => $request->student_id,
                'academic_year_id' => $request->academic_year_id,
                'school_standard_id' => $request->school_standard_id,
                'school_section_id' => $request->school_section_id,
                'term' => $request->term,
                'total_marks' => $totalMarks,
                'obtained_marks' => $obtainedMarks,
                'percentage' => $percentage,
                'grade' => $this->calculateGrade($percentage),
                'attendance_percentage' => $request->attendance_percentage,
                'remarks' => $request->remarks,
                'status' => 'draft',
                'generated_by' => Auth::id(),
            ]);

            // Create subject entries
            foreach ($request->subjects as $subject) {
                $subjectPercentage = $subject['total_marks'] > 0 ? 
                    ($subject['obtained_marks'] / $subject['total_marks']) * 100 : 0;

                ReportCardSubject::create([
                    'report_card_id' => $reportCard->id,
                    'subject_name' => $subject['subject_name'],
                    'subject_code' => $subject['subject_code'],
                    'total_marks' => $subject['total_marks'],
                    'obtained_marks' => $subject['obtained_marks'],
                    'percentage' => $subjectPercentage,
                    'grade' => $this->calculateGrade($subjectPercentage),
                    'remarks' => $subject['remarks'],
                ]);
            }

            // Calculate and update rank
            $this->updateRank($reportCard);

            DB::commit();

            return redirect()->route('report-cards.show', $reportCard)
                ->with('success', 'Report card created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create report card: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ReportCard $reportCard)
    {
        $reportCard->load([
            'student', 
            'academicYear', 
            'schoolStandard', 
            'schoolSection', 
            'reportCardSubjects',
            'generatedBy'
        ]);

        return view('report_cards.show', compact('reportCard'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReportCard $reportCard)
    {
        $reportCard->load(['reportCardSubjects']);
        
        $academicYears = AcademicYear::orderBy('year', 'desc')->get();
        $standards = SchoolStandard::orderBy('name')->get();
        $sections = SchoolSection::orderBy('name')->get();
        $students = Student::with(['schoolStandard', 'schoolSection'])->get();

        return view('report_cards.edit', compact(
            'reportCard',
            'academicYears', 
            'standards', 
            'sections', 
            'students'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReportCard $reportCard)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'school_standard_id' => 'required|exists:school_standards,id',
            'school_section_id' => 'required|exists:school_sections,id',
            'term' => 'required|string|max:255',
            'attendance_percentage' => 'required|numeric|min:0|max:100',
            'remarks' => 'nullable|string|max:1000',
            'status' => 'required|in:draft,active,inactive',
            'subjects' => 'required|array|min:1',
            'subjects.*.subject_name' => 'required|string|max:255',
            'subjects.*.subject_code' => 'nullable|string|max:50',
            'subjects.*.total_marks' => 'required|numeric|min:0',
            'subjects.*.obtained_marks' => 'required|numeric|min:0',
            'subjects.*.remarks' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Calculate totals
            $totalMarks = collect($request->subjects)->sum('total_marks');
            $obtainedMarks = collect($request->subjects)->sum('obtained_marks');
            $percentage = $totalMarks > 0 ? ($obtainedMarks / $totalMarks) * 100 : 0;

            // Update report card
            $reportCard->update([
                'student_id' => $request->student_id,
                'academic_year_id' => $request->academic_year_id,
                'school_standard_id' => $request->school_standard_id,
                'school_section_id' => $request->school_section_id,
                'term' => $request->term,
                'total_marks' => $totalMarks,
                'obtained_marks' => $obtainedMarks,
                'percentage' => $percentage,
                'grade' => $this->calculateGrade($percentage),
                'attendance_percentage' => $request->attendance_percentage,
                'remarks' => $request->remarks,
                'status' => $request->status,
            ]);

            // Delete existing subjects
            $reportCard->reportCardSubjects()->delete();

            // Create new subject entries
            foreach ($request->subjects as $subject) {
                $subjectPercentage = $subject['total_marks'] > 0 ? 
                    ($subject['obtained_marks'] / $subject['total_marks']) * 100 : 0;

                ReportCardSubject::create([
                    'report_card_id' => $reportCard->id,
                    'subject_name' => $subject['subject_name'],
                    'subject_code' => $subject['subject_code'],
                    'total_marks' => $subject['total_marks'],
                    'obtained_marks' => $subject['obtained_marks'],
                    'percentage' => $subjectPercentage,
                    'grade' => $this->calculateGrade($subjectPercentage),
                    'remarks' => $subject['remarks'],
                ]);
            }

            // Calculate and update rank
            $this->updateRank($reportCard);

            DB::commit();

            return redirect()->route('report-cards.show', $reportCard)
                ->with('success', 'Report card updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update report card: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReportCard $reportCard)
    {
        try {
            $reportCard->delete();
            return redirect()->route('report-cards.index')
                ->with('success', 'Report card deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete report card: ' . $e->getMessage());
        }
    }

    /**
     * Generate report card for a student
     */
    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'term' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $student = Student::with(['schoolStandard', 'schoolSection'])->find($request->student_id);
        
        return view('report_cards.generate', compact('student'))
            ->with('academic_year_id', $request->academic_year_id)
            ->with('term', $request->term);
    }

    /**
     * Activate/Deactivate report card
     */
    public function toggleStatus(ReportCard $reportCard)
    {
        $newStatus = $reportCard->status === 'active' ? 'inactive' : 'active';
        $reportCard->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Report card {$message} successfully!");
    }

    /**
     * Print report card
     */
    public function print(ReportCard $reportCard)
    {
        $reportCard->load([
            'student', 
            'academicYear', 
            'schoolStandard', 
            'schoolSection', 
            'reportCardSubjects',
            'generatedBy'
        ]);

        return view('report_cards.print', compact('reportCard'));
    }

    /**
     * Calculate grade based on percentage
     */
    private function calculateGrade($percentage)
    {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 35) return 'D';
        return 'F';
    }

    /**
     * Update rank for the report card
     */
    private function updateRank(ReportCard $reportCard)
    {
        $sameClassReportCards = ReportCard::where('academic_year_id', $reportCard->academic_year_id)
            ->where('school_standard_id', $reportCard->school_standard_id)
            ->where('school_section_id', $reportCard->school_section_id)
            ->where('term', $reportCard->term)
            ->where('id', '!=', $reportCard->id)
            ->orderBy('percentage', 'desc')
            ->get();

        $rank = 1;
        foreach ($sameClassReportCards as $rc) {
            $rc->update(['rank' => $rank]);
            $rank++;
        }

        $reportCard->update(['rank' => $rank]);
    }
}
