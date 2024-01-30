<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


    public function showLoginForm()
    {
        return view('public.login');
    }



    public function login(Request $request)
    {
        // $this->clearLoginAttempts($request);

        //validar login

        return var_dump($request->all());

        $rules = [
            'usuario' => 'required|string|min:3|max:150',
            'password' => 'required|string|min:3|max:150'
        ];









        $intentos = session('intentosFallidos') ?? 1;

        session()->put('intentosFallidos', $intentos + 1);

        $requiredCaptcha = false;

        if ($intentos > 3) {
            $rules['tokenCaptcha'] = 'required';
            $rules['captcha'] = 'required';
        }

        $requiredCaptcha = $intentos >= 3 ? true : false;


        $validador = Validator::make($request->all(), $rules, [
            'usuario.required' => 'El Usuario es requerido',
            'usuario.min' => 'El usuario debe tener al menos 3 caracteres',
            'usuario.max' => 'El usuario debe tener como maximo 150 caracteres',
            'password.required' => 'La contraseña es requerida',
            'password.min' => 'La contraseña debe tener al menos 3 caracteres',
            'password.max' => 'La contraseña debe tener como maximo 150 caracteres',
            'captcha.required' => 'El captcha es requerido',
            'tokenCaptcha.required' => 'Error en el captcha, recargue el captcha e intente nuevamente'
        ]);

        if ($validador->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validador->errors(),
                'requiredCaptcha' => $requiredCaptcha,
                'intentos' => $intentos
            ], 422);
        }

        if ($intentos > 3) {
            $captcha = new \App\Lib\ReCaptcha();

            if ($captcha->verifyCaptcha(strtoupper($request->captcha), $request->tokenCaptcha) == false) {
                return response()->json([
                    'success' => false,
                    'requiredCaptcha' => $requiredCaptcha,
                    'errors' => 'Captcha incorrecto',
                    'intentos' => $intentos
                ], 422);
            }
        }



        $credentials = array_merge($this->credentials($request), ['estado_usuario' => 'ACTIVO']);


        if (Auth::attempt($credentials)) {

            session()->forget('intentosFallidos');

            $request->session()->regenerate();


            $datosUsuario = Auth::user();
            $persona = $datosUsuario->persona;
            $roles = $datosUsuario->roles;


            // $request->session()->put('idUsuario', Auth::id());
            $request->session()->put('nombreUsuario', Auth::user()->usuario);

            $request->session()->put('rolesUsuario', $roles);

            $request->session()->put('avatarUsuario',  Auth::user()->us_avatar);


            $request->session()->put('nombreCompletoUsuario', $persona->nombre . ' ' . $persona->paterno . ' ' . $persona->materno);


            $this->clearLoginAttempts($request);


            return response()->json([
                'success' => true,
                'message' => 'Bienvenido al sistema, sera redireccionado en 3 segundos',
                'url' => session('url.intended') ?? route('home')
            ]);
        }

        return response()->json([
            'success' => false,
            'errors' => 'Usuario o contraseña incorrectos',
            'requiredCaptcha' => $requiredCaptcha,
        ], 422);
        // }
    }


    public function username()
    {

        return 'usuario';
    }
}
