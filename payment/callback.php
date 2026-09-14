<?php
// payment/callback.php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/zarinpal.php';
require_once __DIR__ . '/../includes/sms.php';

$merchantId = '12a4b3c3-c48c-450e-8f6e-20547dcf3853';
$sandbox = false;

$authority = $_GET['Authority'] ?? null;
$status = $_GET['Status'] ?? null;

if (!$authority || $status !== 'OK') {
    die('❌ پرداخت ناموفق یا انصراف کاربر.');
}

// ===== دریافت اطلاعات از سشن =====
$amount = $_SESSION['payment_amount'] ?? 0;
$productId = $_SESSION['payment_product_id'] ?? null;
$requestId = $_SESSION['payment_request_id'] ?? null;
$phone = $_SESSION['payment_phone'] ?? null;

if (!$amount || !$phone) {
    die('❌ اطلاعات پرداخت یافت نشد.');
}

// ===== تأیید پرداخت =====
$zarinpal = new ZarinPal($merchantId, $sandbox);
$result = $zarinpal->verify($authority, $amount);

if (!$result['success']) {
    die('❌ خطا در تأیید پرداخت: ' . ($result['message'] ?? 'نامشخص'));
}

$refId = $result['ref_id'];

// ===== ذخیره در دیتابیس =====
try {
    $stmt = $pdo->prepare("
        INSERT INTO payments (user_id, product_id, request_id, amount, ref_id, authority, phone, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'completed', NOW())
    ");
    $userId = $_SESSION['user_id'] ?? null;
    $stmt->execute([$userId, $productId, $requestId, $amount, $refId, $authority, $phone]);

    $paymentId = $pdo->lastInsertId();

    // ===== به‌روزرسانی وضعیت درخواست =====
    if ($requestId) {
        $stmt = $pdo->prepare("UPDATE user_requests SET status = 'paid', payment_id = ? WHERE id = ?");
        $stmt->execute([$paymentId, $requestId]);
    }

    // ===== ارسال پیامک =====
    $message = "✅ پرداخت شما با موفقیت انجام شد.\n";
    $message .= "شماره پیگیری: $refId\n";
    $message .= "مبلغ: " . number_format($amount) . " تومان\n";
    $message .= "برای دریافت محصول، لطفاً با پشتیبانی تماس بگیرید.";
    sendSms($phone, $message);

    // ===== ذخیره در سشن برای نمایش پیام موفقیت =====
    $_SESSION['payment_success'] = true;
    $_SESSION['payment_ref_id'] = $refId;
    $_SESSION['payment_amount'] = $amount;

    // ===== هدایت به پنل کاربری =====
    header('Location: /dashboard/index.php?payment=success');
    exit;

} catch (PDOException $e) {
    die('❌ خطا در ذخیره اطلاعات پرداخت: ' . $e->getMessage());
}
?>