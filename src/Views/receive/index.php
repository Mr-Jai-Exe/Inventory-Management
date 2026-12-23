<h2 style="margin-top:0;">Receive Items</h2>
<form method="POST" action="/receive" style="max-width:560px;">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <label>Item name</label>
  <input name="name" required>
  <label>Category</label>
  <select name="category_id" required>
    <option value="">Select category</option>
    <?php foreach ($categories as $cat): ?>
      <option value="<?= (int) $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?> (<?= htmlspecialchars($cat['item_type']) ?>)</option>
    <?php endforeach; ?>
  </select>
  <label>Quantity</label>
  <input name="quantity" type="number" value="1" min="1">
  <label>Serial number</label>
  <input name="serial_number" placeholder="Optional">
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
<p class="small" style="margin-top:12px;">Bulk import (.xlsx / .csv) templates available from the reference project's <code>receive/templates/</code>.</p>
