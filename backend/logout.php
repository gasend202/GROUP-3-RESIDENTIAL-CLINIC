<?php require '../server/includes/app.php';
if (is_post()) { $_SESSION=[]; setcookie(session_name(),'',time()-3600,'/'); session_destroy(); }
go('login.php');
