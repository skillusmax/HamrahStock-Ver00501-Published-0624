<?php
// dashboard/order-detail.php
session_start();
require_once __DIR__ . '/../config/database.php';

// ===== بررسی لاگین =====
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_logged_in'])) {
    header('Location: /HamrahAuth/login.php');
    exit;
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($orderId <= 0) {
    die('❌ شناسه سفارش نامعتبر.');
}

// ===== دریافت اطلاعات سفارش =====
$stmt = $pdo->prepare("
    SELECT * FROM user_requests 
    WHERE id = ? AND user_id = ? AND payment_status = 'paid'
");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die('❌ سفارش یافت نشد یا متعلق به شما نیست.');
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
if (is_array($allProducts)) {
    foreach ($allProducts as $p) {
        $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
        $productKey = trim($order['brand'] ?? '') . ' ' . trim($order['model'] ?? '');
        if (strpos($uniqueId, $productKey) !== false || strpos($productKey, $uniqueId) !== false) {
            $product = $p;
            break;
        }
    }
}

$pageTitle = 'جزئیات سفارش | همراه استوک';
$showSidebar = false;
$showTicker = false;
include '../header.php';

// دریافت اطلاعات کاربر برای نمایش در فاکتور
$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$userStmt->execute([$_SESSION['user_id']]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);
?>

<style>
    .order-wrapper {
        max-width: 900px;
        margin: 30px auto;
        padding: 0 20px;
    }
    .order-card {
        background: white;
        border-radius: 24px;
        padding: 35px 40px;
        border: 1px solid #eef1f5;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    }
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f0f0f0;
    }
    .order-header h1 {
        font-size: 24px;
        color: #1a252f;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .order-header .ref {
        color: #8d8d8d;
        font-size: 14px;
        background: #f8f9fa;
        padding: 4px 14px;
        border-radius: 20px;
    }
    .order-status-badge {
        display: inline-block;
        padding: 4px 16px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        background: #e8f5e9;
        color: #27ae60;
    }
    .order-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    .order-info-item {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 12px 18px;
        border: 1px solid #eef1f5;
    }
    .order-info-item .label {
        font-size: 12px;
        color: #8d8d8d;
        display: block;
        margin-bottom: 2px;
    }
    .order-info-item .value {
        font-weight: 600;
        color: #2c3e50;
        font-size: 15px;
    }
    .product-detail-box {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 20px 24px;
        margin: 16px 0;
        border: 1px solid #e4e6eb;
    }
    .product-detail-box h3 {
        font-size: 18px;
        color: #1a252f;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .product-detail-box img {
        max-width: 100%;
        height: auto;
        max-height: 200px;
        border-radius: 12px;
        margin-bottom: 14px;
        display: block;
        background: white;
        padding: 8px;
        border: 1px solid #eef1f5;
    }
    .product-detail-box .spec-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px 20px;
    }
    .product-detail-box .spec-item {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
        border-bottom: 1px dashed #eef1f5;
        font-size: 14px;
    }
    .product-detail-box .spec-item .label {
        color: #8d8d8d;
    }
    .product-detail-box .spec-item .value {
        font-weight: 600;
        color: #2c3e50;
    }
    .store-info {
        background: linear-gradient(135deg, #1a252f, #2c3e50);
        color: white;
        border-radius: 16px;
        padding: 20px 24px;
        margin: 16px 0;
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .store-info .logo {
        font-size: 40px;
        color: #f39c12;
    }
    .store-info .details {
        flex: 1;
    }
    .store-info .details h4 {
        font-size: 18px;
        margin-bottom: 2px;
        color: #f39c12;
    }
    .store-info .details p {
        font-size: 13px;
        color: rgba(255,255,255,0.7);
        margin: 2px 0;
    }
    .note-box {
        background: #fef9e7;
        border: 1px solid #f9e79f;
        border-radius: 12px;
        padding: 14px 18px;
        margin-top: 16px;
        color: #b7950b;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .action-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 20px;
    }
    .btn-print {
        background: #2c3e50;
        color: white;
        border: none;
        padding: 10px 28px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Vazir', sans-serif;
        font-size: 15px;
    }
    .btn-print:hover {
        background: #1a252f;
        transform: translateY(-2px);
    }
    .btn-back {
        background: #a1002c;
        color: white;
        border: none;
        padding: 10px 28px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Vazir', sans-serif;
        font-size: 15px;
    }
    .btn-back:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }

    @media (max-width: 700px) {
        .order-info-grid {
            grid-template-columns: 1fr;
        }
        .product-detail-box .spec-grid {
            grid-template-columns: 1fr;
        }
        .order-card {
            padding: 24px 18px;
        }
        .store-info {
            flex-direction: column;
            text-align: center;
        }
    }

    /* ===== استایل پرینت ===== */
    @media print {
        body {
            background: white !important;
        }
        .no-print {
            display: none !important;
        }
        .order-card {
            border: none !important;
            box-shadow: none !important;
            padding: 20px !important;
            border-radius: 0 !important;
        }
        .order-header {
            border-bottom: 1px solid #ddd !important;
        }
        .order-info-item {
            background: #f9f9f9 !important;
            border: 1px solid #eee !important;
        }
        .store-info {
            background: #1a252f !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .note-box {
            border: 1px solid #ccc !important;
            background: #f9f9f9 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .product-detail-box {
            border: 1px solid #ddd !important;
            background: #fafafa !important;
        }
        .order-status-badge {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .product-detail-box img {
            border: 1px solid #eee !important;
        }
    }
</style>

<div class="order-wrapper">
    <div class="order-card">

        <!-- ===== هدر سفارش ===== -->
        <div class="order-header">
            <h1>
                <i class="fas fa-file-invoice" style="color:#a1002c;"></i>
                سفارش #<?= $order['id'] ?>
            </h1>
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <span class="order-status-badge"><i class="fas fa-check-circle"></i> پرداخت شده</span>
                <span class="ref">شماره پیگیری: <?= htmlspecialchars($order['transaction_id'] ?? '') ?></span>
            </div>
        </div>

        <!-- ===== اطلاعات سفارش ===== -->
        <div class="order-info-grid">
            <div class="order-info-item">
                <span class="label">📅 تاریخ پرداخت</span>
                <span class="value"><?= date('Y/m/d H:i', strtotime($order['payment_date'])) ?></span>
            </div>
            <div class="order-info-item">
                <span class="label">💰 مبلغ پرداختی</span>
                <span class="value"><?= number_format($order['product_price']) ?> تومان</span>
            </div>
            <div class="order-info-item">
                <span class="label">📦 نام محصول</span>
                <span class="value"><?= htmlspecialchars($order['brand'] . ' ' . $order['model']) ?></span>
            </div>
            <div class="order-info-item">
                <span class="label">📋 نوع درخواست</span>
                <span class="value"><?= htmlspecialchars($order['request_type']) ?></span>
            </div>
        </div>

        <!-- ===== اطلاعات فروشگاه ===== -->
        <div class="store-info no-print">
            <div class="logo"><i class="fas fa-laptop"></i></div>
            <div class="details">
                <h4>🧑‍💻 همراه استوک</h4>
                <p>مرجع تخصصی خرید و فروش لپ‌تاپ‌های نو و استوک</p>
                <p>📞 021-8890 2160 &nbsp;|&nbsp; 📱 0912-631-2156</p>
                <p>📧 support@hamrahstock.com &nbsp;|&nbsp; 🌐 hamrahstock.com</p>
            </div>
        </div>

        <!-- ===== مشخصات محصول ===== -->
        <div class="product-detail-box">
            <h3><i class="fas fa-laptop" style="color:#a1002c;"></i> مشخصات محصول</h3>

            <?php if ($product): ?>
                <?php if (!empty($product['تصویر بند انگشتی'])): ?>
                    <img src="<?= htmlspecialchars($product['تصویر بند انگشتی']) ?>" alt="تصویر محصول" onerror="this.style.display='none'">
                <?php endif; ?>

                <div class="spec-grid">
                    <div class="spec-item">
                        <span class="label">برند</span>
                        <span class="value"><?= htmlspecialchars($product['برند'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">مدل</span>
                        <span class="value"><?= htmlspecialchars($product['مدل'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">پردازنده</span>
                        <span class="value"><?= htmlspecialchars($product['سی پی یو'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">حافظه رم</span>
                        <span class="value"><?= htmlspecialchars($product['رم'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">حافظه داخلی</span>
                        <span class="value"><?= htmlspecialchars($product['هارد'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">گرافیک</span>
                        <span class="value"><?= htmlspecialchars($product['گرافیک'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">سلامت باتری</span>
                        <span class="value"><?= htmlspecialchars($product['سلامت باتری'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">قیمت</span>
                        <span class="value" style="color:#a1002c;"><?= number_format($order['product_price']) ?> تومان</span>
                    </div>
                </div>
            <?php else: ?>
                <p style="color:#8d8d8d;">اطلاعات کامل محصول به‌روزرسانی نشده است.</p>
                <div class="spec-grid">
                    <div class="spec-item">
                        <span class="label">برند</span>
                        <span class="value"><?= htmlspecialchars($order['brand'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">مدل</span>
                        <span class="value"><?= htmlspecialchars($order['model'] ?? '') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="label">قیمت</span>
                        <span class="value" style="color:#a1002c;"><?= number_format($order['product_price']) ?> تومان</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- ===== نکته دریافت محصول ===== -->
        <div class="note-box">
            <i class="fas fa-info-circle" style="font-size:18px;"></i>
            <div>
                <strong>توجه:</strong> برای دریافت محصول، لطفاً با پشتیبان تماس بگیرید تا آدرس شما تأیید شود.
                شماره تماس: <strong>0912-631-2156</strong>
                <?php if (!empty($user['address'])): ?>
                    <br><span style="font-size:13px;color:#8d8d8d;">آدرس ثبت‌شده شما: <?= htmlspecialchars($user['address']) ?></span>
                <?php else: ?>
                    <br><span style="font-size:13px;color:#e74c3c;">⚠️ هنوز آدرس خود را ثبت نکرده‌اید. لطفاً <a href="profile.php" style="color:#a1002c;">پروفایل</a> را تکمیل کنید.</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- ===== دکمه‌ها ===== -->
        <div class="action-buttons no-print">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> پرینت فاکتور
            </button>
            <a href="index.php" class="btn-back">
                <i class="fas fa-arrow-right"></i> بازگشت به پنل
            </a>
        </div>

    </div>
</div>

<?php include '../footer.php'; ?>