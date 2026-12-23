<h2 style="margin-top:0;">Condemned Assets</h2>
<table>
  <thead>
    <tr><th>Asset</th><th>Serial</th><th>Department</th><th>Room</th><th>Date</th><th>Reason</th><th>Permitted by</th><th>Status</th></tr>
  </thead>
  <tbody>
    <?php foreach ($history as $h): ?>
      <tr>
        <td><?= htmlspecialchars($h['asset_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['serial_number'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['department_id'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['room_id'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['condemn_date'] ?? '-') ?></td>
        <td class="small"><?= htmlspecialchars($h['reason'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['permitted_by'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($history)): ?>
      <tr><td colspan="8">No condemned assets.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
<p class="small"><a href="/manage">&larr; Back to manage</a></p>
