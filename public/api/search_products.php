<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../../config/database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!isset($_SESSION['user'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
$q = trim((string)($_GET['q'] ?? ''));
if (mb_strlen($q) > 100) { http_response_code(400); echo json_encode(['error'=>'Search query too long']); exit; }
$stmt = $pdo->prepare('SELECT product_id,name,category,stock,reorder_level,price FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY name LIMIT 30');
$term = '%' . $q . '%';
$stmt->execute([$term,$term]);
echo json_encode(['results'=>$stmt->fetchAll(), 'can_manage'=>($_SESSION['user']['role'] ?? '') === 'admin'], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
