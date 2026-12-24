<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-gray-900">Disbursed Items</h1>
    <p class="text-gray-600">View assets that have been disbursed.</p>
  </div>
  <a href="/manage" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">
    <i class="bi bi-arrow-left"></i> Back to Manage
  </a>
</div>

<div class="card overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50">
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Asset</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Serial</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Department</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Room</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Disbursed At</th>
          <th class="py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase">Disbursed By</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($history as $h): ?>
          <tr class="table-row-hover">
            <td class="py-3 px-4 text-gray-900 font-medium"><?= htmlspecialchars($h['asset_name'] ?? '-') ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($h['serial_number'] ?? '-') ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($h['department_name'] ?? '-') ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($h['room_name'] ?? '-') ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($h['disbursed_at'] ?? '-') ?></td>
            <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($h['disbursed_by_name'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($history)): ?>
          <tr>
            <td colspan="6" class="p-8 text-center text-gray-500">
              <i class="bi bi-box-arrow-right text-3xl mb-2 opacity-30"></i>
              <p>No disbursed items.</p>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
