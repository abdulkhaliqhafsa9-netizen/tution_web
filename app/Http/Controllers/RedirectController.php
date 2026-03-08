<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function dashboard()
    {
        $role = auth()->user()->role;

        switch ($role) {
            case 2: // Admin
                return view('admin.dashboard');
            case 1: // Author
                return view('author.dashboard');
            default: // User (0)
                return view('dashboard');
        }
    }
}
