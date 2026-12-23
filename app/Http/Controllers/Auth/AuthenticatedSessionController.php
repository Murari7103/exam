<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
     public function create(): View
     {
          return view('auth.login');
     }

     public function store(Request $request): RedirectResponse
     {
          $credentials = $request->validate([
               'email' => ['required', 'email'],
               'password' => ['required', 'string'],
          ]);

          if (!Auth::attempt($credentials, $request->boolean('remember'))) {
               throw ValidationException::withMessages([
                    'email' => 'The provided email or password is incorrect.',
               ]);
          }

          $request->session()->regenerate();

          $user = Auth::user();

          // Student Dashboard
          if ($user->role === 'student') {
               return redirect()->route('student.dashboard');
          }

          // Admin and Super Admin Dashboard
          if (in_array($user->role, ['admin', 'super_admin'], true)) {
               return redirect()->route('admin.dashboard');
          }

          // Reject unsupported roles
          Auth::logout();

          $request->session()->invalidate();
          $request->session()->regenerateToken();

          throw ValidationException::withMessages([
               'email' => 'Your account does not have permission to access the application.',
          ]);
     }

     public function destroy(Request $request): RedirectResponse
     {
          Auth::logout();

          $request->session()->invalidate();
          $request->session()->regenerateToken();

          return redirect()->route('login')
               ->with('success', 'You have been logged out successfully.');
     }
}
