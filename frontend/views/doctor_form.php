<form class="card glass narrow" method="post"><?= csrf() ?>
<h1><?= $isEdit?'Edit doctor':'Add doctor' ?></h1>
<label>Name<input name="name" required maxlength="100" value="<?= e($edit['name']) ?>">
</label>
<label>Speciality<input name="speciality" required maxlength="100" value="<?= e($edit['speciality']) ?>">
</label>
<label>Sign-in email<input type="email" name="email" required maxlength="150" value="<?= e($edit['email']??'') ?>"></label>
<label for="doctor-password"><?= $needsAccount?'Temporary password':'New password (optional)' ?></label>
<div class="password-field">
    <input id="doctor-password" type="password" name="password" <?= $needsAccount?'required':'' ?> minlength="8" maxlength="72" autocomplete="new-password">
    <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="doctor-password" data-password-toggle>
        <svg class="eye-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
        <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</div>
<?php if(!$needsAccount): ?><p>Leave the password blank to keep the current one.</p><?php else: ?><p>Share these sign-in details with the doctor. They can change the password from their profile.</p><?php endif ?>
<button class="btn">Save doctor</button>
</form>
