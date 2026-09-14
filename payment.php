<?php
// payment.php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/sms.php';

// ===== دریافت پارامترها =====
$productId = $_GET['product_id'] ?? '';
$phone = $_GET['phone'] ?? '';

if (empty($productId)) {
    die('❌ شناسه محصول مشخص نشده است.');
}

// ===== اگر کاربر لاگین نیست و شماره موبایل داده شده، در سشن ذخیره کن =====
if (!isset($_SESSION['user_id']) && !empty($phone)) {
    $_SESSION['temp_phone'] = $phone;
}

// ===== دریافت اطلاعات محصول از proxy.php =====
$proxyUrl = 'https://hamrahstock.com/proxy.php';
$ch = curl_init($proxyUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
curl_close($ch);

$allProducts = json_decode($response, true);
$product = null;
foreach ($allProducts as $p) {
    if (trim($p['آیدی کالا'] ?? '') === $productId) {
        $product = $p;
        break;
    }
}

if (!$product) {
    die('❌ محصول یافت نشد.');
}

$price = (int) filter_var($product['مبلغ(تومان)'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
if ($price <= 0 || $price > 999999999) {
    die('❌ قیمت محصول نامعتبر است.');
}

$title = $product['نشانه کالا برای تایتل'] ?? $product['مدل'] ?? 'محصول';

// ===== اگر کاربر لاگین نیست، با شماره موبایل ثبت/ورود کن =====
if (!isset($_SESSION['user_id']) && !empty($_SESSION['temp_phone'])) {
    $phone = $_SESSION['temp_phone'];
    // پیدا یا ایجاد کاربر
    $stmt = $pdo->prepare("SELECT id FROM users WHERE mobile = ?");
    $stmt->execute([$phone]);
    $user = $stmt->fetch();
    if (!$user) {
        $stmt = $pdo->prepare("INSERT INTO users (mobile, created_at) VALUES (?, NOW())");
        $stmt->execute([$phone]);
        $userId = $pdo->lastInsertId();
    } else {
        $userId = $user['id'];
    }
    // لاگین کاربر
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_mobile'] = $phone;
    $_SESSION['is_logged_in'] = true;
    // به‌روزرسانی user_id برای کاربر
}

// ===== ثبت درخواست خرید در دیتابیس =====
$userId = $_SESSION['user_id'] ?? 0;
if ($userId <= 0) {
    die('❌ کاربر نامعتبر است.');
}

$stmt = $pdo->prepare("
    INSERT INTO user_requests 
    (user_id, request_type, brand, model, specs, price, product_price, payment_status, status, created_at)
    VALUES (?, 'خرید', ?, ?, ?, ?, ?, 'pending', 'processing', NOW())
");
$brand = $product['برند'] ?? '';
$model = $product['مدل'] ?? '';
$specs = ($product['سی پی یو'] ?? '') . ' / ' . ($product['رم'] ?? '') . ' / ' . ($product['هارد'] ?? '');
$stmt->execute([$userId, $brand, $model, $specs, $price, $price]);
$requestId = $pdo->lastInsertId();

// ================================================================
//  ارسال به درگاه زرین‌پال
// ================================================================
$merchantId = '12a4b3c3-c48c-450e-8f6e-20547dcf3853';
$callbackUrl = 'https://hamrahstock.com/payment-callback.php';
$amount = $price; // به تومان (واحد ریال نیست، زرین‌پال تومان قبول می‌کند)
$description = "خرید محصول: $title (شناسه: $productId)";

$data = [
    'merchant_id' => $merchantId,
    'amount' => $amount,
    'callback_url' => $callbackUrl,
    'description' => $description,
    'metadata' => ['request_id' => $requestId]
];

$ch = curl_init('https://api.zarinpal.com/pg/v4/payment/request.json');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$result = curl_exec($ch);
curl_close($ch);

$result = json_decode($result, true);

if ($result['data']['code'] == 100) {
    $authority = $result['data']['authority'];
    // ذخیره authority در دیتابیس
    $stmt = $pdo->prepare("UPDATE user_requests SET authority = ? WHERE id = ?");
    $stmt->execute([$authority, $requestId]);

    // هدایت به درگاه
    header('Location: https://www.zarinpal.com/pg/StartPay/' . $authority);
    exit;
} else {
    die('❌ خطا در اتصال به درگاه زرین‌پال: ' . ($result['errors']['message'] ?? 'نامشخص'));
}
?>