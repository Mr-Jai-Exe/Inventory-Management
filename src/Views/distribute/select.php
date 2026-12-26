<?php $isAdmin = ($_SESSION['role'] ?? '') === 'admin'; ?>
<div class="max-w-3xl mx-auto">
  <div class="page-head">
    <div>
      <div class="eyebrow">Outbound</div>
      <h1 class="page-title">Distribute Stock</h1>
      <p class="page-lede">Pick an in-stock item, then assign it to a department and room.</p>
    </div>
    <div class="page-actions">
      <a href="/distribute/bulk" class="btn-primary"><i class="bi bi-stack"></i> Bulk distribute</a>
      <a href="/inventory" class="btn-ghost"><i class="bi bi-arrow-left"></i> Stock items</a>
    </div>
  </div>

  <div class="card" style="padding:16px 20px; margin-bottom:20px;">
    <form method="GET" action="/distribute" class="grid cols-12 gap-3 items-end">
      <div class="col-3">
        <label class="form-label" for="dist-filter-type">Item type</label>
        <select id="dist-filter-type" name="type" class="form-select">
          <option value="">All types</option>
          <option value="Fixed Asset" <?= ($filterType ?? '') === 'Fixed Asset' ? 'selected' : ''; ?>>Fixed asset</option>
          <option value="Consumable" <?= ($filterType ?? '') === 'Consumable' ? 'selected' : ''; ?>>Consumable</option>
          <option value="Others" <?= ($filterType ?? '') === 'Others' ? 'selected' : ''; ?>>Others</option>
        </select>
      </div>
      <div class="col-4">
        <label class="form-label" for="dist-filter-search">Search</label>
        <input id="dist-filter-search" name="search" type="text" placeholder="Name or serial number" value="<?= htmlspecialchars($filterSearch ?? '') ?>" class="form-input">
      </div>
      <div class="col-5 flex gap-2">
        <button type="submit" class="btn-primary">Apply</button>
        <a href="/distribute" class="btn-ghost">Reset</a>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 class="card-title">In-stock items</h2>
      <span class="badge"><?= count($items) ?></span>
    </div>
    <div class="overflow-x-auto">
      <table class="data-table">
        <thead>
          <tr>
            <?php if ($isAdmin): ?><th>ID</th><?php endif; ?>
            <th>Item</th>
            <th>Type</th>
            <th style="text-align:right;">Available</th>
            <th style="text-align:right;"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr class="table-row-hover">
              <?php if ($isAdmin): ?><td class="cell-id"><?= (int) $item['inv_id'] ?></td><?php endif; ?>
              <td class="cell-strong">
                <?= htmlspecialchars($item['name']) ?>
                <?php if ((int) ($item['units'] ?? 1) > 1): ?>
                  <span class="cell-muted" style="font-weight:400;font-size:12px;">— <?= (int) $item['units'] ?> line<?= (int) $item['units'] === 1 ? '' : 's' ?></span>
                <?php endif; ?>
              </td>
              <td><span class="badge"><?= htmlspecialchars($item['item_type']) ?></span></td>
              <td class="cell-num" style="text-align:right;"><?= (int) $item['quantity'] ?></td>
              <td style="text-align:right;">
                <a href="/distribute?inv_id=<?= (int) $item['inv_id'] ?>" class="btn-ghost btn-sm"><i class="bi bi-box-arrow-up-right"></i> Distribute</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="<?= $isAdmin ? 5 : 4 ?>">
                <div class="empty-state">
                  <i class="bi bi-inbox"></i>
                  <p class="empty-state-title">Nothing in stock to distribute</p>
                  <p class="empty-state-hint"><a href="/receive">Receive stock</a> first, then return here.</p>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
