<h2 style="margin-top:0;">Inventory</h2>
<div style="display:flex; gap:8px; align-items:flex-end; margin-bottom:10px; flex-wrap:wrap;">
  <a href="/inventory?type=Fixed Asset" class="btn btn-ghost <?= $type === 'Fixed Asset' ? '' : '' ?>">Fixed Assets</a>
  <a href="/inventory?type=Consumable" class="btn btn-ghost">Consumables</a>
  <a href="/inventory" class="btn btn-ghost">All</a>
  <a href="/inventory/export?type=<?= urlencode($type ?? '') ?>" class="btn btn-ghost">Export CSV</a>
  <form method="GET" action="/inventory" style="margin:0; display:flex; gap:6px; align-items:flex-end;">
    <input name="search" placeholder="Search name / serial" value="<?= htmlspecialchars($search ?? '') ?>">
    <button class="btn" style="padding:7px 10px;">Search</button>
  </form>
  <?php if ($_SESSION['role'] ?? '' === 'admin'): ?>
    <a href="/receive" class="btn">+ Receive Item</a>
  <?php endif; ?>
</div>
<table>
  <thead>
    <tr><th>Inv ID</th><th>Name</th><th>Category</th><th>Type</th><th>Qty</th><th>Serial</th><th>Acquired</th><th>Condition</th><th>Description</th><th>Action</th></tr>
  </thead>
  <tbody>
    <?php foreach ($items as $item): ?>
      <tr>
        <td><?= (int) $item['inv_id'] ?></td>
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td><?= htmlspecialchars($item['category_name']) ?></td>
        <td><?= htmlspecialchars($item['item_type']) ?></td>
        <td><?= (int) $item['quantity'] ?></td>
        <td><?= htmlspecialchars($item['serial_number'] ?? '-') === '' || $item['serial_number'] === null ? 'N/A' : htmlspecialchars($item['serial_number']) ?></td>
        <td><?= htmlspecialchars($item['acquisition_date']) ?></td>
        <td><?= htmlspecialchars($item['item_condition']) ?></td>
        <td class="small"><?= htmlspecialchars($item['description'] ?? '-') ?></td>
        <td>
          <?php if ((int) $item['quantity'] > 0): ?>
            <a href="/distribute?inv_id=<?= (int) $item['inv_id'] ?>" class="btn btn-ghost" style="padding:4px 8px; font-size:.8rem;">Distribute</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($items)): ?>
      <tr><td colspan="10">No inventory items.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
