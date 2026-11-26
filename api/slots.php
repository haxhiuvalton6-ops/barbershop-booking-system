<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/functions.php';
$date = $_GET['date'] ?? '';
$barberId = (int)($_GET['barber_id'] ?? 0);
if (!$date || !$barberId || $date < date('Y-m-d')) { echo json_encode(['slots'=>[]]); exit; }
$booked = getBookedSlots($barberId, $date);
$result = [];
foreach (generateSlots($date) as $slot) {
    $t = $slot . ':00';
    $result[] = ['time' => $slot, 'booked' => in_array($t, $booked) || in_array($slot, $booked)];
}
echo json_encode(['slots' => $result]);
