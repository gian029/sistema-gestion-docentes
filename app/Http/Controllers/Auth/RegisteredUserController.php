<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Acceso;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:acceso,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        do {
            $codAcceso = 'U'.strtoupper(Str::random(8));
        } while (Acceso::where('codAcceso', $codAcceso)->exists());

        $user = Acceso::create([
            'codAcceso' => $codAcceso,
            'name' => $request->name,
            'email' => $request->email,
            'clave' => Hash::make($request->password),
            'rol' => 'U',
            'perfil' => 'U',
            'activo' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
