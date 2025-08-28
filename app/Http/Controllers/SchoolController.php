<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Support\Facades\Validator;

class SchoolController extends Controller
{
    /**
     * Display a listing of schools with optional pagination.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $schools = School::paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Schools retrieved successfully!',
            'data' => $schools->items(),
            'pagination' => [
                'current_page' => $schools->currentPage(),
                'per_page' => $schools->perPage(),
                'total' => $schools->total(),
                'last_page' => $schools->lastPage(),
            ]
        ], 200);
    }

    /**
     * Store a newly created school in storage.
     */
    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'school_name'      => 'required|string|max:150',
        'address'          => 'required|string|max:255',
        'city'             => 'required|string|max:100',
        'state'            => 'required|string|max:100',
        'pincode'          => 'required|digits:6',
        'country'          => 'nullable|string|max:100',
        'phone_number'     => 'required|string|max:15',
        'alt_phone_number' => 'nullable|string|max:15',
        'email'            => 'required|email|max:150|unique:schools,email',
        // change this ↓ if you want simple string
        'website_url'      => 'nullable|string|max:200',
        'principal_name'   => 'required|string|max:150',
        'established_year' => 'nullable|digits:4',
        'affiliation'      => 'nullable|string|max:100',
        'school_type'      => 'in:Public,Private,International,Government',
        'total_students'   => 'nullable|integer|min:0',
        'total_teachers'   => 'nullable|integer|min:0',
        'status'           => 'nullable|boolean'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    $school = School::create($request->all());

    return response()->json([
        'status' => true,
        'message' => 'School created successfully!',
        'data' => $school
    ], 201);
}


    /**
     * Display the specified school.
     */
    public function show($id)
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json([
                'status' => false,
                'message' => 'School not found!'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'School retrieved successfully!',
            'data' => $school
        ], 200);
    }

    /**
     * Update the specified school in storage.
     */
    public function update(Request $request, $id)
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json([
                'status' => false,
                'message' => 'School not found!'
            ], 404);
        }

        $validator = Validator::make($request->all(), [

            'school_name'      => 'required|string|max:150',
        'address'          => 'required|string|max:255',
        'city'             => 'required|string|max:100',
        'state'            => 'required|string|max:100',
        'pincode'          => 'required|digits:6',
        'country'          => 'nullable|string|max:100',
        'phone_number'     => 'required|string|max:15',
        'alt_phone_number' => 'nullable|string|max:15',
'email' => 'sometimes|required|email|max:150|unique:schools,email,' . $school->school_id . ',school_id',
        // change this ↓ if you want simple string
        'website_url'      => 'nullable|string|max:200',
        'principal_name'   => 'required|string|max:150',
        'established_year' => 'nullable|digits:4',
        'affiliation'      => 'nullable|string|max:100',
        'school_type'      => 'in:Public,Private,International,Government',
        'total_students'   => 'nullable|integer|min:0',
        'total_teachers'   => 'nullable|integer|min:0',
        'status'           => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $school->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'School updated successfully!',
            'data' => $school
        ], 200);
    }

    /**
     * Remove the specified school from storage.
     */
    public function destroy($id)
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json([
                'status' => false,
                'message' => 'School not found!'
            ], 404);
        }

        $school->delete();

        return response()->json([
            'status' => true,
            'message' => 'School deleted successfully!'
        ], 200);
    }
    
    /**
     * Search schools by name, city, or principal name
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return response()->json([
                'status' => false,
                'message' => 'Search query is required'
            ], 400);
        }
        
        $schools = School::where('school_name', 'like', "%$query%")
            ->orWhere('city', 'like', "%$query%")
            ->orWhere('principal_name', 'like', "%$query%")
            ->get();
            
        return response()->json([
            'status' => true,
            'message' => 'Search results retrieved successfully!',
            'data' => $schools
        ], 200);
    }
}