<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        $request->validate([
            'tipo_usuario' => 'required|in:cliente,admin',
        ]);

        if ($request->tipo_usuario === 'admin') {
            return $this->loginAdmin($request);
        } else {
            return $this->loginCliente($request);
        }
    }

    /**
     * Login para clientes: CURP + Teléfono
     */
    protected function loginCliente(Request $request)
    {
        $request->validate([
            'curp' => 'required|string|size:18',
            'telefono' => 'required|string|min:10|max:15',
        ]);

        $user = User::where('curp', strtoupper($request->curp))
            ->where('telefono', $request->telefono)
            ->where('is_admin', false)
            ->first();

        if ($user) {
            Auth::login($user, $request->filled('remember'));
            return $this->authenticated($request, $user);
        }

        return back()
            ->withInput($request->only('curp', 'telefono'))
            ->withErrors([
                'curp' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
            ]);
    }

    /**
     * Login para administradores: Número de empleado + Contraseña
     */
    protected function loginAdmin(Request $request)
    {
        $request->validate([
            'numero_empleado' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('numero_empleado', $request->numero_empleado)
            ->where('is_admin', true)
            ->first();

        if ($user && \Hash::check($request->password, $user->password)) {
            Auth::login($user, $request->filled('remember'));
            return $this->authenticated($request, $user);
        }

        return back()
            ->withInput($request->only('numero_empleado'))
            ->withErrors([
                'numero_empleado' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
            ]);
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('cliente.dashboard');
    }
}
