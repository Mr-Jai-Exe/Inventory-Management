<h2 style="margin-top:0;">Admin Code</h2>
<p>Current admin code (valid for ~5 minutes):</p>
<div style="background:#fff;border:1px solid #d1d5db;border-radius:6px;padding:14px;display:inline-block;font-size:1.5rem;font-weight:700;letter-spacing:2px;">
  <?= htmlspecialchars($code) ?>
</div>
<p class="small">Share this with users so they can register or reset their password. Code regenerates every 5 minutes. Refresh to get a new code.</p>
<p class="small"><a href="/admin/users">&larr; Back to users</a></p>
