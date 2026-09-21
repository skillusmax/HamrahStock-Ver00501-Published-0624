<?php
header('Content-Type: application/json');

// تنظیمات پایه
$uploadDir = 'uploads/laptops/'; // مسیر نسبی پوشه آپلود
$domain = 'https://hamrahstock.com/'; // دامنه سایت شما (با اسلش انتهایی)
$spreadsheetId = 'YOUR_SPREADSHEET_ID'; // آیدی شیت گوگل خود را اینجا بگذارید
$sheetName = 'Sheet1'; // نام شیت
$serviceAccountKeyPath = '/home/username/service-account.json'; // مسیر فایل JSON حساب سرویس در هاست

$model = $_POST['model'] ?? '';
$image = $_FILES['image'] ?? null;

if (!$model || !$image) {
    http_response_code(400);
    echo json_encode(['error' => 'مدل یا تصویر ارسال نشده']);
    exit;
}

// --- ۱. ذخیره‌سازی محلی تصویر ---
$ext = pathinfo($image['name'], PATHINFO_EXTENSION);
// پاکسازی نام فایل از کاراکترهای غیرمجاز
$safeModelName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $model);
$fileName = $safeModelName . '.' . $ext;
$targetPath = __DIR__ . '/' . $uploadDir . $fileName;

if (!move_uploaded_file($image['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'خطا در ذخیره‌سازی فایل روی هاست']);
    exit;
}

// ساخت لینک نهایی تصویر
$imageUrl = $domain . $uploadDir . $fileName;

// --- ۲. دریافت توکن گوگل و آپدیت شیت ---
function getGoogleAccessToken($serviceAccountKeyPath) {
    $key = json_decode(file_get_contents($serviceAccountKeyPath), true);
    $privateKey = $key['private_key'];
    $clientEmail = $key['client_email'];

    $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
    $now = time();
    $payload = json_encode([
        'iss' => $clientEmail,
        'scope' => 'https://www.googleapis.com/auth/spreadsheets',
        'aud' => 'https://oauth2.googleapis.com/token',
        'exp' => $now + 3600,
        'iat' => $now,
    ]);

    $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
    $signature = '';
    openssl_sign($base64UrlHeader . '.' . $base64UrlPayload, $signature, $privateKey, 'SHA256');
    $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

    $jwt = $base64UrlHeader . '.' . $base64UrlPayload . '.' . $base64UrlSignature;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt,
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $tokenData = json_decode($response, true);
    return $tokenData['access_token'] ?? null;
}

function updateGoogleSheetCell($spreadsheetId, $range, $value, $accessToken) {
    $url = "https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheetId}/values/{$range}?valueInputOption=RAW";
    $data = json_encode(['values' => [[$value]]]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json'
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

// اجرای فرآیند آپدیت شیت
$accessToken = getGoogleAccessToken($serviceAccountKeyPath);

if ($accessToken) {
    // پیدا کردن ردیف مورد نظر (فرض بر این است که مدل در ستون C قرار دارد)
    // برای سادگی، در اینجا فرض می‌کنیم ردیف را از قبل می‌دانید یا با یک تابع جستجو پیدا می‌کنید.
    // اما برای اینکه کد کامل باشد، یک تابع ساده جستجو در ستون C اضافه می‌کنیم:
    
    $rangeSearch = "{$sheetName}!C:C";
    $urlSearch = "https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheetId}/values/{$rangeSearch}";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $urlSearch);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
    $responseSearch = curl_exec($ch);
    curl_close($ch);
    $searchData = json_decode($responseSearch, true);
    $values = $searchData['values'] ?? [];
    
    $rowIndex = null;
    foreach ($values as $index => $row) {
        if (isset($row[0]) && trim($row[0]) === trim($model)) {
            $rowIndex = $index + 1;
            break;
        }
    }

    if ($rowIndex) {
        $updateRange = "{$sheetName}!N{$rowIndex}";
        $result = updateGoogleSheetCell($spreadsheetId, $updateRange, $imageUrl, $accessToken);
        echo json_encode([
            'success' => true,
            'model' => $model,
            'image_url' => $imageUrl,
            'row' => $rowIndex
        ]);
    } else {
        echo json_encode([
            'warning' => 'مدل در شیت پیدا نشد، اما تصویر روی هاست ذخیره شد.',
            'model' => $model,
            'image_url' => $imageUrl
        ]);
    }
} else {
    echo json_encode(['error' => 'خطا در دریافت توکن گوگل']);
}