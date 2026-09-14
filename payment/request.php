<?php
// payment/request.php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/zarinpal.php';
require_once __DIR__ . '/../includes/sms.php';

// ===== تنظیمات =====
$merchantId = '12a4b3c3-c48c-450e-8f6e-20547dcf3853';
$sandbox = false;
$callbackUrl = 'https://hamrahstock.com/payment/callback.php';

// ===== دریافت اطلاعات =====
$productId = $_GET['product_id'] ?? $_POST['product_id'] ?? null;
$requestId = $_GET['request_id'] ?? $_POST['request_id'] ?? null;
$phone = $_POST['phone'] ?? $_SESSION['user_mobile'] ?? null;

if (!$productId && !$requestId) {
    die('❌ اطلاعات محصول یا درخواست یافت نشد.');
}

// ===== بررسی لاگین =====
$isLoggedIn = isset($_SESSION['user_id']) && isset($_SESSION['is_logged_in']);

if (!$isLoggedIn) {
    // کاربر مهمان - فقط شماره موبایل گرفته می‌شود
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['phone'])) {
        $phone = trim($_POST['phone']);
        if (!preg_match('/^09[0-9]{9}$/', $phone)) {
            $error = '❌ شماره موبایل نامعتبر است.';
        } else {
            $_SESSION['temp_phone'] = $phone;
            $_SESSION['temp_product_id'] = $productId;
            $_SESSION['temp_request_id'] = $requestId;
            // ادامه به پرداخت
        }
    } elseif (!isset($_SESSION['temp_phone']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        // نمایش فرم ورود شماره موبایل
        ?>
        <!DOCTYPE html>
        <html dir="rtl" lang="fa">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>پرداخت | همراه استوک</title>
            <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet" />
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
            <style>
                * { margin:0; padding:0; box-sizing:border-box; font-family:'Vazir',sans-serif; }
                body { background:#f5f6fa; display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px; }
                .card { background:white; border-radius:24px; padding:40px 32px; max-width:440px; width:100%; border:1px solid #eef1f5; }
                .card .icon { font-size:48px; color:#a1002c; text-align:center; margin-bottom:12px; }
                .card h2 { text-align:center; font-size:22px; color:#1a252f; font-weight:800; }
                .card p { text-align:center; color:#65676b; font-size:14px; margin-bottom:24px; }
                .form-group { margin-bottom:16px; }
                .form-group label { display:block; font-weight:600; color:#2c3e50; font-size:14px; margin-bottom:4px; }
                .form-group input { width:100%; padding:10px 14px; border:1px solid #e4e6eb; border-radius:12px; font-size:15px; background:#fafbfc; transition:0.2s; outline:none; }
                .form-group input:focus { border-color:#a1002c; background:white; }
                .btn { width:100%; padding:14px; background:#a1002c; color:white; border:none; border-radius:14px; font-size:18px; font-weight:700; cursor:pointer; transition:0.2s; }
                .btn:hover { background:#c0392b; }
                .error { background:rgba(231,76,60,0.08); border:1px solid #e74c3c; color:#e74c3c; padding:12px; border-radius:12px; text-align:center; margin-bottom:16px; }
                .login-options { text-align:center; margin-top:16px; font-size:14px; }
                .login-options a { color:#a1002c; text-decoration:none; font-weight:600; }
            </style>
        </head>
        <body>
            <div class="card">
                <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                <h2>پرداخت امن</h2>
                <p>لطفاً شماره موبایل خود را وارد کنید تا پرداخت شما ثبت شود.</p>
                <?php if (isset($error)): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($productId) ?>">
                    <input type="hidden" name="request_id" value="<?= htmlspecialchars($requestId) ?>">
                    <div class="form-group">
                        <label>شماره موبایل</label>
                        <input type="tel" name="phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" required dir="ltr">
                    </div>
                    <button type="submit" class="btn">ادامه به درگاه پرداخت</button>
                </form>
                <div class="login-options">
                    قبلاً حساب دارید؟ <a href="/HamrahAuth/login.php">وارد شوید</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// ===== دریافت اطلاعات محصول/درخواست =====
$product = null;
$request = null;
$amount = 0;
$description = '';

if ($productId) {
    // دریافت از proxy.php (محصولات)
    $proxyUrl = 'https://hamrahstock.com/proxy.php';
    $ch = curl_init($proxyUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    $products = json_decode($response, true);
    foreach ($products as $p) {
        if (($p['آیدی کالا'] ?? '') == $productId || ($p['شماره'] ?? '') == $productId) {
            $product = $p;
            break;
        }
    }
    if ($product) {
        $price = trim($product['مبلغ(تومان)'] ?? '');
        $amount = (int) filter_var($price, FILTER_SANITIZE_NUMBER_INT);
        $title = $product['نشانه کالا برای تایتل'] ?? $product['مدل'] ?? 'محصول';
        $description = "خرید محصول: $title";
    }
} elseif ($requestId) {
    // دریافت از دیتابیس (درخواست خرید کاربر)
    $stmt = $pdo->prepare("SELECT * FROM user_requests WHERE id = ? AND status IN ('done', 'pending')");
    $stmt->execute([$requestId]);
    $request = $stmt->fetch();
    if ($request) {
        $amount = (int) filter_var($request['price'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
        $description = "پرداخت درخواست #$requestId - " . ($request['request_type'] ?? 'خرید');
    }
}

if (!$product && !$request) {
    die('❌ محصول یا درخواست مورد نظر یافت نشد.');
}

if ($amount < 1000) {
    die('❌ مبلغ پرداخت کمتر از حد مجاز است.');
}

// ===== کاربر مهمان با شماره موبایل =====
if (!$isLoggedIn && isset($_SESSION['temp_phone'])) {
    $phone = $_SESSION['temp_phone'];
}

// ===== ذخیره اطلاعات پرداخت در سشن =====
$_SESSION['payment_product_id'] = $productId;
$_SESSION['payment_request_id'] = $requestId;
$_SESSION['payment_amount'] = $amount;
$_SESSION['payment_phone'] = $phone;

// ===== درخواست به زرین‌پال =====
$zarinpal = new ZarinPal($merchantId, $sandbox);
$result = $zarinpal->request($amount, $callbackUrl, $description, null, $phone);

if ($result['success']) {
    // ذخیره authority در سشن
    $_SESSION['payment_authority'] = $result['authority'];
    // هدایت به درگاه پرداخت
    header('Location: ' . $result['payment_url']);
    exit;
} else {
    die('❌ خطا در اتصال به درگاه پرداخت: ' . ($result['message'] ?? 'نامشخص'));
}
?>