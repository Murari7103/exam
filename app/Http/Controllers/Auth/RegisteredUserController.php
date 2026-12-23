<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
     /**
      * Display student registration page.
      */
     public function create(): View
     {
          return view('auth.register');
     }

     /**
      * Handle student registration.
      */
     public function store(Request $request): RedirectResponse
     {
          // Validate registration information
          $validated = $request->validate([
               'name' => [
                    'required',
                    'string',
                    'max:255'
               ],

               'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email'
               ],

               'mobile' => [
                    'required',
                    'digits:10',
                    'unique:users,mobile'
               ],

               'target_exam' => [
                    'required',
                    'string',
                    'max:255'
               ],

               'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed'
               ],
          ]);

          // Create student account
          $user = User::create([
               'name' => $validated['name'],
               'email' => $validated['email'],
               'mobile' => $validated['mobile'],
               'target_exam' => $validated['target_exam'],
               'password' => $validated['password'],

               // Never accept role from registration form
               'role' => 'student',
          ]);

          // Automatically log in the student
          Auth::login($user);

          // Regenerate session for security
          $request->session()->regenerate();

          // Redirect to student dashboard
          return redirect()->route('student.dashboard')
               ->with('success', 'Welcome to Stenoveer! Your account has been created successfully.');
     }
}
