<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Show form and users table
    public function showForm()
    {
        $users = User::all(); // Fetch all users
        return view('form', compact('users')); // Pass users to Blade template
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        User::create($data);

        return redirect('/form')->with('success', 'User saved successfully!');
    }
}
