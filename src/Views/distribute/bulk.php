<?php
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
// Data for the line builder: item options + available units per fixed asset.
$itemsJs = [];
foreach ($items as $row) {
    $unitsJs = [];
    foreach (($row['unitList'] ?? []) as $u) {
        $unitsJs[] = ['serial' => (string) $u['serial_number'], 'condition' => (string) $u['item_condition']];
    }
    $itemsJs[] = [
        'inv_id' => (int) $row['inv_id'],
        'name' => (string) $row['name'],
        'type' => (string) $row['item_type'],
        'qty' => (int) $row['quantity'],
        'units' => $unitsJs,
    ];
}
?>
<div class="max-w-3xl mx-auto">
  <div class="page-head">
    <div>
      <div class="eyebrow">Outbound</div>
      <h1 class="page-title">Bulk Distribute</h1>
      <p class="page-lede">Sign several items out to one department and room in a single transaction.</p>
    </div>
    <div class="page-actions">
      <a href="/distribute" class="btn-ghost"><i class="bi bi-arrow-left"></i> Single item</a>
    </div>
  </div>

  <?php if (empty($items)): ?>
    <div class="card">
      <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <p class="empty-state-title">Nothing in stock to distribute</p>
        <p class="empty-state-hint"><a href="/receive">Receive stock</a> first, then return here.</p>
      </div>
    </div>
  <?php else: ?>

  <form method="POST" action="/distribute/bulk" id="bulkForm">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <div class="card" style="padding:20px; margin-bottom:16px;">
      <h2 class="card-title" style="margin-bottom:14px;">Destination</h2>
      <div class="grid cols-3 gap-3">
        <div>
          <label class="form-label" for="bulk-department">Department <span class="req">*</span></label>
          <select id="bulk-department" name="department_id" required class="form-select" autocomplete="off">
            <option value="">Select department</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="form-label" for="bulk-room">Room <span class="req">*</span></label>
          <select id="bulk-room" name="room_id" required class="form-select" autocomplete="off">
            <option value="">Select room</option>
            <?php foreach ($rooms as $r): ?>
              <option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?> — floor <?= (int) $r['floor'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="form-label" for="bulk-date">Date assigned</label>
          <input id="bulk-date" name="date_assigned" type="date" value="<?= date('Y-m-d') ?>" required class="form-input" autocomplete="off">
        </div>
      </div>
    </div>

    <div class="card" style="padding:20px; margin-bottom:20px;">
      <div class="card-header" style="padding:0 0 12px;">
        <h2 class="card-title">Items to distribute</h2>
        <button type="button" class="btn-ghost btn-sm" onclick="addLine()"><i class="bi bi-plus-lg"></i> Add line</button>
      </div>

      <div id="bulkLines" class="stack"></div>

      <div id="bulkError" class="form-hint" style="display:none;color:var(--brick);margin-top:10px;"></div>

      <hr class="divider">
      <div class="flex gap-2">
        <button type="submit" class="btn-primary" style="flex:1; padding:9px 16px;"><i class="bi bi-box-arrow-up-right"></i> Sign out all lines</button>
        <a href="/distribute" class="btn-ghost" style="padding:9px 16px;">Cancel</a>
      </div>
    </div>
  </form>

  <?php endif; ?>
</div>

<?php if (!empty($items)): ?>
<script>
// One line = one inventory item (grouped) going to the destination above.
const ITEMS = <?= json_encode($itemsJs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const bulkLines = document.getElementById('bulkLines');
let lineIdx = -1;

function itemByInvId(invId) {
  return ITEMS.find(i => i.inv_id === invId) || null;
}

function bulkError(msg) {
  const el = document.getElementById('bulkError');
  el.textContent = msg || '';
  el.style.display = msg ? 'block' : 'none';
}

function optionLabel(item) {
  return item.name + ' — ' + item.qty + ' available (' + item.type + ')';
}

function itemOptions(selected) {
  let html = '<option value="">Select item…</option>';
  ITEMS.forEach(i => {
    const sel = (selected !== null && i.inv_id === selected) ? ' selected' : '';
    html += '<option value="' + i.inv_id + '"' + sel + '>' + esc(optionLabel(i)) + '</option>';
  });
  return html;
}

function esc(s) {
  return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

function addLine() {
  lineIdx += 1;
  const i = lineIdx;
  const wrap = document.createElement('div');
  wrap.className = 'bulk-line';
  wrap.dataset.idx = i;
  wrap.style.border = '1px solid var(--line)';
  wrap.style.borderRadius = 'var(--radius-m)';
  wrap.style.padding = '14px 16px';
  wrap.innerHTML =
    '<div class="grid cols-12 gap-2 items-end">' +
      '<div class="col-6">' +
        '<label class="form-label">Item</label>' +
        '<select name="line[' + i + '][inv_id]" required class="form-select" onchange="renderUnits(' + i + ')">' + itemOptions(null) + '</select>' +
      '</div>' +
      '<div class="col-2">' +
        '<label class="form-label">Qty</label>' +
        '<input type="number" name="line[' + i + '][qty]" value="1" min="1" max="1" required class="form-input" autocomplete="off" oninput="syncLineQty(' + i + ')">' +
      '</div>' +
      '<div class="col-4 flex justify-end">' +
        '<button type="button" class="btn-ghost btn-sm" onclick="removeLine(this)"><i class="bi bi-x-lg"></i> Remove</button>' +
      '</div>' +
    '</div>' +
    '<div class="units-box" data-units="' + i + '" style="margin-top:10px;"></div>';
  bulkLines.appendChild(wrap);
  bulkError('');
}

function removeLine(btn) {
  const line = btn.closest('.bulk-line');
  if (bulkLines.querySelectorAll('.bulk-line').length <= 1) {
    bulkError('At least one line is required.');
    return;
  }
  line.remove();
  bulkError('');
}

function renderUnits(i) {
  const line = bulkLines.querySelector('.bulk-line[data-idx="' + i + '"]');
  if (!line) return;
  const select = line.querySelector('select');
  const box = line.querySelector('.units-box');
  const item = itemByInvId(parseInt(select.value, 10));
  const qtyInput = line.querySelector('input[type=number]');
  if (!item) {
    box.innerHTML = '';
    qtyInput.max = 1;
    return;
  }
  qtyInput.max = item.qty;
  if (item.type === 'Fixed Asset') {
    let rows = item.units.map(u =>
      '<label style="display:flex;align-items:center;gap:10px;padding:8px 12px;border-bottom:1px solid var(--line);cursor:pointer;">' +
        '<input type="checkbox" name="line[' + i + '][serials][]" value="' + esc(u.serial) + '" class="unit-check" onchange="syncLineQty(' + i + ')" style="accent-color:var(--accent);">' +
        '<span style="font-family:\'IBM Plex Mono\',monospace;font-size:12.5px;">' + esc(u.serial) + '</span>' +
        '<span class="badge" style="margin-left:auto;">' + esc(u.condition) + '</span>' +
      '</label>'
    ).join('');
    if (item.units.length === 0) rows = '<div style="padding:10px 12px;" class="cell-muted">No available units.</div>';
    box.innerHTML =
      '<label class="form-label" style="margin-bottom:6px;">Units — tick or scan</label>' +
      '<div class="flex items-center gap-2" style="margin-bottom:8px;">' +
        '<input type="text" class="form-input text-uppercase barcode" placeholder="Scan barcode, press Enter" ' +
          'autocomplete="off" style="font-family:\'IBM Plex Mono\',monospace;flex:1;" ' +
          'onkeydown="if(event.key===\'Enter\'){event.preventDefault();addBarcode(' + i + ');}" >' +
        '<button type="button" class="btn-ghost btn-sm" onclick="addBarcode(' + i + ')"><i class="bi bi-upc-scan"></i> Add</button>' +
      '</div>' +
      '<div style="border:1px solid var(--line);border-radius:var(--radius-m);max-height:200px;overflow-y:auto;">' + rows + '</div>' +
      '<p class="form-hint" style="margin:6px 0 0;"><span class="sel-count">0</span> of ' + item.units.length + ' selected.</p>';
  } else {
    box.innerHTML = '<p class="form-hint" style="margin:4px 0 0;">' + item.type + ' — no unit selection needed.</p>';
  }
}

function selectedLineUnits(i) {
  const line = bulkLines.querySelector('.bulk-line[data-idx="' + i + '"]');
  if (!line) return 0;
  return line.querySelectorAll('.unit-check:checked').length;
}

// Keep qty and ticked units in lockstep: ticking sets qty, typing qty is
// validated on submit.
function syncLineQty(i) {
  const line = bulkLines.querySelector('.bulk-line[data-idx="' + i + '"]');
  if (!line) return;
  const item = itemByInvId(parseInt(line.querySelector('select').value, 10));
  if (!item || item.type !== 'Fixed Asset') return;
  const qtyInput = line.querySelector('input[type=number]');
  const sel = selectedLineUnits(i);
  const count = line.querySelector('.sel-count');
  if (count) count.textContent = sel;
  if (sel > 0) qtyInput.value = sel;
  bulkError('');
}

function addBarcode(i) {
  const line = bulkLines.querySelector('.bulk-line[data-idx="' + i + '"]');
  if (!line) return;
  const input = line.querySelector('.barcode');
  const raw = input.value.trim().toUpperCase();
  if (raw === '') return;
  const match = Array.from(line.querySelectorAll('.unit-check'))
    .find(c => c.value.trim().toUpperCase() === raw);
  if (!match) {
    bulkError('Serial "' + raw + '" is not an available unit of this item.');
    input.select();
    return;
  }
  bulkError('');
  match.checked = true;
  input.value = '';
  syncLineQty(i);
}

// Final validation before submit: every line must be complete and feasible.
document.getElementById('bulkForm').addEventListener('submit', e => {
  if (!document.getElementById('bulk-department').value) {
    e.preventDefault();
    bulkError('Choose a department first.');
    return;
  }
  const lines = bulkLines.querySelectorAll('.bulk-line');
  for (const line of lines) {
    const i = line.dataset.idx;
    const item = itemByInvId(parseInt(line.querySelector('select').value, 10));
    if (!item) { e.preventDefault(); bulkError('Every line needs an item.'); return; }
    const qty = parseInt(line.querySelector('input[type=number]').value, 10) || 0;
    if (qty < 1) { e.preventDefault(); bulkError('Line "' + item.name + '": quantity must be at least 1.'); return; }
    if (item.type === 'Fixed Asset') {
      const sel = selectedLineUnits(i);
      if (sel !== qty) {
        e.preventDefault();
        bulkError('Line "' + item.name + '": selected ' + sel + ' unit(s) but quantity is ' + qty + ' — they must match.');
        return;
      }
    } else if (qty > item.qty) {
      e.preventDefault();
      bulkError('Line "' + item.name + '": only ' + item.qty + ' available.');
      return;
    }
  }
});

// Start with one empty line.
addLine();
</script>
<?php endif; ?>
