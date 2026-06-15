<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User; // Usamos tu modelo User como contactos
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // 1. GET /api/users -> Devuelve todos los contactos del tenant actual
    public function index()
    {
        // Trae los usuarios junto con su foto (relación polimórfica)
        $users = User::with('image')->get();

        return response()->json([
            'status' => 'success',
            'data' => $users
        ], 200);
    }

    // 2. GET /api/users/{id} -> Devuelve un solo contacto por su ID
    public function show($id)
    {
        // Busca al usuario por su ID incluyendo su foto
        $user = User::with('image')->find($id);

        // Si el ID no existe en la base de datos, envía un error 404 limpio en JSON
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Usuario no encontrado'
            ], 404);
        }

        // Si sí existe, devuelve los datos de esa persona
        return response()->json([
            'status' => 'success',
            'data' => $user
        ], 200);
    }

    // 3. POST /api/users -> Guarda el contacto enviado desde Android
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

    // 4. DELETE /api/users/{id} -> Elimina un contacto por su ID
    public function destroy($id)
    {
        // Busca al usuario en la base de datos del tenant actual
        $user = User::find($id);

        // Si el usuario no existe, devolvemos un 404
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'El usuario que intentas eliminar no existe'
            ], 404);
        }

        // (Opcional) Si deseas borrar también su foto polimórfica antes de eliminar al usuario:
        if ($user->image) {
            $user->image()->delete();
        }

        // Elimina al usuario de la base de datos
        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Usuario eliminado correctamente de la base de datos'
        ], 200);
    }
}