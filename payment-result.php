<?php
session_start();
require_once __DIR__ . '/config/database.php';

$success = isset($_GET['success']) && $_GET['success'] == 1;
$requestId = $_SESSION['payment_request_id'] ?? 0;

if (!$requestId) {
    header('Location: index.php');
    exit;
}

// دریافت اطلاعات درخواست
$stmt = $pdo->prepare("SELECT * FROM user_requests WHERE id = ?");
$stmt->execute([$requestId]);
$request = $stmt->fetch();

$pageTitle = 'نتیجه پرداخت | همراه استوک';
$showSidebar = false;
$showTicker = false;
include 'header.php';
?>

<style>
    .result-wrapper {
        max-width: 600px;
        margin: 50px auto;
        padding: 0 20px;
        text-align: center;
    }
    .result-card {
        background: white;
        border-radius: 24px;
        padding: 40px 35px;
        border: 1px solid #eef1f5;
        box-shadow: 0 8px 30px rgba(0,0,0,0.04);
    }
    .result-icon {
        font-size: 64px;
        margin-bottom: 16px;
    }
    .result-icon.success { color: #27ae60; }
    .result-icon.failed { color: #e74c3c; }
    .result-title {
        font-size: 24px;
        font-weight: 800;
        color: #1a252f;
        margin-bottom: 6px;
    }
    .result-sub {
        color: #65676b;
        font-size: 15px;
        margin-bottom: 24px;
    }
    .result-details {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 16px 20px;
        text-align: right;
        margin-bottom: 24px;
    }
    .result-details p {
        margin: 6px 0;
        font-size: 14px;
        color: #2c3e50;
    }
    .btn-group {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .btn {
        padding: 12px 30px;
        border-radius: 30px;
        border: none;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-primary { background: #a1002c; color: white; }
    .btn-primary:hover { background: #c0392b; }
    .btn-outline { background: transparent; border: 2px solid #a1002c; color: #a1002c; }
    .btn-outline:hover { background: #a1002c; color: white; }
    .btn-success { background: #27ae60; color: white; }
    .btn-success:hover { background: #1e8449; }
    .btn-secondary { background: #2c3e50; color: white; }
    .btn-secondary:hover { background: #1a252f; }
    .note {
        margin-top: 20px;
        font-size: 13px;
        color: #8d8d8d;
        background: #fef9e7;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #f9e79f;
    }
</style>

<div class="result-wrapper">
    <div class="result-card">
        <div class="result-icon <?= $success ? 'success' : 'failed' ?>">
            <i class="fas <?= $success ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
        </div>
        <h1 class="result-title"><?= $success ? '✅ پرداخت موفق' : '❌ پرداخت ناموفق' ?></h1>
        <p class="result-sub">
            <?= $success ? 'پرداخت شما با موفقیت انجام شد.' : 'متأسفانه پرداخت با مشکل مواجه شد.' ?>
        </p>

        <?php if ($success && $request): ?>
            <div class="result-details">
                <p><strong>شماره پیگیری:</strong> <?= htmlspecialchars($request['transaction_id'] ?? '') ?></p>
                <p><strong>محصول:</strong> <?= htmlspecialchars($request['brand'] . ' ' . $request['model']) ?></p>
                <p><strong>مبلغ:</strong> <?= number_format($request['product_price']) ?> تومان</p>
            </div>

            <p style="font-size:15px; color:#2c3e50; margin-bottom:20px;">
                آیا مایل به تکمیل اطلاعات پروفایل (آدرس، نام کامل، ایمیل) برای دریافت محصول هستید؟
            </p>
            <div class="btn-group">
                <a href="dashboard/profile.php" class="btn btn-success">بلی، تکمیل کن</a>
                <a href="dashboard/index.php" class="btn btn-outline">خیر، بعداً</a>
            </div>

            <div class="note">
                <i class="fas fa-info-circle"></i>
                برای دریافت محصول، پس از تکمیل اطلاعات، با پشتیبان تماس بگیرید تا آدرس شما تأیید شود.
                شماره تماس: <strong>09126312156</strong>
            </div>
        <?php else: ?>
            <div class="btn-group">
                <a href="index.php" class="btn btn-primary">بازگشت به صفحه اصلی</a>
                <a href="product-detail.php?id=<?= $request['brand'] ?? '' ?>" class="btn btn-outline">تلاش مجدد</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>