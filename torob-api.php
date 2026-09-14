<?php
// ================================================================
//  torob-api.php
//  API محصولات برای ترب (Torob) - مطابق با Product API v3
//  با مشخصات استاندارد و واحدهای مشخص
//  نسخه نهایی - ۱۴۰۴/۰۶/۱۸
// ================================================================

error_reporting(0);
ini_set('display_errors', 0);

// ===== دریافت داده از proxy.php =====
$proxyUrl = 'https://hamrahstock.com/proxy.php';
$ch = curl_init($proxyUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($httpCode !== 200 || $response === false) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'api_version' => 'torob_api_v3',
        'current_page' => 1,
        'total' => 0,
        'max_pages' => 1,
        'products' => []
    ]);
    exit;
}

$allProducts = json_decode($response, true);
if (!is_array($allProducts)) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'api_version' => 'torob_api_v3',
        'current_page' => 1,
        'total' => 0,
        'max_pages' => 1,
        'products' => []
    ]);
    exit;
}

// ===== خواندن بدنه درخواست POST =====
$input = json_decode(file_get_contents('php://input'), true);
$requestedUniques = $input['page_uniques'] ?? [];
$requestedUrls = $input['page_urls'] ?? [];
$page = isset($input['page']) ? (int)$input['page'] : 1;

// ===== فیلتر محصولات =====
$filteredProducts = [];
foreach ($allProducts as $p) {
    $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
    $pageUrl = 'https://hamrahstock.com/product-detail.php?id=' . urlencode($uniqueId);

    if (!empty($requestedUniques) && !in_array($uniqueId, $requestedUniques)) continue;
    if (!empty($requestedUrls) && !in_array($pageUrl, $requestedUrls)) continue;
    if (trim($p['موجودی/عدم موجودی'] ?? '') !== 'Yes') continue;
    $filteredProducts[] = $p;
}

// ================================================================
//  تبدیل به ساختار ترب با مشخصات استاندارد
// ================================================================
$torobProducts = [];
$now = date('Y-m-d\TH:i:sP');

// ===== توابع کمکی برای فرمت‌دهی =====
function formatSpecValueForApi($type, $value) {
    if (!$value) return '';
    $v = String($value).trim();

    if ($type === 'رم') {
        if (/^\d+$/.test($v)) return $v . ' GB';
        if (!/\bGB\b/i.test($v)) return $v . ' GB';
        return $v;
    }
    if ($type === 'هارد') {
        $lower = strtolower($v);
        if (/^\d+$/.test($v)) return $v . ' GB';
        if (preg_match('/(\d+)\s*(ssd|hdd)/i', $v, $match)) {
            return $match[1] . ' GB ' . strtoupper($match[2]);
        }
        return $v;
    }
    if ($type === 'اینچ') {
        if (/^\d+(\.\d+)?$/.test($v)) return $v . ' اینچ';
        if (!/اینچ/.test($v)) return $v . ' اینچ';
        return $v;
    }
    return $v;
}

function detectStorageTypeForApi($value) {
    if (!$value) return '';
    $v = strtolower(String($value));
    if (strpos($v, 'ssd') !== false) return 'SSD';
    if (strpos($v, 'hdd') !== false) return 'HDD';
    if (strpos($v, 'nvme') !== false) return 'NVMe SSD';
    return '';
}

// ===== نقشه‌برداری ستون‌ها به کلیدهای استاندارد =====
$specMap = [
    'برند' => ['key' => 'برند', 'formatter' => null],
    'مدل' => ['key' => 'مدل', 'formatter' => null],
    'سی پی یو' => ['key' => 'پردازنده', 'formatter' => null],
    'رم' => ['key' => 'حافظه رم', 'formatter' => 'رم'],
    'هارد' => ['key' => 'حافظه داخلی', 'formatter' => 'هارد'],
    'گرافیک' => ['key' => 'پردازنده گرافیکی', 'formatter' => null],
    'اینچ' => ['key' => 'سایز صفحه نمایش', 'formatter' => 'اینچ'],
    'سلامت باتری' => ['key' => 'سلامت باتری', 'formatter' => null]
];

foreach ($filteredProducts as $p) {
    // ---- قیمت ----
    $price = trim($p['مبلغ(تومان)'] ?? '');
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

    // ---- شناسه یکتا ----
    $uniqueId = trim($p['آیدی کالا'] ?? $p['شماره'] ?? '');
    if (empty($uniqueId)) {
        $uniqueId = uniqid();
    }

    // ---- برند و مدل ----
    $brand = trim($p['برند'] ?? '');
    $model = trim($p['مدل'] ?? '');

    // ---- عنوان ----
    $title = trim($p['نشانه کالا برای تایتل'] ?? '');
    if (empty($title)) {
        $title = $brand . ' ' . $model . ' ' . trim($p['سی پی یو'] ?? '');
    }

    // ---- دسته‌بندی ----
    $category = trim($p['Category'] ?? '');
    if (empty($category)) {
        $category = 'لپ‌تاپ';
    }

    // ============================================================
    //  ★★★ مشخصات استاندارد (آرایه‌ای از {key, value}) ★★★
    // ============================================================
    $specList = [];

    foreach ($specMap as $col => $config) {
        $value = trim($p[$col] ?? '');
        if (empty($value)) continue;

        // فرمت‌دهی
        if ($config['formatter'] === 'رم') {
            $value = formatSpecValueForApi('رم', $value);
        } elseif ($config['formatter'] === 'هارد') {
            $value = formatSpecValueForApi('هارد', $value);
        } elseif ($config['formatter'] === 'اینچ') {
            $value = formatSpecValueForApi('اینچ', $value);
        }

        $specList[] = ['key' => $config['key'], 'value' => $value];
    }

    // ---- نوع حافظه داخلی (جداگانه) ----
    $storageType = detectStorageTypeForApi($p['هارد'] ?? '');
    if ($storageType) {
        $specList[] = ['key' => 'نوع حافظه داخلی', 'value' => $storageType];
    }

    // ---- وضعیت (نو/استوک) ----
    $conditionRaw = trim($p['نو/استوک'] ?? '');
    $condition = '';
    if (strtolower($conditionRaw) === 'new') {
        $condition = 'نو';
    } elseif (strtolower($conditionRaw) === 'stock') {
        $condition = 'کارکرده (استوک)';
    } elseif (!empty($conditionRaw)) {
        $condition = $conditionRaw;
    }
    if (!empty($condition)) {
        $specList[] = ['key' => 'وضعیت', 'value' => $condition];
    }

    // ---- گارانتی ----
    $guarantee = '';
    $desc = trim($p['توضیحات'] ?? '');
    if (strpos($desc, 'گارانتی') !== false) {
        $guarantee = 'گارانتی دارد';
    } else {
        $guarantee = 'مهلت تست';
    }

    // ---- زیرنویس ----
    $subtitle = $brand . ' ' . $model;
    if (!empty($condition)) {
        $subtitle .= ' (' . $condition . ')';
    }

    $shortDesc = $title;
    if (!empty($condition)) {
        $shortDesc .= ' - ' . $condition;
    }

    // ============================================================
    //  ★★★ آیتم نهایی ★★★
    // ============================================================
    $torobProducts[] = [
        'page_unique'   => (string) $uniqueId,
        'page_url'      => 'https://hamrahstock.com/product-detail.php?id=' . urlencode($uniqueId),
        'title'         => $title,
        'subtitle'      => $subtitle,
        'current_price' => $currentPrice,
        'old_price'     => null,
        'availability'  => true,
        'category_name' => $category,
        'image_links'   => $imageLinks,
        'spec'          => $specList,
        'guarantee'     => $guarantee,
        'short_desc'    => $shortDesc,
        'date_added'    => $now
    ];
}

// ================================================================
//  خروجی نهایی
// ================================================================
$result = [
    'api_version'   => 'torob_api_v3',
    'current_page'  => $page,
    'total'         => count($torobProducts),
    'max_pages'     => 1,
    'products'      => $torobProducts
];

header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
exit;
?>