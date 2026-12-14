<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;

class AuthController extends Controller
{
    // O controller recebe o AuthService por injeção de dependência
    public function __construct(
        private AuthService $authService
    ) {}

    // Mostra a página de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Processa o login
    public function login(Request $request)
    {
        // Valida os campos antes de qualquer coisa
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Delega a lógica ao AuthService
        $success = $this->authService->login(
            $request->email,
            $request->password
        );

        if (!$success) {
            return back()->withErrors([
                'email' => 'Invalid credentials.'
            ]);
        }

        // Redireciona conforme o role
        return redirect($this->authService->redirectByRole());
    }

    // Regista um estudante (apenas admin)
    public function registerStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'institutional_email' => 'required|email'
        ]);

        $this->authService->registerStudent($request->all());

        return back()->with('success', 'Student registered successfully.');
    }

    // Termina a sessão
    public function logout()
    {
        $this->authService->logout();
        return redirect('/login');
    }
}
