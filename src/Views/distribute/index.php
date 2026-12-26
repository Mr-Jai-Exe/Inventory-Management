<?php $isAdmin = ($_SESSION['role'] ?? '') === 'admin'; $isFixed = $item['item_type'] === 'Fixed Asset'; ?>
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
        <?php if ($isAdmin): ?><div class="cell-id" style="margin-top:2px;">item <?= (int) $item['inv_id'] ?></div><?php endif; ?>
      </div>
      <div style="text-align:right;">
        <div class="cell-muted" style="font-family:'IBM Plex Mono',monospace;font-size:9.5px;letter-spacing:0.13em;text-transform:uppercase;">Available</div>
        <div class="cell-num" style="font-size:22px;line-height:1.15;"><?= (int) $availableTotal ?></div>
      </div>
    </div>
  </div>

  <div class="card" style="padding:20px;">
    <form method="POST" action="/distribute" id="distributeForm">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="inv_id" value="<?= (int) $item['inv_id'] ?>">

      <div class="stack">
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
          <input id="distribute-qty-input" name="quantity" type="number" value="1" min="1"
                 max="<?= (int) $availableTotal ?>" required
                 class="form-input" autocomplete="off" style="max-width:140px;"
                 <?= $isFixed ? 'oninput="syncUnitSelection()"' : '' ?>>
          <?php if ($isFixed): ?>
            <p class="form-hint">Then pick exactly which units below — tick serials or scan barcodes.</p>
          <?php else: ?>
            <p class="form-hint">Up to <?= (int) $availableTotal ?> unit<?= (int) $availableTotal === 1 ? '' : 's' ?> on hand<?= (int) ($item['units'] ?? 1) > 1 ? ' across ' . (int) $item['units'] . ' stock lines' : '' ?>.</p>
          <?php endif; ?>
        </div>
        <?php if ($isFixed): ?>
          <div>
            <label class="form-label">Units (serial numbers) <span class="req">*</span></label>
            <div class="flex items-center gap-2" style="margin-bottom:8px;">
              <input id="barcodeInput" type="text" placeholder="Scan barcode or type serial, press Enter"
                     class="form-input text-uppercase" autocomplete="off"
                     style="font-family:'IBM Plex Mono',monospace;flex:1;">
              <button type="button" class="btn-ghost" onclick="addBarcode()" style="white-space:nowrap;"><i class="bi bi-upc-scan"></i> Add</button>
            </div>
            <div id="unitError" class="form-hint" style="display:none;color:var(--brick);margin:0 0 8px;"></div>
            <div id="unitList" style="border:1px solid var(--line);border-radius:var(--radius-m);max-height:220px;overflow-y:auto;">
              <?php foreach ($units as $u): ?>
                <label class="unit-row" style="display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid var(--line);cursor:pointer;">
                  <input type="checkbox" name="serials[]" value="<?= htmlspecialchars((string) $u['serial_number']) ?>"
                         class="unit-check" onchange="syncUnitSelection()"
                         style="accent-color:var(--accent);">
                  <span style="font-family:'IBM Plex Mono',monospace;font-size:12.5px;"><?= htmlspecialchars((string) $u['serial_number']) ?></span>
                  <span class="badge" style="margin-left:auto;"><?= htmlspecialchars($u['item_condition']) ?></span>
                </label>
              <?php endforeach; ?>
              <?php if (empty($units)): ?>
                <div style="padding:12px 14px;" class="cell-muted">No available units.</div>
              <?php endif; ?>
            </div>
            <p class="form-hint" id="unitCount">0 of <span id="unitMax"><?= count($units) ?></span> selected.</p>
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

<?php if ($isFixed): ?>
<script>
// Fixed assets: keep the selected serials in lockstep with the quantity.
function selectedCount() {
  return document.querySelectorAll('.unit-check:checked').length;
}

function showUnitError(msg) {
  const el = document.getElementById('unitError');
  el.textContent = msg;
  el.style.display = msg ? 'block' : 'none';
}

function syncUnitSelection() {
  const qty = parseInt(document.getElementById('distribute-qty-input').value, 10) || 0;
  const max = parseInt(document.getElementById('unitMax').textContent, 10) || 0;
  const checks = document.querySelectorAll('.unit-check');
  const selected = selectedCount();
  document.getElementById('unitCount').childNodes[0].nodeValue = selected + ' of ';
  // Nudge the quantity to match the ticked units when they over-select.
  if (selected > max) {
    checks.forEach(c => { if (c.checked) c.checked = false; });
  } else if (selected > 0 && selected !== qty && qty > max) {
    document.getElementById('distribute-qty-input').value = selected;
  }
  showUnitError('');
}

function addBarcode() {
  const input = document.getElementById('barcodeInput');
  const raw = input.value.trim().toUpperCase();
  if (raw === '') return;
  const checks = Array.from(document.querySelectorAll('.unit-check'));
  const match = checks.find(c => c.value.trim().toUpperCase() === raw);
  if (!match) {
    showUnitError('Serial "' + raw + '" is not an available unit of this item.');
    input.select();
    return;
  }
  showUnitError('');
  match.checked = true;
  input.value = '';
  // Set the quantity to the number of ticked units so they always match.
  document.getElementById('distribute-qty-input').value = selectedCount();
  syncUnitSelection();
}

document.getElementById('barcodeInput').addEventListener('keydown', e => {
  if (e.key === 'Enter') { e.preventDefault(); addBarcode(); }
});

// Final guard: serials ticked must equal the quantity submitted.
document.getElementById('distributeForm').addEventListener('submit', e => {
  const qty = parseInt(document.getElementById('distribute-qty-input').value, 10) || 0;
  const selected = selectedCount();
  if (selected !== qty) {
    e.preventDefault();
    showUnitError('Selected ' + selected + ' unit(s) but quantity is ' + qty + ' — they must match.');
  }
});
</script>
<?php endif; ?>
