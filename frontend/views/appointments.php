<h1><?= $admin?'All appointments':'My appointments' ?></h1>
<form>
    <label>Search by doctor, patient or status<input name="s" value="<?= e(term()) ?>">
</label>
</form>
<div class="card glass scroll">
    <table>
        <tr><?php if($admin): ?>
            <th>Patient</th><?php endif ?>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
<?php foreach($rows as $r): ?><tr><?php if($admin): ?>
    <td><?= e($r['patient']) ?></td><?php endif ?>
<td><?= e($r['doctor']) ?><br>
<small><?= e($r['speciality']) ?></small>
</td><td><?= e($r['appt_date']) ?></td>
<td><?= e(substr($r['appt_time'],0,5)) ?></td>
<td><span class="tag <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
<td>
<?php if($admin||$r['status']==='Pending'): ?>
    <a href="appointments/edit.php?id=<?= e($r['appt_id']) ?>">Edit</a>
    <?php endif ?>
<form method="post" action="appointments/delete.php"><?= csrf() ?>
<input type="hidden" name="id" value="<?= e($r['appt_id']) ?>">
<button data-confirm="Delete this appointment?">Delete</button>
</form>
<?php if($r['status']!=='Cancelled'): ?>
    
    <form method="post"><?= csrf() ?>
    <input type="hidden" name="id" value="<?= e($r['appt_id']) ?>">
<?php if($admin && $r['status']==='Pending'): ?>
    <button name="status" value="Confirmed">Confirm</button>
    <?php endif ?>
<button name="status" value="Cancelled" data-confirm="Cancel this appointment?">Cancel</button>
</form><?php endif ?></td></tr>
<?php endforeach ?>
</table>
<?php if(!$rows): ?><p>No appointments yet.</p>
    <?php endif ?>
</div>
<?php pager($page,$pages); ?>
