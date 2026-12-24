<div class="max-w-7xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Transaction History</h1>
      <p class="text-gray-600">View all inventory actions and audit trail.</p>
    </div>
    <div class="flex gap-2 flex-wrap">
      <a href="/transactions" class="btn-ghost px-4 py-2 rounded-xl text-sm font-medium transition-all border border-transparent <?php echo ($type ?? '') === '' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : ''; ?>">All</a>
      <a href="/transactions?action_type=Received" class="btn-ghost px-4 py-2 rounded-xl text-sm font-medium transition-all border border-transparent <?php echo ($type ?? '') === 'Received' ? 'bg-green-50 text-green-600 border-green-100' : ''; ?>">Received</a>
      <a href="/transactions?action_type=Disbursed" class="btn-ghost px-4 py-2 rounded-xl text-sm font-medium transition-all border border-transparent <?php echo ($type ?? '') === 'Disbursed' ? 'bg-red-50 text-red-600 border-red-100' : ''; ?>">Disbursed</a>
      <a href="/transactions?action_type=Reassigned" class="btn-ghost px-4 py-2 rounded-xl text-sm font-medium transition-all border border-transparent <?php echo ($type ?? '') === 'Reassigned' ? 'bg-yellow-50 text-yellow-600 border-yellow-100' : ''; ?>">Reassigned</a>
      <a href="/transactions?action_type=Condemned" class="btn-ghost px-4 py-2 rounded-xl text-sm font-medium transition-all border border-transparent <?php echo ($type ?? '') === 'Condemned' ? 'bg-purple-50 text-purple-600 border-purple-100' : ''; ?>">Condemned</a>
      <a href="/transactions/export?action_type=<?= urlencode($type ?? '') ?>" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
        <i class="bi bi-download"></i> Export CSV
      </a>
    </div>
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50 sticky top-0 z-10">
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">ID</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Item</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Serial</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Action</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Qty</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Date</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">User</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Notes</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($transactions as $t): ?>
            <tr class="table-row-hover">
              <td class="py-3 px-4 text-gray-600 font-mono text-sm">#<?= (int) $t['trans_id'] ?></td>
              <td class="py-3 px-4 text-gray-900 font-medium"><?= htmlspecialchars($t['item_name'] ?? '-') ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($t['serial_number'] ?? '-') ?></td>
              <td class="py-3 px-4">
                <span class="badge badge-available text-xs uppercase tracking-tighter">
                  <?= htmlspecialchars($t['action_type']) ?>
                </span>
              </td>
              <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= (int) $t['quantity'] ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($t['action_date']) ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($t['username'] ?? '-') ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm max-w-xs truncate"><?= htmlspecialchars($t['notes'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($transactions)): ?>
            <tr>
              <td colspan="8" class="p-12 text-center text-gray-500">
                <i class="bi bi-clock-history text-4xl mb-3 opacity-20"></i>
                <p class="text-sm font-medium text-gray-900">No transactions found.</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
