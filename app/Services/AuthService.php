<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    // Tenta autenticar o utilizador
    public function login(string $email, string $password): bool
    {
        return Auth::attempt([
            'email' => $email,
            'password' => $password
        ]);
    }

    // Regista um novo estudante (feito pelo admin - RF08)
    public function registerStudent(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'institutional_email' => $data['institutional_email'],
            'role' => 'student',
            'verified' => true
        ]);
    }

    // Termina a sessão
    public function logout(): void
    {
        Auth::logout();
    }

    // Redireciona conforme o role
    public function redirectByRole(): string
    {
        if (Auth::user()->isAdmin()) {
            return '/admin/dashboard';
        }

        return '/student/chat';
    }
}
