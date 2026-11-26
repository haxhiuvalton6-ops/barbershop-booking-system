<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../book.php'); exit; }

$name = trim($_POST['client_name'] ?? '');
$phone = trim($_POST['client_phone'] ?? '');
$barberId = (int)($_POST['barber_id'] ?? 0);
$serviceId = (int)($_POST['service_id'] ?? 0);
$date = $_POST['appointment_date'] ?? '';
$time = $_POST['appointment_time'] ?? '';

if (!$name || !$phone || !$barberId || !$serviceId || !$date || !$time) {
    flash('danger', 'Plotësoni të gjitha fushat.'); header('Location: ../book.php'); exit;
}

if (mb_strlen($name) < 2 || mb_strlen($phone) < 6) {
    flash('danger', 'Shkruani emrin dhe telefonin e saktë.'); header('Location: ../book.php'); exit;
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $date < date('Y-m-d')) {
    flash('danger', 'Zgjidhni një datë valide.'); header('Location: ../book.php'); exit;
}
if (date('N', strtotime($date)) === '7') {
    flash('danger', 'Nuk punojmë të dielën. Zgjidhni një ditë tjetër.'); header('Location: ../book.php'); exit;
}

$timeFmt = strlen($time) === 5 ? $time . ':00' : $time;
$booked = getBookedSlots($barberId, $date);
if (in_array($timeFmt, $booked) || in_array($time, $booked)) {
    flash('danger', 'Ky orar është i zënë. Zgjidhni tjetër.'); header('Location: ../book.php'); exit;
}

$db = getDB();
$barber = $db->prepare('SELECT name FROM barbers WHERE id=? AND is_active=1'); $barber->execute([$barberId]);
$barberName = $barber->fetchColumn();
$service = $db->prepare('SELECT name FROM services WHERE id=? AND is_active=1'); $service->execute([$serviceId]);
$serviceName = $service->fetchColumn();
if (!$barberName || !$serviceName) {
    flash('danger', 'Berberi ose shërbimi nuk është i disponueshëm.'); header('Location: ../book.php'); exit;
}

$db->prepare('INSERT INTO appointments (barber_id, service_id, client_name, client_phone, appointment_date, appointment_time) VALUES (?,?,?,?,?,?)')
   ->execute([$barberId, $serviceId, $name, $phone, $date, $timeFmt]);

flash('success', "Takimi u rezervua! $serviceName me $barberName — " . formatDate($date) . " në $time. Do t'ju telefonojmë për konfirmim.");
header('Location: ../book.php'); exit;
