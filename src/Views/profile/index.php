<div class="max-w-lg mx-auto">
  <div class="page-head">
    <div>
      <div class="eyebrow">Account</div>
      <h1 class="page-title">Profile</h1>
      <p class="page-lede">Your account record as held by the system.</p>
    </div>
    <div class="page-actions">
      <a href="/dashboard" class="btn-ghost"><i class="bi bi-arrow-left"></i> Dashboard</a>
    </div>
  </div>

  <div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:20px;border-bottom:1px solid var(--line);">
      <div style="display:flex;align-items:center;gap:14px;min-width:0;">
        <span class="userblock-avatar" style="width:44px;height:44px;font-size:16px;border-color:var(--line-strong);background:var(--wash);color:var(--ink-2);">
          <?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?>
        </span>
        <div style="min-width:0;">
          <div style="font-size:15px;font-weight:600;color:var(--ink);"><?= htmlspecialchars($user['fullname'] ?? 'User') ?></div>
          <div class="cell-id"><?= htmlspecialchars($user['username'] ?? '') ?></div>
        </div>
      </div>
      <span class="badge"><?= htmlspecialchars($_SESSION['role'] ?? 'user') ?></span>
    </div>

    <dl style="margin:0;">
      <?php
      $rows = [
          'Username' => $user['username'] ?? '',
          'Email' => $user['email'] ?? 'Not set',
          'Full name' => $user['fullname'] ?? 'Not set',
          'Member since' => $user['created_at'] ?? 'Not set',
      ];
      foreach ($rows as $k => $v): ?>
        <div style="display:flex;justify-content:space-between;gap:16px;padding:11px 20px;border-bottom:1px solid var(--line);">
          <dt style="font-family:'IBM Plex Mono',monospace;font-size:10px;letter-spacing:0.13em;text-transform:uppercase;color:var(--ink-3);padding-top:3px;"><?= htmlspecialchars($k) ?></dt>
          <dd style="margin:0;font-size:13.5px;color:var(--ink);text-align:right;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($v) ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>

    <div style="padding:16px 20px;display:flex;justify-content:flex-end;">
      <a href="/settings" class="btn-ghost btn-sm"><i class="bi bi-sliders"></i> Account settings</a>
    </div>
  </div>
</div>
