<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\User;

class SettingsController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $userId = $this->userId();
        $user = (new User())->findById($userId);

        if ($user === false) {
            $this->flash('error', 'User not found.');
            $this->redirect('/logout');
            return;
        }

        $this->view('settings/index', [
            'user' => $user,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }
}
