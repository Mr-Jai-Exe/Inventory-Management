<?php $isAdmin = ($_SESSION['role'] ?? '') === 'admin'; ?>
<div class="page-head">
  <div>
    <div class="eyebrow">Stock</div>
    <h1 class="page-title">Stock Items</h1>
    <p class="page-lede">Every unit received into the store — fixed assets grouped by item, consumables by quantity.</p>
  </div>
  <div class="page-actions">
    <a href="/category" class="btn-ghost"><i class="bi bi-tags"></i> Categories</a>
    <?php if ($isAdmin): ?>
      <a href="/receive" class="btn-primary"><i class="bi bi-box-arrow-in-down"></i> Receive stock</a>
    <?php endif; ?>
  </div>
</div>

<!-- Filters -->
<div class="card" style="padding:16px 20px; margin-bottom:20px;">
  <form method="GET" action="/inventory" class="grid cols-12 gap-3 items-end">
    <div class="col-3">
      <label class="form-label" for="filter-type">Item type</label>
      <select id="filter-type" name="type" class="form-select">
        <option value="">All types</option>
        <option value="Fixed Asset" <?= ($type ?? '') === 'Fixed Asset' ? 'selected' : ''; ?>>Fixed asset</option>
        <option value="Consumable" <?= ($type ?? '') === 'Consumable' ? 'selected' : ''; ?>>Consumable</option>
        <option value="Others" <?= ($type ?? '') === 'Others' ? 'selected' : ''; ?>>Others</option>
      </select>
    </div>
    <div class="col-4">
      <label class="form-label" for="filter-search">Search</label>
      <input id="filter-search" name="search" type="text" placeholder="Name or serial number" value="<?= htmlspecialchars($search ?? '') ?>" class="form-input">
    </div>
    <div class="col-5 flex gap-2">
      <button type="submit" class="btn-primary">Apply</button>
      <a href="/inventory" class="btn-ghost">Reset</a>
      <span style="flex:1;"></span>
      <a href="/inventory/export" class="btn-ghost"><i class="bi bi-download"></i> CSV</a>
    </div>
  </form>
</div>

<!-- Stock table -->
<div class="card">
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <?php if ($isAdmin): ?><th>ID</th><?php endif; ?>
          <th>Item</th>
          <th>Category</th>
          <th>Type</th>
          <th style="text-align:right;">Available</th>
          <th>Serial</th>
          <th>Acquired</th>
          <th>Condition</th>
          <th style="text-align:right;"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <?php
            $isGrouped = (int) ($item['units'] ?? 1) > 1;
            $serials = trim((string) ($item['serial_number'] ?? ''));
            $available = (int) $item['quantity'];
          ?>
          <tr class="table-row-hover">
            <?php if ($isAdmin): ?><td class="cell-id"><?= (int) $item['inv_id'] ?></td><?php endif; ?>
            <td class="cell-strong">
              <?= htmlspecialchars($item['name']) ?>
              <?php if ($isGrouped): ?>
                <span class="badge" style="margin-left:6px;"><?= (int) ($item['units'] ?? 1) ?> line<?= (int) ($item['units'] ?? 1) === 1 ? '' : 's' ?></span>
              <?php endif; ?>
            </td>
            <td><span class="chip"><i class="bi bi-tag"></i><?= htmlspecialchars($item['category_name']) ?></span></td>
            <td><span class="badge"><?= htmlspecialchars($item['item_type']) ?></span></td>
            <td class="cell-num" style="text-align:right;<?= $available === 0 ? 'color:var(--brick);' : '' ?>">
              <?= $available ?>
              <?php if ($isGrouped && $available > 0): ?>
                <span class="cell-muted" style="font-size:11px;">avail.</span>
              <?php endif; ?>
            </td>
            <td class="cell-num">
              <?php if ($isGrouped && $item['item_type'] === 'Fixed Asset'): ?>
                <span class="cell-muted"><?= $available ?> in stock<?php if ($available > 0): ?> — pick units when distributing<?php endif; ?></span>
              <?php else: ?>
                <?php $sn = trim((string) ($item['serial_number'] ?? '')); echo $sn === '' ? '<span class="cell-muted">—</span>' : htmlspecialchars($sn); ?>
              <?php endif; ?>
            </td>
            <td class="cell-num cell-muted"><?= htmlspecialchars($item['acquisition_date']) ?></td>
            <td><?= htmlspecialchars($item['item_condition']) ?></td>
            <td style="text-align:right;white-space:nowrap;">
              <?php if ($available > 0): ?>
                <a href="/distribute?inv_id=<?= (int) $item['inv_id'] ?>" class="btn-ghost btn-sm"><i class="bi bi-box-arrow-up-right"></i> Distribute</a>
              <?php elseif ($isAdmin): ?>
                <a href="/receive?restock=<?= (int) $item['inv_id'] ?>" class="btn-ghost btn-sm"><i class="bi bi-arrow-repeat"></i> Restock</a>
              <?php else: ?>
                <span class="cell-muted" style="font-size:12px;">Out of stock</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
          <tr>
            <td colspan="<?= $isAdmin ? 9 : 8 ?>">
              <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p class="empty-state-title">No stock items found</p>
                <?php if ($isAdmin): ?>
                  <p class="empty-state-hint">Adjust the filters, or <a href="/receive">receive your first item</a>.</p>
                <?php else: ?>
                  <p class="empty-state-hint">Nothing matches the current filters.</p>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
