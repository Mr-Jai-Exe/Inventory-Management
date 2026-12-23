<h2 style="margin-top:0;">Categories</h2>
<form method="POST" action="/category" style="max-width:460px; margin-bottom:14px;">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <label>Item type</label>
  <select name="item_type">
    <option value="Fixed Asset">Fixed Asset</option>
    <option value="Consumable">Consumable</option>
    <option value="Others">Others</option>
  </select>
  <label style="margin-top:8px;">Category name</label>
  <input name="category_name" required placeholder="e.g. Laptop">
  <label style="margin-top:8px;">Min threshold</label>
  <input name="min_threshold" type="number" value="0" min="0">
  <button class="btn" type="submit" style="margin-top:8px;">Add category</button>
</form>
<table>
  <thead>
    <tr><th>#</th><th>Type</th><th>Category</th><th>Min threshold</th></tr>
  </thead>
  <tbody>
    <?php foreach ($categories as $c): ?>
      <tr>
        <td><?= (int) $c['category_id'] ?></td>
        <td><?= htmlspecialchars($c['item_type']) ?></td>
        <td><?= htmlspecialchars($c['category_name']) ?></td>
        <td><?= (int) $c['min_threshold'] ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($categories)): ?>
      <tr><td colspan="4">No categories.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
