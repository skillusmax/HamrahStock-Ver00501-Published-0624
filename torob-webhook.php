<?php
// ================================================================
//  torob-webhook.php
//  وب‌هوک برای دریافت درخواست‌های POST از ترب
//  با ذخیره‌سازی در دیتابیس
// ================================================================

error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/config/database.php';

define('WEBHOOK_TOKEN', 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCIsInYiOiIxIn0.eyJhdWQiOiJoYW1yYWhzdG9jay5jb20iLCJleHAiOjE3ODcwNzU4NTUsIm5iZiI6MTc4Njk1NTU1NX0.iGW216SnKVKee9LrqfThriUvUJrOnpqk0MAZWlbNKp66KG_WP0z-kszixwPf4LziUGUfWn61IQlMgrvTPNidAA');

$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

if (empty($authHeader) || strpos($authHeader, 'Bearer ') !== 0) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$token = substr($authHeader, 7);
if ($token !== WEBHOOK_TOKEN) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid token']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['items']) || !is_array($input['items'])) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid input: items array is required']);
    exit;
}

$items = $input['items'];
if (count($items) > 100) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Maximum 100 items allowed']);
    exit;
}

$processedCount = 0;
$errors = [];
$now = date('Y-m-d H:i:s');

foreach ($items as $item) {
    $pageUrl = trim($item['page_url'] ?? '');
    $pageUnique = trim($item['page_unique'] ?? '');

    if (empty($pageUrl) || empty($pageUnique)) {
        $errors[] = "Missing page_url or page_unique";
        continue;
    }

    $host = parse_url($pageUrl, PHP_URL_HOST);
    if ($host !== 'hamrahstock.com' && $host !== 'www.hamrahstock.com') {
        $errors[] = "Invalid domain: $host";
        continue;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO product_sync (page_unique, page_url, last_sync, sync_status, source, created_at, updated_at)
            VALUES (?, ?, ?, 'pending', 'webhook', ?, ?)
            ON DUPLICATE KEY UPDATE
                page_url = VALUES(page_url),
                last_sync = VALUES(last_sync),
                sync_status = 'pending',
                updated_at = VALUES(updated_at)
        ");
        $stmt->execute([$pageUnique, $pageUrl, $now, $now, $now]);
        $syncId = $pdo->lastInsertId();

        $stmt = $pdo->prepare("
            INSERT INTO sync_logs (sync_id, action, status, message, created_at)
            VALUES (?, 'webhook_received', 'pending', ?, ?)
        ");
        $stmt->execute([$syncId, "دریافت درخواست برای $pageUnique", $now]);

        $processedCount++;
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
        error_log("Webhook DB Error: " . $e->getMessage());
    }
}

$log = [
    'time' => $now,
    'total_items' => count($items),
    'processed' => $processedCount,
    'errors' => $errors
];
$logFile = __DIR__ . '/logs/webhook.log';
if (!is_dir(dirname($logFile))) mkdir(dirname($logFile), 0755, true);
file_put_contents($logFile, json_encode($log, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);

http_response_code(200);
header('Content-Type: application/json');
echo json_encode(['message' => 'success']);
exit;
?>