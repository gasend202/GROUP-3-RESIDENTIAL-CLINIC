<?php require '../server/includes/app.php';
$error=''; $admin=($_SESSION['user']['role']??'')==='admin';
if (is_post()) {
 if (!$admin) go('403.php');
 $f=$_FILES['photo']??null; $ext=['image/jpeg'=>'jpg','image/png'=>'png'];
 $type=$f&&$f['error']===0?(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']):'';
 if (!isset($ext[$type])||$f['size']>2097152) $error='Choose a JPG or PNG under 2 MB.';
 else { $name=bin2hex(random_bytes(16)).'.'.$ext[$type];
  if (move_uploaded_file($f['tmp_name'],__DIR__."/../frontend/images/team/$name")) { q('UPDATE team_members SET photo=? WHERE member_id=?',[$name,(int)post('id')]); go('about.php'); }
  $error='The photo could not be saved.'; }
}
view('about',['members'=>q('SELECT * FROM team_members ORDER BY member_id')->fetchAll(),'admin'=>$admin,'error'=>$error]);
