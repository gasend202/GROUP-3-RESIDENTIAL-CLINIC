<?php require __DIR__.'/../../server/includes/app.php';
require_login();
if (is_post()) $_SESSION['user']['role']==='admin' ? q('DELETE FROM appointments WHERE appt_id=?',[(int)post('id')])
 : q('DELETE FROM appointments WHERE appt_id=? AND user_id=?',[(int)post('id'),$_SESSION['user']['id']]);
go('appointments/list.php');
