<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../config/database.php';
    $stmt = getDB()->prepare('SELECT * FROM admins WHERE username=?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $a = $stmt->fetch();
    if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $a['id']; $_SESSION['admin_name'] = $a['full_name'];
        header('Location: dashboard.php'); exit;
    }
    $err = 'Kredencialet janë të gabuara.';
}
?>
<!DOCTYPE html><html lang="sq"><head><meta charset="UTF-8"><title>Admin | BarberPro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet"></head>
<body class="bg-dark d-flex align-items-center min-vh-100">
<div class="container col-md-4"><div class="booking-card p-4 text-center">
<div class="fs-1 mb-2">💈</div><h4 class="fw-bold brand-title">BarberPro Admin</h4>
<?php if ($err): ?><div class="alert alert-danger mt-3"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<form method="POST" class="mt-3 text-start">
<div class="mb-3"><label class="form-label">Përdoruesi</label><input name="username" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Fjalëkalimi</label><input type="password" name="password" class="form-control" required></div>
<button class="btn btn-gold w-100">Hyr</button></form>
</div></div></body></html>
