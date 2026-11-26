<?php
require_once __DIR__ . '/../../includes/auth.php';
function adminStart(string $title, string $active): void { requireLogin(); ?>
<!DOCTYPE html><html lang="sq"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($title) ?> | BarberPro Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet"></head><body>
<button class="btn btn-dark d-lg-none position-fixed top-0 start-0 m-2 z-3" id="adminMenu" aria-label="Menu"><i class="bi bi-list"></i></button>
<div class="d-flex"><aside class="admin-side" id="adminSide">
<div class="p-3 text-warning fw-bold border-bottom border-secondary"><i class="bi bi-scissors me-2"></i>BarberPro</div>
<nav class="nav flex-column py-2">
<a class="nav-link <?= $active==='dash'?'active':'' ?>" href="dashboard.php"><i class="bi bi-grid me-2"></i>Dashboard</a>
<a class="nav-link <?= $active==='appts'?'active':'' ?>" href="appointments.php"><i class="bi bi-calendar me-2"></i>Takimet</a>
<a class="nav-link <?= $active==='barbers'?'active':'' ?>" href="barbers.php"><i class="bi bi-person me-2"></i>Berberët</a>
<a class="nav-link <?= $active==='services'?'active':'' ?>" href="services.php"><i class="bi bi-scissors me-2"></i>Shërbimet</a>
<hr class="border-secondary mx-3">
<a class="nav-link" href="../index.php" target="_blank"><i class="bi bi-globe me-2"></i>Webfaqja</a>
<a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i>Dil</a>
</nav></aside><div class="admin-main flex-grow-1"><h4 class="fw-bold mb-4"><?= htmlspecialchars($title) ?></h4>
<?php }
function adminEnd(): void { ?></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>document.getElementById('adminMenu')?.addEventListener('click',()=>document.getElementById('adminSide')?.classList.toggle('open'));</script></body></html><?php }
