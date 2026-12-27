<h1>About us</h1>
<p>Group 3 Residential Clinic is an online system where 
    patients book doctors and the clinic manages appointments. 
    Course tutor: Mr. Cosmos</p>
<div class="grid"><?php foreach($members as $m): ?><div class="card glass">
<?php if($m['photo']): ?><img class="photo" src="../frontend/images/team/<?= e($m['photo']) ?>" alt="<?= e($m['full_name']) ?>"><?php else: ?>
    <div class="photo" aria-label="Photo to be added">Photo</div><?php endif ?>
<h3><?= e($m['full_name']) ?></h3>
<p><?= e($m['index_number']) ?>
<br><?= e($m['team_role']) ?></p>
<?php if($admin): ?>
    <form method="post" enctype="multipart/form-data"><?= csrf() ?>
    <input type="hidden" name="id" value="<?= e($m['member_id']) ?>">
    <input type="file" name="photo" accept="image/jpeg,image/png" required>
    <button>Upload photo</button></form><?php endif ?>
</div><?php endforeach ?></div>
