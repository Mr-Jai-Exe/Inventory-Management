<h2 style="margin-top:0;">Manage Assets</h2>
<div style="display:flex; gap:8px; margin-bottom:10px; flex-wrap:wrap; align-items:center;">
  <a href="/manage/disbursed" class="btn btn-ghost">Disbursed Items <span style="background:#dc2626;color:#fff;border-radius:10px;padding:2px 8px;font-size:.75rem;"><?= (int) ($disbursedCount ?? 0) ?></span></a>
  <a href="/manage/condemned" class="btn btn-ghost">Condemned history</a>
</div>
<table>
  <thead>
    <tr><th>Asset</th><th>Serial</th><th>Department</th><th>Room</th><th>Assigned</th><th>Actions</th></tr>
  </thead>
  <tbody>
    <?php foreach ($assets as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['asset_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($a['serial_number'] ?? '-') ?></td>
        <td><?= htmlspecialchars($a['department_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($a['room_name'] ?? '-') ?></td>
        <td><?= htmlspecialchars($a['date_assigned'] ?? '-') ?></td>
        <td>
          <form method="POST" action="/manage/disburse" style="display:inline;" onsubmit="return confirm('Disburse this asset?')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
            <button class="btn btn-ghost" style="padding:4px 8px; font-size:.8rem;">Disburse</button>
          </form>
          <form method="POST" action="/manage/transfer" style="display:inline;margin-left:4px;" onsubmit="return confirm('Transfer this asset?')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
            <input type="hidden" name="action_type" value="Reassigned">
            <select name="department_id" style="font-size:.8rem;">
              <option value="">Dept</option>
              <?php foreach ($departments as $d): ?><option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option><?php endforeach; ?>
            </select>
            <select name="room_id" style="font-size:.8rem;">
              <option value="">Room</option>
              <?php foreach ($rooms as $r): ?><option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-ghost" style="padding:4px 8px; font-size:.8rem;">Transfer</button>
          </form>
          <form method="POST" action="/manage/condemn" style="display:inline;margin-left:4px;" onsubmit="return confirm('Condemn this asset?')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
            <input name="reason" placeholder="Reason" style="font-size:.8rem;">
            <button class="btn btn-ghost" style="padding:4px 8px; font-size:.8rem; color:#dc2626;">Condemn</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($assets)): ?>
      <tr><td colspan="6">No assigned assets. <?php if (($disbursedCount ?? 0) > 0): ?>View <a href="/manage/disbursed">disbursed items</a>.</php><?php endif; ?></td></tr>
    <?php endif; ?>
  </tbody>
</table>
