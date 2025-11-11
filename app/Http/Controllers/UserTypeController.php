<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserType;

class UserTypeController extends Controller
{
    /**
     * Display a listing of the user types.
     */
    public function index()
    {
        $userTypes = UserType::all();
        return view('UserTypes.index', compact('userTypes'));
    }

    /**
     * Show the form for creating a new user type.
     */
    public function create()
    {
        return view('UserTypes.create');
    }

    /**
     * Store a newly created user type in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_name' => 'required|string|max:50|unique:user_types,type_name',
            'description' => 'nullable|string|max:255',
            'status' => 'nullable|integer',
        ]);

        $userType = new UserType();
        $userType->type_name = $validated['type_name'];
        $userType->description = $validated['description'] ?? null;
        $userType->status = $validated['status'] ?? 1;
        $userType->timestamps = false; // Prevent Eloquent from trying to insert updated_at/created_at
        $userType->save();

        // If AJAX, return JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'User type created successfully.']);
        }

        return redirect()->route('UserTypes.index')->with('success', 'User type created successfully.');
    }

    /**
     * Show the form for editing the specified user type.
     */
    public function edit($id)
    {
        $userType = UserType::findOrFail($id);
        return view('UserTypes.edit', compact('userType'));
    }

    /**
     * Update the specified user type in storage.
     */
    public function update(Request $request, $id)
    {
        $userType = UserType::findOrFail($id);

        $validated = $request->validate([
            'type_name' => 'required|string|max:50|unique:user_types,type_name,' . $userType->user_type_id . ',user_type_id',
            'description' => 'nullable|string|max:255',
            'status' => 'nullable|integer',
        ]);

        $userType->type_name = $validated['type_name'];
        $userType->description = $validated['description'] ?? null;
        $userType->status = $validated['status'] ?? 1;
        $userType->timestamps = false; // Prevent Eloquent from trying to insert updated_at/created_at
        $userType->save();

        // If AJAX, return JSON (for toggle status)
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User type updated successfully.',
                'status' => $userType->status,
            ]);
        }

        return redirect()->route('UserTypes.index')->with('success', 'User type updated successfully.');
    }

    /**
     * Remove the specified user type from storage.
     */
    public function destroy($id)
    {
        $userType = UserType::findOrFail($id);
        $userType->delete();

        return redirect()->route('UserTypes.index')->with('success', 'User type deleted successfully.');
    }
}
