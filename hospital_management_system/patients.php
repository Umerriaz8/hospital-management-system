<?php
require_once 'includes/auth.php'; require_login();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf(); $action=$_POST['action']??'';
 if($action==='save'){
  $id=(int)($_POST['id']??0); $name=trim($_POST['full_name']??''); $phone=trim($_POST['phone']??'');
  if($name===''){ $error='Patient name is required.'; }
  else {
   $data=[$name,trim($_POST['gender']??''),$_POST['date_of_birth']?:null,$phone,trim($_POST['email']??''),trim($_POST['address']??'')];
   if($id){$data[]=$id;$pdo->prepare('UPDATE patients SET full_name=?,gender=?,date_of_birth=?,phone=?,email=?,address=? WHERE id=?')->execute($data);}
   else $pdo->prepare('INSERT INTO patients(full_name,gender,date_of_birth,phone,email,address) VALUES(?,?,?,?,?,?)')->execute($data);
   header('Location: patients.php');exit;
  }
 } elseif($action==='delete'){ $pdo->prepare('DELETE FROM patients WHERE id=?')->execute([(int)$_POST['id']]);header('Location: patients.php');exit; }
}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM patients WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$rows=$pdo->query('SELECT * FROM patients ORDER BY id DESC')->fetchAll();$pageTitle='Patients';require 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="page-heading h2">Patients</h1><p class="muted">Register and manage patient details.</p></div></div>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<div class="row g-3"><div class="col-lg-4"><div class="card content-card"><h5><?= $edit?'Edit':'Add' ?> Patient</h5>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e((string)($edit['id']??''))?>">
<div class="mb-2"><label class="form-label">Full name *</label><input class="form-control" name="full_name" required value="<?=e($edit['full_name']??'')?>"></div>
<div class="mb-2"><label class="form-label">Gender</label><select class="form-select" name="gender"><option value="">Select</option><?php foreach(['Male','Female','Other'] as $g):?><option <?=($edit['gender']??'')===$g?'selected':''?>><?=$g?></option><?php endforeach;?></select></div>
<div class="mb-2"><label class="form-label">Date of birth</label><input class="form-control" type="date" name="date_of_birth" value="<?=e($edit['date_of_birth']??'')?>"></div>
<div class="mb-2"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?=e($edit['phone']??'')?>"></div>
<div class="mb-2"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?=e($edit['email']??'')?>"></div>
<div class="mb-3"><label class="form-label">Address</label><textarea class="form-control" name="address"><?=e($edit['address']??'')?></textarea></div>
<button class="btn btn-primary">Save Patient</button> <?php if($edit):?><a class="btn btn-light" href="patients.php">Cancel</a><?php endif;?></form></div></div>
<div class="col-lg-8"><div class="card content-card"><h5 class="mb-3">Patient Directory</h5><div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Phone</th><th>Gender</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=e($r['full_name'])?><div class="small-note"><?=e($r['email'])?></div></td><td><?=e($r['phone'])?></td><td><?=e($r['gender'])?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?=$r['id']?>">Edit</a> <form class="d-inline" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Delete this patient?">Delete</button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="4" class="text-center muted">No patients added yet.</td></tr><?php endif;?></tbody></table></div></div></div></div>
<?php require 'includes/footer.php'; ?>
