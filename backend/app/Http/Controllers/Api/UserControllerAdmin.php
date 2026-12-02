<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserControllerAdmin extends Controller
{
    public function index()
    {
        return User::select('id', 'name', 'email', 'role', 'created_at')
                   ->latest()->get();
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update(['role' => $request->role]);

        return response()->json(['message' => "Role updated to {$request->role}", 'user' => $user]);
    }
}