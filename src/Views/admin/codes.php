<div class="max-w-3xl mx-auto">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-display font-bold text-gray-900 mb-1">Admin Codes</h1>
      <p class="text-gray-600">One-time codes for user registration and password reset.</p>
    </div>
    <form method="POST" action="/admin/codes/generate" class="inline">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all flex items-center gap-2">
        <i class="bi bi-plus"></i> Generate Code
      </button>
    </form>
    <a href="/admin/users" class="btn-ghost px-5 py-2.5 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
      <i class="bi bi-arrow-left"></i> Back to Users
    </a>
  </div>

  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50 sticky top-0 z-10">
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Code</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Status</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Created</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Expires</th>
            <th class="py-3.5 px-4 text-xs font-semibold text-gray-400 uppercase">Used By</th>
            <th class="py-3.5 px-4 text-right text-xs font-semibold text-gray-400 uppercase">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($codes as $c): ?>
            <tr class="table-row-hover">
              <td class="py-3 px-4 text-gray-900 font-medium font-mono text-sm"><?= htmlspecialchars($c['code']) ?></td>
              <td class="py-3 px-4">
                <span class="badge badge-<?= $c['status'] ?>"><?= htmlspecialchars(ucfirst($c['status'])) ?></span>
              </td>
              <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($c['created_at'] ?? '-') ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm font-mono"><?= htmlspecialchars($c['expires_at'] ?? '-') ?></td>
              <td class="py-3 px-4 text-gray-600 text-sm"><?= htmlspecialchars($c['used_by_name'] ?? '-') ?></td>
              <td class="py-3 px-4 text-right">
                <form method="POST" action="/admin/codes/delete" class="inline" onsubmit="return confirm('Delete this code?')">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                  <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                  <button type="submit" class="btn-ghost px-3 py-1.5 rounded-xl text-xs font-medium text-red-600 hover:bg-red-50 hover:text-red-700 transition-all border border-red-100">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($codes)): ?>
            <tr>
              <td colspan="6" class="p-12 text-center text-gray-500">
                <i class="bi bi-key text-4xl mb-3 opacity-20"></i>
                <p class="text-sm font-medium text-gray-900">No admin codes found.</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
