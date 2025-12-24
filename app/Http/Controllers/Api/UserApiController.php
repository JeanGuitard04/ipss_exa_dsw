<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserApiController extends Controller
{
    // GET /api/usuarios - Listar todos los usuarios
    public function index()
    {
        $users = User::all();
        return response()->json($users);
    }

    // GET /api/usuarios/{id} - Obtener un usuario por ID
    public function show($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        
        return response()->json($user);
    }

    // POST /api/usuarios - Crear nuevo usuario
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rut' => 'required|string|unique:users,rut',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        
        return response()->json($user, 201);
    }

    // PUT /api/usuarios/{id} - Actualizar un usuario
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $validated = $request->validate([
            'rut' => ['required', 'string', Rule::unique('users')->ignore($id)],
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'password' => 'nullable|string|min:8',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);
        
        return response()->json($user);
    }

    // DELETE /api/usuarios/{id} - Eliminar un usuario
    public function destroy($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        
        $user->delete();
        
        return response()->json(['message' => 'Usuario eliminado exitosamente']);
    }
}
