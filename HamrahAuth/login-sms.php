<?php
// HamrahAuth/login-sms.php
session_start(); // شروع session در اولین خط

require_once __DIR__ . '/../config/database.php';

$pageTitle = 'ورود با شماره موبایل | همراه استوک';
$showSidebar = false;
$showTicker = false;
include __DIR__ . '/../header.php';

// اگر کاربر لاگین است به پنل برود
if (isset($_SESSION['user_id']) && isset($_SESSION['is_logged_in'])) {
    header('Location: /dashboard/index.php');
    exit;
}

$phone = '';
$error = '';
$step = 'request'; // request | verify

// ===== مرحله ۱: درخواست شماره موبایل =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);
    if (!preg_match('/^09[0-9]{9}$/', $phone)) {
        $error = '❌ شماره موبایل نامعتبر است.';
    } else {
        // بررسی وجود کاربر
        $stmt = $pdo->prepare("SELECT id FROM users WHERE mobile = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch();
        if (!$user) {
            $error = '❌ این شماره موبایل ثبت نشده است. لطفاً ثبت‌نام کنید.';
        } else {
            // تولید کد و ذخیره در session
            $code = rand(1000, 9999);
            $_SESSION['temp_phone'] = $phone;
            $_SESSION['temp_code'] = $code;
            $_SESSION['temp_code_time'] = time();

            // ارسال پیامک
            $apiKey = 'nHgHUsUcLBConwtSyOVdZGfKCSMw1EHBnweeIqnoIyHmOv4nMf';
            $sender = '90008361';
            $message = "🔐 کد ورود شما به همراه استوک: $code\n\nاین کد تا ۵ دقیقه اعتبار دارد.";
            $data = [
                'text'         => $message,
                'line_number'  => $sender,
                'recipients'   => [$phone],
                'number_format'=> 'english',
                'schedule'     => null
            ];

            $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/simple');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Api-Key: ' . $apiKey,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                $step = 'verify';
                $error = ''; // پاک کردن خطاهای قبلی
            } else {
                $error = '❌ خطا در ارسال پیامک. لطفاً بعداً تلاش کنید.';
                // در صورت خطا، session را پاک کنیم
                unset($_SESSION['temp_phone'], $_SESSION['temp_code']);
            }
        }
    }
}

// ===== مرحله ۲: تأیید کد =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
    $enteredCode = trim($_POST['code']);
    $phone = $_SESSION['temp_phone'] ?? '';
    $expectedCode = $_SESSION['temp_code'] ?? '';
    $codeTime = $_SESSION['temp_code_time'] ?? 0;

    // بررسی انقضای کد (۵ دقیقه)
    if (time() - $codeTime > 300) {
        $error = '❌ کد منقضی شده است. لطفاً دوباره درخواست کنید.';
        unset($_SESSION['temp_phone'], $_SESSION['temp_code'], $_SESSION['temp_code_time']);
        $step = 'request';
    } elseif ($enteredCode == $expectedCode && !empty($phone)) {
        // ورود موفق
        $stmt = $pdo->prepare("SELECT * FROM users WHERE mobile = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $fullName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
            if (empty($fullName)) {
                $fullName = $user['mobile'] ?? 'کاربر';
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_mobile'] = $user['mobile'];
            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_firstname'] = $user['firstname'] ?? '';
            $_SESSION['user_lastname'] = $user['lastname'] ?? '';
            $_SESSION['user_email'] = $user['email'] ?? '';
            $_SESSION['is_logged_in'] = true;

            // پاک کردن اطلاعات موقت
            unset($_SESSION['temp_phone'], $_SESSION['temp_code'], $_SESSION['temp_code_time']);

            header('Location: /dashboard/index.php');
            exit;
        } else {
            $error = '❌ کاربر یافت نشد.';
            $step = 'request';
        }
    } else {
        $error = '❌ کد نامعتبر است.';
        $step = 'verify';
        // اگر کد اشتباه بود، phone را از session بازیابی کنیم
        $phone = $_SESSION['temp_phone'] ?? '';
    }
}

// اگر در مرحله verify هستیم و phone در session نیست، به مرحله request برگردیم
if ($step === 'verify' && empty($_SESSION['temp_phone'])) {
    $step = 'request';
    $error = '❌ نشست منقضی شده است. لطفاً دوباره درخواست کنید.';
}
?>
<style>
    .login-sms-wrapper { max-width: 420px; margin: 50px auto; padding: 0 20px; }
    .login-sms-card { background: white; border-radius: 24px; padding: 40px 32px; border: 1px solid #eef1f5; }
    .login-sms-card .icon { font-size: 48px; color: #a1002c; text-align: center; margin-bottom: 8px; }
    .login-sms-card h2 { text-align: center; font-size: 22px; color: #1a252f; font-weight: 800; }
    .login-sms-card .subtitle { text-align: center; color: #65676b; font-size: 14px; margin-bottom: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-weight: 600; color: #2c3e50; font-size: 14px; margin-bottom: 4px; }
    .form-group input { width: 100%; padding: 12px 16px; border: 1px solid #e4e6eb; border-radius: 12px; font-size: 16px; text-align: center; background: #fafbfc; transition: 0.2s; outline: none; }
    .form-group input:focus { border-color: #a1002c; background: white; }
    .btn { width: 100%; padding: 14px; background: #a1002c; color: white; border: none; border-radius: 14px; font-size: 18px; font-weight: 700; cursor: pointer; transition: 0.2s; }
    .btn:hover { background: #c0392b; }
    .error { background: rgba(231,76,60,0.08); border: 1px solid #e74c3c; color: #e74c3c; padding: 12px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    .success { background: rgba(39,174,96,0.08); border: 1px solid #27ae60; color: #27ae60; padding: 12px; border-radius: 12px; text-align: center; margin-bottom: 16px; }
    .footer-links { text-align: center; margin-top: 20px; font-size: 14px; }
    .footer-links a { color: #a1002c; text-decoration: none; font-weight: 600; }
</style>

<div class="login-sms-wrapper">
    <div class="login-sms-card">
        <div class="icon"><i class="fas fa-mobile-alt"></i></div>
        <?php if ($step === 'request'): ?>
            <h2>ورود با شماره موبایل</h2>
            <p class="subtitle">شماره موبایل خود را وارد کنید تا کد تأیید برای شما ارسال شود.</p>
            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>شماره موبایل</label>
                    <input type="tel" name="phone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" value="<?= htmlspecialchars($phone) ?>" required dir="ltr">
                </div>
                <button type="submit" class="btn">ارسال کد تأیید</button>
            </form>
            <div class="footer-links">
                حساب ندارید؟ <a href="register-final.php">ثبت‌ نام کنید</a>
            </div>
        <?php else: ?>
            <h2>تأیید کد</h2>
            <p class="subtitle">کد ۴ رقمی ارسال شده به <strong><?= htmlspecialchars($_SESSION['temp_phone'] ?? '') ?></strong> را وارد کنید.</p>
            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>کد تأیید</label>
                    <input type="text" name="code" placeholder="۱۲۳۴" maxlength="4" inputmode="numeric" required autofocus>
                </div>
                <button type="submit" class="btn">تأیید و ورود</button>
            </form>
            <div class="footer-links">
                <a href="login-sms.php">↺ ارسال مجدد کد</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>