<h1><?= $admin?'Clinic overview':($_SESSION['user']['role']==='doctor'?'Your practice':'Clinic overview') ?></h1>
<p>Welcome, <?= e($_SESSION['user']['name']) ?>.</p>
<div class="grid"><?php foreach($cards as $label=>$n): ?>
    <div class="card glass stat">
        <span><?= e($label) ?>
    </span>
    <b><?= e($n) ?></b>
</div><?php endforeach ?>
</div>
<a class="btn" href="<?= $admin?'appointments/list.php':($_SESSION['user']['role']==='doctor'?'profile.php#schedule':'appointments/create.php') ?>"><?= $admin?'Review appointments':($_SESSION['user']['role']==='doctor'?'Open your schedule':'Book appointment') ?></a>
