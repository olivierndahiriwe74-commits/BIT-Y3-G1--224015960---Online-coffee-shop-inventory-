<div class="auth-wrap"><div class="auth-card"><div class="auth-logo">☕</div><p class="eyebrow">WELCOME BACK</p><h1>Sign in to BrewStock</h1><p class="muted">Manage your coffee shop inventory with confidence.</p>
<form method="post" action="index.php" class="form-stack" data-validate><input type="hidden" name="action" value="login"><?= csrf_field() ?>
<label>Email address<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn primary full" type="submit">Sign in</button></form>
<p class="auth-foot">New to BrewStock? <a href="index.php?page=register">Create an account</a></p></div></div>