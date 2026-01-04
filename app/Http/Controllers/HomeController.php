<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the homepage or redirect based on user role
     */
    public function index()
    {
        // If the user is logged in
        if (Auth::check()) {
            $role = Auth::user()->role;

            switch ($role) {
                case 'admin':
                    return redirect()->route('admin.dashboard'); // admin dashboard
                case 'member':
                    return redirect()->route('member.dashboard'); // member dashboard
                
            }
        }

        // Public homepage before login
        return view('welcome'); // Blade file: resources/views/welcome.blade.php
    }
}
