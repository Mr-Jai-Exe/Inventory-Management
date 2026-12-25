<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\AdminCode;
use App\Models\User;

class AuthController extends Controller
{
    public function login(App $app): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login', [
            'csrf' => $this->csrfToken(),
            'error' => $this->flashMessage('error'),
            'pageTitle' => 'Welcome Back',
            'pageSubtitle' => 'Sign in to your inventory account',
        ], 'auth_layout');
    }

    public function doLogin(App $app): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }

        $username = $this->post('username') ?? '';
        $password = $this->post('password') ?? '';

        $lockoutUntil = $_SESSION['lockout_until'][$username] ?? 0;
        if (time() < $lockoutUntil) {
            $this->flash('error', 'Account temporarily locked. Try again later.');
            $this->redirect('/login');
            return;
        }

        $user = (new User())->findByUsername($username);
        if ($user === false || !password_verify($password, $user['password'])) {
            $_SESSION['attempts'][$username] = ($_SESSION['attempts'][$username] ?? 0) + 1;
            if ($_SESSION['attempts'][$username] >= 5) {
                $_SESSION['lockout_until'][$username] = time() + 300;
            }
            $this->flash('error', 'Invalid username or password.');
            $this->redirect('/login');
            return;
        }

        unset($_SESSION['attempts'][$username], $_SESSION['lockout_until'][$username]);

        // Prevent session fixation: rotate the session ID on privilege change.
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['logged_in_at'] = time();

        $redirect = ($user['role'] === 'admin') ? '/admin/users' : '/dashboard';
        $this->redirect($redirect);
    }

    public function register(App $app): void
    {
        $this->view('auth/register', [
            'csrf' => $this->csrfToken(),
            'error' => $this->flashMessage('error'),
            'pageTitle' => 'Create Account',
            'pageSubtitle' => 'Join the inventory management system',
        ], 'auth_layout');
    }

    public function doRegister(App $app): void
    {
        $fullname = trim($this->post('fullname') ?? '');
        $email = trim($this->post('email') ?? '');
        $username = trim($this->post('username') ?? '');
        $password = $this->post('password') ?? '';
        $confirm = $this->post('confirm_password') ?? '';
        $adminCode = trim($this->post('admin_code') ?? '');

        if ($password !== $confirm) {
            $this->flash('error', 'Passwords do not match.');
            $this->redirect('/register');
            return;
        }
        if (strlen($password) < 6) {
            $this->flash('error', 'Password must be at least 6 characters.');
            $this->redirect('/register');
            return;
        }

        $codeRecord = (new AdminCode())->findByCode($adminCode);
        if ($codeRecord === false || $codeRecord['status'] !== 'available') {
            $this->flash('error', 'Invalid or expired admin code.');
            $this->redirect('/register');
            return;
        }

        $userModel = new User();
        if ($userModel->usernameExists($username)) {
            $this->flash('error', 'Username already taken.');
            $this->redirect('/register');
            return;
        }

        $userModel->create([
            'fullname' => $fullname,
            'email' => $email,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user',
        ]);

        // Mark the admin code as used by this new user.
        $newUser = $userModel->findByUsername($username);
        if ($newUser !== false) {
            (new AdminCode())->markUsed((int) $codeRecord['id'], (int) $newUser['id']);
        }

        $this->flash('success', 'Account created. You can now log in.');
        $this->redirect('/login');
    }

    public function forgot(App $app): void
    {
        $this->view('auth/forgot', [
            'csrf' => $this->csrfToken(),
            'error' => $this->flashMessage('error'),
            'pageTitle' => 'Reset Password',
            'pageSubtitle' => 'Enter your username and an admin code',
        ], 'auth_layout');
    }

    public function doForgot(App $app): void
    {
        $username = trim($this->post('username') ?? '');
        $adminCode = trim($this->post('admin_code') ?? '');
        $newPassword = $this->post('new_password') ?? '';

        $user = (new User())->findByUsername($username);
        if ($user === false) {
            $this->flash('error', 'Unknown username.');
            $this->redirect('/forgot-password');
            return;
        }

        $codeRecord = (new AdminCode())->findByCode($adminCode);
        if ($codeRecord === false || $codeRecord['status'] !== 'available') {
            $this->flash('error', 'Invalid or expired admin code.');
            $this->redirect('/forgot-password');
            return;
        }
        if (strlen($newPassword) < 6) {
            $this->flash('error', 'Password must be at least 6 characters.');
            $this->redirect('/forgot-password');
            return;
        }

        (new User())->updatePassword($user['id'], password_hash($newPassword, PASSWORD_DEFAULT));
        (new AdminCode())->markUsed((int) $codeRecord['id'], $user['id']);

        $this->flash('success', 'Password reset. Log in with your new password.');
        $this->redirect('/login');
    }

    public function logout(App $app): void
    {
        $_SESSION = [];
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        session_destroy();
        $this->redirect('/login');
    }
}
