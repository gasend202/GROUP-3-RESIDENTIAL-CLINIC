<?php require '../server/includes/app.php';
$error='';
if (is_post()) {
 $name=post('name'); $email=strtolower(post('email')); $pw=post('password');
 if (strlen($name)<3||strlen($name)>100||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150||strlen($pw)<8||strlen($pw)>72) $error='Enter your name, a valid email and a password of 8 to 72 characters.';
 elseif (q('SELECT 1 FROM users WHERE email=?',[$email])->fetch()) $error='That email is already registered.';
 else { q('INSERT INTO users(name,email,password) VALUES(?,?,?)',[$name,$email,password_hash($pw,PASSWORD_DEFAULT)]); go('login.php?new=1'); }
}
view('auth',['mode'=>'register','error'=>$error]);
