<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home'; // Ruta dashboard definida en web.php

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(\Illuminate\Http\Request $request, $user)
    {
        // Los nuevos usuarios siempre son clientes (no administradores)
        return redirect()->route('cliente.dashboard');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'curp' => ['required', 'string', 'size:18', 'unique:users', 'regex:/^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[A-Z0-9]{2}$/'],
            'telefono' => ['required', 'string', 'min:10', 'max:15', 'regex:/^[0-9]+$/'],
        ], [
            'curp.required' => 'La CURP es obligatoria.',
            'curp.size' => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Esta CURP ya está registrada.',
            'curp.regex' => 'El formato de la CURP no es válido.',
            'telefono.required' => 'El número telefónico es obligatorio.',
            'telefono.min' => 'El número telefónico debe tener al menos 10 dígitos.',
            'telefono.max' => 'El número telefónico no puede tener más de 15 dígitos.',
            'telefono.regex' => 'El número telefónico solo puede contener dígitos.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // Los clientes no necesitan contraseña, solo CURP y teléfono
        // Se genera una contraseña aleatoria que nunca se usará
        return User::create([
            'name' => $data['name'],
            'curp' => strtoupper($data['curp']),
            'telefono' => $data['telefono'],
            'password' => Hash::make(uniqid()), // Contraseña aleatoria que no se usará
            'is_admin' => false,
        ]);
    }
}
