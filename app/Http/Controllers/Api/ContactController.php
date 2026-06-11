<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User; // Usamos tu modelo User como contactos
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // GET /api/users -> Devuelve los contactos del tenant actual
    public function index()
    {
        // Trae los usuarios junto con su foto (relación polimórfica)
        $users = User::with('image')->get();

        return response()->json([
            'status' => 'success',
            'data' => $users
        ], 200);
    }

    // POST /api/users -> Guarda el contacto enviado desde Android
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'             => 'required|string|max:255',
            'correo'             => 'required|email',
            'numero_de_telefono' => 'required|string',
            'foto_url'           => 'nullable|string'
        ]);

        // Al estar bajo el middleware de Tenancy, esto se creará automáticamente 
        // en la base de datos o esquema del inquilino seleccionado (ej: empresa1)
        $user = User::create([
            'name'  => $validated['nombre'],
            'email' => $validated['correo'],
            'phone' => $validated['numero_de_telefono'] // Asegúrate de que tu tabla users tenga este campo
        ]);

        // Guardar la foto en la tabla polimórfica 'images'
        if (!empty($validated['foto_url'])) {
            $user->image()->create([
                'url' => $validated['foto_url']
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Contacto guardado en el servidor con éxito',
            'data' => $user->load('image')
        ], 201);
    }
}