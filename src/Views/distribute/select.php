<div class="max-w-3xl mx-auto">
  <div class="page-head">
    <div>
      <div class="eyebrow">Outbound</div>
      <h1 class="page-title">Distribute Stock</h1>
      <p class="page-lede">Pick an in-stock item, then assign it to a department and room.</p>
    </div>
    <div class="page-actions">
      <a href="/inventory" class="btn-ghost"><i class="bi bi-arrow-left"></i> Stock items</a>
    </div>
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
            <th>ID</th>
            <th>Item</th>
            <th>Type</th>
            <th style="text-align:right;">Available</th>
            <th style="text-align:right;"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr class="table-row-hover">
              <td class="cell-id"><?= (int) $item['inv_id'] ?></td>
              <td class="cell-strong"><?= htmlspecialchars($item['name']) ?></td>
              <td><span class="badge"><?= htmlspecialchars($item['item_type']) ?></span></td>
              <td class="cell-num" style="text-align:right;"><?= (int) $item['quantity'] ?></td>
              <td style="text-align:right;">
                <a href="/distribute?inv_id=<?= (int) $item['inv_id'] ?>" class="btn-ghost btn-sm"><i class="bi bi-box-arrow-up-right"></i> Distribute</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($items)): ?>
            <tr>
              <td colspan="5">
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
