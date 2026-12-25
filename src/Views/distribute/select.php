<div class="max-w-4xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Distribute Items</h1>
      <p class="text-gray-600">Select an in-stock item to assign to a department and room.</p>
    </div>
    <a href="/inventory" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Inventory
    </a>
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50 sticky top-0 z-10">
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">ID</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Item Name</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Type</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Available Qty</th>
            <th class="py-3.5 px-4 text-right text-xs font-semibold text-gray-400 uppercase">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($items as $item): ?>
            <tr class="table-row-hover">
              <td class="py-3.5 px-4 text-gray-600 font-mono text-sm">#<?= (int) $item['inv_id'] ?></td>
              <td class="py-3.5 px-4 text-gray-900 font-medium"><?= htmlspecialchars($item['name']) ?></td>
              <td class="py-3.5 px-4">
                <span class="badge badge-assigned text-xs uppercase tracking-tighter">
                  <?= htmlspecialchars($item['item_type']) ?>
                </span>
              </td>
              <td class="py-3.5 px-4 text-gray-900 font-medium font-mono"><?= (int) $item['quantity'] ?></td>
              <td class="py-3.5 px-4 text-right">
                <a href="/distribute?inv_id=<?= (int) $item['inv_id'] ?>" class="btn-ghost px-3.5 py-1.5 rounded-xl text-xs font-medium transition-all border border-indigo-100 text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200">
                  <i class="bi bi-box-arrow-right"></i> Distribute
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="5" class="p-12 text-center text-gray-500">
                <i class="bi bi-box-seam text-4xl mb-3 opacity-20"></i>
                <p class="text-sm font-medium text-gray-900">No in-stock items to distribute.</p>
                <p class="text-xs text-gray-500 mt-1">Receive items first, then come back here.</p>
                <a href="/receive" class="mt-3 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
                  Receive an item <i class="bi bi-arrow-right mt-0.5"></i>
                </a>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>