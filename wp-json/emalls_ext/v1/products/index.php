<?php
// ================================================================
//  emalls-api.php
//  API محصولات برای ایمالز (Emalls)
//  مطابق کامل با افزونه رسمی: Emalls Extraction API v1.3.0
//  منبع داده: proxy.php (Google Sheets)
//  نسخه: 1.0.0
// ================================================================

error_reporting(0);
ini_set('display_errors', 0);
set_time_limit(30);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ================================================================
//  تنظیمات
// ================================================================
define('EMALLS_EXT_VERSION', '1.0.0');
define('TOKEN_CACHE_EXPIRY', 3600);   // یک ساعت
define('EMALLS_VERIFY_URL', 'https://emalls.ir/swservice/wp_plugin.ashx');
define('SIGNED_BY', 'chegeni.top');   // مطابق افزونه رسمی

// ================================================================
//  دریافت داده از proxy.php (Google Sheets)
// ================================================================
function fetchAllProducts() {
    $proxyUrl = 'https://hamrahstock.com/proxy.php';
    $ch = curl_init($proxyUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || $response === false) {
        return null;
    }
    $data = json_decode($response, true);
    return is_array($data) ? $data : null;
}

// ================================================================
//  توکن کش (در فایل موقت)
// ================================================================
function getCachedToken() {
    $file = sys_get_temp_dir() . '/emalls_token_' . md5($_SERVER['HTTP_HOST'] ?? '');
    if (file_exists($file)) {
        $content = @file_get_contents($file);
        if ($content) {
            $data = json_decode($content, true);
            if (isset($data['token'], $data['time'])) {
                if ((time() - $data['time']) < TOKEN_CACHE_EXPIRY) {
                    return $data['token'];
                }
            }
        }
    }
    return null;
}

function setCachedToken($token) {
    $file = sys_get_temp_dir() . '/emalls_token_' . md5($_SERVER['HTTP_HOST'] ?? '');
    @file_put_contents($file, json_encode([
        'token' => $token,
        'time'  => time()
    ]));
}

// ================================================================
//  اعتبارسنجی توکن از سرور ایمالز
//  مطابق افزونه رسمی: ارسال token + shop_domain + version
// ================================================================
function verifyTokenWithEmalls($token) {
    $siteUrl    = parse_url('https://' . ($_SERVER['HTTP_HOST'] ?? 'hamrahstock.com'));
    $shopDomain = str_replace('www.', '', $siteUrl['host'] ?? 'hamrahstock.com');

    $ch = curl_init(EMALLS_VERIFY_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'token'       => $token,
        'shop_domain' => $shopDomain,
        'version'     => EMALLS_EXT_VERSION,
    ]));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    curl_close($ch);

    if ($response === false) return false;
    $result = json_decode($response, true);
    return isset($result['success'], $result['message'])
        && $result['success'] === true
        && $result['message'] === 'the token is valid';
}

// ================================================================
//  توابع فرمت‌دهی
// ================================================================

function formatRam($value) {
    if (empty($value)) return '';
    $v = trim((string)$value);
    if (preg_match('/^\d+$/', $v)) return $v . ' GB';
    if (preg_match('/(\d+)\s*GB/i', $v, $m)) return $m[1] . ' GB';
    if (preg_match('/(\d+)\s*گیگ/i', $v, $m)) return $m[1] . ' GB';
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
    $cpu  = trim($cpu);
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

/**
 * تعیین وضعیت برای ایمالز (نو یا کارکرده)
 */
function getEmallsCondition($conditionRaw) {
    $cond = strtolower(trim((string)$conditionRaw));
    if ($cond === 'new') return 'نو';
    return 'کارکرده';
}

/**
 * استخراج product_group_id (حذف پسوند _N)
 */
function extractProductGroupId($uniqueId) {
    if (empty($uniqueId)) return '';
    $base = preg_replace('/_\d+$/', '', $uniqueId);
    return trim($base) ?: $uniqueId;
}

// ================================================================
//  تبدیل محصول به فرمت ایمالز
//  ساختار دقیقاً مطابق افزونه رسمی EmallsWooCommerceExtraction
// ================================================================
function buildEmallsProduct($p, $now) {
    // ---- قیمت ----
    $price        = trim($p['مبلغ(تومان)'] ?? '');
    $currentPrice = 0;
    if (!empty($price) && $price != '0' && $price != '99999999999') {
        $currentPrice = (int) filter_var($price, FILTER_SANITIZE_NUMBER_INT);
    }

    // ---- تصاویر ----
    $imageLinks = [];
    $mainImg = trim($p['تصویر بند انگشتی'] ?? '');
    if (!empty($mainImg) && filter_var($mainImg, FILTER_VALIDATE_URL)) {
        $imageLinks[] = $mainImg;
    }
    $galleryRaw = trim($p['تصویرهای گالری فروشگاه از ۱ تا ۳'] ?? '');
    if (!empty($galleryRaw)) {
        $galleryImages = array_map('trim', preg_split('/[,;\n]+/', $galleryRaw));
        foreach ($galleryImages as $img) {
            if (!empty($img) && filter_var($img, FILTER_VALIDATE_URL) && !in_array($img, $imageLinks)) {
                $imageLinks[] = $img;
            }
        }
    }
    if (empty($imageLinks)) {
        $imageLinks[] = 'https://hamrahstock.com/img/no-image.png';
    }

    // ---- شناسه ----
    $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
    if (empty($uniqueId)) $uniqueId = uniqid();

    $parentId = 0;

    // ---- برند و مدل ----
    $brand = trim($p['برند'] ?? '');
    $model = trim($p['مدل'] ?? '');
    $title = trim($p['نشانه کالا برای تایتل'] ?? '');
    if (empty($title)) {
        $title = trim($brand . ' ' . $model . ' ' . ($p['سی پی یو'] ?? ''));
    }
    $subtitle = trim($brand . ' ' . $model);

    // ---- دسته‌بندی ----
    $category = trim($p['Category'] ?? '') ?: 'لپ‌تاپ';

    // ---- موجودی ----
    $availableRaw = strtolower(trim($p['موجودی/عدم موجودی'] ?? ''));
    $isAvailable = in_array($availableRaw, ['yes', '1', 'true', 'بله', 'فعال', 'موجود']);
    $availability = $isAvailable ? 'instock' : 'outofstock';

    // ---- وضعیت ----
    $conditionRaw = $p['نو/استوک'] ?? '';

    // ---- گارانتی ----
    $guarantee = 'مهلت تست';
    $desc = trim($p['توضیحات'] ?? '');
    if (strpos($desc, 'گارانتی') !== false) $guarantee = 'گارانتی دارد';

    // ---- رجیستری ----
    $registry = trim($p['رجیستری'] ?? $p['Registry'] ?? $p['registry'] ?? '');

    // ============================================================
    //  ساخت spec (مطابق افزونه رسمی: آبجکت، سپس آرایه‌ای از آن)
    // ============================================================
    $specObj = [];

    if (!empty($brand)) $specObj['برند'] = $brand;
    if (!empty($model)) $specObj['مدل دستگاه'] = $model;

    $cpu = trim($p['سی پی یو'] ?? '');
    if (!empty($cpu)) {
        $specObj['پردازنده'] = extractCpuName($cpu);
        $cpuModel = extractCpuModel($cpu);
        if (!empty($cpuModel)) $specObj['مدل پردازنده'] = $cpuModel;
    }

    $ram = trim($p['رم'] ?? '');
    if (!empty($ram)) $specObj['حافظه رم'] = formatRam($ram);

    $storage = trim($p['هارد'] ?? '');
    if (!empty($storage)) {
        $specObj['حافظه داخلی'] = formatStorage($storage);
        $storageType = detectStorageType($storage);
        if (!empty($storageType)) $specObj['نوع حافظه داخلی'] = $storageType;
    }

    $gpu = trim($p['گرافیک'] ?? '');
    if (!empty($gpu)) {
        $specObj['پردازنده گرافیکی'] = $gpu;
        if (preg_match('/(\d+)\s*(GB|گیگ)/i', $gpu, $m)) {
            $specObj['حافظه پردازنده گرافیکی'] = $m[1] . ' گیگ';
        }
    }

    $screen = trim($p['اینچ'] ?? '');
    if (!empty($screen)) $specObj['سایز صفحه نمایش'] = formatScreenSize($screen);

    $battery = trim($p['سلامت باتری'] ?? '');
    if (!empty($battery)) $specObj['سلامت باتری'] = $battery;

    $specObj['وضعیت'] = getEmallsCondition($conditionRaw);

    if (!empty($registry)) $specObj['رجیستری'] = $registry;
    if (!empty($guarantee)) $specObj['گارانتی'] = $guarantee;

    // مطابق افزونه رسمی: spec را در آرایه‌ای از یک آبجکت قرار می‌دهیم
    $spec = count($specObj) > 0 ? [$specObj] : [];

    // ============================================================
    //  ساختار نهایی دقیقاً مطابق افزونه رسمی
    // ============================================================
    $product = new stdClass();
    $product->page_unique   = (string)$uniqueId;
    $product->title         = $title;
    $product->subtitle      = $subtitle;
    $product->current_price = $currentPrice;
    $product->old_price     = null;
    $product->availability  = $availability;
    $product->image_links   = $imageLinks;
    $product->image_link    = !empty($imageLinks) ? $imageLinks[0] : null;
    $product->page_url      = 'https://hamrahstock.com/product-detail.php?id=' . urlencode($uniqueId);
    $product->short_desc    = $title;
    $product->spec          = $spec;
    $product->date_added    = $now;
    $product->date_updated  = $now;
    $product->product_type  = 'simple';
    $product->registry      = $registry;
    $product->guarantee     = $guarantee;
    $product->parent_id     = $parentId;
    $product->category_name = $category;

    return $product;
}

// ================================================================
//  دریافت محصولات با صفحه‌بندی
// ================================================================
function getAllProducts($limit, $page, $showVariations) {
    $allProducts = fetchAllProducts();
    if ($allProducts === null) {
        return ['error' => 'failed to fetch products'];
    }

    $limit = min(max((int)$limit, 1), 100);
    $page  = max((int)$page, 1);

    // فیلتر محصولات موجود
    $available = [];
    foreach ($allProducts as $p) {
        $availableRaw = strtolower(trim($p['موجودی/عدم موجودی'] ?? ''));
        if (in_array($availableRaw, ['yes', '1', 'true', 'بله', 'فعال', 'موجود'])) {
            $available[] = $p;
        }
    }

    $total    = count($available);
    $maxPages = max(1, (int)ceil($total / $limit));
    $offset   = ($page - 1) * $limit;
    $slice    = array_slice($available, $offset, $limit);

    $now = date(DATE_ATOM);

    $products = [];
    foreach ($slice as $p) {
        $products[] = buildEmallsProduct($p, $now);
    }

    return [
        'count'     => $total,
        'max_pages' => $maxPages,
        'products'  => $products,
    ];
}

// ================================================================
//  پردازش درخواست اصلی
// ================================================================
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) $input = [];

// پارامترها
$showVariations = filter_var(
    $input['variation'] ?? $_REQUEST['variation'] ?? false,
    FILTER_VALIDATE_BOOLEAN
);
$limit = (int)($input['limit'] ?? $_REQUEST['limit'] ?? 100);
$page  = (int)($input['page'] ?? $_REQUEST['page'] ?? 1);
$token = trim($input['token'] ?? $_REQUEST['token'] ?? '');

// ================================================================
//  اعتبارسنجی توکن
// ================================================================
$needVerify = true;
$cachedToken = getCachedToken();
if ($cachedToken !== null && $cachedToken === $token && !empty($token)) {
    $needVerify = false;
}

if ($needVerify) {
    $isValid = !empty($token) && verifyTokenWithEmalls($token);
    if ($isValid) {
        setCachedToken($token);
    } else {
        http_response_code(401);
        echo json_encode([
            'Error'              => 'Invalid token',
            'Version'            => EMALLS_EXT_VERSION,
            'NeedSession'        => true,
            'TokenSendByEmalls'  => $token,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// ================================================================
//  دریافت محصولات
// ================================================================
$data = getAllProducts($limit, $page, $showVariations);

if (isset($data['error'])) {
    http_response_code(500);
    echo json_encode(['Error' => $data['error']], JSON_UNESCAPED_UNICODE);
    exit;
}

// ================================================================
//  خروجی نهایی (دقیقاً مطابق افزونه رسمی)
// ================================================================
$result = [
    'count'              => $data['count'],
    'max_pages'          => $data['max_pages'],
    'products'           => $data['products'],
    'Version'            => EMALLS_EXT_VERSION,
    'NeedSession'        => $needVerify,
    'TokenSendByEmalls'  => $token,
    'SignedBy'           => SIGNED_BY,
    'metadata'           => [
        'wordpress_version'   => null,
        'php_version'         => phpversion(),
        'plugin_version'      => EMALLS_EXT_VERSION,
        'woocommerce_version' => null,
        'libsodium_version'   => defined('SODIUM_LIBRARY_VERSION') ? SODIUM_LIBRARY_VERSION : null,
    ],
];

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
exit;
?>