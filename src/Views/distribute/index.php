<div class="max-w-lg mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Distribute Item</h1>
      <p class="text-gray-600">Assign inventory units to a department and room.</p>
    </div>
    <a href="/inventory" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">
      <i class="bi bi-arrow-left"></i> Back to Inventory
    </a>
  </div>

  <div class="card">
    <div class="p-6">
      <form method="POST" action="/distribute">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        <input type="hidden" name="inv_id" value="<?= (int) $item['inv_id'] ?>">

        <div class="space-y-2">
          <label class="form-label">Item</label>
          <input value="<?= htmlspecialchars($item['name']) ?> (<?= htmlspecialchars($item['item_type']) ?>)" readonly class="form-input bg-gray-50">
        </div>

        <div class="space-y-2">
          <label class="form-label">Available Quantity</label>
          <input value="<?= (int) $item['quantity'] ?>" readonly class="form-input bg-gray-50">
        </div>

        <div class="space-y-2">
          <label class="form-label">Department <span class="text-red-500">*</span></label>
          <select name="department_id" required class="form-select">
            <option value="">Select department</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="space-y-2">
          <label class="form-label">Room <span class="text-red-500">*</span></label>
          <select name="room_id" required class="form-select">
            <option value="">Select room</option>
            <?php foreach ($rooms as $r): ?>
              <option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?> (Floor <?= (int) $r['floor'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="space-y-2">
          <label class="form-label">Quantity to Distribute</label>
          <input name="quantity" type="number" value="1" min="1" max="<?= (int) $item['quantity'] ?>" required class="form-input">
        </div>

        <?php if ($item['item_type'] === 'Fixed Asset'): ?>
          <div class="space-y-2">
            <label class="form-label">Serial Number(s)</label>
            <input name="serial_number" type="text" required placeholder="Comma-separated serials (one per unit)" class="form-input text-uppercase">
            <p class="text-xs text-gray-500">Enter one serial per unit, separated by commas.</p>
          </div>
        <?php endif; ?>

        <div class="space-y-2">
          <label class="form-label">Date Assigned</label>
          <input name="date_assigned" type="date" value="<?= date('Y-m-d') ?>" required class="form-input">
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 flex gap-3">
          <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-sm font-medium shadow-md shadow-indigo-200 hover:shadow-indigo-300 transition-all flex-1">
            Distribute Item
          </button>
          <a href="/inventory" class="btn-ghost px-6 py-2.5 rounded-lg text-sm font-medium transition-all flex-1 text-center">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
