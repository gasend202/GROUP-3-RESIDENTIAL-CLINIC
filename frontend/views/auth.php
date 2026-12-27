<form class="card glass narrow" method="post"><?= csrf() ?>
<h1><?= $mode==='login'?'Log in':'Create your account' ?></h1>
<?php if(isset($_GET['new'])): ?>
    <p>Account created. Log in below.</p><?php endif ?>
<?php if($mode==='register'): ?>
    <label>Full name<input name="name" required minlength="3" maxlength="100">
</label><?php endif ?>
<label>Email<input type="email" name="email" required maxlength="150"></label>

<label for="auth-password">Password</label>
<div class="password-field">
    <input id="auth-password" type="password" name="password" required autocomplete="<?= $mode==='login'?'current-password':'new-password' ?>" <?= $mode==='register'?'minlength="8" maxlength="72"':'' ?>>
    <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="auth-password" data-password-toggle>
        <svg class="eye-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
        <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</div>
<button class="btn"><?= $mode==='login'?'Log in':'Register' ?>
</button>
</form>
