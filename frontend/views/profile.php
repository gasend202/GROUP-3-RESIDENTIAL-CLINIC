<?php
$initials='';
foreach (array_slice(preg_split('/\s+/',trim($u['name'])),0,2) as $part) $initials.=strtoupper(substr($part,0,1));
?>
<?php if(isset($_GET['saved'])): ?><p class="card glass profile-saved" role="status">Your changes have been saved.</p><?php endif ?>

<section class="profile-hero glass">
    <div class="profile-avatar-wrap">
        <?php if(!empty($u['profile_photo'])): ?>
            <img class="profile-avatar" src="../frontend/images/profiles/<?= e($u['profile_photo']) ?>" alt="<?= e($u['name']) ?> profile photo">
        <?php else: ?>
            <div class="profile-avatar profile-avatar-fallback" aria-label="<?= e($u['name']) ?>"><?= e($initials) ?></div>
        <?php endif ?>
        <span class="profile-avatar-mark" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 3v18M3 12h18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
        </span>
    </div>
    <div class="profile-intro">
        <span class="profile-eyebrow">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 3v5a4 4 0 0 0 8 0V3M6 3h4m4 0h4M12 12v2a5 5 0 0 0 10 0v-1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="22" cy="11" r="1.5" fill="currentColor"/></svg>
            <?= $role==='doctor'?'Care team profile':($role==='patient'?'Patient profile':'Clinic administrator') ?>
        </span>
        <h1><?= e($u['name']) ?></h1>
        <?php if($doctor): ?><p class="profile-speciality"><?= e($doctor['speciality']) ?></p><?php endif ?>
        <p><?= e($u['email']) ?></p>
        <?php if($role!=='admin'): ?><div class="profile-stats">
            <div><strong><?= count($upcoming) ?></strong><span>Upcoming</span></div>
            <div><strong><?= count($attended) ?></strong><span>Visits attended</span></div>
        </div><?php endif ?>
    </div>
    <svg class="profile-heartline" viewBox="0 0 170 80" fill="none" aria-hidden="true"><path d="M2 42h35l13-27 21 51 18-40 13 16h66" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
</section>

<section class="profile-layout">
    <div class="profile-main">
        <section class="profile-section" id="schedule">
            <?php if($role==='patient'): ?>
                <div class="section-heading"><div><span class="profile-eyebrow">Your care</span><h2>Appointment timeline</h2></div><a class="btn" href="appointments/create.php">Book a visit</a></div>
                <h3 class="profile-subheading">Upcoming appointments</h3>
                <?php if($upcoming): ?><div class="profile-visit-list">
                    <?php foreach($upcoming as $a): ?>
                        <article class="profile-visit glass">
                            <span class="visit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <div class="visit-details"><h3><?= e($a['doctor']) ?></h3><p><?= e($a['speciality']) ?></p><div class="visit-meta"><span><?= e(date('D, M j, Y',strtotime($a['appt_date']))) ?></span><span><?= e(date('g:i A',strtotime($a['appt_time']))) ?></span></div></div>
                            <span class="tag <?= e($a['status']) ?>"><?= e($a['status']) ?></span>
                        </article>
                    <?php endforeach ?>
                </div><?php else: ?><p class="profile-empty">No upcoming appointments. Book a visit whenever you need care.</p><?php endif ?>

                <h3 class="profile-subheading">Attended visits &amp; care notes</h3>
                <?php if($attended): ?><div class="profile-visit-list">
                    <?php foreach($attended as $a): ?>
                        <article class="profile-visit profile-visit-complete glass">
                            <span class="visit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <div class="visit-details"><h3><?= e($a['doctor']) ?></h3><p><?= e($a['speciality']) ?> · <?= e(date('M j, Y',strtotime($a['appt_date']))) ?> at <?= e(date('g:i A',strtotime($a['appt_time']))) ?></p>
                                <?php if($a['diagnosis']!==''): ?><div class="care-note"><strong>Diagnosis</strong><p><?= nl2br(e($a['diagnosis'])) ?></p></div><?php endif ?>
                                <?php if($a['procedure_notes']!==''): ?><div class="care-note"><strong>Procedures &amp; care</strong><p><?= nl2br(e($a['procedure_notes'])) ?></p></div><?php endif ?>
                            </div><span class="tag Completed">Attended</span>
                        </article>
                    <?php endforeach ?>
                </div><?php else: ?><p class="profile-empty">Completed visits and care notes will appear here.</p><?php endif ?>

                <?php if($other): ?><h3 class="profile-subheading">Other appointments</h3><div class="profile-visit-list">
                    <?php foreach($other as $a): ?><article class="profile-visit glass"><span class="visit-icon" aria-hidden="true">+</span><div class="visit-details"><h3><?= e($a['doctor']) ?></h3><p><?= e(date('M j, Y',strtotime($a['appt_date']))) ?> at <?= e(date('g:i A',strtotime($a['appt_time']))) ?></p></div><span class="tag <?= e($a['status']) ?>"><?= e($a['status']) ?></span></article><?php endforeach ?>
                </div><?php endif ?>
            <?php elseif($role==='doctor'): ?>
                <div class="section-heading"><div><span class="profile-eyebrow">Your clinic</span><h2>Schedule &amp; patients</h2></div></div>
                <h3 class="profile-subheading">Upcoming appointments</h3>
                <?php if($upcoming): ?><div class="profile-visit-list">
                    <?php foreach($upcoming as $a): ?><article class="profile-visit glass">
                        <span class="visit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm7-3h6m-3-3v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                        <div class="visit-details"><h3><?= e($a['patient']) ?></h3><p><?= e(date('D, M j, Y',strtotime($a['appt_date']))) ?> · <?= e(date('g:i A',strtotime($a['appt_time']))) ?></p><p class="visit-email"><?= e($a['patient_email']) ?></p></div><span class="tag <?= e($a['status']) ?>"><?= e($a['status']) ?></span>
                    </article><?php endforeach ?>
                </div><?php else: ?><p class="profile-empty">There are no upcoming appointments on your schedule.</p><?php endif ?>

                <?php $needsAttention=array_values(array_filter($other,static fn($a)=>$a['status']==='Confirmed')); ?>
                <?php if($needsAttention): ?><h3 class="profile-subheading">Past visits to complete</h3><div class="profile-visit-list">
                    <?php foreach($needsAttention as $a): ?><article class="profile-visit glass profile-note-entry">
                        <span class="visit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 8v4l2.5 2.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <div class="visit-details"><h3><?= e($a['patient']) ?></h3><p><?= e(date('M j, Y',strtotime($a['appt_date']))) ?> · <?= e(date('g:i A',strtotime($a['appt_time']))) ?></p>
                            <form method="post" class="visit-note-form"><?= csrf() ?><input type="hidden" name="action" value="visit"><input type="hidden" name="appointment_id" value="<?= e($a['appt_id']) ?>">
                                <label>Diagnosis<textarea name="diagnosis" rows="2" maxlength="4000"></textarea></label>
                                <label>Procedures &amp; care provided<textarea name="procedure_notes" rows="2" maxlength="4000"></textarea></label>
                                <button class="btn" data-confirm="Save these notes and mark the visit attended?">Complete visit</button>
                            </form>
                        </div>
                    </article><?php endforeach ?>
                </div><?php endif ?>

                <h3 class="profile-subheading">Attended visits</h3>
                <?php if($attended): ?><div class="profile-visit-list">
                    <?php foreach($attended as $a): ?><article class="profile-visit glass profile-visit-complete"><span class="visit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span><div class="visit-details"><h3><?= e($a['patient']) ?></h3><p><?= e(date('M j, Y',strtotime($a['appt_date']))) ?> · <?= e(date('g:i A',strtotime($a['appt_time']))) ?></p>
                        <?php if($a['diagnosis']!==''): ?><div class="care-note"><strong>Diagnosis</strong><p><?= nl2br(e($a['diagnosis'])) ?></p></div><?php endif ?>
                        <?php if($a['procedure_notes']!==''): ?><div class="care-note"><strong>Procedures &amp; care</strong><p><?= nl2br(e($a['procedure_notes'])) ?></p></div><?php endif ?>
                    </div><span class="tag Completed">Attended</span></article><?php endforeach ?>
                </div><?php else: ?><p class="profile-empty">Completed patient visits will appear here.</p><?php endif ?>
                <?php if($other&&count($needsAttention)<count($other)): ?><h3 class="profile-subheading">Other appointments</h3><div class="profile-visit-list">
                    <?php foreach($other as $a): if($a['status']==='Confirmed') continue; ?><article class="profile-visit glass"><span class="visit-icon" aria-hidden="true">+</span><div class="visit-details"><h3><?= e($a['patient']) ?></h3><p><?= e(date('M j, Y',strtotime($a['appt_date']))) ?> · <?= e(date('g:i A',strtotime($a['appt_time']))) ?></p></div><span class="tag <?= e($a['status']) ?>"><?= e($a['status']) ?></span></article><?php endforeach ?>
                </div><?php endif ?>
            <?php else: ?>
                <div class="section-heading"><div><span class="profile-eyebrow">Clinic account</span><h2>Administrator profile</h2></div></div>
                <p class="profile-empty">Update your account details and password using the settings on this page.</p>
            <?php endif ?>
        </section>
    </div>

    <aside class="profile-side">
        <form class="card glass profile-card" method="post" enctype="multipart/form-data"><?= csrf() ?><input type="hidden" name="action" value="photo">
            <h2>Profile photo</h2><p>Choose a clear JPG, PNG or WebP image up to 5 MB.</p>
            <label class="upload-control">Choose image<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required></label>
            <button class="btn">Upload photo</button>
        </form>
        <form class="card glass profile-card" method="post"><?= csrf() ?><input type="hidden" name="action" value="account">
            <h2>Personal details</h2>
            <label>Full name<input name="name" required minlength="3" maxlength="100" value="<?= e($u['name']) ?>"></label>
            <label>Email<input type="email" name="email" required maxlength="150" value="<?= e($u['email']) ?>"></label>
            <button class="btn">Save details</button>
        </form>
        <form class="card glass profile-card" method="post"><?= csrf() ?><input type="hidden" name="action" value="password">
            <h2>Security</h2>
            <label for="current-password">Current password</label>
            <div class="password-field">
                <input id="current-password" type="password" name="current" required autocomplete="current-password">
                <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="current-password" data-password-toggle>
                    <svg class="eye-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
                    <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
            <label for="new-password">New password</label>
            <div class="password-field">
                <input id="new-password" type="password" name="new" required minlength="8" maxlength="72" autocomplete="new-password">
                <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="new-password" data-password-toggle>
                    <svg class="eye-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
                    <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
            <button class="btn">Change password</button>
        </form>
    </aside>
</section>
