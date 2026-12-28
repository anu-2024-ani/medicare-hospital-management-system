<?php
require_once 'includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['department_name']??'');if($name!==''){try{$s=$pdo->prepare("INSERT INTO departments(department_name,description) VALUES(?,?)");$s->execute([$name,trim($_POST['description']??'')?:null]);flash('Department added.');}catch(PDOException $e){flash('Department already exists or could not be saved.','error');}}redirect('departments.php');}
$rows=$pdo->query("SELECT d.*,COUNT(doc.doctor_id) doctor_count FROM departments d LEFT JOIN doctors doc ON doc.department_id=d.department_id GROUP BY d.department_id ORDER BY d.department_name")->fetchAll();
$pageTitle='Departments';require 'includes/header.php';?>
<div class="card"><h1>Departments</h1><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Department name</label><input name="department_name" required><label>Description</label><input name="description"><button>Add Department</button></form></div>
<div class="card"><table><tr><th>Department</th><th>Description</th><th>Doctors</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['department_name'])?></td><td><?=e($r['description'])?></td><td><?=e($r['doctor_count'])?></td></tr><?php endforeach;?></table></div>
<?php require 'includes/footer.php';?>
