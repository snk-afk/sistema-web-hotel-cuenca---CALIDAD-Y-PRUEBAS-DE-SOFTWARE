<?php
// Presentation-only browser fixtures. Run explicitly with PHP's local test server.
// This file is outside public/ and never alters application routes or its database.
declare(strict_types=1);
if (PHP_SAPI !== 'cli-server') { http_response_code(404); exit; }
$root = dirname(__DIR__, 2);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (str_starts_with($path, '/assets/')) {
    $file = realpath($root . '/public' . $path);
    $assets = realpath($root . '/public/assets');
    if (!$file || !str_starts_with($file, $assets . DIRECTORY_SEPARATOR) || !is_file($file)) { http_response_code(404); exit; }
    $types = ['js'=>'application/javascript', 'json'=>'application/json', 'css'=>'text/css'];
    header('Content-Type: ' . ($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file); exit;
}
if (str_starts_with($path, '/api/')) {
    header('Content-Type: application/json');
    echo json_encode(['status'=>'success', 'data'=>[]]); exit;
}
$page = trim($path, '/') ?: 'login';
$allowed = ['login','dashboard','rooms','guests','reservations','cashbox','expenses','folios','housekeeping','invoices','reports','store','users'];
if (!in_array($page, $allowed, true)) { http_response_code(404); exit; }
require $root . '/vendor/autoload.php';
session_save_path(sys_get_temp_dir());
\App\Support\Session::start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'Reservas'; // Must not become Reservations / Réservations.
$_SESSION['role'] = 'admin';
$shift = (object) ['id'=>1, 'expected_cash'=>0, 'initial_cash'=>0, 'opened_at'=>'2026-11-24 09:00:00', 'user_id'=>1];
$active_menu = $page;
$rooms = $categories = $tariffs = $reservations = $products = $metrics = [];
if ($page === 'dashboard') {
    foreach (['free', 'occupied', 'cleaning', 'maintenance', 'reserved'] as $index => $status) {
        $rooms[] = ['id'=>$index + 1, 'number'=>'10' . $index, 'status'=>$status,
            'category'=>'Habitaciones', 'room_category_id'=>1, 'floor'=>'1'];
    }
}
$guests = [[
    'id'=>1,'name'=>'Habitaciones','document_type'=>'DNI','document_number'=>'12345678',
    'phone'=>'987654321','email'=>'test@example.test','address'=>'Limpieza',
    'notes'=>'Reservas','stays_count'=>1,'total_spent'=>10
]];
require $root . '/views/pages/' . $page . '.php';
