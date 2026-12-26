<div class="page-head">
  <div>
    <div class="eyebrow">Catalogue</div>
    <h1 class="page-title">Categories</h1>
    <p class="page-lede">Group stock by type and set the minimum threshold that triggers a restock alert.</p>
  </div>
  <div class="page-actions">
    <a href="/inventory" class="btn-ghost"><i class="bi bi-arrow-left"></i> Stock items</a>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
  <!-- Add category -->
  <div class="lg:col-span-2">
    <div class="card" style="padding:20px;">
      <h2 class="card-title" style="margin-bottom:14px;">Add a category</h2>
      <form method="POST" action="/category">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <div class="space-y-4">
          <div>
            <label class="form-label" for="cat-item-type">Item type</label>
            <select id="cat-item-type" name="item_type" class="form-select" autocomplete="off">
              <option value="Fixed Asset">Fixed asset</option>
              <option value="Consumable">Consumable</option>
              <option value="Others">Others</option>
            </select>
          </div>
          <div>
            <label class="form-label" for="cat-name">Category name <span class="req">*</span></label>
            <input id="cat-name" name="category_name" type="text" required placeholder="e.g. Laptop, A4 Paper" class="form-input" autocomplete="off">
          </div>
          <div>
            <label class="form-label" for="cat-threshold">Minimum threshold</label>
            <input id="cat-threshold" name="min_threshold" type="number" value="0" min="0" class="form-input" autocomplete="off">
            <p class="form-hint">Consumables at or below this quantity appear on the dashboard watchlist.</p>
          </div>
          <button type="submit" class="btn-primary" style="width:100%;">Add category</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Category list -->
  <div class="lg:col-span-3">
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Registered categories</h2>
        <span class="badge"><?= count($categories) ?></span>
      </div>
      <div class="overflow-x-auto">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Category</th>
              <th>Type</th>
              <th style="text-align:right;">Min threshold</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($categories as $c): ?>
              <tr class="table-row-hover">
                <td class="cell-id"><?= (int) $c['category_id'] ?></td>
                <td class="cell-strong"><?= htmlspecialchars($c['category_name']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($c['item_type']) ?></span></td>
                <td class="cell-num" style="text-align:right;"><?= (int) $c['min_threshold'] ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
              <tr>
                <td colspan="4">
                  <div class="empty-state">
                    <i class="bi bi-tags"></i>
                    <p class="empty-state-title">No categories yet</p>
                    <p class="empty-state-hint">Create the first category with the form beside this list.</p>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
