<div class="page-head">
  <div>
    <div class="eyebrow">Assets</div>
    <h1 class="page-title">Custody Register</h1>
    <p class="page-lede">Assets currently signed out to departments. Disburse on return-out, transfer custody, or condemn write-offs.</p>
  </div>
  <div class="page-actions">
    <a href="/manage/disbursed" class="btn-ghost"><i class="bi bi-box-arrow-up-right"></i> Disbursed <span class="badge" style="margin-left:2px;"><?= (int) ($disbursedCount ?? 0) ?></span></a>
    <a href="/manage/condemned" class="btn-ghost"><i class="bi bi-archive"></i> Condemned</a>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2 class="card-title">Assigned assets</h2>
    <span class="badge"><?= count($assets) ?></span>
  </div>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Asset</th>
          <th>Serial</th>
          <th>Department</th>
          <th>Room</th>
          <th>Assigned</th>
          <th style="text-align:right;">Custody actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($assets as $a): ?>
          <tr class="table-row-hover">
            <td class="cell-strong"><?= htmlspecialchars($a['asset_name'] ?? '—') ?></td>
            <td class="cell-num"><?= htmlspecialchars($a['serial_number'] ?? '—') ?></td>
            <td><?= htmlspecialchars($a['department_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($a['room_name'] ?? '—') ?></td>
            <td class="cell-num cell-muted"><?= htmlspecialchars($a['date_assigned'] ?? '—') ?></td>
            <td>
              <div class="flex items-center justify-end gap-1.5" style="flex-wrap:wrap;">
                <form method="POST" action="/manage/disburse" class="inline" onsubmit="return confirm('Record this asset as disbursed (returned to store disposal)?')">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
                  <button type="submit" class="btn-ghost btn-sm danger">Disburse</button>
                </form>
                <form method="POST" action="/manage/transfer" class="inline flex items-center gap-1.5" onsubmit="return confirm('Transfer this asset to the selected room?')">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
                  <select name="department_id" class="input-inline" aria-label="Department">
                    <option value="">Dept…</option>
                    <?php foreach ($departments as $d): ?>
                      <option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <select name="room_id" class="input-inline" aria-label="Room">
                    <option value="">Room…</option>
                    <?php foreach ($rooms as $r): ?>
                      <option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="btn-primary btn-sm">Transfer</button>
                </form>
                <form method="POST" action="/manage/condemn" class="inline flex items-center gap-1.5" onsubmit="return confirm('Condemn (write off) this asset?')">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
                  <input name="reason" type="text" placeholder="Reason" class="input-inline" style="width:96px;" autocomplete="off">
                  <button type="submit" class="btn-danger-outline btn-sm">Condemn</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($assets)): ?>
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <i class="bi bi-arrow-left-right"></i>
                <p class="empty-state-title">No assets in custody</p>
                <?php if (($disbursedCount ?? 0) > 0): ?>
                  <p class="empty-state-hint">Nothing assigned right now — see the <a href="/manage/disbursed">disbursed register</a>.</p>
                <?php else: ?>
                  <p class="empty-state-hint">Distribute stock to a department and it will appear here.</p>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
