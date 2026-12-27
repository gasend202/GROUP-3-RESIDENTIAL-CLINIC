<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
<base href="<?= e(BASE) ?>">
<title>Group 3 Residential Clinic</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../frontend/css/style.css?v=<?= filemtime(__DIR__.'/../css/style.css') ?>">
</head>

<body>
<header class="nav glass"><a class="brand" href="index.php">Group 3 Residential Clinic</a>
<nav>
    <a href="about.php">About Us</a>
<?php $navUser=$_SESSION['user']??null; if(!$navUser): ?>
    <a href="login.php">Log in</a>
    <a class="btn" href="register.php">Register</a>
<?php else: ?><a href="dashboard.php">Overview</a>
<?php if($navUser['role']==='admin'): ?>
    <a href="doctors/list.php">Doctors</a>
    <a href="appointments/list.php">All appointments</a>
<?php elseif($navUser['role']==='patient'): ?>
    <a href="appointments/create.php">Book appointment</a>
    <a href="appointments/list.php">My appointments</a>
<?php else: ?>
    <a href="profile.php#schedule">My schedule</a>
<?php endif ?>
<a href="profile.php">Profile</a>
<form method="post" action="logout.php"><?= csrf() ?>
<button>Log out</button>
</form>
<?php endif ?>
</nav>
</header>
<main>
<?php if(!empty($error)): ?>
    <p class="alert glass" role="alert"><?= e($error) ?></p>
    <?php endif ?>
