<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;

final class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/');
        }
        $title = 'Accedi - Portale Gamification';
        $contentView = dirname(__DIR__, 2) . '/views/auth/login.php';
        $error = flash_get('error');
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    public function login(): void
    {
        require_csrf_or_fail();
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            flash_set('error', 'Inserisci username e password.');
            redirect('/login');
        }

        if (!Auth::attempt($username, $password)) {
            flash_set('error', 'Credenziali non valide.');
            redirect('/login');
        }

        clear_old();
        redirect('/');
    }

    public function logout(): void
    {
        require_csrf_or_fail();
        Auth::logout();
        redirect('/login');
    }
}
