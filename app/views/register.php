<div class="auth-wrap"><div class="auth-card"><div class="auth-logo">☕</div><p class="eyebrow">GET STARTED</p><h1>Create your account</h1><p class="muted">The first registered account becomes the administrator.</p>
<form method="post" action="index.php" class="form-stack" data-validate><input type="hidden" name="action" value="register"><?= csrf_field() ?>
<label>Username<input type="text" name="username" required maxlength="80"></label>
<label>Email address<input type="email" name="email" required maxlength="190"></label>
<label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"><small>At least 8 characters.</small></label>
<button class="btn primary full" type="submit">Create account</button></form>
<p class="auth-foot">Already registered? <a href="index.php?page=login">Sign in</a></p></div></div>