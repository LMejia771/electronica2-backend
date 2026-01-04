<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AuthController extends Controller
{

    public function updatePhoto(Request $request) {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = $request->user();

        if ($request->hasFile('photo')) {
            // Eliminar foto antigua si existe
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Guardar la nueva foto
            $path = $request->file('photo')->store('profile_photos', 'public');
            $user->photo = $path;
            $user->save();

            return response()->json([
                'message' => 'Foto actualizada',
                'photo_url' => $path,
                'user' => $user
            ]);
        }
    }

    // === LOGIN (DEVUELVE FOTO CON RUTA COMPLETA) ===
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas'
            ], 401);
        }
         
        /** @var \App\Models\User $user */ //
        $user = Auth::user()->load('subjects'); 
        $token = $user->createToken('auth_token')->plainTextToken;

        // === FOTO CON RUTA COMPLETA ===
        $photoUrl = $user->photo ? url('storage/' . $user->photo) : null;

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'area' => $user->area,
                'photo' => $user->photo ? url('storage/' . $user->photo) : null,
                'subjects' => $user->subjects
            ]
        ]);
    }

    // === ME (USUARIO ACTUAL) ===
    public function me(Request $request)
    {
        // CARGA QUIRÚRGICA: Aseguramos que el usuario autenticado traiga sus materias
        $user = $request->user()->load('subjects');
        $photoUrl = $user->photo ? url('storage/' . $user->photo) : null;

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'area' => $user->area,
                'photo' => $photoUrl
            ]
        ]);
    }

    

   // === LOGOUT ===
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success' => true, 'message' => 'Logout exitoso']);
    }
}