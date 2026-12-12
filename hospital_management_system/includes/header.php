<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $pageTitle ?? 'Hospital Management';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | CarePoint HMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-nav">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold" href="index.php">✚ CarePoint HMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <?php if (!empty($_SESSION['admin_id'])): ?>
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="patients.php">Patients</a></li>
        <li class="nav-item"><a class="nav-link" href="doctors.php">Doctors</a></li>
        <li class="nav-item"><a class="nav-link" href="appointments.php">Appointments</a></li>
        <li class="nav-item"><a class="nav-link" href="records.php">Medical Records</a></li>
        <li class="nav-item"><a class="nav-link" href="billing.php">Billing</a></li>
      </ul>
      <span class="navbar-text me-3">Welcome, <?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
      <a class="btn btn-sm btn-outline-light" href="logout.php">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container-fluid px-4 py-4">
