<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('pages.user-management', [
            'users' => User::all()
        ]);
    }

    public function create()
    {
        return view('components.user-form', [
            'isEditing' => false,
            'user' => new User(),
            'isSignup' => false
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullName' => 'required|string|max:255',
            'cpf' => 'required|string|unique:users|max:14',
            'dob' => 'required|string|max:6',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8',
            'role' => 'required|in:Admin,User'
        ]);

        User::create($validated);
        return redirect()->route('users.index');
    }

    // Outros métodos (edit, update, destroy)...
}
