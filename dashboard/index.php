<?php
// dashboard/index.php
session_start();
require_once __DIR__ . '/../config/database.php';

// ===== بررسی لاگین =====
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_logged_in'])) {
    header('Location: /HamrahAuth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'کاربر';
$user_mobile = $_SESSION['user_mobile'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$user_firstname = $_SESSION['user_firstname'] ?? '';
$user_lastname = $_SESSION['user_lastname'] ?? '';

// ===== دریافت درخواست‌های کاربر =====
$stmt = $pdo->prepare("
    SELECT id, request_type, brand, model, status, payment_status, transaction_id, product_price, created_at
    FROM user_requests
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'پنل کاربری | همراه استوک';
$showSidebar = false;
$showTicker = false;
include '../header.php';
?>

<style>
    .dashboard-wrapper {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        background: white;
        border-radius: 20px;
        padding: 20px 28px;
        border: 1px solid #eef1f5;
    }
    .dashboard-header h1 {
        font-size: 26px;
        color: #1a252f;
        font-weight: 800;
    }
    .dashboard-header .user-info {
        font-size: 14px;
        color: #65676b;
    }
    .dashboard-header .user-info strong {
        color: #1a252f;
    }

    .quick-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .quick-actions a {
        padding: 10px 24px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .quick-actions .btn-primary {
        background: #a1002c;
        color: white;
    }
    .quick-actions .btn-primary:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }
    .quick-actions .btn-secondary {
        background: #2c3e50;
        color: white;
    }
    .quick-actions .btn-secondary:hover {
        background: #1a252f;
        transform: translateY(-2px);
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a252f;
        margin: 30px 0 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .requests-table {
        background: white;
        border-radius: 16px;
        border: 1px solid #eef1f5;
        overflow-x: auto;
    }
    .requests-table table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    .requests-table th {
        background: #f8f9fa;
        padding: 14px 18px;
        text-align: right;
        font-weight: 600;
        color: #2c3e50;
        font-size: 13px;
        border-bottom: 2px solid #eef1f5;
    }
    .requests-table td {
        padding: 14px 18px;
        border-top: 1px solid #eef1f5;
        font-size: 14px;
        color: #2c3e50;
        vertical-align: middle;
    }

    .status-badge {
        display: inline-block;
        padding: 3px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-pending { background: #fef9e7; color: #b7950b; }
    .status-processing { background: #d6eaf8; color: #2980b9; }
    .status-done { background: #e8f5e9; color: #27ae60; }
    .status-rejected { background: #fdecea; color: #e74c3c; }
    .status-canceled { background: #f0f0f0; color: #7f8c8d; }

    .payment-paid { background: #e8f5e9; color: #27ae60; }
    .payment-pending { background: #fef9e7; color: #b7950b; }
    .payment-failed { background: #fdecea; color: #e74c3c; }

    .btn-detail {
        display: inline-block;
        padding: 4px 16px;
        border-radius: 20px;
        background: #a1002c;
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: 0.2s;
        border: none;
        cursor: pointer;
    }
    .btn-detail:hover {
        background: #c0392b;
        transform: scale(1.02);
    }
    .btn-detail:disabled {
        background: #bdc3c7;
        cursor: not-allowed;
        transform: none;
    }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #8d8d8d;
    }
    .empty-state i {
        font-size: 56px;
        color: #b0b8c5;
        display: block;
        margin-bottom: 16px;
    }
    .empty-state .btn-primary {
        display: inline-block;
        margin-top: 16px;
        padding: 10px 28px;
        border-radius: 30px;
        background: #a1002c;
        color: white;
        text-decoration: none;
        font-weight: 600;
    }

    .canceled-label {
        color: #7f8c8d;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .requests-table table {
            min-width: 700px;
        }
        .quick-actions {
            justify-content: center;
        }
    }
    @media (max-width: 500px) {
        .dashboard-header h1 {
            font-size: 20px;
        }
        .requests-table table {
            min-width: 600px;
            font-size: 13px;
        }
        .requests-table th,
        .requests-table td {
            padding: 10px 12px;
        }
    }
</style>

<div class="dashboard-wrapper">

    <!-- ===== هدر پنل ===== -->
    <div class="dashboard-header">
        <div>
            <h1>👋 پنل کاربری</h1>
            <div class="user-info">
                <strong><?= htmlspecialchars($user_name) ?></strong>
                <span style="color:#8d8d8d;">|</span>
                <span><?= htmlspecialchars($user_mobile) ?></span>
                <?php if (!empty($user_email)): ?>
                    <span style="color:#8d8d8d;">|</span>
                    <span><?= htmlspecialchars($user_email) ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div>
            <a href="/HamrahAuth/logout.php" style="color:#e74c3c;text-decoration:none;font-weight:600;">
                <i class="fas fa-sign-out-alt"></i> خروج
            </a>
        </div>
    </div>

    <!-- ===== دکمه‌های سریع ===== -->
    <div class="quick-actions">
        <a href="/request.php" class="btn-primary">
            <i class="fas fa-paper-plane"></i> ثبت درخواست جدید
        </a>
        <a href="profile.php" class="btn-secondary">
            <i class="fas fa-user-edit"></i> ویرایش پروفایل
        </a>
        <a href="/index.php?page=shop" class="btn-secondary">
            <i class="fas fa-laptop"></i> مشاهده محصولات
        </a>
    </div>

    <!-- ===== لیست درخواست‌ها ===== -->
    <div class="section-title">
        <i class="fas fa-list-ul" style="color:#a1002c;"></i>
        درخواست‌های من
    </div>

    <div class="requests-table">
        <?php if (empty($requests)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>هنوز هیچ درخواستی ثبت نکرده‌اید.</p>
                <a href="/request.php" class="btn-primary">ثبت درخواست جدید</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>نوع</th>
                        <th>برند / مدل</th>
                        <th>وضعیت</th>
                        <th>پرداخت</th>
                        <th>تاریخ</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td>#<?= $req['id'] ?></td>
                            <td><?= htmlspecialchars($req['request_type']) ?></td>
                            <td>
                                <?= htmlspecialchars($req['brand'] ?? '') ?>
                                <?= !empty($req['model']) ? htmlspecialchars($req['model']) : '' ?>
                                <?php if (empty($req['brand']) && empty($req['model'])): ?>
                                    <span style="color:#b0b3b8;">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $labels = [
                                    'pending' => 'در انتظار',
                                    'processing' => 'در حال بررسی',
                                    'done' => 'تکمیل',
                                    'rejected' => 'رد شده',
                                    'canceled' => 'لغو شده'
                                ];
                                $classes = [
                                    'pending' => 'status-pending',
                                    'processing' => 'status-processing',
                                    'done' => 'status-done',
                                    'rejected' => 'status-rejected',
                                    'canceled' => 'status-canceled'
                                ];
                                ?>
                                <span class="status-badge <?= $classes[$req['status']] ?? 'status-pending' ?>">
                                    <?= $labels[$req['status']] ?? $req['status'] ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($req['request_type'] === 'خرید'): ?>
                                    <?php if ($req['payment_status'] === 'paid'): ?>
                                        <span class="status-badge payment-paid">
                                            <i class="fas fa-check-circle"></i> پرداخت شده
                                        </span>
                                    <?php elseif ($req['payment_status'] === 'failed'): ?>
                                        <span class="status-badge payment-failed">
                                            <i class="fas fa-times-circle"></i> ناموفق
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge payment-pending">
                                            <i class="fas fa-clock"></i> در انتظار
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color:#b0b3b8;font-size:13px;">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('Y/m/d', strtotime($req['created_at'])) ?></td>
                            <td>
                                <?php if ($req['request_type'] === 'خرید' && $req['payment_status'] === 'paid'): ?>
                                    <a href="order-detail.php?id=<?= $req['id'] ?>" class="btn-detail">
                                        <i class="fas fa-eye"></i> جزئیات
                                    </a>
                                <?php elseif ($req['status'] === 'canceled'): ?>
                                    <span class="canceled-label">لغو شده</span>
                                <?php elseif ($req['status'] === 'pending' || $req['status'] === 'processing'): ?>
                                    <a href="cancel-request.php?id=<?= $req['id'] ?>" class="btn-detail" style="background:#e74c3c;"
                                       onclick="return confirm('آیا مطمئن هستید؟')">
                                        <i class="fas fa-times"></i> لغو
                                    </a>
                                <?php else: ?>
                                    <span style="color:#b0b3b8;font-size:13px;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php include '../footer.php'; ?>