<?php require '../server/includes/app.php';
$error=isset($_GET['expired'])?'Your session expired. Please log in again.':'';
if (is_post()) {
 $email=substr(strtolower(post('email')),0,150); $pw=post('password'); $k=[$email,$_SERVER['REMOTE_ADDR']];
 $fails=q('SELECT COUNT(*) FROM login_attempts WHERE email=? AND ip=? AND created_at>NOW()-INTERVAL 15 MINUTE',$k)->fetchColumn();
 $u=q('SELECT * FROM users WHERE email=?',[$email])->fetch();
 if ($fails>=5) $error='Too many attempts. Try again in 15 minutes.';
 elseif ($u && $u['status']==='active' && password_verify($pw,$u['password'])) {
  if (password_needs_rehash($u['password'],PASSWORD_DEFAULT)) q('UPDATE users SET password=? WHERE user_id=?',[password_hash($pw,PASSWORD_DEFAULT),$u['user_id']]);
  q('DELETE FROM login_attempts WHERE email=? AND ip=?',$k); session_regenerate_id(true);
  $_SESSION['user']=['id'=>$u['user_id'],'name'=>$u['name'],'role'=>$u['role']]; go('dashboard.php');
 } else { q('INSERT INTO login_attempts(email,ip) VALUES(?,?)',$k); $error='Email or password is incorrect.'; }
}
view('auth',['mode'=>'login','error'=>$error]);
