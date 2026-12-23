<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $categories = (new Category())->all();
        $this->view('category/index', [
            'categories' => $categories,
            'username' => $this->username(),
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function store(App $app): void
    {
        $this->requireAuth();

        $itemType = $this->post('item_type') ?? 'Others';
        $categoryName = trim($this->post('category_name') ?? '');
        $minThreshold = (int) ($this->post('min_threshold') ?? 0);

        if ($categoryName === '') {
            $this->flash('error', 'Category name is required.');
            $this->redirect('/category');
            return;
        }

        (new Category())->create([
            'item_type' => $itemType,
            'category_name' => $categoryName,
            'min_threshold' => $minThreshold,
        ]);

        $this->flash('success', 'Category saved.');
        $this->redirect('/category');
    }
}
