<div class="max-w-lg mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Distribute Item</h1>
      <p class="text-gray-600">Assign inventory units to a department and room.</p>
    </div>
    <a href="/inventory" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Inventory
    </a>
  </div>

  <div class="card">
    <div class="p-6">
      <form method="POST" action="/distribute">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="inv_id" value="<?= (int) $item['inv_id'] ?>">

        <div class="form-section">
          <div class="form-section-header">
            <i class="bi bi-box text-indigo-500"></i>
            <h3 class="form-section-title">Item Information</h3>
          </div>
          <div class="space-y-3">
            <div>
              <label class="form-label" for="distribute-item">Item Name</label>
              <div class="flex items-center gap-2">
                <input id="distribute-item" name="item_name_display" value="<?= htmlspecialchars($item['name']) ?>" readonly class="form-input bg-gray-50 flex-1" autocomplete="off">
                <span class="badge badge-assigned text-xs uppercase tracking-tighter whitespace-nowrap"><?= htmlspecialchars($item['item_type']) ?></span>
                <span class="text-xs text-gray-500 font-mono whitespace-nowrap">#<?= (int) $item['inv_id'] ?></span>
              </div>
            </div>
            <div>
              <label class="form-label" for="distribute-qty">Available Quantity</label>
              <div class="flex items-center gap-2">
                <input id="distribute-qty" value="<?= (int) $item['quantity'] ?>" readonly class="form-input bg-gray-50 flex-1" autocomplete="off">
                <span class="text-xs text-gray-500">units</span>
              </div>
            </div>
          </div>
        </div>

        <div class="form-section mt-6">
          <div class="form-section-header">
            <i class="bi bi-geo-alt text-indigo-500"></i>
            <h3 class="form-section-title">Assignment Details</h3>
          </div>
          <div class="space-y-4">
            <div>
              <label class="form-label" for="distribute-department">Department <span class="text-red-500">*</span></label>
              <select id="distribute-department" name="department_id" required class="form-select" autocomplete="off">
                <option value="">Select department</option>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="form-label" for="distribute-room">Room <span class="text-red-500">*</span></label>
              <select id="distribute-room" name="room_id" required class="form-select" autocomplete="off">
                <option value="">Select room</option>
                <?php foreach ($rooms as $r): ?>
                  <option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?> (Floor <?= (int) $r['floor'] ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="form-label" for="distribute-qty-input">Quantity to Distribute</label>
              <div class="relative">
                <input id="distribute-qty-input" name="quantity" type="number" value="1" min="1" max="<?= (int) $item['quantity'] ?>" required class="form-input pl-10" autocomplete="off">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">units</div>
              </div>
            </div>
            <?php if ($item['item_type'] === 'Fixed Asset'): ?>
              <div>
                <label class="form-label" for="distribute-serial">Serial Number(s)</label>
                <input id="distribute-serial" name="serial_number" type="text" required placeholder="SN-001, SN-002, ..." class="form-input text-uppercase" autocomplete="off">
                <p class="text-xs text-gray-500 mt-1">Enter one serial per unit, separated by commas.</p>
              </div>
            <?php endif; ?>
            <div>
              <label class="form-label" for="distribute-date">Date Assigned</label>
              <input id="distribute-date" name="date_assigned" type="date" value="<?= date('Y-m-d') ?>" required class="form-input" autocomplete="off">
            </div>
          </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 flex gap-3">
          <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all flex-1">
            Distribute Item
          </button>
          <a href="/inventory" class="btn-ghost px-6 py-3 rounded-xl text-sm font-medium transition-all flex-1 text-center">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
