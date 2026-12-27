<?php require __DIR__.'/../../server/includes/app.php';
$isEdit=basename($_SERVER['SCRIPT_NAME'])==='edit.php';
$isEdit?require_login():require_role('patient');
$admin=$_SESSION['user']['role']==='admin'; $uid=$_SESSION['user']['id']; $id=(int)($_GET['id']??0);
$a=['doctor_id'=>'','appt_date'=>'','appt_time'=>''];
if ($isEdit) { $a=q('SELECT * FROM appointments WHERE appt_id=?',[$id])->fetch();
 if (!$a || (!$admin && ($a['user_id']!=$uid || $a['status']!=='Pending'))) go('403.php'); }
$error=''; $times=['09:00','09:30','10:00','10:30','11:00','11:30','14:00','14:30','15:00','15:30'];
if (is_post()) {
 $doc=(int)post('doctor'); $date=post('date'); $time=post('time'); $d=DateTime::createFromFormat('Y-m-d H:i',"$date $time");
 if (!q('SELECT 1 FROM doctors WHERE doctor_id=?',[$doc])->fetch()||!in_array($time,$times,true)||!$d||$d->format('Y-m-d H:i')!=="$date $time"||$d<new DateTime()) $error='Choose a doctor and a future date and time.';
 else try {
  $isEdit?q('UPDATE appointments SET doctor_id=?,appt_date=?,appt_time=? WHERE appt_id=?',[$doc,$date,$time,$id])
   :q('INSERT INTO appointments(user_id,doctor_id,appt_date,appt_time) VALUES(?,?,?,?)',[$uid,$doc,$date,$time]);
  go('appointments/list.php');
 } catch (PDOException $x) { if ($x->getCode()!=='23000') throw $x; $error='That time is taken. Pick another.'; }
}
view('book',['a'=>$a,'isEdit'=>$isEdit,'error'=>$error,'times'=>$times,'doctors'=>q('SELECT * FROM doctors ORDER BY name')->fetchAll()]);
