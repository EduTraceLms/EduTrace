<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function index()
    {
        return view('Login.index');
    }

    /**
     * Handle login submission.
     */
    public function login(Request $request)
    {
        $request->validate([
            'name'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('name', $request->name)
            ->where('password', md5($request->password))
            ->first();
            if ($user) {
            // Set session or login logic here
            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name);
            Session::put('school_id', $user->school_id);
            // Get school name from School model and store in session
            $school = \App\Models\School::find($user->school_id);
            
            if ($school) {
                Session::put('school_name', $school->school_name);
            } else {
                Session::put('school_name', null);
            }
            // Redirect to dashboard or intended page
            return redirect()->intended('/')->with('success', 'Login successful.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Invalid User Name or password.');
        }
    }

    /**
     * Logout the user.
     */
    public function logout(Request $request)
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}