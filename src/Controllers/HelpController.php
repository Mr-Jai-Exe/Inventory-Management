<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;

class HelpController extends Controller
{
    public function faq(App $app): void
    {
        $this->requireAuth();
        $this->view('help/index', ['pageTitle' => 'Help & FAQ — Stockline']);
    }

    public function credits(App $app): void
    {
        $this->requireAuth();
        $this->view('credits/index', ['pageTitle' => 'Credits — Stockline']);
    }
}
