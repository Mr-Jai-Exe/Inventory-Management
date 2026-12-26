<div class="max-w-xl mx-auto">
  <div class="page-head">
    <div>
      <div class="eyebrow">Outbound</div>
      <h1 class="page-title">Distribute Stock</h1>
      <p class="page-lede">Assign units from the store to a department and room, signed to the ledger.</p>
    </div>
    <div class="page-actions">
      <a href="/inventory" class="btn-ghost"><i class="bi bi-arrow-left"></i> Stock items</a>
    </div>
  </div>

  <div class="card" style="margin-bottom:16px;">
    <div class="card-header">
      <h2 class="card-title">Item on hand</h2>
      <span class="badge"><?= htmlspecialchars($item['item_type']) ?></span>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px 20px;">
      <div>
        <div style="font-size:15px;font-weight:600;color:var(--ink);"><?= htmlspecialchars($item['name']) ?></div>
        <div class="cell-id" style="margin-top:2px;">item <?= (int) $item['inv_id'] ?></div>
      </div>
      <div style="text-align:right;">
        <div class="cell-muted" style="font-family:'IBM Plex Mono',monospace;font-size:9.5px;letter-spacing:0.13em;text-transform:uppercase;">Available</div>
        <div class="cell-num" style="font-size:22px;line-height:1.15;"><?= (int) $item['quantity'] ?></div>
      </div>
    </div>
  </div>

  <div class="card" style="padding:20px;">
    <form method="POST" action="/distribute">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="inv_id" value="<?= (int) $item['inv_id'] ?>">

      <div class="space-y-4">
        <div>
          <label class="form-label" for="distribute-department">Department <span class="req">*</span></label>
          <select id="distribute-department" name="department_id" required class="form-select" autocomplete="off">
            <option value="">Select department</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="form-label" for="distribute-room">Room <span class="req">*</span></label>
          <select id="distribute-room" name="room_id" required class="form-select" autocomplete="off">
            <option value="">Select room</option>
            <?php foreach ($rooms as $r): ?>
              <option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?> — floor <?= (int) $r['floor'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="form-label" for="distribute-qty-input">Quantity to distribute</label>
          <input id="distribute-qty-input" name="quantity" type="number" value="1" min="1" max="<?= (int) $item['quantity'] ?>" required class="form-input" autocomplete="off" style="max-width:140px;">
          <p class="form-hint">Up to <?= (int) $item['quantity'] ?> unit<?= (int) $item['quantity'] === 1 ? '' : 's' ?> on hand.</p>
        </div>
        <?php if ($item['item_type'] === 'Fixed Asset'): ?>
          <div>
            <label class="form-label" for="distribute-serial">Serial number(s) <span class="req">*</span></label>
            <input id="distribute-serial" name="serial_number" type="text" required placeholder="SN-001, SN-002, …" class="form-input text-uppercase" autocomplete="off" style="font-family:'IBM Plex Mono',monospace;">
            <p class="form-hint">One serial per unit, separated by commas — the count must match the quantity.</p>
          </div>
        <?php endif; ?>
        <div>
          <label class="form-label" for="distribute-date">Date assigned</label>
          <input id="distribute-date" name="date_assigned" type="date" value="<?= date('Y-m-d') ?>" required class="form-input" autocomplete="off">
        </div>
      </div>

      <hr class="divider">
      <div class="flex gap-2">
        <button type="submit" class="btn-primary" style="flex:1; padding:9px 16px;"><i class="bi bi-box-arrow-up-right"></i> Sign out of store</button>
        <a href="/inventory" class="btn-ghost" style="padding:9px 16px;">Cancel</a>
      </div>
    </form>
  </div>
</div>
