<?php
require_once 'includes/auth.php'; require_login();
$pageTitle='Dashboard';
$counts = [];
foreach (['patients','doctors','appointments','bills'] as $table) {
    $counts[$table] = (int)$pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
}
$upcoming = $pdo->query("SELECT a.id,a.appointment_date,a.status,p.full_name AS patient,d.full_name AS doctor
 FROM appointments a JOIN patients p ON p.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id
 WHERE a.appointment_date >= NOW() ORDER BY a.appointment_date LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><h1 class="page-heading h2 mb-1">Dashboard</h1><p class="muted mb-0">Hospital overview and daily activity</p></div><span class="badge badge-soft p-2">CarePoint Administration</span></div>
<div class="row g-3 mb-4">
<?php foreach (['patients'=>'Patients','doctors'=>'Doctors','appointments'=>'Appointments','bills'=>'Bills'] as $key=>$label): ?>
<div class="col-6 col-xl-3"><div class="card stat-card"><div class="stat-label"><?= $label ?></div><div class="stat-number"><?= $counts[$key] ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="card content-card">
 <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">Upcoming Appointments</h5><a href="appointments.php" class="btn btn-sm btn-primary">Manage appointments</a></div>
 <div class="table-responsive"><table class="table"><thead><tr><th>Patient</th><th>Doctor</th><th>Date & time</th><th>Status</th></tr></thead><tbody>
 <?php foreach($upcoming as $a): ?><tr><td><?=e($a['patient'])?></td><td><?=e($a['doctor'])?></td><td><?=e($a['appointment_date'])?></td><td><span class="badge text-bg-info"><?=e($a['status'])?></span></td></tr><?php endforeach; ?>
 <?php if(!$upcoming): ?><tr><td colspan="4" class="text-center muted py-4">No upcoming appointments.</td></tr><?php endif; ?>
 </tbody></table></div>
</div>
<?php require 'includes/footer.php'; ?>
