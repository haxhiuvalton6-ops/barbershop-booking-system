<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/functions.php';
$cur = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle).' | ' : '' ?>BarberPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand brand-title" href="index.php"><i class="bi bi-scissors me-2"></i>BarberPro</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item"><a class="nav-link <?= $cur==='index'?'active':'' ?>" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $cur==='services'?'active':'' ?>" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link <?= $cur==='book'?'active':'' ?>" href="book.php">Book Now</a></li>
                <li class="nav-item ms-2"><a class="btn btn-gold btn-sm px-3" href="book.php">Rezervo</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="main-content">
