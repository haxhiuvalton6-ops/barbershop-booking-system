<?php
require_once 'includes/layout.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'add') $db->prepare('INSERT INTO barbers (name, specialty) VALUES (?,?)')->execute([trim($_POST['name']), trim($_POST['specialty'])]);
    if ($_POST['action'] === 'toggle') $db->prepare('UPDATE barbers SET is_active=IF(is_active=1,0,1) WHERE id=?')->execute([(int)$_POST['id']]);
    header('Location: barbers.php'); exit;
}
$barbers = $db->query('SELECT * FROM barbers ORDER BY name')->fetchAll();
adminStart('Berberët', 'barbers');
?>
<div class="row g-4"><div class="col-lg-4"><div class="card p-3 border-0 shadow-sm">
<h6 class="fw-bold mb-3">Shto Berber</h6>
<form method="POST"><input type="hidden" name="action" value="add">
<div class="mb-2"><input name="name" class="form-control" placeholder="Emri *" required></div>
<div class="mb-2"><input name="specialty" class="form-control" placeholder="Specialiteti"></div>
<button class="btn btn-gold w-100">Shto</button></form></div></div>
<div class="col-lg-8"><div class="card border-0 shadow-sm"><table class="table mb-0">
<thead><tr><th>Emri</th><th>Specialiteti</th><th>Statusi</th><th></th></tr></thead><tbody>
<?php foreach ($barbers as $b): ?><tr><td><?= sanitize($b['name']) ?></td><td><?= sanitize($b['specialty']) ?></td>
<td><span class="badge <?= $b['is_active']?'bg-success':'bg-secondary' ?>"><?= $b['is_active']?'Aktiv':'Jo aktiv' ?></span></td>
<td><form method="POST" class="d-inline"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $b['id'] ?>">
<button class="btn btn-sm <?= $b['is_active']?'btn-outline-secondary':'btn-outline-success' ?>"><?= $b['is_active']?'Çaktivizo':'Aktivizo' ?></button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<?php adminEnd(); ?>
