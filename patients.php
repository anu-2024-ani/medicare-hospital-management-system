<?php
require_once 'includes/functions.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['name']??''); $phone=trim($_POST['phone']??'');
 if($name==='' || $phone===''){flash('Name and phone are required.','error');redirect('patients.php');}
 $code='PT'.date('ymd').strtoupper(bin2hex(random_bytes(2)));
 $stmt=$pdo->prepare("INSERT INTO patients(patient_code,name,date_of_birth,gender,phone,email,address,blood_group) VALUES(?,?,?,?,?,?,?,?)");
 $stmt->execute([$code,$name,$_POST['date_of_birth']?:null,$_POST['gender'],$phone,trim($_POST['email']??'')?:null,trim($_POST['address']??'')?:null,$_POST['blood_group']?:null]);
 flash('Patient registered successfully.'); redirect('patients.php');
}
$q=trim($_GET['q']??''); $stmt=$pdo->prepare("SELECT * FROM patients WHERE name LIKE ? OR patient_code LIKE ? OR phone LIKE ? ORDER BY patient_id DESC");
$like="%$q%";$stmt->execute([$like,$like,$like]);$patients=$stmt->fetchAll();
$pageTitle='Patients';require 'includes/header.php';
?>
<div class="card"><h1>Patient Management</h1><form method="get"><input name="q" placeholder="Search name, patient ID or phone" value="<?=e($q)?>"><button>Search</button></form></div>
<div class="card"><h2>Register Patient</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="form-grid">
<div><label>Full name *</label><input name="name" required></div>
<div><label>Phone *</label><input name="phone" required></div>
<div><label>Date of birth</label><input type="date" name="date_of_birth"></div>
<div><label>Gender *</label><select name="gender" required><option>Female</option><option>Male</option><option>Other</option></select></div>
<div><label>Email</label><input type="email" name="email"></div>
<div><label>Blood group</label><select name="blood_group"><option value="">Select</option><?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $b):?><option><?=e($b)?></option><?php endforeach;?></select></div>
</div><label>Address</label><textarea name="address"></textarea><button>Save Patient</button></form></div>
<div class="card"><h2>Patient Records</h2><div class="table-wrap"><table><tr><th>Patient ID</th><th>Name</th><th>Gender</th><th>Phone</th><th>Blood Group</th></tr>
<?php foreach($patients as $p):?><tr><td><?=e($p['patient_code'])?></td><td><?=e($p['name'])?></td><td><?=e($p['gender'])?></td><td><?=e($p['phone'])?></td><td><?=e($p['blood_group'])?></td></tr><?php endforeach;?></table></div><?php if(!$patients):?><p class="empty">No patient records found.</p><?php endif;?></div>
<?php require 'includes/footer.php';?>
