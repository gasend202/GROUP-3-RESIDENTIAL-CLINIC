<h1>Doctors</h1>
<a class="btn" href="doctors/create.php">Add doctor</a>
<form>
    <label>Search<input name="s" value="<?= e(term()) ?>">
</label></form>
<div class="grid"><?php foreach($doctors as $d): ?>
    <div class="card glass doctor-card">
        <h3><?= e($d['name']) ?></h3>
        <p><?= e($d['speciality']) ?>
    </p>
    <a href="doctors/edit.php?id=<?= e($d['doctor_id']) ?>">Edit</a>
<form method="post" action="doctors/delete.php"><?= csrf() ?>
<input type="hidden" name="id" value="<?= e($d['doctor_id']) ?>">
<button data-confirm="Delete this doctor?">Delete</button>
</form></div><?php endforeach ?></div>
<?php if(!$doctors): ?><p>No doctors found.</p>
    <?php endif; pager($page,$pages); ?>
