<h2 style="margin-top:0;">Disbursed Items</h2>
<table>
  <thead>
    <tr><th>Asset</th><th>Serial</th><th>Department</th><th>Room</th><th>Disbursed at</th><th>Disbursed by</th></tr>
  </thead>
  <tbody>
    <?php foreach ($history as $h): ?>
      <tr>
        <td><?= htmlspecialchars($h['asset_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['serial_number'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['department_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['room_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['disbursed_at'] ?? '-') ?></td>
        <td><?= htmlspecialchars($h['disbursed_by_name'] ?? '-') ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($history)): ?>
      <tr><td colspan="6">No disbursed items.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
<p class="small"><a href="/manage">&larr; Back to manage</a></p>
