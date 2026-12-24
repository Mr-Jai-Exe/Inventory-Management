<div class="max-w-2xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Categories</h1>
      <p class="text-gray-600">Manage inventory categories and thresholds.</p>
    </div>
    <a href="/inventory" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Inventory
    </a>
  </div>

  <div class="card">
    <div class="p-6">
      <form method="POST" action="/category">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
          <div class="space-y-2">
            <label class="form-label" for="cat-item-type">Item Type</label>
            <select id="cat-item-type" name="item_type" class="form-select" autocomplete="off">
              <option value="Fixed Asset">Fixed Asset</option>
              <option value="Consumable">Consumable</option>
              <option value="Others">Others</option>
            </select>
          </div>
          <div class="space-y-2">
            <label class="form-label" for="cat-name">Category Name</label>
            <input id="cat-name" name="category_name" type="text" required placeholder="e.g. Laptop" class="form-input" autocomplete="off">
          </div>
          <div class="space-y-2">
            <label class="form-label" for="cat-threshold">Min Threshold</label>
            <input id="cat-threshold" name="min_threshold" type="number" value="0" min="0" class="form-input" autocomplete="off">
          </div>
          <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all">
            Add Category
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="card overflow-hidden mt-6">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50 sticky top-0 z-10">
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">ID</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Type</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Category</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Min Threshold</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($categories as $c): ?>
            <tr class="table-row-hover">
              <td class="py-3 px-4 text-gray-600 font-mono text-sm">#<?= (int) $c['category_id'] ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm">
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-medium border border-gray-200">
                  <i class="bi bi-tag"></i> <?= htmlspecialchars($c['item_type']) ?>
                </span>
              </td>
              <td class="py-3 px-4 text-gray-900 font-medium"><?= htmlspecialchars($c['category_name']) ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= (int) $c['min_threshold'] ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($categories)): ?>
            <tr>
              <td colspan="4" class="p-12 text-center text-gray-500">
                <i class="bi bi-tag text-4xl mb-3 opacity-20"></i>
                <p class="text-sm font-medium text-gray-900">No categories found.</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
