<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in · MyFlow</title>
<link rel="stylesheet" href="/assets/app.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/2.47.0/tabler-icons.min.css">
</head><body>
<div class="loginwrap"><form class="loginbox" method="post" action="/login">
  <div class="mark"><i class="ti ti-wave-sine"></i></div>
  <h2 style="margin:0 0 4px">MyFlow PSA</h2>
  <p style="color:var(--muted);margin:0 0 18px;font-size:13px">Sign in to your workspace</p>
  <?php if (!empty($error)): ?><div class="err"><?=e($error)?></div><?php endif; ?>
  <label style="font-size:12px;color:var(--muted)">Email</label>
  <input type="email" name="email" required style="margin:4px 0 12px">
  <label style="font-size:12px;color:var(--muted)">Password</label>
  <input type="password" name="password" required style="margin:4px 0 16px">
  <button class="btn primary" style="width:100%;justify-content:center">Sign in</button>
</form></div>
</body></html>
