<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\User;

class AdminController extends Controller
{
    public function users(App $app): void
    {
        $this->requireAdmin();

        $users = (new User())->all();
        $this->view('admin/users', [
            'users' => $users,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
            'error' => $this->flashMessage('error'),
            'success' => $this->flashMessage('success'),
        ]);
    }

    public function storeUser(App $app): void
    {
        $this->requireAdmin();

        $fullname = trim($this->post('fullname') ?? '');
        $email = trim($this->post('email') ?? '');
        $username = trim($this->post('username') ?? '');
        $password = $this->post('password') ?? '';
        $role = $this->post('role') ?? 'user';

        if ($username === '' || $password === '') {
            $this->flash('error', 'Username and password are required.');
            $this->redirect('/admin/users');
            return;
        }

        $userModel = new User();
        if ($userModel->usernameExists($username)) {
            $this->flash('error', 'Username already taken.');
            $this->redirect('/admin/users');
            return;
        }

        $userModel->create([
            'fullname' => $fullname,
            'email' => $email,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);

        $this->flash('success', 'User added.');
        $this->redirect('/admin/users');
    }

    public function changePassword(App $app): void
    {
        $this->requireAdmin();

        $id = (int) ($this->input('id') ?? 0);
        $password = $this->post('password') ?? '';
        if ($password === '' || strlen($password) < 6) {
            $this->flash('error', 'Password must be at least 6 characters.');
            $this->redirect('/admin/users');
            return;
        }

        (new User())->updatePassword($id, password_hash($password, PASSWORD_DEFAULT));
        $this->flash('success', 'Password changed.');
        $this->redirect('/admin/users');
    }

    public function deleteUser(App $app): void
    {
        $this->requireAdmin();

        $id = (int) ($this->input('id') ?? 0);
        $user = (new User())->findById($id);
        if ($user === false) {
            $this->flash('error', 'User not found.');
            $this->redirect('/admin/users');
            return;
        }
        if ($user['id'] === $_SESSION['user_id']) {
            $this->flash('error', 'You cannot delete your own account.');
            $this->redirect('/admin/users');
            return;
        }

        (new User())->delete($id);
        $this->flash('success', 'User deleted.');
        $this->redirect('/admin/users');
    }

    public function codegen(App $app): void
    {
        $this->requireAdmin();

        $this->view('admin/codegen', [
            'code' => AuthController::generateAdminCode(),
            'username' => $this->username(),
        ]);
    }

    public function doCodegen(App $app): void
    {
        $this->requireAdmin();
        $this->redirect('/admin/codegen');
    }
}
