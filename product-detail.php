<?php
// ================================================================
//  product-detail.php
//  نمایش جزئیات محصول از MySQL
//  نسخه نهایی - با منطق نمایش «درحد نو» بر اساس Grade
//  نسخه نهایی  1405-06-28 - 17:34 - با منطق وضعیت (new → نو، stock/خالی → کارکرده)
// ================================================================

// ================================================================
//  ۱. اتصال به دیتابیس
// ================================================================
$db_host = 'localhost';
$db_user = 'pofilmoi_hamrahuser';
$db_pass = 'Aa@@102030';
$db_name = 'pofilmoi_hamrahdb';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database Error');
}

// ================================================================
//  ۲. دریافت شناسه محصول از URL
// ================================================================
$rawId = $_GET['id'] ?? '';

if (empty($rawId)) {
    $pageTitle = 'محصول یافت نشد | همراه استوک';
    include 'header.php';
    echo '<div style="text-align:center;padding:80px 20px;font-family:Vazir,sans-serif;">
            <i class="fas fa-search" style="font-size:64px;color:#b0b8c5;display:block;margin-bottom:20px;"></i>
            <h2 style="color:#1a252f;">شناسه محصول مشخص نشده است</h2>
            <p style="color:#8d8d8d;margin-top:10px;">لطفاً از طریق فروشگاه محصول مورد نظر خود را انتخاب کنید.</p>
            <a href="index.php" style="display:inline-block;margin-top:20px;padding:12px 30px;background:#a1002c;color:white;border-radius:30px;text-decoration:none;font-weight:700;">بازگشت به فروشگاه</a>
          </div>';
    include 'footer.php';
    exit;
}

$productId = urldecode($rawId);

// ================================================================
//  ۳. جستجوی محصول
// ================================================================
$product = null;

$variations = [
    $productId,
    preg_replace('/_row\d+$/', '', $productId),
    preg_replace('/_\d+$/', '', $productId),
    str_replace(' ', '', $productId),
    preg_replace('/\s+/', ' ', trim($productId)),
];

foreach ($variations as $v) {
    if (empty($v)) continue;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE torob_unique_id = ? LIMIT 1");
    $stmt->execute([$v]);
    $product = $stmt->fetch();
    if ($product) break;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE unique_id = ? LIMIT 1");
    $stmt->execute([$v]);
    $product = $stmt->fetch();
    if ($product) break;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE REPLACE(torob_unique_id, ' ', '') = REPLACE(?, ' ', '') LIMIT 1");
    $stmt->execute([$v]);
    $product = $stmt->fetch();
    if ($product) break;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE torob_unique_id LIKE ? LIMIT 1");
    $stmt->execute(['%' . $v . '%']);
    $product = $stmt->fetch();
    if ($product) break;
}

// ================================================================
//  ۴. اگر محصول پیدا نشد
// ================================================================
if (!$product) {
    $pageTitle = 'محصول یافت نشد | همراه استوک';
    include 'header.php';
    echo '<div style="text-align:center;padding:80px 20px;font-family:Vazir,sans-serif;">
            <i class="fas fa-exclamation-triangle" style="font-size:64px;color:#e74c3c;display:block;margin-bottom:20px;"></i>
            <h2 style="color:#1a252f;">محصول مورد نظر یافت نشد</h2>
            <p style="color:#8d8d8d;margin-top:10px;">ممکن است این محصول حذف شده یا آدرس اشتباه باشد.</p>
            <a href="index.php" style="display:inline-block;margin-top:20px;padding:12px 30px;background:#a1002c;color:white;border-radius:30px;text-decoration:none;font-weight:700;">بازگشت به فروشگاه</a>
          </div>';
    include 'footer.php';
    exit;
}

// ================================================================
//  ۵. استخراج داده‌های محصول
// ================================================================
$specs = [];
if (!empty($product['specs'])) {
    $decoded = json_decode($product['specs'], true);
    if (is_array($decoded)) $specs = $decoded;
}

$title = trim($product['title'] ?? '');
$brand = trim($product['brand'] ?? '');
$model = trim($product['model'] ?? '');
$category = trim($product['category'] ?? 'لپ‌تاپ');
$price = trim($product['price'] ?? '');
$imageUrl = trim($product['image_url'] ?? '');
$guarantee = trim($product['guarantee'] ?? 'مهلت تست');
$condition = trim($product['product_condition'] ?? '');
$torobUniqueId = trim($product['torob_unique_id'] ?? '');
$description = trim($specs['description'] ?? '');

// ★★★ استخراج Grade (ستون U) ★★★
// ممکن است در ستون دیتابیس باشد یا در specs JSON
$gradeRaw = trim(
    $product['grade']
    ?? $product['Grade']
    ?? $product['product_grade']
    ?? $specs['grade']
    ?? $specs['Grade']
    ?? ''
);

// ================================================================
//  پردازش قیمت — بدون ضریب (مقدار دیتابیس صحیح است)
// ================================================================
$priceNumber = 0;
$priceDisplay = 'تماس بگیرید';
if (!empty($price) && $price != '0' && $price != '99999999999') {
    $priceNumber = (int) filter_var($price, FILTER_SANITIZE_NUMBER_INT);
    if ($priceNumber > 0) {
        $priceDisplay = number_format($priceNumber, 0, '.', ',');
    }
}

// ================================================================
//  ★★★ تابع تعیین وضعیت برای نمایش سایت ★★★
//  منطق:
//    • new                                → نو
//    • stock + Grade در (A+++, A++, A+)  → درحد نو
//    • stock + Grade دیگر یا خالی         → کارکرده
//    • خالی                                → کارکرده
// ================================================================
function getDisplayCondition($conditionRaw, $gradeRaw) {
    $cond  = strtolower(trim((string)$conditionRaw));
    $grade = strtoupper(trim((string)$gradeRaw));
    // حذف فاصله‌ها و کاراکترهای مخفی
    $grade = preg_replace('/\s+/', '', $grade);
    // نرمال‌سازی علامت + فارسی/عربی
    $grade = str_replace(['＋', '﹢'], '+', $grade);

    if ($cond === 'new') {
        return ['text' => 'نو', 'class' => 'new'];
    }

    // stock یا خالی → بررسی Grade
    if ($cond === 'stock' || $cond === '') {
        if (in_array($grade, ['A+++', 'A++', 'A+'], true)) {
            return ['text' => 'درحد نو', 'class' => 'new'];
        }
        return ['text' => 'کارکرده', 'class' => 'used'];
    }

    // مقدار غیرمنتظره
    return ['text' => $conditionRaw ?: 'کارکرده', 'class' => 'used'];
}

// ================================================================
//  پردازش وضعیت
// ================================================================
$displayCondition = getDisplayCondition($condition, $gradeRaw);
$statusText  = $displayCondition['text'];
$statusClass = $displayCondition['class'];

// ================================================================
//  پردازش گالری
// ================================================================
$galleryImages = [];
if (!empty($imageUrl) && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
    $galleryImages[] = $imageUrl;
}
if (!empty($specs['gallery'])) {
    $gallery = preg_split('/[,;\n]+/', $specs['gallery']);
    foreach ($gallery as $img) {
        $img = trim($img);
        if (!empty($img) && filter_var($img, FILTER_VALIDATE_URL) && !in_array($img, $galleryImages)) {
            $galleryImages[] = $img;
        }
    }
}

// ================================================================
//  ۶. توابع کمکی
// ================================================================
function formatRam($value) {
    if (empty($value)) return '';
    $v = trim((string)$value);
    if (preg_match('/^\d+$/', $v)) return $v . 'GB';
    if (preg_match('/(\d+)\s*GB/i', $v, $m)) return $m[1] . 'GB';
    if (preg_match('/(\d+)\s*گیگ/i', $v, $m)) return $m[1] . 'GB';
    return $v;
}

function formatStorage($value) {
    if (empty($value)) return '';
    $v = trim((string)$value);
    if (preg_match('/(\d+(?:\.\d+)?)\s*(TB|ترابایت|T\b)/i', $v, $m)) return $m[1] . ' ترابایت';
    if (preg_match('/(\d+)/', $v, $m)) return $m[1] . ' گیگابایت';
    return $v;
}

function detectStorageType($value) {
    if (empty($value)) return '';
    $v = strtolower((string)$value);
    if (strpos($v, 'nvme') !== false) return 'SSD';
    if (strpos($v, 'ssd')  !== false) return 'SSD';
    if (strpos($v, 'hdd')  !== false) return 'HDD';
    if (strpos($v, 'emmc') !== false) return 'eMMC';
    return '';
}

function formatScreenSize($value) {
    if (empty($value)) return '';
    $v = trim((string)$value);
    if (preg_match('/^[\d.]+$/', $v)) return $v . ' اینچ';
    if (strpos($v, 'اینچ') === false) return $v . ' اینچ';
    return $v;
}

function extractCpuName($cpu) {
    if (empty($cpu)) return '';
    $name = preg_replace('/\s*\([^)]*\)/', '', $cpu);
    $name = preg_replace('/\s+[A-Z]?\d{3,}[A-Z]*\s*$/i', '', $name);
    return trim($name) ?: $cpu;
}

function extractCpuModel($cpu) {
    if (empty($cpu)) return '';
    $cpu = trim($cpu);
    if (preg_match('/\b([iI][3579][- ]?(\d{4,5})[A-Z]*)\b/', $cpu, $m)) return $m[1];
    if (preg_match('/\b([A-Z]\d{3,}[A-Z]*)\b/i', $cpu, $m)) return strtoupper($m[1]);
    if (preg_match('/\(\s*(\d+)\s*\)/', $cpu, $m)) {
        $gen = $m[1];
        if (preg_match('/(i[3579])/i', $cpu, $mi)) return $mi[1] . '-' . $gen . 'th Gen';
        if (stripos($cpu, 'pentium') !== false) return 'Pentium ' . $gen . 'th Gen';
        if (stripos($cpu, 'celeron') !== false) return 'Celeron ' . $gen . 'th Gen';
        return 'نسل ' . $gen;
    }
    return '';
}

// ================================================================
//  ۷. ساخت مشخصات برای نمایش
// ================================================================
$displaySpecs = [];

// --- پردازنده ---
$cpu = trim($specs['cpu'] ?? '');
if (!empty($cpu)) {
    $cpuName = extractCpuName($cpu);
    $displaySpecs[] = ['key' => 'پردازنده', 'value' => $cpuName ?: $cpu, 'icon' => 'fa-microchip'];
    $cpuModel = extractCpuModel($cpu);
    if (!empty($cpuModel)) {
        $displaySpecs[] = ['key' => 'مدل پردازنده', 'value' => $cpuModel, 'icon' => 'fa-microchip'];
    }
}

// --- حافظه رم ---
$ram = trim($specs['ram'] ?? '');
if (!empty($ram)) {
    $displaySpecs[] = ['key' => 'حافظه رم', 'value' => formatRam($ram), 'icon' => 'fa-memory'];
}

// --- حافظه داخلی ---
$storage = trim($specs['storage'] ?? '');
if (!empty($storage)) {
    $displaySpecs[] = ['key' => 'حافظه داخلی', 'value' => formatStorage($storage), 'icon' => 'fa-hdd'];
    $storageType = detectStorageType($storage);
    if (!empty($storageType)) {
        $displaySpecs[] = ['key' => 'نوع حافظه داخلی', 'value' => $storageType, 'icon' => 'fa-database'];
    }
}

// --- سایز صفحه ---
$screen = trim($specs['screen'] ?? '');
if (!empty($screen)) {
    $displaySpecs[] = ['key' => 'سایز صفحه نمایش', 'value' => formatScreenSize($screen), 'icon' => 'fa-expand'];
}

// --- گرافیک ---
$gpu = trim($specs['gpu'] ?? '');
if (!empty($gpu)) {
    $displaySpecs[] = ['key' => 'مدل پردازنده گرافیکی', 'value' => $gpu, 'icon' => 'fa-tv'];
    if (preg_match('/(\d+)\s*(GB|گیگ)/i', $gpu, $m)) {
        $displaySpecs[] = ['key' => 'حافظه پردازنده گرافیکی', 'value' => $m[1] . ' گیگ', 'icon' => 'fa-tv'];
    }
}

// --- سلامت باتری ---
$battery = trim($specs['battery'] ?? '');
if (!empty($battery)) {
    $displaySpecs[] = ['key' => 'سلامت باتری', 'value' => $battery, 'icon' => 'fa-battery-three-quarters'];
}

// --- ★ وضعیت (با منطق درحد نو) ---
$displaySpecs[] = ['key' => 'وضعیت', 'value' => $statusText, 'icon' => 'fa-check-circle'];

// --- Grade (فقط در صورت وجود) ---
if (!empty($gradeRaw)) {
    $displaySpecs[] = ['key' => 'گرید', 'value' => $gradeRaw, 'icon' => 'fa-star'];
}

// --- برند و مدل ---
if (!empty($brand)) $displaySpecs[] = ['key' => 'برند', 'value' => $brand, 'icon' => 'fa-building'];
if (!empty($model)) $displaySpecs[] = ['key' => 'مدل دستگاه', 'value' => $model, 'icon' => 'fa-tag'];

// ================================================================
//  ۸. تنظیمات صفحه
// ================================================================
$pageTitle = $title . ' | همراه استوک';
$showSidebar = false;
$showTicker = false;

$metaDescription = $title . ' - ' . implode(' - ', array_map(function($s) {
    return $s['key'] . ': ' . $s['value'];
}, array_slice($displaySpecs, 0, 4)));

include 'header.php';
?>

<!-- JSON-LD برای ترب و گوگل -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "<?= htmlspecialchars($title) ?>",
  <?php if (!empty($galleryImages[0])): ?>
  "image": "<?= htmlspecialchars($galleryImages[0]) ?>",
  <?php endif; ?>
  "description": "<?= htmlspecialchars($metaDescription) ?>",
  "brand": { "@type": "Brand", "name": "<?= htmlspecialchars($brand) ?>" },
  <?php if ($priceNumber > 0): ?>
  "offers": {
    "@type": "Offer",
    "priceCurrency": "IRR",
    "price": <?= $priceNumber ?>,
    "availability": "https://schema.org/InStock",
    "url": "https://hamrahstock.com/product-detail.php?id=<?= urlencode($torobUniqueId) ?>"
  },
  <?php endif; ?>
  "additionalProperty": [
    <?php $props = []; foreach ($displaySpecs as $s):
        $props[] = '{"@type":"PropertyValue","name":"' . htmlspecialchars($s['key'], ENT_QUOTES) . '","value":"' . htmlspecialchars($s['value'], ENT_QUOTES) . '"}';
    endforeach; echo implode(',', $props); ?>
  ]
}
</script>

<style>
    :root {
        --primary: #a1002c;
        --primary-dark: #7a0021;
        --gold: #f39c12;
        --gold-light: #fef9e7;
        --dark: #1a252f;
        --gray: #65676b;
        --gray-light: #f0f2f5;
        --white: #ffffff;
        --success: #27ae60;
        --danger: #e74c3c;
        --shadow: 0 8px 40px rgba(0,0,0,0.06);
        --radius: 20px;
        --radius-sm: 12px;
        --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .detail-wrapper { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
    .breadcrumb { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 13px; color: var(--gray); flex-wrap: wrap; }
    .breadcrumb a { color: var(--primary); text-decoration: none; transition: var(--transition); }
    .breadcrumb a:hover { color: var(--primary-dark); }
    .breadcrumb i { font-size: 10px; }
    .detail-card { background: var(--white); border-radius: var(--radius); padding: 35px 40px; box-shadow: var(--shadow); border: 1px solid rgba(0,0,0,0.04); }
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
    .detail-gallery { display: flex; flex-direction: column; gap: 14px; position: sticky; top: 100px; }
    .main-image { width: 100%; aspect-ratio: 1 / 1; background: var(--gray-light); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #eef1f5; position: relative; }
    .main-image img { width: 100%; height: 100%; object-fit: contain; transition: var(--transition); }
    .main-image img:hover { transform: scale(1.03); }
    .main-image i { font-size: 80px; color: #b0b8c5; opacity: 0.3; }
    .main-image .badge-top { position: absolute; top: 12px; right: 12px; padding: 5px 18px; border-radius: 30px; font-size: 13px; font-weight: 700; color: white; z-index: 5; box-shadow: 0 4px 15px rgba(0,0,0,0.12); }
    .badge-new { background: var(--success); }
    .badge-used { background: var(--gold); }
    .thumbnails { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 4px; }
    .thumbnails::-webkit-scrollbar { height: 4px; }
    .thumbnails::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 4px; }
    .thumbnails img { width: 72px; height: 72px; object-fit: cover; border-radius: var(--radius-sm); border: 2px solid transparent; cursor: pointer; transition: var(--transition); background: var(--gray-light); flex-shrink: 0; }
    .thumbnails img:hover { border-color: var(--dark); }
    .thumbnails img.active { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(161,0,44,0.12); }
    .detail-info { display: flex; flex-direction: column; gap: 14px; }
    .detail-title { font-size: 28px; font-weight: 800; color: var(--dark); line-height: 1.4; margin-bottom: 2px; }
    .detail-status-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .detail-status { display: inline-block; padding: 5px 18px; border-radius: 30px; font-size: 13px; font-weight: 700; color: white; }
    .detail-status.new { background: var(--success); }
    .detail-status.used { background: var(--gold); }
    .detail-condition { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--gray); background: var(--gray-light); padding: 5px 14px; border-radius: 30px; }
    .detail-condition i { color: var(--gold); }
    .detail-price { font-size: 32px; font-weight: 900; color: var(--dark); direction: ltr; padding: 10px 0; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .detail-price small { font-size: 16px; font-weight: 400; color: var(--gray); direction: rtl; }
    .detail-price .price-tag { display: inline-block; background: var(--gold-light); padding: 5px 16px; border-radius: 30px; border: 1px solid #f9e79f; font-size: 13px; color: #b7950b; font-weight: 600; direction: rtl; }
    .detail-specs { background: var(--gray-light); border-radius: var(--radius-sm); padding: 18px 22px; margin: 6px 0; border: 1px solid #eef1f5; }
    .spec-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(0,0,0,0.04); align-items: center; gap: 10px; }
    .spec-row:last-child { border-bottom: none; }
    .spec-label { color: var(--gray); font-weight: 500; font-size: 14px; display: flex; align-items: center; gap: 8px; }
    .spec-label i { color: var(--primary); font-size: 13px; width: 18px; text-align: center; }
    .spec-value { font-weight: 600; color: var(--dark); font-size: 14px; text-align: left; }
    .detail-guarantee { background: var(--gold-light); color: #b7950b; padding: 12px 18px; border-radius: var(--radius-sm); border: 1px solid #f9e79f; font-size: 14px; display: flex; align-items: center; gap: 10px; font-weight: 600; }
    .detail-guarantee i { font-size: 20px; }
    .detail-description { background: var(--gray-light); border-radius: var(--radius-sm); padding: 18px 22px; font-size: 14px; line-height: 1.9; color: var(--dark); white-space: pre-wrap; border: 1px solid #eef1f5; }
    .detail-actions { display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; }
    .btn { padding: 13px 28px; border-radius: 30px; border: none; font-size: 15px; font-weight: 700; cursor: pointer; transition: var(--transition); text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-family: 'Vazir', sans-serif; justify-content: center; }
    .btn-primary { background: var(--dark); color: white; }
    .btn-primary:hover { background: #0f1a24; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
    .btn-success { background: var(--success); color: white; }
    .btn-success:hover { background: #1e8449; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(39,174,96,0.2); }
    .btn-expert { background: var(--primary); color: white; }
    .btn-expert:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(161,0,44,0.2); }
    .btn-pay { background: var(--gold); color: white; border: none; }
    .btn-pay:hover { background: #e67e22; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(243,156,18,0.25); }
    .btn-info { background: #3498db; color: white; }
    .btn-info:hover { background: #2980b9; transform: translateY(-2px); }
    .btn-outline { background: transparent; color: var(--dark); border: 2px solid var(--dark); }
    .btn-outline:hover { background: var(--dark); color: white; transform: translateY(-2px); }
    .modal-overlay { display: none; position: fixed; inset: 0; z-index: 10000; background: rgba(0,0,0,0.5); backdrop-filter: blur(6px); align-items: center; justify-content: center; padding: 20px; }
    .modal-overlay.show { display: flex; }
    .modal-box { background: white; border-radius: 24px; padding: 35px 32px; max-width: 440px; width: 100%; box-shadow: 0 24px 80px rgba(0,0,0,0.2); position: relative; animation: modalFade 0.3s ease; }
    @keyframes modalFade {
        from { opacity: 0; transform: scale(0.95) translateY(20px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-box .modal-icon { font-size: 48px; text-align: center; margin-bottom: 8px; }
    .modal-box h3 { font-size: 20px; color: var(--dark); text-align: center; font-weight: 800; }
    .modal-box p { color: var(--gray); font-size: 14px; text-align: center; margin-bottom: 20px; }
    .modal-box input { width: 100%; padding: 13px 16px; border: 1px solid #e4e6eb; border-radius: var(--radius-sm); font-size: 16px; margin-bottom: 14px; outline: none; text-align: center; font-family: 'Vazir', sans-serif; transition: var(--transition); direction: ltr; }
    .modal-box input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(161,0,44,0.06); }
    .modal-box .btn-submit { width: 100%; padding: 13px; background: var(--primary); color: white; border: none; border-radius: 14px; font-weight: 700; cursor: pointer; font-size: 16px; transition: var(--transition); font-family: 'Vazir', sans-serif; }
    .modal-box .btn-submit:hover { background: var(--primary-dark); }
    .modal-box .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
    .modal-box .btn-close { display: block; width: 100%; text-align: center; margin-top: 14px; color: var(--gray); cursor: pointer; font-size: 13px; transition: var(--transition); background: none; border: none; font-family: 'Vazir', sans-serif; }
    .modal-box .btn-close:hover { color: var(--dark); }
    .modal-box .result-msg { margin-top: 12px; font-size: 14px; text-align: center; padding: 10px 14px; border-radius: 10px; }
    .modal-box .result-msg.success { background: #e8f5e9; color: var(--success); }
    .modal-box .result-msg.error { background: #fdecea; color: var(--danger); }
    .modal-close-x { position: absolute; top: 12px; left: 18px; font-size: 28px; cursor: pointer; color: var(--gray); background: none; border: none; font-family: 'Vazir', sans-serif; transition: var(--transition); line-height: 1; }
    .modal-close-x:hover { color: var(--dark); transform: rotate(90deg); }
    @media (max-width: 992px) {
        .detail-grid { grid-template-columns: 1fr; gap: 24px; }
        .detail-card { padding: 24px 20px; }
        .detail-gallery { position: static; }
    }
    @media (max-width: 600px) {
        .detail-title { font-size: 22px; }
        .detail-price { font-size: 26px; }
        .detail-actions .btn { width: 100%; justify-content: center; }
        .thumbnails img { width: 56px; height: 56px; }
        .modal-box { padding: 24px 18px; }
        .detail-specs { padding: 14px 16px; }
        .spec-row { font-size: 13px; flex-wrap: wrap; gap: 6px; }
        .detail-wrapper { margin: 15px auto; }
    }
</style>

<div class="detail-wrapper">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> خانه</a>
        <i class="fas fa-chevron-left"></i>
        <a href="index.php?page=shop">محصولات</a>
        <i class="fas fa-chevron-left"></i>
        <a href="index.php?brand=<?= urlencode($brand) ?>"><?= htmlspecialchars($brand) ?></a>
        <i class="fas fa-chevron-left"></i>
        <span><?= htmlspecialchars($model) ?></span>
    </div>

    <div class="detail-card">
        <div class="detail-grid">

            <div class="detail-gallery">
                <div class="main-image" id="mainImageContainer">
                    <?php if (!empty($galleryImages[0])): ?>
                        <img src="<?= htmlspecialchars($galleryImages[0]) ?>"
                             alt="<?= htmlspecialchars($title) ?>"
                             id="mainImage"
                             onerror="this.style.display='none'; this.parentNode.innerHTML='<i class=\'fas fa-laptop\'></i>'">
                    <?php else: ?>
                        <i class="fas fa-laptop"></i>
                    <?php endif; ?>
                    <span class="badge-top badge-<?= $statusClass ?>"><?= htmlspecialchars($statusText) ?></span>
                </div>

                <?php if (count($galleryImages) > 1): ?>
                    <div class="thumbnails" id="thumbnailsContainer">
                        <?php foreach ($galleryImages as $index => $img): ?>
                            <img src="<?= htmlspecialchars($img) ?>"
                                 alt="تصویر <?= $index + 1 ?>"
                                 class="<?= $index === 0 ? 'active' : '' ?>"
                                 onclick="changeMainImage(this)">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="detail-info">
                <h1 class="detail-title"><?= htmlspecialchars($title) ?></h1>

                <div class="detail-status-row">
                    <span class="detail-status <?= $statusClass ?>"><?= htmlspecialchars($statusText) ?></span>
                    <?php if (!empty($gradeRaw) && $statusText === 'درحد نو'): ?>
                        <span class="detail-condition">
                            <i class="fas fa-star"></i>
                            <span>گرید <?= htmlspecialchars($gradeRaw) ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="detail-price">
                    <span class="price-tag"><i class="fas fa-tag"></i> قیمت</span>
                    <?php if ($priceNumber > 0): ?>
                        <span><?= $priceDisplay ?> <small>تومان</small></span>
                    <?php else: ?>
                        <span style="color:var(--primary);">تماس بگیرید</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($displaySpecs)): ?>
                    <div class="detail-specs">
                        <?php foreach ($displaySpecs as $spec): ?>
                            <div class="spec-row">
                                <span class="spec-label">
                                    <i class="fas <?= htmlspecialchars($spec['icon']) ?>"></i>
                                    <?= htmlspecialchars($spec['key']) ?>
                                </span>
                                <span class="spec-value"><?= htmlspecialchars($spec['value']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="detail-guarantee">
                    <i class="fas fa-shield-alt"></i>
                    <span><?= htmlspecialchars($guarantee) ?></span>
                </div>

                <?php if (!empty($description)): ?>
                    <div class="detail-description">
                        <?= nl2br(htmlspecialchars($description)) ?>
                    </div>
                <?php endif; ?>

                <div class="detail-actions">
                    <a href="tel:02188902160" class="btn btn-success">
                        <i class="fas fa-phone-alt"></i> تماس مستقیم
                    </a>
                    <a href="https://wa.me/989126312156?text=<?= urlencode('سلام، درباره محصول ' . $title . ' سوال داشتم') ?>"
                       target="_blank" class="btn btn-primary">
                        <i class="fab fa-whatsapp"></i> واتساپ
                    </a>
                    <button class="btn btn-expert" onclick="openExpertModal()">
                        <i class="fas fa-headset"></i> مشاوره
                    </button>
                    <?php if ($priceNumber > 0): ?>
                        <button class="btn btn-pay" onclick="openPaymentModal()">
                            <i class="fas fa-credit-card"></i> خرید آنلاین
                        </button>
                    <?php endif; ?>
                    <a href="https://laptopmedia.com/?s=<?= urlencode($brand . ' ' . $model) ?>"
                       target="_blank" class="btn btn-info">
                        <i class="fas fa-external-link-alt"></i> اطلاعات بیشتر
                    </a>
                    <a href="index.php" class="btn btn-outline">
                        <i class="fas fa-arrow-right"></i> بازگشت
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="expertModal">
    <div class="modal-box">
        <button class="modal-close-x" onclick="closeExpertModal()">&times;</button>
        <div class="modal-icon"><i class="fas fa-headset" style="color:#a1002c;"></i></div>
        <h3>📞 تماس با کارشناس</h3>
        <p>شماره موبایل خود را وارد کنید تا کارشناسان ما در اسرع وقت با شما تماس بگیرند.</p>
        <input type="tel" id="expertPhone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" dir="ltr" maxlength="11">
        <button class="btn-submit" id="expertSendBtn" onclick="sendExpertRequest()">
            <i class="fas fa-paper-plane"></i> ارسال درخواست
        </button>
        <button class="btn-close" onclick="closeExpertModal()">بستن</button>
        <div id="expertResult" class="result-msg" style="display:none;"></div>
    </div>
</div>

<div class="modal-overlay" id="paymentModal">
    <div class="modal-box">
        <button class="modal-close-x" onclick="closePaymentModal()">&times;</button>
        <div class="modal-icon"><i class="fas fa-credit-card" style="color:#f39c12;"></i></div>
        <h3>💳 پرداخت از طریق زرین‌پال</h3>
        <p>برای ادامه پرداخت، شماره موبایل خود را وارد کنید.</p>
        <form id="paymentForm" onsubmit="submitPayment(event)">
            <input type="tel" id="paymentPhone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" required dir="ltr" maxlength="11">
            <input type="hidden" id="paymentProductId" value="<?= htmlspecialchars($torobUniqueId) ?>">
            <button type="submit" class="btn-submit" id="paymentSubmitBtn">
                <i class="fas fa-arrow-left"></i> ادامه پرداخت
            </button>
        </form>
        <button class="btn-close" onclick="closePaymentModal()">بستن</button>
        <div id="paymentError" class="result-msg error" style="display:none;"></div>
    </div>
</div>

<script>
function changeMainImage(el) {
    const src = el.getAttribute('src');
    if (!src) return;
    const mainImg = document.getElementById('mainImage');
    if (mainImg) {
        mainImg.setAttribute('src', src);
    } else {
        const container = document.getElementById('mainImageContainer');
        if (container) {
            container.innerHTML = `<img src="${src}" alt="تصویر اصلی" id="mainImage">
                                   <span class="badge-top badge-<?= $statusClass ?>"><?= $statusText ?></span>`;
        }
    }
    document.querySelectorAll('.thumbnails img').forEach(img => img.classList.remove('active'));
    el.classList.add('active');
}

function openExpertModal() {
    document.getElementById('expertModal').classList.add('show');
    document.getElementById('expertResult').style.display = 'none';
    document.getElementById('expertPhone').value = '';
    document.getElementById('expertSendBtn').disabled = false;
    document.getElementById('expertSendBtn').innerHTML = '<i class="fas fa-paper-plane"></i> ارسال درخواست';
}
function closeExpertModal() {
    document.getElementById('expertModal').classList.remove('show');
}
async function sendExpertRequest() {
    const phone = document.getElementById('expertPhone').value.trim();
    const resultDiv = document.getElementById('expertResult');
    const sendBtn = document.getElementById('expertSendBtn');

    if (!phone.match(/^09[0-9]{9}$/)) {
        resultDiv.style.display = 'block';
        resultDiv.className = 'result-msg error';
        resultDiv.textContent = '❌ شماره موبایل نامعتبر است.';
        return;
    }

    sendBtn.disabled = true;
    sendBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> در حال ارسال...';
    resultDiv.style.display = 'none';

    try {
        const res = await fetch('/api/contact-expert.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                phone: phone,
                product_id: '<?= htmlspecialchars($torobUniqueId) ?>',
                product_title: '<?= htmlspecialchars($title) ?>'
            })
        });
        const data = await res.json();
        resultDiv.style.display = 'block';
        if (data.success) {
            resultDiv.className = 'result-msg success';
            resultDiv.textContent = '✅ ' + data.message;
            document.getElementById('expertPhone').value = '';
            sendBtn.innerHTML = '<i class="fas fa-check"></i> ارسال شد';
        } else {
            resultDiv.className = 'result-msg error';
            resultDiv.textContent = '❌ ' + (data.message || 'خطا در ارسال درخواست');
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> ارسال درخواست';
        }
    } catch (e) {
        resultDiv.style.display = 'block';
        resultDiv.className = 'result-msg error';
        resultDiv.textContent = '❌ خطا در ارتباط با سرور.';
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> ارسال درخواست';
    }
}
document.getElementById('expertModal').addEventListener('click', function(e) {
    if (e.target === this) closeExpertModal();
});

function openPaymentModal() {
    <?php if (isset($_SESSION['user_id']) && isset($_SESSION['is_logged_in'])): ?>
        window.location.href = 'payment.php?product_id=' + encodeURIComponent('<?= htmlspecialchars($torobUniqueId) ?>');
    <?php else: ?>
        document.getElementById('paymentModal').classList.add('show');
        document.getElementById('paymentError').style.display = 'none';
        document.getElementById('paymentPhone').value = '';
        document.getElementById('paymentSubmitBtn').disabled = false;
        document.getElementById('paymentSubmitBtn').innerHTML = '<i class="fas fa-arrow-left"></i> ادامه پرداخت';
    <?php endif; ?>
}
function closePaymentModal() {
    document.getElementById('paymentModal').classList.remove('show');
}
function submitPayment(e) {
    e.preventDefault();
    const phone = document.getElementById('paymentPhone').value.trim();
    const productId = document.getElementById('paymentProductId').value;
    const errorDiv = document.getElementById('paymentError');
    const submitBtn = document.getElementById('paymentSubmitBtn');

    if (!phone.match(/^09[0-9]{9}$/)) {
        errorDiv.textContent = '❌ شماره موبایل نامعتبر است.';
        errorDiv.style.display = 'block';
        return;
    }
    errorDiv.style.display = 'none';
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> در حال انتقال...';
    window.location.href = 'payment.php?product_id=' + encodeURIComponent(productId) + '&phone=' + encodeURIComponent(phone);
}
document.getElementById('paymentModal').addEventListener('click', function(e) {
    if (e.target === this) closePaymentModal();
});
</script>

<?php include 'footer.php'; ?>