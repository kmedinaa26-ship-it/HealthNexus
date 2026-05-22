<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        // Lógica del dashboard de admin
        $users = \App\Models\User::all();
        $roles = \App\Models\Role::all();
        return view('admin.panel', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.panel')->with('success', 'Usuario creado correctamente');
    }

    // --- MÉTODOS DE EDICIÓN Y BORRADO ---

    public function editUser($id)
    {
        $user = \App\Models\User::find($id);
        $roles = \App\Models\Role::all();
        return view('admin.edit_user', compact('user', 'roles'));
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = \App\Models\User::find($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.panel')->with('success', 'Usuario actualizado correctamente');
    }

    public function deleteUser($id)
    {
        if ($id == Auth::id()) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user = \App\Models\User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->route('admin.panel')->with('success', 'Usuario eliminado correctamente');
        }

        return back()->with('error', 'Usuario no encontrado');
    }
}
