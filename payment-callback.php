<?php
// payment-callback.php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/sms.php';

$authority = $_GET['Authority'] ?? '';
$status = $_GET['Status'] ?? '';

if (empty($authority) || $status !== 'OK') {
    die('❌ پرداخت ناموفق یا لغو شده.');
}

// ===== پیدا کردن درخواست با authority =====
$stmt = $pdo->prepare("SELECT * FROM user_requests WHERE authority = ?");
$stmt->execute([$authority]);
$request = $stmt->fetch();
if (!$request) {
    die('❌ درخواست نامعتبر.');
}

$amount = (int) $request['product_price'];
$merchantId = '12a4b3c3-c48c-450e-8f6e-20547dcf3853';

// ===== تأیید پرداخت =====
$data = [
    'merchant_id' => $merchantId,
    'amount' => $amount,
    'authority' => $authority
];

$ch = curl_init('https://api.zarinpal.com/pg/v4/payment/verify.json');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$result = curl_exec($ch);
curl_close($ch);

$result = json_decode($result, true);

if ($result['data']['code'] == 100) {
    $refId = $result['data']['ref_id'];
    $cardPan = $result['data']['card_pan'] ?? '';

    // ===== به‌روزرسانی درخواست =====
    $stmt = $pdo->prepare("
        UPDATE user_requests 
        SET payment_status = 'paid', 
            transaction_id = ?, 
            payment_date = NOW(), 
            status = 'done'
        WHERE id = ?
    ");
    $stmt->execute([$refId, $request['id']]);

    // ===== ارسال پیامک به کاربر =====
    $userStmt = $pdo->prepare("SELECT mobile FROM users WHERE id = ?");
    $userStmt->execute([$request['user_id']]);
    $user = $userStmt->fetch();
    if ($user) {
        $message = "✅ پرداخت شما با موفقیت انجام شد.متشکریم از اعتماد شما\n";
        $message .= "شماره پیگیری: $refId\n";
        $message .= "محصول: " . ($request['brand'] . ' ' . $request['model']) . "\n";
        $message .= "برای دریافت محصول، لطفاً با پشتیبان تماس بگیرید.\n";
        $message .= "همراه استوک";
        sendSms($user['mobile'], $message);
    }

    // ===== هدایت به صفحه نتیجه =====
    $_SESSION['payment_success'] = true;
    $_SESSION['payment_request_id'] = $request['id'];
    header('Location: payment-result.php?success=1');
    exit;
} else {
    // پرداخت ناموفق
    $stmt = $pdo->prepare("UPDATE user_requests SET payment_status = 'failed' WHERE id = ?");
    $stmt->execute([$request['id']]);
    header('Location: payment-result.php?success=0');
    exit;
}
?>