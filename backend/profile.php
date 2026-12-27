<?php require '../server/includes/app.php';
require_login();
$id=(int)$_SESSION['user']['id']; $role=$_SESSION['user']['role']; $error='';
$u=q('SELECT * FROM users WHERE user_id=?',[$id])->fetch();
$doctor=null;
if ($role==='doctor') {
 $doctor=q('SELECT * FROM doctors WHERE user_id=?',[$id])->fetch();
 if (!$doctor) { http_response_code(403); exit('This doctor account is not linked to a clinic profile. Contact the clinic administrator.'); }
}
if (is_post()) {
 $action=post('action');
 if ($action==='password') {
  $new=post('new');
  if (!password_verify(post('current'),$u['password'])||strlen($new)<8||strlen($new)>72) $error='Check your current password. The new one needs 8 to 72 characters.';
  else { q('UPDATE users SET password=? WHERE user_id=?',[password_hash($new,PASSWORD_DEFAULT),$id]); session_regenerate_id(true); go('profile.php?saved=1'); }
 } elseif ($action==='account') {
  $n=post('name'); $m=strtolower(post('email'));
  if (strlen($n)<3||strlen($n)>100||strlen($m)>150||!filter_var($m,FILTER_VALIDATE_EMAIL)||q('SELECT 1 FROM users WHERE email=? AND user_id<>?',[$m,$id])->fetch()) $error='Enter your name and a valid email that is not already used.';
  else {
   q('UPDATE users SET name=?,email=? WHERE user_id=?',[$n,$m,$id]);
   if ($doctor) q('UPDATE doctors SET name=? WHERE doctor_id=?',[$n,$doctor['doctor_id']]);
   $_SESSION['user']['name']=$n; go('profile.php?saved=1');
  }
 } elseif ($action==='photo') {
  $file=$_FILES['photo']??null;
  if (!$file||$file['error']!==UPLOAD_ERR_OK) $error='Choose an image to upload (maximum 5 MB).';
  elseif ($file['size']>5*1024*1024) $error='The image must be 5 MB or smaller.';
  else {
   $info=getimagesize($file['tmp_name']);
   $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
   $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
   if (!$info||!isset($types[$mime])) $error='Upload a valid JPG, PNG or WebP image.';
   else {
    $dir=__DIR__.'/../frontend/images/profiles';
    if (!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir)) $error='The profile photo folder is unavailable.';
    else {
     $name=bin2hex(random_bytes(16)).'.'.$types[$mime];
     if (!move_uploaded_file($file['tmp_name'],$dir.'/'.$name)) $error='The profile photo could not be saved. Please try again.';
     else { q('UPDATE users SET profile_photo=? WHERE user_id=?',[$name,$id]); go('profile.php?saved=1'); }
    }
   }
  }
 } elseif ($action==='visit'&&$doctor) {
  $apptId=(int)post('appointment_id'); $diagnosis=post('diagnosis'); $procedure=post('procedure_notes');
  $visit=q('SELECT appt_date,appt_time,status FROM appointments WHERE appt_id=? AND doctor_id=?',[$apptId,$doctor['doctor_id']])->fetch();
  if (!$visit||$visit['status']!=='Confirmed'||strtotime($visit['appt_date'].' '.$visit['appt_time'])>time()||strlen($diagnosis)>4000||strlen($procedure)>4000) $error='Only past, confirmed visits can be completed. Diagnosis and procedure notes must each be 4,000 characters or fewer.';
  else { q("UPDATE appointments SET diagnosis=?,procedure_notes=?,status='Completed' WHERE appt_id=? AND doctor_id=?",[$diagnosis,$procedure,$apptId,$doctor['doctor_id']]); go('profile.php?saved=1#schedule'); }
 } else $error='That profile action is not available.';
}
$appointments=[];
if ($role==='patient') {
 $appointments=q('SELECT a.*,d.name doctor,d.speciality FROM appointments a JOIN doctors d USING(doctor_id) WHERE a.user_id=? ORDER BY a.appt_date DESC,a.appt_time DESC',[$id])->fetchAll();
} elseif ($doctor) {
 $appointments=q('SELECT a.*,u.name patient,u.email patient_email FROM appointments a JOIN users u USING(user_id) WHERE a.doctor_id=? ORDER BY a.appt_date DESC,a.appt_time DESC',[$doctor['doctor_id']])->fetchAll();
}
$now=time(); $upcoming=[]; $attended=[]; $other=[];
foreach ($appointments as $appointment) {
 if ($appointment['status']==='Completed') $attended[]=$appointment;
 elseif ($appointment['status']!=='Cancelled'&&strtotime($appointment['appt_date'].' '.$appointment['appt_time'])>=$now) $upcoming[]=$appointment;
 else $other[]=$appointment;
}
view('profile',['u'=>$u,'doctor'=>$doctor,'role'=>$role,'error'=>$error,'upcoming'=>$upcoming,'attended'=>$attended,'other'=>$other]);
