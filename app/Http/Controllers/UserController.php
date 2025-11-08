<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // List all users
    public function index() {
        return response()->json(User::all());
    }

    // Update user
    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$id,
            'password' => 'sometimes|string|min:6',
            'role' => 'sometimes|in:user,admin,staff'
        ]);

        if(isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);
        return response()->json(['message'=>'User updated successfully', 'user'=>$user]);
    }

    // Delete user
    public function destroy($id) {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message'=>'User deleted successfully']);
    }
}
