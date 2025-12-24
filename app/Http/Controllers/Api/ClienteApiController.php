<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteApiController extends Controller
{
    // GET /api/clientes - Listar todos los clientes
    public function index()
    {
        $clientes = Cliente::all();
        return response()->json($clientes);
    }

    // GET /api/clientes/{id} - Obtener un cliente por ID
    public function show($id)
    {
        $cliente = Cliente::find($id);
        
        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }
        
        return response()->json($cliente);
    }

    // POST /api/clientes - Crear nuevo cliente
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rut_empresa' => 'required|string|unique:clientes,rut_empresa',
            'rubro' => 'required|string|max:255',
            'razon_social' => 'required|string|max:255',
            'telefono' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'nombre_contacto' => 'required|string|max:255',
            'email_contacto' => 'required|email',
        ]);
        
        $cliente = Cliente::create($validated);
        
        return response()->json($cliente, 201);
    }

    // PUT /api/clientes/{id} - Actualizar un cliente
    public function update(Request $request, $id)
    {
        $cliente = Cliente::find($id);
        
        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $validated = $request->validate([
            'rut_empresa' => ['required', 'string', Rule::unique('clientes')->ignore($id)],
            'rubro' => 'required|string|max:255',
            'razon_social' => 'required|string|max:255',
            'telefono' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'nombre_contacto' => 'required|string|max:255',
            'email_contacto' => 'required|email',
        ]);

        $cliente->update($validated);
        
        return response()->json($cliente);
    }

    // DELETE /api/clientes/{id} - Eliminar un cliente
    public function destroy($id)
    {
        $cliente = Cliente::find($id);
        
        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }
        
        $cliente->delete();
        
        return response()->json(['message' => 'Cliente eliminado exitosamente']);
    }
}
