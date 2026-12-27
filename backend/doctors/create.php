<?php require __DIR__.'/../../server/includes/app.php';
require_role('admin'); $error=''; $edit=['name'=>'','speciality'=>'','user_id'=>null,'email'=>''];
$isEdit=basename($_SERVER['SCRIPT_NAME'])==='edit.php'; $id=(int)($_GET['id']??0);
if ($isEdit && !($edit=q('SELECT d.*,u.email FROM doctors d LEFT JOIN users u ON u.user_id=d.user_id WHERE d.doctor_id=?',[$id])->fetch())) go('doctors/list.php');
if (is_post()) {
 $n=post('name'); $sp=post('speciality'); $email=strtolower(post('email')); $password=post('password');
 $needsAccount=!$isEdit||empty($edit['user_id']);
 $duplicate=q('SELECT 1 FROM users WHERE email=? AND user_id<>?',[$email,(int)($edit['user_id']??0)])->fetch();
 if ($n===''||$sp===''||strlen($n)>100||strlen($sp)>100) $error='Enter a name and speciality (up to 100 characters).';
 elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150||$duplicate) $error='Enter an email address that is not already in use.';
 elseif (($needsAccount||$password!=='')&&(strlen($password)<8||strlen($password)>72)) $error='The doctor password must be 8 to 72 characters.';
 else {
  try {
   $pdo->beginTransaction();
   if (!empty($edit['user_id'])) {
    if ($password!=='') q('UPDATE users SET name=?,email=?,password=? WHERE user_id=?',[$n,$email,password_hash($password,PASSWORD_DEFAULT),$edit['user_id']]);
    else q('UPDATE users SET name=?,email=? WHERE user_id=?',[$n,$email,$edit['user_id']]);
    q('UPDATE doctors SET name=?,speciality=? WHERE doctor_id=?',[$n,$sp,$id]);
   } else {
    q("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'doctor')",[$n,$email,password_hash($password,PASSWORD_DEFAULT)]);
    $accountId=(int)$pdo->lastInsertId();
    if ($isEdit) q('UPDATE doctors SET name=?,speciality=?,user_id=? WHERE doctor_id=?',[$n,$sp,$accountId,$id]);
    else q('INSERT INTO doctors(name,speciality,user_id) VALUES(?,?,?)',[$n,$sp,$accountId]);
   }
   $pdo->commit(); go('doctors/list.php');
  } catch (PDOException $x) {
   if ($pdo->inTransaction()) $pdo->rollBack();
   if ($x->getCode()!=='23000'||($x->errorInfo[1]??null)!==1062) throw $x;
   $error='That email address is already in use.';
  }
 }
}
view('doctor_form',['edit'=>$edit,'isEdit'=>$isEdit,'needsAccount'=>empty($edit['user_id']),'error'=>$error]);
