<?php
// ================================================================
//  sync-products.php
//  پردازش محصولات pending برای ارسال به ترب (Cron Job)
// ================================================================

require_once __DIR__ . '/config/database.php';

$now = date('Y-m-d H:i:s');

// دریافت محصولات pending
$stmt = $pdo->prepare("
    SELECT id, page_unique, page_url, retry_count
    FROM product_sync
    WHERE sync_status = 'pending' AND retry_count < 3
    LIMIT 50
");
$stmt->execute();
$products = $stmt->fetchAll();

if (empty($products)) {
    echo "✅ هیچ محصولی برای همگام‌سازی وجود ندارد.\n";
    exit;
}

echo "🔄 پردازش " . count($products) . " محصول برای همگام‌سازی با ترب...\n";

foreach ($products as $product) {
    $syncId = $product['id'];
    $pageUnique = $product['page_unique'];
    $pageUrl = $product['page_url'];

    try {
        // ===== در اینجا می‌توانید درخواست به API ترب بزنید =====
        // یا هر عملیات دیگری برای همگام‌سازی
        
        // به‌روزرسانی وضعیت به synced
        $stmt = $pdo->prepare("
            UPDATE product_sync
            SET sync_status = 'synced', last_sync = ?, updated_at = ?
            WHERE id = ?
        ");
        $stmt->execute([$now, $now, $syncId]);

        // ثبت لاگ موفق
        $stmt = $pdo->prepare("
            INSERT INTO sync_logs (sync_id, action, status, message, created_at)
            VALUES (?, 'sync_success', 'success', ?, ?)
        ");
        $stmt->execute([$syncId, "همگام‌سازی موفق برای $pageUnique", $now]);

        echo "✅ $pageUnique همگام‌سازی شد.\n";

    } catch (PDOException $e) {
        // افزایش retry_count
        $stmt = $pdo->prepare("
            UPDATE product_sync
            SET retry_count = retry_count + 1, 
                last_error = ?,
                sync_status = CASE WHEN retry_count >= 3 THEN 'failed' ELSE 'pending' END,
                updated_at = ?
            WHERE id = ?
        ");
        $stmt->execute([$e->getMessage(), $now, $syncId]);

        // ثبت لاگ خطا
        $stmt = $pdo->prepare("
            INSERT INTO sync_logs (sync_id, action, status, message, created_at)
            VALUES (?, 'sync_failed', 'failed', ?, ?)
        ");
        $stmt->execute([$syncId, "خطا: " . $e->getMessage(), $now]);

        echo "❌ خطا در همگام‌سازی $pageUnique: " . $e->getMessage() . "\n";
    }
}

echo "✅ پردازش کامل شد.\n";
?>