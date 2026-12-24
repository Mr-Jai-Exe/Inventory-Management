<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-gray-900">Inventory</h1>
    <p class="text-gray-600">Track and manage your inventory items.</p>
  </div>
  <?php if ($_SESSION['role'] ?? '' === 'admin'): ?>
    <div class="flex gap-2">
      <a href="/receive" class="btn-primary px-4 py-2 rounded-lg text-sm font-medium shadow-md shadow-indigo-200 hover:shadow-indigo-300 transition-all flex items-center gap-2">
        <i class="bi bi-box-arrow-in-right"></i> Receive Item
      </a>
      <a href="/category" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">
        <i class="bi bi-tags"></i> Categories
      </a>
    </div>
  <?php endif; ?>
</div>

<!-- Filters -->
<div class="card mb-6">
  <div class="p-4 border-b border-gray-100">
    <form method="GET" action="/inventory" class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="form-label">Type</label>
        <select name="type" class="form-select">
          <option value="">All types</option>
          <option value="Fixed Asset" <?= ($type ?? '') === 'Fixed Asset' ? 'selected' : ''; ?>>Fixed Asset</option>
          <option value="Consumable" <?= ($type ?? '') === 'Consumable' ? 'selected' : ''; ?>>Consumable</option>
          <option value="Others" <?= ($type ?? '') === 'Others' ? 'selected' : ''; ?>>Others</option>
        </select>
      </div>
      <div>
        <label class="form-label">Search</label>
        <input name="search" type="text" placeholder="Search by name or serial" value="<?= htmlspecialchars($search ?? '') ?>" class="form-input">
      </div>
      <div class="flex items-end">
        <button type="submit" class="btn-primary px-4 py-2 rounded-lg text-sm font-medium">Filter</button>
      </div>
      <div class="flex items-end">
        <?php if ($type ?? ''): ?>
          <a href="/inventory" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">Clear</a>
        <?php else: ?>
          <a href="/inventory/export" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">
            <i class="bi bi-download"></i> Export CSV
          </a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- Inventory table -->
<div class="card overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50">
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">ID</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Name</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Category</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Type</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Qty</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Serial</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Acquired</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Condition</th>
          <th class="py-3.5 px-4 text-right text-xs font-semibold text-gray-500 uppercase">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($items as $item): ?>
          <tr class="table-row-hover">
            <td class="py-3 px-4 text-gray-600 font-mono text-sm">#<?= (int) $item['inv_id'] ?></td>
            <td class="py-3 px-4 text-gray-900 font-medium"><?= htmlspecialchars($item['name']) ?></td>
            <td class="py-3 px-4 text-gray-600">
              <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-medium">
                <i class="bi bi-tag"></i> <?= htmlspecialchars($item['category_name']) ?>
              </span>
            </td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($item['item_type']) ?></td>
            <td class="py-3 px-4 text-gray-900 font-medium"><?= (int) $item['quantity'] ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm">
              <?php $sn = $item['serial_number'] ?? null; ?>
              <?= $sn === null || $sn === '' ? '<span class="text-gray-400">N/A</span>' : htmlspecialchars($sn) ?>
            </td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($item['acquisition_date']) ?></td>
            <td class="py-3 px-4">
              <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">
                <?= htmlspecialchars($item['item_condition']) ?>
              </span>
            </td>
            <td class="py-3 px-4 text-right">
              <?php if ((int) $item['quantity'] > 0): ?>
                <a href="/distribute?inv_id=<?= (int) $item['inv_id'] ?>" class="btn-ghost px-3 py-1.5 rounded-md text-xs font-medium transition-all hover:bg-indigo-50 hover:text-indigo-600 border border-transparent">
                  Distribute
                </a>
              <?php else: ?>
                <span class="text-xs text-gray-400">Out of stock</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="9" class="p-8 text-center text-gray-500">
              <i class="bi bi-box-seam text-3xl mb-2 opacity-30"></i>
              <p>No inventory items found.</p>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
