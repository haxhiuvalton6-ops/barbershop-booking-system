<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function isLoggedIn(): bool { return isset($_SESSION['admin_id']); }
function requireLogin(): void { if (!isLoggedIn()) { header('Location: login.php'); exit; } }
function getAdminName(): string { return $_SESSION['admin_name'] ?? 'Admin'; }
