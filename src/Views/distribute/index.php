<h2 style="margin-top:0;">Distribute Item</h2>
<p class="small">Distribute inventory units to a department and room.</p>

<form method="POST" action="/distribute" style="max-width:560px;">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
  <input type="hidden" name="inv_id" value="<?= (int) $item['inv_id'] ?>">

  <label>Item</label>
  <input value="<?= htmlspecialchars($item['name']) ?> (<?= htmlspecialchars($item['item_type']) ?>)" readonly style="background:#f3f4f6;">

  <label style="margin-top:10px;">Available quantity</label>
  <input value="<?= (int) $item['quantity'] ?>" readonly style="background:#f3f4f6;">

  <label style="margin-top:10px;">Department</label>
  <select name="department_id" required onchange="loadRooms()">
    <option value="">Select department</option>
    <?php foreach ($departments as $d): ?>
      <option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label style="margin-top:10px;">Room</label>
  <select name="room_id" required>
    <option value="">Select room</option>
    <?php foreach ($rooms as $r): ?>
      <option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?> (Floor <?= (int) $r['floor'] ?>)</option>
    <?php endforeach; ?>
  </select>

  <label style="margin-top:10px;">Quantity to distribute</label>
  <input name="quantity" type="number" value="1" min="1" max="<?= (int) $item['quantity'] ?>" required>

  <?php if ($item['item_type'] === 'Fixed Asset'): ?>
    <label style="margin-top:10px;">Serial number(s)</label>
    <input name="serial_number" placeholder="Comma-separated serials (one per unit)"
           style="text-transform:uppercase;">
    <p class="small">Enter one serial number per unit, separated by commas.</p>
  <?php endif; ?>

  <label style="margin-top:10px;">Date assigned</label>
  <input name="date_assigned" type="date" value="<?= date('Y-m-d') ?>" required>

  <button class="btn" type="submit" style="margin-top:10px;">Distribute</button>
  <a href="/inventory" class="btn btn-ghost" style="margin-top:10px; margin-left:8px;">Cancel</a>
</form>
