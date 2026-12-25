<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\AdminCode;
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

    // ---- Admin codes ----

    public function codes(App $app): void
    {
        $this->requireAdmin();

        (new AdminCode())->expireOld();
        $codes = (new AdminCode())->all();
        $this->view('admin/codes', [
            'codes' => $codes,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function generateCode(App $app): void
    {
        $this->requireAdmin();

        $code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        (new AdminCode())->createCode($code, 60);
        $this->flash('success', "Admin code $code created (expires in 1 hour).");
        $this->redirect('/admin/codes');
    }

    public function deleteCode(App $app): void
    {
        $this->requireAdmin();

        $id = (int) ($this->input('id') ?? 0);
        $code = (new AdminCode())->find($id);
        if ($code === false) {
            $this->flash('error', 'Admin code not found.');
            $this->redirect('/admin/codes');
            return;
        }
        (new AdminCode())->delete($id);
        $this->flash('success', 'Admin code deleted.');
        $this->redirect('/admin/codes');
    }

    // ---- Legacy codegen kept for compatibility: shows current available codes ----

    public function codegen(App $app): void
    {
        $this->requireAdmin();

        $this->redirect('/admin/codes');
    }

    public function doCodegen(App $app): void
    {
        $this->requireAdmin();
        $this->redirect('/admin/codes');
    }
}