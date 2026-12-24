<div class="max-w-7xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Manage Assets</h1>
      <p class="text-gray-600">Disburse, transfer, or condemn assigned assets.</p>
    </div>
    <div class="flex gap-2">
      <a href="/manage/disbursed" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
        <i class="bi bi-box-arrow-right"></i> Disbursed Items 
        <span class="badge badge-disbursed"><?= (int) ($disbursedCount ?? 0) ?></span>
      </a>
      <a href="/manage/condemned" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
        <i class="bi bi-trash"></i> Condemned History
      </a>
    </div>
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50 sticky top-0 z-10">
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Asset</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Serial</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Department</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Room</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Assigned</th>
            <th class="py-3.5 px-4 text-right text-xs font-semibold text-gray-400 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($assets as $a): ?>
            <tr class="table-row-hover">
              <td class="py-3.5 px-4 text-gray-900 font-medium"><?= htmlspecialchars($a['asset_name'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($a['serial_number'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm"><?= htmlspecialchars($a['department_name'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm"><?= htmlspecialchars($a['room_name'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-gray-600 text-sm"><?= htmlspecialchars($a['date_assigned'] ?? '-') ?></td>
              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="/manage/disburse" class="inline" onsubmit="return confirm('Mark this asset as disbursed?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
                    <button type="submit" class="btn-ghost px-3 py-1.5 rounded-xl text-xs font-medium text-red-600 hover:bg-red-50 hover:text-red-700 transition-all border border-red-100">
                      Disburse
                    </button>
                  </form>
                  <form method="POST" action="/manage/transfer" class="inline" onsubmit="return confirm('Transfer this asset?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
                    <select name="department_id" class="form-select text-xs p-1 border border-gray-200 rounded-lg bg-gray-50">
                      <option value="">Dept</option>
                      <?php foreach ($departments as $d): ?>
                        <option value="<?= (int) $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <select name="room_id" class="form-select text-xs p-1 border border-gray-200 rounded-lg bg-gray-50">
                      <option value="">Room</option>
                      <?php foreach ($rooms as $r): ?>
                        <option value="<?= (int) $r['room_id'] ?>"><?= htmlspecialchars($r['room_name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-primary px-3 py-1.5 rounded-xl text-xs font-medium transition-all">
                      Transfer
                    </button>
                  </form>
                  <form method="POST" action="/manage/condemn" class="inline" onsubmit="return confirm('Condemn this asset?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="dept_asset_id" value="<?= (int) $a['dept_asset_id'] ?>">
                    <input name="reason" type="text" placeholder="Reason" class="form-input text-xs p-1.5 border border-gray-200 rounded-lg w-28" autocomplete="off">
                    <button type="submit" class="btn-danger px-3 py-1.5 rounded-xl text-xs font-medium transition-all">
                      Condemn
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($assets)): ?>
            <tr>
              <td colspan="6" class="p-12 text-center text-gray-500">
                <i class="bi bi-box-seam text-4xl mb-3 opacity-20"></i>
                <p class="text-sm font-medium text-gray-900">No assigned assets.</p>
                <?php if (($disbursedCount ?? 0) > 0): ?>
                  <p class="text-xs text-gray-500 mt-1">View <a href="/manage/disbursed" class="text-indigo-600 hover:text-indigo-500 font-medium">disbursed items</a>.</p>
                <?php endif; ?>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
