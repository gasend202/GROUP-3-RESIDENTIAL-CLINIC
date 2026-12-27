<?php require __DIR__.'/../../server/includes/app.php';
require_role('admin');
if (is_post()) try {
 $id=(int)post('id'); $doctor=q('SELECT user_id FROM doctors WHERE doctor_id=?',[$id])->fetch();
 $pdo->beginTransaction();
 q('DELETE FROM doctors WHERE doctor_id=?',[$id]);
 if ($doctor&&$doctor['user_id']) q('DELETE FROM users WHERE user_id=?',[$doctor['user_id']]);
 $pdo->commit();
} catch (PDOException $x) {
 if ($pdo->inTransaction()) $pdo->rollBack();
 if ($x->getCode()==='23000'&&($x->errorInfo[1]??null)===1451) go('doctors/list.php?blocked=1');
 throw $x;
}
go('doctors/list.php');
