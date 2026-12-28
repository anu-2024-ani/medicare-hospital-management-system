<?php
require_once 'includes/functions.php';
require_login();
$stats = [
 'patients' => (int)$pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn(),
 'doctors' => (int)$pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn(),
 'appointments' => (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()")->fetchColumn(),
 'pending' => (int)$pdo->query("SELECT COUNT(*) FROM bills WHERE payment_status='Pending'")->fetchColumn()
];
$upcoming = $pdo->query("SELECT a.*, p.name patient_name, d.name doctor_name FROM appointments a JOIN patients p ON p.patient_id=a.patient_id JOIN doctors d ON d.doctor_id=a.doctor_id WHERE a.appointment_date >= CURDATE() AND a.status='Scheduled' ORDER BY a.appointment_date,a.appointment_time LIMIT 8")->fetchAll();
$pageTitle='Dashboard'; require 'includes/header.php';
?>
<section class="hero"><h1>Welcome, <?= e($_SESSION['admin_name']) ?> 👋</h1><p>Hospital operations at a glance.</p></section>
<div class="grid">
<?php foreach (['patients'=>'Total Patients','doctors'=>'Doctors','appointments'=>"Today's Appointments",'pending'=>'Pending Bills'] as $key=>$label): ?>
<div class="card"><div class="muted"><?= e($label) ?></div><div class="stat"><?= $stats[$key] ?></div></div>
<?php endforeach; ?>
</div>
<div class="card"><h2>Upcoming Appointments</h2><div class="table-wrap"><table><tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr>
<?php foreach($upcoming as $a): ?><tr><td><?= e($a['appointment_date']) ?></td><td><?= e(substr($a['appointment_time'],0,5)) ?></td><td><?= e($a['patient_name']) ?></td><td><?= e($a['doctor_name']) ?></td><td><span class="badge"><?= e($a['status']) ?></span></td></tr><?php endforeach; ?>
</table></div><?php if(!$upcoming): ?><p class="empty">No upcoming appointments.</p><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
