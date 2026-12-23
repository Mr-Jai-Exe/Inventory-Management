<h2 style="margin-top:0;">Dashboard</h2>
<div class="grid">
  <div class="card">
    <h4>Fixed Assets</h4>
    <div class="big"><?= (int) $fixed ?></div>
  </div>
  <div class="card">
    <h4>Consumables (qty)</h4>
    <div class="big"><?= (int) $consumable ?></div>
  </div>
  <div class="card">
    <h4>Assigned Assets</h4>
    <div class="big"><?= (int) $assigned ?></div>
  </div>
  <div class="card">
    <h4>Low Stock</h4>
    <div class="big"><?= count($lowStock) ?></div>
  </div>
</div>

<div style="display:flex; gap:16px; margin-top:16px;">
  <div style="flex:1;">
    <h3>Low Stock Overview</h3>
    <ul class="list">
      <?php if (empty($lowStock)): ?>
        <li>No low stock categories.</li>
      <?php else: ?>
        <?php foreach ($lowStock as $item): ?>
          <li><?= htmlspecialchars($item['category_name']) ?> &mdash; <?= htmlspecialchars($item['name']) ?>: <?= (int) $item['quantity'] ?> (threshold <?= (int) $item['min_threshold'] ?>)</li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>
  <div style="flex:1;">
    <h3>Recent Transactions</h3>
    <ul class="list">
      <?php if (empty($recent)): ?>
        <li>No transactions yet.</li>
      <?php else: ?>
        <?php foreach ($recent as $t): ?>
          <li><?= htmlspecialchars($t['action_type']) ?> &bull; <?= htmlspecialchars($t['item_name']) ?> x<?= (int) $t['quantity'] ?> &bull; <span class="small"><?= htmlspecialchars($t['username'] ?? '-') ?></span></li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>
</div>
