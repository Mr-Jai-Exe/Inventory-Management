<div class="max-w-2xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Receive Items</h1>
      <p class="text-gray-600">Add new items to your inventory.</p>
    </div>
    <a href="/inventory" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Inventory
    </a>
  </div>

  <div class="card">
    <div class="p-6">
      <form method="POST" action="/receive" id="receiveForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        
        <div class="form-section">
          <div class="form-section-header">
            <i class="bi bi-box text-indigo-500"></i>
            <h3 class="form-section-title">Item Details</h3>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
              <label class="form-label" for="receive-name">Item Name</label>
              <input id="receive-name" name="name" type="text" required placeholder="e.g. Dell Latitude 5430" class="form-input" autocomplete="off">
            </div>
            
            <div class="space-y-2">
              <label class="form-label" for="receive-category">Category</label>
              <select id="receive-category" name="category_id" required class="form-select" onchange="toggleSerialFields()">
                <option value="">Select category</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int) $cat['category_id'] ?>" data-type="<?= htmlspecialchars($cat['item_type']) ?>">
                    <?= htmlspecialchars($cat['category_name']) ?> (<?= htmlspecialchars($cat['item_type']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="space-y-2">
              <label class="form-label" for="receive-quantity">Quantity</label>
              <input id="receive-quantity" name="quantity" type="number" value="1" min="1" class="form-input" autocomplete="off" onchange="generateSerialInputs()">
            </div>
            
            <div class="space-y-2">
              <label class="form-label" for="receive-acquisition-date">Acquisition Date</label>
              <input id="receive-acquisition-date" name="acquisition_date" type="date" value="<?= date('Y-m-d') ?>" class="form-input" autocomplete="off">
            </div>
          </div>
        </div>

        <div id="serialGroup" class="form-section mt-6">
          <div class="form-section-header">
            <i class="bi bi-hash text-indigo-500"></i>
            <h3 class="form-section-title">Serial Numbers</h3>
          </div>
          <div id="serialInputs" class="space-y-3">
            <?php $qty = max(1, (int) ($_POST['quantity'] ?? 1)); ?>
            <?php for ($i = 1; $i <= $qty; $i++): ?>
              <input id="receive-serial-<?= $i ?>" name="serial_<?= $i ?>" type="text" 
                     required
                     placeholder="Serial number <?= $i ?>" 
                     class="form-input text-uppercase" autocomplete="off">
            <?php endfor; ?>
          </div>
          <p class="text-xs text-gray-500 mt-2">For fixed assets, enter one serial number per unit. For consumables, serial is not applicable.</p>
        </div>

        <div class="form-section mt-6">
          <div class="form-section-header">
            <i class="bi bi-sliders text-indigo-500"></i>
            <h3 class="form-section-title">Additional Details</h3>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
              <label class="form-label" for="receive-condition">Condition</label>
              <select id="receive-condition" name="item_condition" class="form-select" autocomplete="off">
                <option value="Good">Good</option>
                <option value="Repaired">Repaired</option>
                <option value="Under Review">Under Review</option>
              </select>
            </div>
            <div class="space-y-2">
              <label class="form-label" for="receive-description">Description</label>
              <textarea id="receive-description" name="description" rows="3" placeholder="Optional description..." class="form-input" autocomplete="off"></textarea>
            </div>
          </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100">
          <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all w-full">
            Receive Items
          </button>
        </div>
      </form>
    </div>
  </div>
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
  if (type === 'Consumable') {
    serialGroup.style.display = 'none';
  } else {
    serialGroup.style.display = 'block';
    generateSerialInputs();
  }
}

function generateSerialInputs() {
  const type = categoryItemType();
  const container = document.getElementById('serialInputs');
  container.innerHTML = '';
  if (type === 'Fixed Asset') {
    const qty = parseInt(document.getElementById('receive-quantity').value) || 1;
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
