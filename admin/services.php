<?php
require_once 'includes/layout.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'add') $db->prepare('INSERT INTO services (name, price, duration_minutes, icon) VALUES (?,?,?,?)')->execute([trim($_POST['name']), (float)$_POST['price'], (int)$_POST['duration'], trim($_POST['icon'])?:'✂️']);
    if ($_POST['action'] === 'toggle') $db->prepare('UPDATE services SET is_active=IF(is_active=1,0,1) WHERE id=?')->execute([(int)$_POST['id']]);
    header('Location: services.php'); exit;
}
$services = $db->query('SELECT * FROM services ORDER BY price')->fetchAll();
adminStart('Shërbimet', 'services');
?>
<div class="row g-4"><div class="col-lg-4"><div class="card p-3 border-0 shadow-sm">
<h6 class="fw-bold mb-3">Shto Shërbim</h6>
<form method="POST"><input type="hidden" name="action" value="add">
<div class="mb-2"><input name="name" class="form-control" placeholder="Emri *" required></div>
<div class="row g-2 mb-2"><div class="col-6"><input type="number" name="price" class="form-control" placeholder="€ *" step="0.01" required></div>
<div class="col-6"><input type="number" name="duration" class="form-control" value="30" placeholder="Min"></div></div>
<div class="mb-2"><input name="icon" class="form-control" value="✂️"></div>
<button class="btn btn-gold w-100">Shto</button></form></div></div>
<div class="col-lg-8"><div class="card border-0 shadow-sm"><table class="table mb-0">
<thead><tr><th></th><th>Emri</th><th>Çmimi</th><th>Min</th><th>Statusi</th><th></th></tr></thead><tbody>
<?php foreach ($services as $s): ?><tr><td><?= $s['icon'] ?></td><td><?= sanitize($s['name']) ?></td>
<td><?= number_format($s['price'], 2) ?>€</td><td><?= $s['duration_minutes'] ?></td>
<td><span class="badge <?= $s['is_active']?'bg-success':'bg-secondary' ?>"><?= $s['is_active']?'Aktiv':'Jo aktiv' ?></span></td>
<td><form method="POST" class="d-inline"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $s['id'] ?>">
<button class="btn btn-sm <?= $s['is_active']?'btn-outline-secondary':'btn-outline-success' ?>"><?= $s['is_active']?'Çaktivizo':'Aktivizo' ?></button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<?php adminEnd(); ?>
