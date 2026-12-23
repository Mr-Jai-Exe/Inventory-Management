<h2 style="margin-top:0;">Receive Items</h2>
<form method="POST" action="/receive" id="receiveForm" style="max-width:560px;">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <label>Item name</label>
  <input name="name" required>
  <label>Category</label>
  <select name="category_id" id="category" required onchange="toggleSerialFields()">
    <option value="">Select category</option>
    <?php foreach ($categories as $cat): ?>
      <option value="<?= (int) $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?> (<?= htmlspecialchars($cat['item_type']) ?>)</option>
    <?php endforeach; ?>
  </select>
  <label>Quantity</label>
  <input name="quantity" type="number" value="1" min="1" id="quantity" onchange="generateSerialInputs()">
  <div id="serialGroup">
    <label>Serial number(s)</label>
    <div id="serialInputs">
      <input name="serial_1" placeholder="Serial number">
    </div>
    <p class="small">For fixed assets, enter one serial number per unit. For consumables, serial is not applicable.</p>
  </div>
  <label>Acquisition date</label>
  <input name="acquisition_date" type="date" value="<?= date('Y-m-d') ?>">
  <label>Condition</label>
  <select name="item_condition">
    <option value="Good">Good</option>
    <option value="Repaired">Repaired</option>
    <option value="Under Review">Under Review</option>
  </select>
  <label>Description</label>
  <input name="description">
  <button class="btn" type="submit">Receive</button>
</form>
<script>
function categoryItemType() {
  var sel = document.getElementById('category');
  var opt = sel.options[sel.selectedIndex];
  return opt ? opt.text.match(/\((Fixed Asset|Consumable|Others)\)$/) : null;
}
function toggleSerialFields() {
  var type = categoryItemType() ? categoryItemType()[1] : '';
  var group = document.getElementById('serialGroup');
  if (type === 'Consumable') {
    group.style.display = 'none';
  } else {
    group.style.display = 'block';
    generateSerialInputs();
  }
}
function generateSerialInputs() {
  var type = categoryItemType() ? categoryItemType()[1] : '';
  var container = document.getElementById('serialInputs');
  container.innerHTML = '';
  if (type === 'Fixed Asset') {
    var qty = parseInt(document.getElementById('quantity').value) || 1;
    for (var i = 1; i <= qty; i++) {
      var input = document.createElement('input');
      input.name = 'serial_' + i;
      input.placeholder = 'Serial number ' + i;
      input.required = true;
      var label = document.createElement('label');
      label.style.display = 'block';
      label.style.marginTop = '6px';
      label.textContent = 'Serial number ' + i;
      label.appendChild(input);
      container.appendChild(label);
    }
  } else {
    // Others: single optional serial
    var input = document.createElement('input');
    input.name = 'serial_1';
    input.placeholder = 'Serial number (optional)';
    input.required = false;
    var label = document.createElement('label');
    label.style.display = 'block';
    label.textContent = 'Serial number';
    label.appendChild(input);
    container.appendChild(label);
  }
}
toggleSerialFields();
</script>
<p class="small" style="margin-top:12px;">Bulk import (.xlsx / .csv) templates available from the reference project's <code>receive/templates/</code>.</p>
