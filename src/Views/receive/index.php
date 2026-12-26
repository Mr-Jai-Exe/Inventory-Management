<div class="max-w-2xl mx-auto">
  <div class="page-head">
    <div>
      <div class="eyebrow">Inbound</div>
      <h1 class="page-title">Receive Stock</h1>
      <p class="page-lede">Record new units into the store. Fixed assets are serialised one per unit; consumables are counted by quantity.</p>
    </div>
    <div class="page-actions">
      <a href="/inventory" class="btn-ghost"><i class="bi bi-arrow-left"></i> Stock items</a>
    </div>
  </div>

  <form method="POST" action="/receive" id="receiveForm">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <?php if (!empty($restockItem)): ?>
      <div class="alert alert-success" style="margin-bottom:16px;">
        <i class="bi bi-arrow-repeat"></i>
        <div>Restocking <strong><?= htmlspecialchars($restockItem['name']) ?></strong> — receiving adds to the existing line instead of creating a duplicate.</div>
      </div>
    <?php endif; ?>

    <div class="card" style="padding:20px; margin-bottom:16px;">
      <h2 class="card-title" style="margin-bottom:14px;">Item details</h2>
      <div class="grid cols-2 gap-4">
        <div>
          <label class="form-label" for="receive-name">Item name <span class="req">*</span></label>
          <input id="receive-name" name="name" type="text" required placeholder="e.g. Dell Latitude 5430" class="form-input" autocomplete="off"
                 value="<?= htmlspecialchars($restockItem['name'] ?? '') ?>">
        </div>
        <div>
          <label class="form-label" for="receive-category">Category <span class="req">*</span></label>
          <select id="receive-category" name="category_id" required class="form-select" onchange="toggleSerialFields()">
            <option value="">Select a category</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['category_id'] ?>" data-type="<?= htmlspecialchars($cat['item_type']) ?>"
                <?= !empty($restockItem) && (int) $restockItem['category_id'] === (int) $cat['category_id'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($cat['category_name']) ?> — <?= htmlspecialchars($cat['item_type']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="form-label" for="receive-quantity">Quantity</label>
          <input id="receive-quantity" name="quantity" type="number" value="1" min="1" class="form-input" autocomplete="off" onchange="generateSerialInputs()">
        </div>
        <div>
          <label class="form-label" for="receive-acquisition-date">Acquisition date</label>
          <input id="receive-acquisition-date" name="acquisition_date" type="date" value="<?= date('Y-m-d') ?>" class="form-input" autocomplete="off">
        </div>
      </div>
    </div>

    <div id="serialGroup" class="card" style="padding:20px; margin-bottom:16px;">
      <h2 class="card-title" style="margin-bottom:4px;">Serial numbers</h2>
      <p class="form-hint" style="margin:0 0 12px;">One serial per unit for fixed assets; optional for other types.</p>
      <div id="serialInputs" class="stack-sm">
        <?php $qty = max(1, (int) ($_POST['quantity'] ?? 1)); ?>
        <?php for ($i = 1; $i <= $qty; $i++): ?>
          <input id="receive-serial-<?= $i ?>" name="serial_<?= $i ?>" type="text"
                 required
                 placeholder="Serial number <?= $i ?>"
                 class="form-input text-uppercase" autocomplete="off">
        <?php endfor; ?>
      </div>
    </div>

    <div class="card" style="padding:20px; margin-bottom:20px;">
      <h2 class="card-title" style="margin-bottom:14px;">Condition &amp; notes</h2>
      <div class="grid cols-2 gap-4">
        <div id="conditionGroup">
          <label class="form-label" for="receive-condition">Condition</label>
          <select id="receive-condition" name="item_condition" class="form-select" autocomplete="off">
            <option value="Good">Good</option>
            <option value="Repaired">Repaired</option>
            <option value="Under Review">Under review</option>
          </select>
          <p class="form-hint">Tracked for fixed assets only.</p>
        </div>
        <div>
          <label class="form-label" for="receive-description">Description</label>
          <textarea id="receive-description" name="description" rows="3" placeholder="Optional — model, supplier, remarks" class="form-input" autocomplete="off"></textarea>
        </div>
      </div>
    </div>

    <div class="flex gap-2">
      <button type="submit" class="btn-primary" style="flex:1; padding:9px 16px;"><i class="bi bi-box-arrow-in-down"></i> Receive into store</button>
      <a href="/inventory" class="btn-ghost" style="padding:9px 16px;">Cancel</a>
    </div>
  </form>
</div>

<script>
function categoryItemType() {
  const sel = document.getElementById('receive-category');
  const opt = sel.options[sel.selectedIndex];
  return opt ? opt.getAttribute('data-type') : '';
}

function toggleSerialFields() {
  const type = categoryItemType();
  const serialGroup = document.getElementById('serialGroup');
  const conditionGroup = document.getElementById('conditionGroup');
  if (type === 'Consumable') {
    serialGroup.style.display = 'none';
    conditionGroup.style.display = 'none';
  } else {
    serialGroup.style.display = 'block';
    generateSerialInputs();
    // Condition applies to fixed assets only.
    conditionGroup.style.display = (type === 'Fixed Asset') ? 'block' : 'none';
  }
}

function generateSerialInputs() {
  const type = categoryItemType();
  const container = document.getElementById('serialInputs');
  container.innerHTML = '';
  if (type === 'Fixed Asset') {
    const qty = parseInt(document.getElementById('receive-quantity').value, 10) || 1;
    for (let i = 1; i <= qty; i++) {
      const input = document.createElement('input');
      input.id = 'receive-serial-' + i;
      input.name = 'serial_' + i;
      input.placeholder = 'Serial number ' + i;
      input.required = true;
      input.className = 'form-input text-uppercase';
      input.autocomplete = 'off';
      container.appendChild(input);
    }
  } else {
    const input = document.createElement('input');
    input.id = 'receive-serial-1';
    input.name = 'serial_1';
    input.placeholder = 'Serial number (optional)';
    input.required = false;
    input.className = 'form-input text-uppercase';
    input.autocomplete = 'off';
    container.appendChild(input);
  }
}

document.getElementById('receive-quantity').addEventListener('change', generateSerialInputs);

// Initialize
toggleSerialFields();
</script>
