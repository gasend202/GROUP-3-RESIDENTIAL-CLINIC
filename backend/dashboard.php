<?php require '../server/includes/app.php';
require_login(); $admin=$_SESSION['user']['role']==='admin';
if ($admin) {
 $cards=['Doctors'=>q('SELECT COUNT(*) FROM doctors')->fetchColumn()];
 foreach (['Pending','Confirmed','Cancelled'] as $s) $cards[$s]=q('SELECT COUNT(*) FROM appointments WHERE status=?',[$s])->fetchColumn();
} elseif ($_SESSION['user']['role']==='doctor') {
 $doctor=q('SELECT doctor_id FROM doctors WHERE user_id=?',[$_SESSION['user']['id']])->fetch();
 if (!$doctor) { http_response_code(403); exit('This doctor account is not linked to a clinic profile. Contact the clinic administrator.'); }
 $cards=[
  'My patients'=>q('SELECT COUNT(DISTINCT user_id) FROM appointments WHERE doctor_id=?',[$doctor['doctor_id']])->fetchColumn(),
  'Upcoming'=>q("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND status IN ('Pending','Confirmed') AND TIMESTAMP(appt_date,appt_time)>=NOW()",[$doctor['doctor_id']])->fetchColumn(),
  'Visits attended'=>q("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND status='Completed'",[$doctor['doctor_id']])->fetchColumn()
 ];
} else {
 $p=[$_SESSION['user']['id']]; $cards=['Doctors'=>q('SELECT COUNT(*) FROM doctors')->fetchColumn()];
 foreach (['Pending','Confirmed','Cancelled','Completed'] as $s) $cards[$s]=q('SELECT COUNT(*) FROM appointments WHERE status=? AND user_id=?',[$s,$_SESSION['user']['id']])->fetchColumn();
}
view('dashboard',['cards'=>$cards,'admin'=>$admin]);
