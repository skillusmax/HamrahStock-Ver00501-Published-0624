<?php
// dashboard/invoice.php
session_start();

require_once __DIR__ . '/../config/database.php';

$paymentId = $_GET['id'] ?? null;
if (!$paymentId) {
    die('❌ شناسه پرداخت یافت نشد.');
}

// ===== دریافت اطلاعات پرداخت =====
$stmt = $pdo->prepare("
    SELECT p.*, u.firstname, u.lastname, u.email, u.address 
    FROM payments p
    LEFT JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
");
$stmt->execute([$paymentId]);
$payment = $stmt->fetch();

if (!$payment) {
    die('❌ پرداخت یافت نشد.');
}

// ===== دریافت اطلاعات درخواست =====
$request = null;
if ($payment['request_id']) {
    $stmt = $pdo->prepare("SELECT * FROM user_requests WHERE id = ?");
    $stmt->execute([$payment['request_id']]);
    $request = $stmt->fetch();
}

$pageTitle = 'فاکتور | همراه استوک';
$showSidebar = false;
$showTicker = false;
include '../header.php';
?>

<style>
    .invoice-wrapper { max-width: 800px; margin: 30px auto; padding: 0 20px; }
    .invoice-card { background: white; border-radius: 24px; padding: 40px; border: 1px solid #eef1f5; box-shadow: 0 4px 20px rgba(0,0,0,0.04); }
    .invoice-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #a1002c; padding-bottom: 20px; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .invoice-header .logo { display: flex; align-items: center; gap: 10px; }
    .invoice-header .logo img { height: 50px; width: auto; }
    .invoice-header .logo h1 { font-size: 22px; color: #1a252f; font-weight: 800; }
    .invoice-header .logo h1 span { color: #a1002c; }
    .invoice-header .ref { text-align: left; font-size: 14px; color: #65676b; }
    .invoice-header .ref strong { color: #1a252f; display: block; font-size: 16px; }
    .invoice-details { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; background: #f8f9fa; border-radius: 16px; padding: 20px; }
    .invoice-details .item .label { font-size: 12px; color: #8d8d8d; }
    .invoice-details .item .value { font-size: 15px; font-weight: 600; color: #1a252f; }
    .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    .invoice-table th { background: #f8f9fa; padding: 10px 14px; text-align: right; font-weight: 600; color: #2c3e50; font-size: 14px; }
    .invoice-table td { padding: 10px 14px; border-top: 1px solid #eef1f5; font-size: 14px; color: #2c3e50; }
    .invoice-total { display: flex; justify-content: flex-end; font-size: 18px; font-weight: 800; color: #1a252f; border-top: 2px solid #a1002c; padding-top: 16px; margin-top: 8px; }
    .invoice-total span { color: #a1002c; }
    .invoice-footer { margin-top: 24px; padding-top: 16px; border-top: 1px solid #e4e6eb; font-size: 13px; color: #8d8d8d; text-align: center; }
    .btn-print { display: inline-block; padding: 10px 28px; background: #2c3e50; color: white; border: none; border-radius: 30px; font-weight: 600; cursor: pointer; transition: 0.2s; margin-top: 16px; }
    .btn-print:hover { background: #1a252f; }
    .btn-back { display: inline-block; padding: 10px 28px; background: #e4e6eb; color: #2c3e50; border: none; border-radius: 30px; font-weight: 600; cursor: pointer; transition: 0.2s; text-decoration: none; margin-right: 12px; }
    .btn-back:hover { background: #d0d2d5; }
    @media (max-width:600px){ .invoice-details { grid-template-columns:1fr; } .invoice-header { flex-direction:column; align-items:flex-start; } }
</style>

<div class="invoice-wrapper">
    <div class="invoice-card" id="invoiceContent">
        <div class="invoice-header">
            <div class="logo">
                <img src="/img/logo-top.png" alt="همراه استوک">
                <h1>همراه <span>استوک</span></h1>
            </div>
            <div class="ref">
                <strong>شماره فاکتور: <?= str_pad($payment['id'], 6, '0', STR_PAD_LEFT) ?></strong>
                تاریخ: <?= date('Y/m/d H:i', strtotime($payment['created_at'])) ?>
            </div>
        </div>

        <div class="invoice-details">
            <div class="item">
                <div class="label">نام مشتری</div>
                <div class="value"><?= htmlspecialchars(($payment['firstname'] ?? '') . ' ' . ($payment['lastname'] ?? '') ?: 'مهمان') ?></div>
            </div>
            <div class="item">
                <div class="label">شماره موبایل</div>
                <div class="value"><?= htmlspecialchars($payment['phone']) ?></div>
            </div>
            <div class="item">
                <div class="label">ایمیل</div>
                <div class="value"><?= htmlspecialchars($payment['email'] ?? '-') ?></div>
            </div>
            <div class="item">
                <div class="label">شماره پیگیری</div>
                <div class="value" style="direction:ltr;"><?= htmlspecialchars($payment['ref_id']) ?></div>
            </div>
            <?php if ($payment['address']): ?>
            <div class="item" style="grid-column:1/-1;">
                <div class="label">آدرس تحویل</div>
                <div class="value"><?= htmlspecialchars($payment['address']) ?></div>
            </div>
            <?php endif; ?>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>کالا</th>
                    <th>تعداد</th>
                    <th>قیمت واحد</th>
                    <th>جمع</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <?php 
                        $productTitle = $request['brand'] ?? '' . ' ' . ($request['model'] ?? '');
                        if (empty(trim($productTitle))) {
                            $productTitle = $payment['product_id'] ?? 'محصول';
                        }
                        echo htmlspecialchars($productTitle);
                        ?>
                        <?php if ($request): ?>
                            <br><small style="color:#8d8d8d;">نوع: <?= htmlspecialchars($request['request_type']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>۱</td>
                    <td><?= number_format($payment['amount']) ?> تومان</td>
                    <td><?= number_format($payment['amount']) ?> تومان</td>
                </tr>
            </tbody>
        </table>

        <div class="invoice-total">
            جمع کل: <span><?= number_format($payment['amount']) ?> تومان</span>
        </div>

        <div style="margin-top:20px;background:#fef9e7;border-radius:12px;padding:14px 18px;font-size:13px;color:#7f8d8d;">
            <strong>📌 نکته:</strong> برای دریافت محصول، لطفاً با شماره <strong>09126312156</strong> تماس بگیرید و شماره پیگیری خود را اعلام کنید. تایید آدرس و هماهنگی ارسال الزامی است.
        </div>

        <div style="text-align:center;margin-top:20px;">
            <a href="index.php" class="btn-back"><i class="fas fa-arrow-right"></i> بازگشت</a>
            <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> چاپ فاکتور</button>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>