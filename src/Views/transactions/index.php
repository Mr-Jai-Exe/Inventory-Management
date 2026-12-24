<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-gray-900">Transaction History</h1>
    <p class="text-gray-600">View all inventory actions.</p>
  </div>
  <div class="flex gap-2">
    <a href="/transactions?action_type=Received" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">Received</a>
    <a href="/transactions?action_type=Disbursed" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">Disbursed</a>
    <a href="/transactions?action_type=Reassigned" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">Reassigned</a>
    <a href="/transactions?action_type=Condemned" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">Condemned</a>
    <a href="/transactions/export?action_type=<?= urlencode($type ?? '') ?>" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">
      <i class="bi bi-download"></i> Export CSV
    </a>
  </div>
</div>

<div class="card overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50">
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">ID</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Item</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Serial</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Action</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Qty</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Date</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">User</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Notes</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($transactions as $t): ?>
          <tr class="table-row-hover">
            <td class="py-3 px-4 text-gray-600 font-mono text-sm">#<?= (int) $t['trans_id'] ?></td>
            <td class="py-3 px-4 text-gray-900 font-medium"><?= htmlspecialchars($t['item_name'] ?? '-') ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($t['serial_number'] ?? '-') ?></td>
            <td class="py-3 px-4">
              <span class="badge badge-available"><?= htmlspecialchars($t['action_type']) ?></span>
            </td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= (int) $t['quantity'] ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($t['action_date']) ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($t['username'] ?? '-') ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm max-w-xs truncate"><?= htmlspecialchars($t['notes'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($transactions)): ?>
          <tr>
            <td colspan="8" class="p-8 text-center text-gray-500">
              <i class="bi bi-clock-history text-3xl mb-2 opacity-30"></i>
              <p>No transactions found.</p>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
