<div class="max-w-2xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Receive Items</h1>
      <p class="text-gray-600">Add new items to inventory.</p>
    </div>
    <a href="/inventory" class="btn-ghost px-4 py-2 rounded-lg text-sm font-medium transition-all">
      <i class="bi bi-arrow-left"></i> Back to Inventory
    </a>
  </div>

  <div class="card">
    <div class="p-6">
      <form method="POST" action="/receive" id="receiveForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Item name -->
          <div class="space-y-2">
            <label class="form-label" for="receive-name">Item Name</label>
            <input id="receive-name" name="name" type="text" required placeholder="e.g. Dell Latitude 5430" class="form-input" autocomplete="off">
          </div>
          
          <!-- Category -->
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
          
          <!-- Quantity -->
          <div class="space-y-2">
            <label class="form-label" for="receive-quantity">Quantity</label>
            <input id="receive-quantity" name="quantity" type="number" value="1" min="1" id="quantity" class="form-input" autocomplete="off" onchange="generateSerialInputs()">
          </div>
          
          <!-- Acquisition date -->
          <div class="space-y-2">
            <label class="form-label" for="receive-acquisition-date">Acquisition Date</label>
            <input id="receive-acquisition-date" name="acquisition_date" type="date" value="<?= date('Y-m-d') ?>" class="form-input" autocomplete="off">
          </div>
        </div>

        <!-- Serial number group -->
        <div id="serialGroup" class="mt-6 space-y-2">
          <label class="form-label" for="receive-serial-1">Serial Number(s)</label>
          <div id="serialInputs" class="space-y-2">
            <input id="receive-serial-1" name="serial_1" type="text" placeholder="Serial number 1" class="form-input text-uppercase" autocomplete="off">
          </div>
          <p class="text-xs text-gray-500">For fixed assets, enter one serial number per unit. For consumables, serial is not applicable.</p>
        </div>

        <!-- Condition -->
        <div class="mt-6 space-y-2">
          <label class="form-label" for="receive-condition">Condition</label>
          <select id="receive-condition" name="item_condition" class="form-select" autocomplete="off">
            <option value="Good">Good</option>
            <option value="Repaired">Repaired</option>
            <option value="Under Review">Under Review</option>
          </select>
        </div>

        <!-- Description -->
        <div class="mt-6 space-y-2">
          <label class="form-label" for="receive-description">Description</label>
          <textarea id="receive-description" name="description" rows="3" placeholder="Optional description" class="form-input" autocomplete="off"></textarea>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100">
          <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-sm font-medium shadow-md shadow-indigo-200 hover:shadow-indigo-300 transition-all">
            Receive Items
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const categorySelect = document.getElementById('receive-category');
const serialGroup = document.getElementById('serialGroup');
const serialInputs = document.getElementById('serialInputs');

function categoryItemType() {
  const sel = document.getElementById('receive-category');
  const opt = sel.options[sel.selectedIndex];
  return opt ? opt.getAttribute('data-type') : '';
}

function toggleSerialFields() {
  const type = categoryItemType();
  if (type === 'Consumable') {
    serialGroup.style.display = 'none';
  } else {
    serialGroup.style.display = 'block';
    generateSerialInputs();
  }
}

function generateSerialInputs() {
  const type = categoryItemType();
  const container = serialInputs;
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
