<div class="max-w-7xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Condemned Assets</h1>
      <p class="text-gray-600">View assets that have been condemned.</p>
    </div>
    <a href="/manage" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Manage
    </a>
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50 sticky top-0 z-10">
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Asset</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Serial</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Department</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Room</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Date</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Reason</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Permitted By</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($history as $h): ?>
            <tr class="table-row-hover">
              <td class="py-3.5 px-4 text-gray-900 font-medium"><?= htmlspecialchars($h['asset_name'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($h['serial_number'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm"><?= htmlspecialchars($h['department_id'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm"><?= htmlspecialchars($h['room_id'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($h['condemn_date'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm max-w-xs truncate"><?= htmlspecialchars($h['reason'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm"><?= htmlspecialchars($h['permitted_by'] ?? '-') ?></td>
              <td class="py-3.5 px-4">
                <span class="badge badge-available"><?= htmlspecialchars($h['status']) ?></span>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($history)): ?>
            <tr>
              <td colspan="8" class="p-12 text-center text-gray-500">
                <i class="bi bi-trash text-4xl mb-3 opacity-20"></i>
                <p class="text-sm font-medium text-gray-900">No condemned assets.</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
