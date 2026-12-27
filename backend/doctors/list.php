<?php require __DIR__.'/../../server/includes/app.php';
require_role('admin'); $s="%".term()."%";
[$rows,$page,$pages]=paginate('*','FROM doctors WHERE name LIKE ? OR speciality LIKE ?',[$s,$s],'name');
view('doctors',['doctors'=>$rows,'page'=>$page,'pages'=>$pages,'error'=>isset($_GET['blocked'])?'This doctor has appointments and cannot be deleted.':'']);
