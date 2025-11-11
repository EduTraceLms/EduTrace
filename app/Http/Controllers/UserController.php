<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserType;
use App\Models\School;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::with(['userType', 'school'])->get();
        $userTypes = UserType::all();
        $schools = School::all();
        return view('Users.index', compact('users', 'userTypes', 'schools'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $userTypes = UserType::all();
        $schools = School::all();
        return view('Users.create', compact('userTypes', 'schools'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_id'     => 'required|integer|exists:schools,school_id',
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'password'      => 'required|string|min:6|max:255',
            'temp_pwd'      => 'nullable|string|max:255',
            'user_type_id'  => 'nullable|integer|exists:user_types,user_type_id',
        ]);

        $user = new User();
        $user->school_id = $validated['school_id'];
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = md5($validated['password']);
        // temp_pwd is stored as plain text (not md5)
        $user->temp_pwd = isset($validated['password']) ? $validated['password'] : null;
        $user->user_type_id = isset($validated['user_type_id']) ? $validated['user_type_id'] : null;
        $user->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'User created successfully.']);
        }

        return redirect()->route('Users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $userTypes = UserType::all();
        $schools = School::all();
        return view('Users.edit', compact('user', 'userTypes', 'schools'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'school_id'     => 'required|integer|exists:schools,school_id',
            'name'          => 'required|string|max:255',
            'email'         => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id, 'id'),
            ],
            'password'      => 'nullable|string|min:6|max:255',
            'temp_pwd'      => 'nullable|string|max:255',
            'user_type_id'  => 'nullable|integer|exists:user_types,user_type_id',
        ]);

        $user->school_id = $validated['school_id'];
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = md5($validated['password']);
        }
        if (array_key_exists('temp_pwd', $validated)) {
            $user->temp_pwd = $validated['password'];
        }
        $user->user_type_id = isset($validated['user_type_id']) ? $validated['user_type_id'] : null;
        $user->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'User updated successfully.']);
        }

        return redirect()->route('Users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('Users.index')->with('success', 'User deleted successfully.');
    }
}
