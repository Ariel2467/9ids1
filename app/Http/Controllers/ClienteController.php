<?php

namespace App\Http\Controllers;
use App\Models\Cliente; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class ClienteController extends Controller
{
    public function index()
    {
        
        return Cliente::whereIn('rol', ['cliente'])->get();
    }
     public function index1()
    {
        
        return Cliente::whereIn('rol', ['profesor'])->get();
    }
     public function index2()
    {
        
        return Cliente::whereIn('rol', ['administrador'])->get();
    }

    public function store(Request $request)
{
    try {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users', 
            'password' => 'required|string|min:6',
            'curp' => 'nullable|string|max:50',
            'fecha_nacimiento' => 'nullable|date',
            'genero' => 'nullable|in:M,F,O',
            'rol' => 'required|in:cliente,profesor,administrador',
        ]);

        $data['password'] = Hash::make($data['password']);
        

        $cliente = Cliente::create($data); 

        return response()->json($cliente, 201);
    } catch (\Throwable $e) {
        return response()->json([
            'message' => 'Error interno del servidor',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    public function show($id)
    {
        return Cliente::findOrFail($id); 
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id); 

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($id)],
            'password' => 'nullable|string|min:6',
            'curp' => 'nullable|string|max:50',
            'fecha_nacimiento' => 'nullable|date',
            'genero' => 'nullable|in:M,F,O',
            'rol' => 'nullable|in:cliente,profesor,administrador',
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $cliente->update($data); 

        return response()->json($cliente);
    }


    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id); 
        $cliente->delete();

        return response()->json(['message' => 'Usuario eliminado']);
    }
}