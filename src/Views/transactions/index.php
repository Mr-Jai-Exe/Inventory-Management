<h2 style="margin-top:0;">Transaction History</h2>
<div style="margin-bottom:10px; display:flex; gap:8px; flex-wrap:wrap;">
  <a href="/transactions" class="btn btn-ghost">All</a>
  <a href="/transactions?action_type=Received" class="btn btn-ghost">Received</a>
  <a href="/transactions?action_type=Disbursed" class="btn btn-ghost">Disbursed</a>
  <a href="/transactions?action_type=Reassigned" class="btn btn-ghost">Reassigned</a>
  <a href="/transactions?action_type=Condemned" class="btn btn-ghost">Condemned</a>
  <a href="/transactions/export?action_type=<?= urlencode($type ?? '') ?>" class="btn btn-ghost">Export CSV</a>
</div>
<table>
  <thead>
    <tr><th>Trans ID</th><th>Item</th><th>Serial</th><th>Action</th><th>Qty</th><th>Date</th><th>User</th><th>Notes</th></tr>
  </thead>
  <tbody>
    <?php foreach ($transactions as $t): ?>
      <tr>
        <td><?= (int) $t['trans_id'] ?></td>
        <td><?= htmlspecialchars($t['item_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($t['serial_number'] ?? '-') ?></td>
        <td><?= htmlspecialchars($t['action_type']) ?></td>
        <td><?= (int) $t['quantity'] ?></td>
        <td><?= htmlspecialchars($t['action_date']) ?></td>
        <td><?= htmlspecialchars($t['username'] ?? '-') ?></td>
        <td class="small"><?= htmlspecialchars($t['notes'] ?? '-') ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($transactions)): ?>
      <tr><td colspan="8">No transactions.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
