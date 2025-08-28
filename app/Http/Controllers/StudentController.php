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

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'gender'     => 'nullable|string',
            'dob'        => 'nullable|date',
            'phone_number' => 'nullable|string|max:15',
            'email'      => 'nullable|email',
        ]);

        $student = Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully!');
    }
}
