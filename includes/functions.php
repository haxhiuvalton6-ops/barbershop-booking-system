<?php
require_once __DIR__ . '/../config/database.php';

function sanitize(string $v): string { return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); }

function flash(string $type, string $msg): void { $_SESSION['flash'] = ['type' => $type, 'message' => $msg]; }

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) return null;
    $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f;
}

function getBarbers(): array
{
    return getDB()->query('SELECT * FROM barbers WHERE is_active = 1 ORDER BY name')->fetchAll();
}

function getServices(): array
{
    return getDB()->query('SELECT * FROM services WHERE is_active = 1 ORDER BY price')->fetchAll();
}

function getBookedSlots(int $barberId, string $date): array
{
    $stmt = getDB()->prepare("SELECT appointment_time FROM appointments WHERE barber_id = ? AND appointment_date = ? AND status != 'cancelled'");
    $stmt->execute([$barberId, $date]);
    return array_column($stmt->fetchAll(), 'appointment_time');
}

function generateSlots(string $date): array
{
    if ((int)date('N', strtotime($date)) === 7) return [];
    $slots = [];
    $start = strtotime($date . ' 09:00');
    $end = strtotime($date . ' 19:00');
    while ($start < $end) {
        if ($date !== date('Y-m-d') || $start > time()) $slots[] = date('H:i', $start);
        $start += 30 * 60;
    }
    return $slots;
}

function statusBadge(string $s): string
{
    return match ($s) {
        'pending' => '<span class="badge bg-warning text-dark">Në pritje</span>',
        'confirmed' => '<span class="badge bg-primary">Konfirmuar</span>',
        'completed' => '<span class="badge bg-success">Përfunduar</span>',
        'cancelled' => '<span class="badge bg-danger">Anuluar</span>',
        default => '<span class="badge bg-secondary">' . sanitize($s) . '</span>',
    };
}

function formatDate(string $d): string { return date('d/m/Y', strtotime($d)); }
