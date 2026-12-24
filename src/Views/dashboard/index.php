<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="animate-fade-in">
  <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Dashboard</h1>
      <p class="text-gray-600">Overview of your inventory health and recent activity.</p>
    </div>
    <div class="flex items-center gap-3">
      <a href="/receive" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all flex items-center gap-2">
        <i class="bi bi-box-arrow-in-right"></i> Receive Item
      </a>
      <a href="/distribute" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
        <i class="bi bi-box-arrow-right"></i> Distribute
      </a>
    </div>
  </div>

  <!-- Stat Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card">
      <div class="absolute top-0 right-0 p-4 opacity-10">
        <i class="bi bi-box-seam text-6xl text-indigo-100"></i>
      </div>
      <div class="relative z-10 flex items-center justify-between">
        <div>
          <p class="stat-label">Fixed Assets</p>
          <p class="stat-value"><?= (int) $fixed ?></p>
        </div>
        <div class="stat-icon stat-icon-blue">
          <i class="bi bi-box-seam"></i>
        </div>
      </div>
      <a href="/inventory?type=Fixed Asset" class="mt-4 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
        View assets <i class="bi bi-arrow-right mt-0.5"></i>
      </a>
    </div>
    <div class="stat-card">
      <div class="absolute top-0 right-0 p-4 opacity-10">
        <i class="bi bi-box text-6xl text-green-100"></i>
      </div>
      <div class="relative z-10 flex items-center justify-between">
        <div>
          <p class="stat-label">Consumables</p>
          <p class="stat-value"><?= (int) $consumable ?></p>
        </div>
        <div class="stat-icon stat-icon-green">
          <i class="bi bi-box"></i>
        </div>
      </div>
      <a href="/inventory?type=Consumable" class="mt-4 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
        View consumables <i class="bi bi-arrow-right mt-0.5"></i>
      </a>
    </div>
    <div class="stat-card">
      <div class="absolute top-0 right-0 p-4 opacity-10">
        <i class="bi bi-person-check text-6xl text-yellow-100"></i>
      </div>
      <div class="relative z-10 flex items-center justify-between">
        <div>
          <p class="stat-label">Assigned Assets</p>
          <p class="stat-value"><?= (int) $assigned ?></p>
        </div>
        <div class="stat-icon stat-icon-yellow">
          <i class="bi bi-person-check"></i>
        </div>
      </div>
      <a href="/manage" class="mt-4 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
        Manage <i class="bi bi-arrow-right mt-0.5"></i>
      </a>
    </div>
    <div class="stat-card">
      <div class="absolute top-0 right-0 p-4 opacity-10">
        <i class="bi bi-exclamation-triangle text-6xl text-red-100"></i>
      </div>
      <div class="relative z-10 flex items-center justify-between">
        <div>
          <p class="stat-label">Low Stock Alerts</p>
          <p class="stat-value"><?= count($lowStock) ?></p>
        </div>
        <div class="stat-icon stat-icon-red">
          <i class="bi bi-exclamation-triangle"></i>
        </div>
      </div>
      <a href="/inventory?type=Consumable" class="mt-4 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
        Review <i class="bi bi-arrow-right mt-0.5"></i>
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Low Stock Panel -->
    <div class="lg:col-span-1">
      <div class="card">
        <div class="card-header">
          <h2 class="font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-exclamation-triangle text-yellow-500"></i> Low Stock Overview
          </h2>
        </div>
        <?php if (empty($lowStock)): ?>
          <div class="empty-state py-8">
            <i class="bi bi-check2-circle text-green-400"></i>
            <p class="text-sm font-medium text-gray-900 mt-2">All stocked up</p>
            <p class="text-xs text-gray-500 mt-1">No consumables below threshold.</p>
          </div>
        <?php else: ?>
          <div class="space-y-3 p-3">
            <?php foreach ($lowStock as $item): ?>
              <div class="p-3 rounded-lg border border-gray-100 bg-gray-50">
                <div class="flex justify-between items-start">
                  <div>
                    <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($item['category_name']) ?></p>
                    <p class="text-xs text-gray-500 mt-0.5"><?= htmlspecialchars($item['name']) ?> &bull; Qty: <span class="font-medium"><?= (int) $item['quantity'] ?></span></p>
                  </div>
                  <span class="badge badge-disbursed">Threshold: <?= (int) $item['min_threshold'] ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="lg:col-span-2">
      <div class="card">
        <div class="card-header flex justify-between items-center">
          <h2 class="font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-clock-history text-indigo-500"></i> Recent Activity
          </h2>
          <a href="/transactions" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">View all</a>
        </div>
        <div class="overflow-hidden">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-gray-100">
                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase">Action</th>
                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase">Item</th>
                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase">Qty</th>
                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase">Date</th>
                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase">User</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <?php if (empty($recent)): ?>
                <tr>
                  <td colspan="5" class="p-8 text-center text-gray-400">
                    <i class="bi bi-inboxes text-2xl mb-2 opacity-30"></i>
                    No recent activity.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($recent as $t): ?>
                  <tr class="table-row-hover group">
                    <td class="py-3 px-4">
                      <span class="badge badge-available text-xs">
                        <?= htmlspecialchars($t['action_type']) ?>
                      </span>
                    </td>
                    <td class="py-3 px-4 text-gray-900 font-medium group-hover:text-indigo-600 transition-colors">
                      <?= htmlspecialchars($t['item_name'] ?? '-') ?>
                    </td>
                    <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= (int) $t['quantity'] ?></td>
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
</div>
