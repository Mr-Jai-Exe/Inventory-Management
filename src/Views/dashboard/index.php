<h1 class="text-2xl font-bold text-gray-900 mb-2">Dashboard</h1>
<p class="text-gray-600 mb-6">Welcome back, <?= htmlspecialchars($username) ?>. Here's what's happening with your inventory.</p>

<!-- Stat cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="stat-card">
    <div class="flex items-center justify-between">
      <div>
        <p class="stat-label">Fixed Assets</p>
        <p class="stat-value"><?= (int) $fixed ?></p>
      </div>
      <div class="stat-icon stat-icon-blue">
        <i class="bi bi-box-seam"></i>
      </div>
    </div>
    <a href="/inventory?type=Fixed Asset" class="mt-3 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500">
      View assets <i class="bi bi-arrow-right ml-1"></i>
    </a>
  </div>
  <div class="stat-card">
    <div class="flex items-center justify-between">
      <div>
        <p class="stat-label">Consumables</p>
        <p class="stat-value"><?= (int) $consumable ?></p>
      </div>
      <div class="stat-icon stat-icon-green">
        <i class="bi bi-box"></i>
      </div>
    </div>
    <a href="/inventory?type=Consumable" class="mt-3 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500">
      View consumables <i class="bi bi-arrow-right ml-1"></i>
    </a>
  </div>
  <div class="stat-card">
    <div class="flex items-center justify-between">
      <div>
        <p class="stat-label">Assigned Assets</p>
        <p class="stat-value"><?= (int) $assigned ?></p>
      </div>
      <div class="stat-icon stat-icon-yellow">
        <i class="bi bi-person-check"></i>
      </div>
    </div>
    <a href="/manage" class="mt-3 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500">
      Manage <i class="bi bi-arrow-right ml-1"></i>
    </a>
  </div>
  <div class="stat-card">
    <div class="flex items-center justify-between">
      <div>
        <p class="stat-label">Low Stock</p>
        <p class="stat-value"><?= count($lowStock) ?></p>
      </div>
      <div class="stat-icon stat-icon-red">
        <i class="bi bi-exclamation-triangle"></i>
      </div>
    </div>
    <a href="/inventory?type=Consumable" class="mt-3 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500">
      Review <i class="bi bi-arrow-right ml-1"></i>
    </a>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Low stock panel -->
  <div class="lg:col-span-1">
    <div class="card">
      <div class="card-header">
        <h2 class="font-semibold text-gray-900 flex items-center gap-2">
          <i class="bi bi-exclamation-triangle text-yellow-500"></i> Low Stock Overview
        </h2>
      </div>
      <?php if (empty($lowStock)): ?>
        <div class="empty-state">
          <i class="bi bi-check2-circle text-green-400"></i>
          <p>All consumables are above threshold.</p>
        </div>
      <?php else: ?>
        <ul class="space-y-3">
          <?php foreach ($lowStock as $item): ?>
            <li class="p-3 rounded-lg border border-gray-100 bg-gray-50">
              <div class="flex justify-between items-start">
                <div>
                  <p class="font-medium text-gray-900"><?= htmlspecialchars($item['category_name']) ?></p>
                  <p class="text-xs text-gray-500"><?= htmlspecialchars($item['name']) ?> &bull; Qty: <?= (int) $item['quantity'] ?></p>
                </div>
                <span class="badge badge-available">Threshold: <?= (int) $item['min_threshold'] ?></span>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>

  <!-- Recent transactions -->
  <div class="lg:col-span-2">
    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h2 class="font-semibold text-gray-900 flex items-center gap-2">
          <i class="bi bi-clock-history text-indigo-500"></i> Recent Transactions
        </h2>
        <a href="/transactions" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all</a>
      </div>
      <div class="overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-gray-200">
              <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Action</th>
              <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Item</th>
              <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Qty</th>
              <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Date</th>
              <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">User</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <?php if (empty($recent)): ?>
              <tr>
                <td colspan="5" class="p-6 text-center text-gray-500">No transactions yet.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($recent as $t): ?>
                <tr class="table-row-hover">
                  <td class="py-3 px-4">
                    <span class="badge badge-available"><?= htmlspecialchars($t['action_type']) ?></span>
                  </td>
                  <td class="py-3 px-4 text-gray-900 font-medium"><?= htmlspecialchars($t['item_name'] ?? '-') ?></td>
                  <td class="py-3 px-4 text-gray-600"><?= (int) $t['quantity'] ?></td>
                  <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($t['action_date']) ?></td>
                  <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($t['username'] ?? '-') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
