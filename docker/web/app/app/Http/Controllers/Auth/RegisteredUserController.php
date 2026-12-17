<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['string', 'max:255'],
            'dni' => ['required', 'string', 'unique:'.Usuario::class, 'size:9', 'regex:/^[A-Za-z0-9][0-9]{7}[A-Za-z]$/'],
            'correo' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Usuario::class],
            'contrasena' => ['required', 'confirmed', Rules\Password::defaults()],
            'rol' => ['required', 'string', 'in:USUARIO,GESTOR,ADMINISTRADOR'],
            'id_taller' => ['nullable', 'required_if:rol,GESTOR', 'uuid', 'exists:talleres,id'],
        ]);

        $idTaller = $request->rol === 'GESTOR'
            ? $request->id_taller
            : null;

        $user = Usuario::create([
            'id' => (string) Str::uuid(),
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'dni' => $request->dni,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena),
            'rol' => $request->rol,
            'id_taller' => $idTaller,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('principal', absolute: false));
    }
}
