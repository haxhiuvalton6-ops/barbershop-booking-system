<?php
require_once 'includes/layout.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
$db = getDB();
if (isset($_GET['status'], $_GET['id'])) {
    $ok = ['pending','confirmed','completed','cancelled'];
    if (in_array($_GET['status'], $ok)) $db->prepare('UPDATE appointments SET status=? WHERE id=?')->execute([$_GET['status'], (int)$_GET['id']]);
    header('Location: appointments.php'); exit;
}
$appts = $db->query('SELECT a.*, b.name as barber_name, s.name as service_name, s.price FROM appointments a JOIN barbers b ON a.barber_id=b.id JOIN services s ON a.service_id=s.id ORDER BY a.appointment_date DESC, a.appointment_time DESC')->fetchAll();
adminStart('Takimet', 'appts');
?>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead class="table-light"><tr><th>Klienti</th><th>Berberi</th><th>Shërbimi</th><th>Data & Ora</th><th>Çmimi</th><th>Statusi</th><th>Veprim</th></tr></thead><tbody>
<?php foreach ($appts as $a): ?><tr>
<td><strong><?= sanitize($a['client_name']) ?></strong><br><small><?= sanitize($a['client_phone']) ?></small></td>
<td><?= sanitize($a['barber_name']) ?></td><td><?= sanitize($a['service_name']) ?></td>
<td><?= formatDate($a['appointment_date']) ?> <?= date('H:i', strtotime($a['appointment_time'])) ?></td>
<td><?= number_format($a['price'], 2) ?>€</td><td><?= statusBadge($a['status']) ?></td>
<td><div class="dropdown"><button class="btn btn-sm btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown">Ndrysho</button>
<ul class="dropdown-menu">
<li><a class="dropdown-item" href="?status=confirmed&id=<?= $a['id'] ?>">Konfirmo</a></li>
<li><a class="dropdown-item" href="?status=completed&id=<?= $a['id'] ?>">Përfundo</a></li>
<li><a class="dropdown-item text-danger" href="?status=cancelled&id=<?= $a['id'] ?>">Anulo</a></li>
</ul></div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php adminEnd(); ?>
