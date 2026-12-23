<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
     /**
      * Display the student profile.
      */
     public function index(): View
     {
          return view('student.profile', [
               'user' => Auth::user(),
          ]);
     }

     /**
      * Update student profile information.
      */
     public function update(Request $request): RedirectResponse
     {
          $user = Auth::user();

          $validated = $request->validate([
               'name' => [
                    'required',
                    'string',
                    'max:255',
               ],

               'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
               ],

               'mobile' => [
                    'required',
                    'digits:10',
                    Rule::unique('users', 'mobile')->ignore($user->id),
               ],

               'target_exam' => [
                    'required',
                    'string',
                    'max:255',
               ],
          ]);

          $user->update($validated);

          return redirect()
               ->route('student.profile')
               ->with('success', 'Your profile has been updated successfully.');
     }
}
