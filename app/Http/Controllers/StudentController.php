<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
{
    $students = \App\Models\Student::all(); // fetch all students
    return view('students.index', compact('students'));
}

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'school_id' => 'required|integer',
            'admission_no' => 'required|string|max:50|unique:students,admission_no',
            'registration_no' => 'nullable|string|max:50',
            'enrollment_date' => 'required|date',
            'status' => 'nullable|boolean',

            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name'  => 'required|string|max:100',
            'gender'     => 'required|in:Male,Female,Other',
            'dob'        => 'required|date',
            'blood_group' => 'nullable|string|max:5',
            'religion' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:50',
            'nationality' => 'nullable|string|max:50',
            'aadhar_no' => 'nullable|digits:12',
            'birth_certificate_no' => 'nullable|string|max:50',
            'phone_number' => 'nullable|string|max:15',
            'alt_phone_number' => 'nullable|string|max:15',
            'email'      => 'nullable|email|max:150',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|digits:6',
            'country' => 'nullable|string|max:100',
            'class' => 'required|string|max:20',
            'section' => 'nullable|string|max:5',
            'previous_school' => 'nullable|string|max:150',
            'medium_of_instruction' => 'nullable|string|max:50',
            'stream' => 'nullable|string|max:50',
            'house' => 'nullable|string|max:50',

            'father_name' => 'nullable|string|max:150',
            'father_phone' => 'nullable|string|max:15',
            'father_email' => 'nullable|email|max:150',
            'father_occupation' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:150',
            'mother_phone' => 'nullable|string|max:15',
            'mother_email' => 'nullable|email|max:150',
            'mother_occupation' => 'nullable|string|max:100',
            'guardian_name' => 'nullable|string|max:150',
            'guardian_relation' => 'nullable|string|max:50',
            'guardian_phone' => 'nullable|string|max:15',
            'guardian_email' => 'nullable|email|max:150',
            'guardian_address' => 'nullable|string|max:255',
            'medical_conditions' => 'nullable|string',
            'disability_status' => 'nullable|string|max:100',
            'emergency_contact_name' => 'nullable|string|max:150',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'emergency_contact_phone' => 'nullable|string|max:15',

            'photo' => 'nullable|image|max:2048',
            'aadhar_card_copy' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'birth_certificate_copy' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'transfer_certificate_copy' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'report_card_copy' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'address_proof_copy' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        // Handle file uploads
        $uploadPath = 'students';
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store($uploadPath, 'public');
        }
        foreach ([
            'aadhar_card_copy',
            'birth_certificate_copy',
            'transfer_certificate_copy',
            'report_card_copy',
            'address_proof_copy'
        ] as $docField) {
            if ($request->hasFile($docField)) {
                $validated[$docField] = $request->file($docField)->store($uploadPath, 'public');
            }
        }

        Student::create($validated);

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully!');
    }

    public function show($id)
    {
        // Fetch the student with all details (eager load relationships if needed)
        $student = \App\Models\Student::findOrFail($id);

        // If you have relationships like standard, section, etc., eager load them:
        // $student = \App\Models\Student::with(['standard', 'section'])->findOrFail($id);

        return view('Search_Students.index', compact('student'));
    }
}
