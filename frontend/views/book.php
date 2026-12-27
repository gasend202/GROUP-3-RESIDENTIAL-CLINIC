<form class="card glass narrow" method="post"><?= csrf() ?>
<h1><?= $isEdit?'Edit appointment':'Book an appointment' ?></h1>
<label>Doctor<select name="doctor" required>
    <option value="">Choose a doctor</option>
    <?php foreach($doctors as $d): ?>
        <option value="<?= e($d['doctor_id']) ?>" <?= $d['doctor_id']==$a['doctor_id']?'selected':'' ?>><?= e($d['name'].', '.$d['speciality']) ?>
    </option><?php endforeach ?>
</select>
</label>

<label>Date<input type="date" name="date" required value="<?= e($a['appt_date']) ?>" min="<?= date('Y-m-d') ?>">
</label>
<label>Time<select name="time" required><?php foreach($times as $t): ?>
    <option <?= substr($a['appt_time'],0,5)===$t?'selected':'' ?>><?= $t ?>
</option><?php endforeach ?></select></label>
<button class="btn">Save appointment</button>
</form>
