<?php require __DIR__.'/../../server/includes/app.php';
require_login(); $admin=$_SESSION['user']['role']==='admin'; $uid=$_SESSION['user']['id'];
if (is_post()) {
 $s=post('status'); $id=(int)post('id');
 if ($admin && in_array($s,['Confirmed','Cancelled'],true)) q("UPDATE appointments SET status=? WHERE appt_id=? AND status<>'Cancelled'",[$s,$id]);
 elseif (!$admin && $s==='Cancelled') q('UPDATE appointments SET status=? WHERE appt_id=? AND user_id=?',[$s,$id,$uid]);
 go('appointments/list.php');
}
$t="%".term()."%";
$from='FROM appointments a JOIN doctors d USING(doctor_id) JOIN users u ON u.user_id=a.user_id WHERE (d.name LIKE ? OR u.name LIKE ? OR a.status LIKE ?)'; $p=[$t,$t,$t];
if (!$admin) { $from.=' AND a.user_id=?'; $p[]=$uid; }
[$rows,$page,$pages]=paginate('a.*,d.name doctor,d.speciality,u.name patient',$from,$p,'appt_date DESC,appt_time');
view('appointments',['rows'=>$rows,'admin'=>$admin,'page'=>$page,'pages'=>$pages]);
