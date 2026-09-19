<?php
// ================================================================
//  torob-api.php
//  API محصولات برای ترب (Torob) - Product API v3
//  نسخه نهایی  1405-06-28 - 17:34 - با منطق وضعیت (new → نو، stock/خالی → کارکرده)
// ================================================================

error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, Authorization, X-Torob-Token, X-Torob-Token-Version');
header('Cache-Control: no-cache, must-revalidate');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ================================================================
//  دریافت داده از proxy.php (خواندن Google Sheets)
// ================================================================
$proxyUrl = 'https://hamrahstock.com/proxy.php';
$ch = curl_init($proxyUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 || $response === false) {
    http_response_code(500);
    echo json_encode(['api_version' => 'torob_api_v3','current_page' => 1,'total' => 0,'max_pages' => 1,'products' => []], JSON_UNESCAPED_UNICODE);
    exit;
}

$allProducts = json_decode($response, true);
if (!is_array($allProducts)) {
    http_response_code(500);
    echo json_encode(['api_version' => 'torob_api_v3','current_page' => 1,'total' => 0,'max_pages' => 1,'products' => []], JSON_UNESCAPED_UNICODE);
    exit;
}

// ================================================================
//  خواندن بدنه درخواست
// ================================================================
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) $input = [];

$requestedUniques = $input['page_uniques'] ?? [];
$requestedUrls    = $input['page_urls'] ?? [];
$page             = isset($input['page']) ? max(1, (int)$input['page']) : 1;
$sort             = $input['sort'] ?? '';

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

function normalizeMatchId($id) {
    if (empty($id)) return '';
    $id = (string)$id;
    $id = urldecode($id);
    $id = str_replace('+', ' ', $id);
    $id = preg_replace('/\s+/', ' ', $id);
    return trim($id);
}

function aggressiveMatchId($id) {
    if (empty($id)) return '';
    $id = (string)$id;
    $id = urldecode($id);
    $id = str_replace('+', ' ', $id);
    $id = preg_replace('/[^\p{L}\p{N}]+/u', '', $id);
    return mb_strtolower($id, 'UTF-8');
}

function calculateMatchScore($dbId, $reqId) {
    if (empty($dbId) || empty($reqId)) return 0;
    if (normalizeMatchId($dbId) === normalizeMatchId($reqId)) return 100;
    $aggDb  = aggressiveMatchId($dbId);
    $aggReq = aggressiveMatchId($reqId);
    if (empty($aggDb) || empty($aggReq)) return 0;
    if ($aggDb === $aggReq) return 90;
    $dbStripped = aggressiveMatchId(preg_replace('/_\d+$/', '', $dbId));
    if (!empty($dbStripped) && $dbStripped === $aggReq) return 80;
    if (strlen($aggDb) >= strlen($aggReq) && strpos($aggDb, $aggReq) === 0) return 70;
    if (strlen($aggReq) >= strlen($aggDb) && strpos($aggReq, $aggDb) === 0) return 60;
    return 0;
}

function extractProductGroupId($uniqueId) {
    if (empty($uniqueId)) return '';
    $base = preg_replace('/_\d+$/', '', $uniqueId);
    return trim($base) ?: $uniqueId;
}

/**
 * ★★★ تعیین وضعیت برای ترب ★★★
 *  new → "نو"
 *  stock یا خالی → "کارکرده"
 */
function getTorobCondition($conditionRaw) {
    $cond = strtolower(trim((string)$conditionRaw));
    if ($cond === 'new') {
        return 'نو';
    }
    // stock یا هر مقدار دیگر (شامل خالی) → کارکرده
    return 'کارکرده';
}

// ================================================================
//  فیلتر محصولات
// ================================================================
$filteredProducts = [];
$isSingleProductRequest = !empty($requestedUniques) || !empty($requestedUrls);

if ($isSingleProductRequest) {
    $requestedIds = [];
    foreach ($requestedUniques as $reqU) $requestedIds[] = $reqU;
    foreach ($requestedUrls as $reqUrl) {
        $parsed = parse_url($reqUrl);
        if (!isset($parsed['query'])) continue;
        parse_str($parsed['query'], $q);
        if (!empty($q['id'])) $requestedIds[] = $q['id'];
    }

    foreach ($requestedIds as $reqId) {
        $bestProduct = null;
        $bestScore = 0;
        $bestAvailable = false;

        foreach ($allProducts as $p) {
            $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
            if (empty($uniqueId)) continue;
            $score = calculateMatchScore($uniqueId, $reqId);
            if ($score === 0) continue;
            $available = strtolower(trim($p['موجودی/عدم موجودی'] ?? ''));
            $isAvailable = in_array($available, ['yes', '1', 'true', 'بله', 'فعال', 'موجود']);

            $shouldSelect = false;
            if ($bestProduct === null) $shouldSelect = true;
            elseif ($isAvailable && !$bestAvailable) $shouldSelect = true;
            elseif ($isAvailable === $bestAvailable && $score > $bestScore) $shouldSelect = true;

            if ($shouldSelect) {
                $bestProduct = $p;
                $bestScore = $score;
                $bestAvailable = $isAvailable;
            }
        }
        if ($bestProduct !== null) $filteredProducts[] = $bestProduct;
    }
} else {
    foreach ($allProducts as $p) {
        $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
        if (empty($uniqueId)) continue;
        $available = strtolower(trim($p['موجودی/عدم موجودی'] ?? ''));
        if (!in_array($available, ['yes', '1', 'true', 'بله', 'فعال', 'موجود'])) continue;
        $filteredProducts[] = $p;
    }
}

if (!empty($sort) && !empty($filteredProducts) && !$isSingleProductRequest) {
    if (in_array($sort, ['date_added_desc', 'date_updated_desc', 'product_id_desc'])) {
        $filteredProducts = array_reverse($filteredProducts);
    }
}

$totalProducts = count($filteredProducts);
$perPage       = 100;
$maxPages      = max(1, (int)ceil($totalProducts / $perPage));
$offset        = ($page - 1) * $perPage;

if (!$isSingleProductRequest) {
    $pagedProducts = array_slice($filteredProducts, $offset, $perPage);
} else {
    $pagedProducts = $filteredProducts;
    $maxPages      = 1;
    $page          = 1;
}

// ================================================================
//  تبدیل به ساختار ترب
// ================================================================
$torobProducts = [];
$fixedDate = '2024-01-01T00:00:00+03:30';

foreach ($pagedProducts as $p) {
    // ---- قیمت (بدون ×10 - مستقیم به تومان) ----
    $price        = trim($p['مبلغ(تومان)'] ?? '');
    $currentPrice = 0;
    if (!empty($price) && $price != '0' && $price != '99999999999') {
        $currentPrice = (int) filter_var($price, FILTER_SANITIZE_NUMBER_INT);
    }

    // ---- تصاویر ----
    $imageLinks = [];
    $mainImg = trim($p['تصویر بند انگشتی'] ?? '');
    if (!empty($mainImg) && filter_var($mainImg, FILTER_VALIDATE_URL)) $imageLinks[] = $mainImg;
    $galleryRaw = trim($p['تصویرهای گالری فروشگاه از ۱ تا ۳'] ?? '');
    if (!empty($galleryRaw)) {
        $galleryImages = array_map('trim', preg_split('/[,;\n]+/', $galleryRaw));
        foreach ($galleryImages as $img) {
            if (!empty($img) && filter_var($img, FILTER_VALIDATE_URL) && !in_array($img, $imageLinks)) $imageLinks[] = $img;
        }
    }
    if (empty($imageLinks)) $imageLinks[] = 'https://hamrahstock.com/img/no-image.png';

    // ---- شناسه ----
    $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
    if (empty($uniqueId)) $uniqueId = uniqid();
    $productGroupId = extractProductGroupId($uniqueId);

    // ---- برند و مدل ----
    $brand = trim($p['برند'] ?? '');
    $model = trim($p['مدل'] ?? '');
    $title = trim($p['نشانه کالا برای تایتل'] ?? '');
    if (empty($title)) $title = trim($brand . ' ' . $model . ' ' . ($p['سی پی یو'] ?? ''));
    $category = trim($p['Category'] ?? '') ?: 'لپ‌تاپ';

    // ---- موجودی ----
    $availableRaw = strtolower(trim($p['موجودی/عدم موجودی'] ?? ''));
    $isAvailable = in_array($availableRaw, ['yes', '1', 'true', 'بله', 'فعال', 'موجود']);

    // ============================================================
    //  ساخت spec
    // ============================================================
    $spec = [];

    if (!empty($brand)) $spec['برند'] = $brand;
    if (!empty($model)) $spec['مدل دستگاه'] = $model;

    $cpu = trim($p['سی پی یو'] ?? '');
    if (!empty($cpu)) {
        $cpuName  = extractCpuName($cpu);
        $cpuModel = extractCpuModel($cpu);
        if (!empty($cpuName))  $spec['پردازنده'] = $cpuName;
        if (!empty($cpuModel)) $spec['مدل پردازنده'] = $cpuModel;
        else                   $spec['مدل پردازنده'] = $cpu;
    }

    $ram = trim($p['رم'] ?? '');
    if (!empty($ram)) $spec['حافظه رم'] = formatRam($ram);

    $storage = trim($p['هارد'] ?? '');
    if (!empty($storage)) {
        $spec['حافظه داخلی'] = formatStorage($storage);
        $storageType = detectStorageType($storage);
        if (!empty($storageType)) $spec['نوع حافظه داخلی'] = $storageType;
    }

    $gpu = trim($p['گرافیک'] ?? '');
    if (!empty($gpu)) {
        $spec['پردازنده گرافیکی'] = $gpu;
        if (preg_match('/(\d+)\s*(GB|گیگ)/i', $gpu, $m)) $spec['حافظه پردازنده گرافیکی'] = $m[1] . ' گیگ';
    }

    $screen = trim($p['اینچ'] ?? '');
    if (!empty($screen)) $spec['سایز صفحه نمایش'] = formatScreenSize($screen);

    $battery = trim($p['سلامت باتری'] ?? '');
    if (!empty($battery)) $spec['سلامت باتری'] = $battery;

    // ============================================================
    //  ★★★ وضعیت (فقط برای ترب: نو یا کارکرده) ★★★
    //  منطق: new → "نو" | stock یا خالی → "کارکرده"
    //  توجه: هرگز "درحد نو" به ترب ارسال نمی‌شود.
    // ============================================================
    $conditionRaw = $p['نو/استوک'] ?? '';
    $spec['وضعیت'] = getTorobCondition($conditionRaw);

    // ---- گارانتی ----
    $guarantee = 'مهلت تست';
    $desc = trim($p['توضیحات'] ?? '');
    if (strpos($desc, 'گارانتی') !== false) $guarantee = 'گارانتی دارد';

    $subtitle = trim($brand . ' ' . $model);

    // ============================================================
    //  آیتم نهایی
    // ============================================================
    $torobProducts[] = [
        'page_unique'      => (string)$uniqueId,
        'page_url'         => 'https://hamrahstock.com/product-detail.php?id=' . urlencode($uniqueId),
        'title'            => $title,
        'subtitle'         => $subtitle,
        'product_group_id' => (string)$productGroupId,
        'current_price'    => $currentPrice,
        'old_price'        => null,
        'availability'     => $isAvailable,
        'category_name'    => $category,
        'image_links'      => $imageLinks,
        'short_desc'       => $title,
        'spec'             => $spec,
        'guarantee'        => $guarantee,
        'date_added'       => $fixedDate,
        'date_updated'     => $fixedDate
    ];
}

$result = [
    'api_version'  => 'torob_api_v3',
    'current_page' => $page,
    'total'        => $totalProducts,
    'max_pages'    => $maxPages,
    'products'     => $torobProducts
];

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
exit;
?>