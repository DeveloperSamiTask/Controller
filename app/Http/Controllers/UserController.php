<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $title = 'Usuarios';
        $kiosks = Kiosk::get(['id', 'name']);
        return view('users.index', compact('title', 'kiosks'));
    }

    public function show()
    {
        $users = User::show();
        return response()->json(['data' => $users]);
    }

    public function store(Request $request)
    {
        // return response()->json($request);

        $user = new User;
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->rol = $request->rol;
        $user->kiosks_allowed = implode(',', $request->kiosks);
        $user->status = true;
        $user->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Usuario agregado exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $user = User::findOrFail($request->userId);
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->rol = $request->rol;
        $user->kiosks_allowed = implode(',', $request->kiosks);
        if (! empty($request->password)) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Usuario actualizado exitosamente'
        ]);
    }
    public function destroy(User $user)
    {
        //
    }
}
