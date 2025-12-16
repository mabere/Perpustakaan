<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }


public function store(LoginRequest $request): RedirectResponse
{
    // 1. Autentikasi user
    $request->authenticate();

    // 2. Regenerate session ID untuk keamanan
    $request->session()->regenerate();

    // 3. Cek Role User yang baru login
    $role = $request->user()->role;
    $targetRoute = 'dashboard'; // Default route jika role tidak dikenali

    switch ($role) {
        case 'admin':
            $targetRoute = 'admin.dashboard';
            break;
        case 'staf':
            $targetRoute = 'staff.dashboard';
            break;
        case 'pimpinan':
            $targetRoute = 'head.dashboard';
            break;
        case 'mahasiswa':
            $targetRoute = 'student.dashboard';
            break;
    }

    // 4. Redirect ke halaman yang dituju (intended) atau ke dashboard role masing-masing
    return redirect()->intended(route($targetRoute, absolute: false));
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }


        
}
