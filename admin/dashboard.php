<?php
require_once 'includes/layout.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
$db = getDB();
$stats = [
    'today' => $db->query("SELECT COUNT(*) FROM appointments WHERE appointment_date=CURDATE() AND status!='cancelled'")->fetchColumn(),
    'pending' => $db->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn(),
    'barbers' => $db->query('SELECT COUNT(*) FROM barbers WHERE is_active=1')->fetchColumn(),
    'total' => $db->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
];
$recent = $db->query('SELECT a.*, b.name as barber_name, s.name as service_name FROM appointments a JOIN barbers b ON a.barber_id=b.id JOIN services s ON a.service_id=s.id ORDER BY a.appointment_date DESC, a.appointment_time DESC LIMIT 8')->fetchAll();
adminStart('Dashboard', 'dash');
?>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="stat-box"><div class="fs-3 fw-bold"><?= $stats['today'] ?></div><small>Takime Sot</small></div></div>
<div class="col-md-3"><div class="stat-box"><div class="fs-3 fw-bold text-warning"><?= $stats['pending'] ?></div><small>Në Pritje</small></div></div>
<div class="col-md-3"><div class="stat-box"><div class="fs-3 fw-bold"><?= $stats['barbers'] ?></div><small>Berberë</small></div></div>
<div class="col-md-3"><div class="stat-box"><div class="fs-3 fw-bold"><?= $stats['total'] ?></div><small>Total Takime</small></div></div>
</div>
<div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">Takimet e Fundit</div>
<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Klienti</th><th>Berberi</th><th>Shërbimi</th><th>Data</th><th>Ora</th><th>Statusi</th></tr></thead><tbody>
<?php foreach ($recent as $a): ?><tr>
<td><?= sanitize($a['client_name']) ?><br><small class="text-muted"><?= sanitize($a['client_phone']) ?></small></td>
<td><?= sanitize($a['barber_name']) ?></td><td><?= sanitize($a['service_name']) ?></td>
<td><?= formatDate($a['appointment_date']) ?></td><td><?= date('H:i', strtotime($a['appointment_time'])) ?></td>
<td><?= statusBadge($a['status']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php adminEnd(); ?>
