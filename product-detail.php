<?php
$pageTitle = 'جزئیات محصول | همراه استوک';
$showSidebar = false;
$showTicker = false;
include 'header.php';

$productId = $_GET['id'] ?? '';
if (empty($productId)) {
    echo '<div style="text-align:center;padding:60px 20px;color:#e74c3c;">شناسه محصول مشخص نشده است.</div>';
    include 'footer.php';
    exit;
}
?>

<style>
    /* ============================================================
       استایل‌های حرفه‌ای (همانند قبل)
       ============================================================ */
    :root {
        --primary: #a1002c;
        --primary-dark: #7a0021;
        --gold: #f39c12;
        --gold-light: #fef9e7;
        --dark: #1a252f;
        --gray: #65676b;
        --gray-light: #f0f2f5;
        --white: #ffffff;
        --shadow: 0 8px 40px rgba(0,0,0,0.06);
        --radius: 20px;
        --radius-sm: 12px;
        --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .detail-wrapper {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .detail-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 35px 40px;
        box-shadow: var(--shadow);
        border: 1px solid rgba(0,0,0,0.04);
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    /* ===== گالری ===== */
    .detail-gallery {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .main-image {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: var(--gray-light);
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid #eef1f5;
        position: relative;
    }
    .main-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: var(--transition);
    }
    .main-image img:hover {
        transform: scale(1.03);
    }
    .main-image i {
        font-size: 80px;
        color: #b0b8c5;
        opacity: 0.3;
    }
    .thumbnails {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 4px;
    }
    .thumbnails::-webkit-scrollbar {
        height: 4px;
    }
    .thumbnails::-webkit-scrollbar-thumb {
        background: var(--primary);
        border-radius: 4px;
    }
    .thumbnails img {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: var(--radius-sm);
        border: 2px solid transparent;
        cursor: pointer;
        transition: var(--transition);
        background: var(--gray-light);
        flex-shrink: 0;
    }
    .thumbnails img:hover {
        border-color: var(--dark);
    }
    .thumbnails img.active {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(161,0,44,0.12);
    }

    /* ===== اطلاعات محصول ===== */
    .detail-info {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .detail-title {
        font-size: 28px;
        font-weight: 800;
        color: var(--dark);
        line-height: 1.3;
        margin-bottom: 2px;
    }

    .detail-status-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .detail-status {
        display: inline-block;
        padding: 4px 16px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        background: var(--primary);
        color: white;
    }
    .detail-status.new {
        background: #27ae60;
    }
    .detail-status.used {
        background: #f39c12;
    }

    .detail-condition {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--gray);
        background: var(--gray-light);
        padding: 4px 14px;
        border-radius: 30px;
    }

    .detail-price {
        font-size: 32px;
        font-weight: 900;
        color: var(--dark);
        direction: ltr;
        padding: 8px 0;
    }
    .detail-price small {
        font-size: 16px;
        font-weight: 400;
        color: var(--gray);
    }
    .detail-price .price-tag {
        display: inline-block;
        background: var(--gold-light);
        padding: 4px 16px;
        border-radius: 30px;
        border: 1px solid #f9e79f;
        font-size: 13px;
        color: #b7950b;
        font-weight: 600;
        margin-right: 10px;
    }

    /* ===== جدول مشخصات با کلیدهای استاندارد ترب ===== */
    .detail-specs {
        background: var(--gray-light);
        border-radius: var(--radius-sm);
        padding: 16px 20px;
        margin: 4px 0;
        border: 1px solid #eef1f5;
    }
    .spec-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .spec-row:last-child {
        border-bottom: none;
    }
    .spec-label {
        color: var(--gray);
        font-weight: 500;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .spec-label i {
        color: var(--primary);
        font-size: 13px;
        width: 18px;
    }
    .spec-value {
        font-weight: 600;
        color: var(--dark);
        font-size: 14px;
        text-align: left;
    }

    /* ===== گارانتی و توضیحات ===== */
    .detail-guarantee {
        background: var(--gold-light);
        color: #b7950b;
        padding: 10px 16px;
        border-radius: var(--radius-sm);
        border: 1px solid #f9e79f;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .detail-description {
        background: var(--gray-light);
        border-radius: var(--radius-sm);
        padding: 16px 20px;
        font-size: 14px;
        line-height: 1.9;
        color: var(--dark);
        white-space: pre-wrap;
        border: 1px solid #eef1f5;
    }

    /* ===== دکمه‌ها ===== */
    .detail-actions {
        display: flex;
        gap: 10px;
        margin-top: 6px;
        flex-wrap: wrap;
    }
    .btn {
        padding: 12px 28px;
        border-radius: 30px;
        border: none;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Vazir', sans-serif;
        justify-content: center;
    }
    .btn-primary { background: var(--dark); color: white; }
    .btn-primary:hover { background: #0f1a24; transform: translateY(-2px); }
    .btn-success { background: #27ae60; color: white; }
    .btn-success:hover { background: #1e8449; transform: translateY(-2px); }
    .btn-expert { background: var(--primary); color: white; }
    .btn-expert:hover { background: var(--primary-dark); transform: translateY(-2px); }
    .btn-pay { background: var(--gold); color: white; border: none; }
    .btn-pay:hover { background: #e67e22; transform: translateY(-2px); }
    .btn-info { background: #3498db; color: white; }
    .btn-info:hover { background: #2980b9; transform: translateY(-2px); }
    .btn-outline { background: transparent; color: var(--dark); border: 2px solid var(--dark); }
    .btn-outline:hover { background: var(--dark); color: white; transform: translateY(-2px); }

    .loading-state {
        text-align: center;
        padding: 60px 0;
        color: var(--gray);
    }
    .loading-state i {
        font-size: 48px;
        display: block;
        margin-bottom: 16px;
        color: var(--primary);
    }
    .error-state {
        text-align: center;
        padding: 60px 0;
        color: #e74c3c;
    }
    .error-state i {
        font-size: 48px;
        display: block;
        margin-bottom: 16px;
    }

    /* ===== مودال‌ها ===== */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 10000;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(6px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal-overlay.show {
        display: flex;
    }
    .modal-box {
        background: white;
        border-radius: 24px;
        padding: 35px 32px;
        max-width: 440px;
        width: 100%;
        box-shadow: 0 24px 80px rgba(0,0,0,0.2);
        position: relative;
        animation: modalFade 0.3s ease;
    }
    @keyframes modalFade {
        from { opacity: 0; transform: scale(0.95) translateY(20px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-box .modal-icon { font-size: 48px; text-align: center; margin-bottom: 8px; }
    .modal-box h3 { font-size: 20px; color: var(--dark); text-align: center; font-weight: 800; }
    .modal-box p { color: var(--gray); font-size: 14px; text-align: center; margin-bottom: 20px; }
    .modal-box input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #e4e6eb;
        border-radius: var(--radius-sm);
        font-size: 16px;
        margin-bottom: 14px;
        outline: none;
        text-align: center;
        font-family: 'Vazir', sans-serif;
        transition: var(--transition);
    }
    .modal-box input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(161,0,44,0.06);
    }
    .modal-box .btn-submit {
        width: 100%;
        padding: 12px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 14px;
        font-weight: 700;
        cursor: pointer;
        font-size: 16px;
        transition: var(--transition);
        font-family: 'Vazir', sans-serif;
    }
    .modal-box .btn-submit:hover { background: var(--primary-dark); }
    .modal-box .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
    .modal-box .btn-close {
        display: block;
        text-align: center;
        margin-top: 14px;
        color: var(--gray);
        cursor: pointer;
        font-size: 13px;
        transition: var(--transition);
        background: none;
        border: none;
        font-family: 'Vazir', sans-serif;
    }
    .modal-box .btn-close:hover { color: var(--dark); }
    .modal-box .result-msg {
        margin-top: 12px;
        font-size: 14px;
        text-align: center;
        padding: 10px 14px;
        border-radius: 10px;
    }
    .modal-box .result-msg.success { background: #e8f5e9; color: #27ae60; }
    .modal-box .result-msg.error { background: #fdecea; color: #e74c3c; }
    .modal-close-x {
        position: absolute;
        top: 12px;
        left: 18px;
        font-size: 28px;
        cursor: pointer;
        color: var(--gray);
        background: none;
        border: none;
        font-family: 'Vazir', sans-serif;
        transition: var(--transition);
    }
    .modal-close-x:hover { color: var(--dark); transform: rotate(90deg); }

    @media (max-width: 992px) {
        .detail-grid { grid-template-columns: 1fr; gap: 24px; }
        .detail-card { padding: 24px 20px; }
    }
    @media (max-width: 600px) {
        .detail-title { font-size: 22px; }
        .detail-price { font-size: 26px; }
        .detail-actions .btn { width: 100%; justify-content: center; }
        .thumbnails img { width: 56px; height: 56px; }
        .modal-box { padding: 24px 18px; }
        .detail-specs { padding: 12px 14px; }
        .spec-row { font-size: 13px; flex-wrap: wrap; gap: 4px; }
    }
</style>

<div class="detail-wrapper">
    <div class="detail-card" id="detailCard">

        <div class="loading-state" id="loadingState">
            <i class="fas fa-spinner fa-pulse"></i>
            در حال بارگذاری اطلاعات محصول...
        </div>

        <div id="detailContent" style="display:none;">
            <div class="detail-grid">

                <!-- ===== گالری ===== -->
                <div class="detail-gallery">
                    <div class="main-image" id="mainImageContainer">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <div class="thumbnails" id="thumbnailsContainer"></div>
                </div>

                <!-- ===== اطلاعات ===== -->
                <div class="detail-info">
                    <h1 class="detail-title" id="productTitle"></h1>

                    <div class="detail-status-row">
                        <span class="detail-status" id="productStatus"></span>
                        <span class="detail-condition" id="productCondition">
                            <i class="fas fa-info-circle"></i>
                            <span id="conditionText"></span>
                        </span>
                    </div>

                    <div class="detail-price" id="productPrice">
                        <span class="price-tag"><i class="fas fa-tag"></i> قیمت</span>
                        <span id="priceValue"></span>
                    </div>

                    <!-- جدول مشخصات با کلیدهای استاندارد ترب -->
                    <div class="detail-specs" id="specsContainer"></div>

                    <div class="detail-guarantee" id="guaranteeContainer">
                        <i class="fas fa-shield-alt"></i>
                        <span>گارانتی و مهلت تست</span>
                    </div>

                    <div class="detail-description" id="descriptionContainer"></div>

                    <div class="detail-actions">
                        <a href="tel:02188902160" class="btn btn-success">
                            <i class="fas fa-phone-alt"></i> تماس مستقیم
                        </a>
                        <a href="https://wa.me/989126312156" target="_blank" class="btn btn-primary">
                            <i class="fab fa-whatsapp"></i> واتساپ
                        </a>
                        <button class="btn btn-expert" onclick="openExpertModal()">
                            <i class="fas fa-headset"></i> مشاوره
                        </button>
                        <button class="btn btn-pay" id="payButton" onclick="openPaymentModal()">
                            <i class="fas fa-credit-card"></i> خرید آنلاین
                        </button>
                        <a href="#" id="laptopMediaLink" target="_blank" class="btn btn-info">
                            <i class="fas fa-external-link-alt"></i> اطلاعات بیشتر
                        </a>
                        <a href="index.php" class="btn btn-outline">
                            <i class="fas fa-arrow-right"></i> بازگشت
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="error-state" id="errorState" style="display:none;">
            <i class="fas fa-exclamation-triangle"></i>
            <p id="errorMessage">خطا در دریافت اطلاعات محصول</p>
            <a href="index.php" class="btn btn-outline" style="margin-top:16px;">بازگشت به صفحه اصلی</a>
        </div>

    </div>
</div>

<!-- ===== مودال کارشناس ===== -->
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

<!-- ===== مودال پرداخت ===== -->
<div class="modal-overlay" id="paymentModal">
    <div class="modal-box">
        <button class="modal-close-x" onclick="closePaymentModal()">&times;</button>
        <div class="modal-icon"><i class="fas fa-credit-card" style="color:#f39c12;"></i></div>
        <h3>💳 پرداخت از طریق زرین‌پال</h3>
        <p>برای ادامه پرداخت، شماره موبایل خود را وارد کنید.</p>
        <form id="paymentForm" onsubmit="submitPayment(event)">
            <input type="tel" id="paymentPhone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" required dir="ltr" maxlength="11">
            <input type="hidden" id="paymentProductId" value="<?= htmlspecialchars($productId) ?>">
            <button type="submit" class="btn-submit" id="paymentSubmitBtn">
                <i class="fas fa-arrow-left"></i> ادامه پرداخت
            </button>
        </form>
        <button class="btn-close" onclick="closePaymentModal()">بستن</button>
        <div id="paymentError" class="result-msg error" style="display:none;"></div>
    </div>
</div>

<script>
    // ================================================================
    //  بارگذاری محصول
    // ================================================================
    const API_URL = 'https://hamrahstock.com/proxy.php';
    const productId = '<?= htmlspecialchars($productId) ?>';

    function safeString(v) {
        return (v !== undefined && v !== null) ? String(v).trim() : '';
    }

    function isSpecialPrice(v) {
        return /^9{3,}$/.test(String(v).trim());
    }

    function formatPrice(num) {
        return num.toLocaleString('fa-IR');
    }

    // ================================================================
    //  ★★★ توابع فرمت‌دهی با کلیدهای استاندارد ترب ★★★
    // ================================================================

    // نقشه‌برداری ستون‌های شیت به کلیدهای استاندارد ترب
    const SPEC_MAP = {
        'برند': { key: 'برند', icon: 'fa-building' },
        'مدل': { key: 'مدل', icon: 'fa-tag' },
        'سی پی یو': { key: 'پردازنده', icon: 'fa-microchip' },
        'مدل پردازنده': { key: 'مدل پردازنده', icon: 'fa-microchip' },
        'رم': { key: 'حافظه رم', icon: 'fa-memory' },
        'هارد': { key: 'حافظه داخلی', icon: 'fa-hdd' },
        'نوع هارد': { key: 'نوع حافظه داخلی', icon: 'fa-database' },
        'گرافیک': { key: 'مدل پردازنده گرافیکی', icon: 'fa-tv' },
        'حافظه گرافیک': { key: 'حافظه پردازنده گرافیکی', icon: 'fa-tv' },
        'اینچ': { key: 'سایز صفحه نمایش', icon: 'fa-expand' },
        'سلامت باتری': { key: 'سلامت باتری', icon: 'fa-battery-three-quarters' }
    };

    function formatSpecValue(type, value) {
        if (!value) return '';
        const v = String(value).trim();

        if (type === 'رم') {
            if (/^\d+$/.test(v)) return v + 'GB';
            if (!/\bGB\b/i.test(v)) return v + 'GB';
            return v;
        }
        if (type === 'هارد') {
            const lower = v.toLowerCase();
            if (/^\d+$/.test(v)) return v + ' گیگابایت';
            if (lower.includes('ssd') || lower.includes('hdd') || lower.includes('nvme')) {
                const match = v.match(/(\d+)\s*(ssd|hdd|nvme)/i);
                if (match) return match[1] + ' گیگابایت';
                return v;
            }
            return v;
        }
        if (type === 'اینچ') {
            if (/^\d+(\.\d+)?$/.test(v)) return v + ' اینچ';
            if (!/اینچ/.test(v)) return v + ' اینچ';
            return v;
        }
        if (type === 'گرافیک') {
            if (/^\d+$/.test(v)) return v + ' گیگ';
            return v;
        }
        return v;
    }

    function detectStorageType(value) {
        if (!value) return '';
        const v = String(value).toLowerCase();
        if (v.includes('nvme')) return 'NVMe SSD';
        if (v.includes('ssd')) return 'SSD';
        if (v.includes('hdd')) return 'HDD';
        return '';
    }

    // ================================================================
    //  رندر محصول
    // ================================================================

    async function loadProductDetail() {
        const loading = document.getElementById('loadingState');
        const content = document.getElementById('detailContent');
        const error = document.getElementById('errorState');
        const errorMsg = document.getElementById('errorMessage');

        try {
            const res = await fetch(API_URL);
            if (!res.ok) throw new Error('خطا در دریافت اطلاعات');
            const allProducts = await res.json();

            const product = allProducts.find(p =>
                safeString(p['آیدی کالا'] || p['شماره'] || p['id']) === productId
            );

            if (!product) {
                throw new Error('محصول مورد نظر یافت نشد.');
            }

            renderProduct(product);
            loading.style.display = 'none';
            content.style.display = 'block';
            addJsonLd(product);

        } catch (e) {
            console.error(e);
            loading.style.display = 'none';
            error.style.display = 'block';
            errorMsg.textContent = e.message;
        }
    }

    function renderProduct(p) {
        // ---- وضعیت ----
        const grade = safeString(p['Grade']);
        const conditionRaw = safeString(p['نو/استوک']);

        let statusText = 'استوک';
        let statusClass = '';
        let conditionText = '';

        if (['نو', 'A+++', 'A++', 'A+'].includes(grade)) {
            statusText = 'نو';
            statusClass = 'new';
        }

        if (conditionRaw.toLowerCase() === 'new') {
            conditionText = 'نو';
            statusText = 'نو';
            statusClass = 'new';
        } else if (conditionRaw.toLowerCase() === 'stock') {
            conditionText = 'کارکرده (استوک)';
            if (statusText !== 'نو') {
                statusText = 'استوک';
                statusClass = 'used';
            }
        } else if (conditionRaw) {
            conditionText = conditionRaw;
        }

        // ---- قیمت ----
        let priceText = 'تماس بگیرید';
        let priceNumber = 0;
        const rawPrice = p['مبلغ(تومان)'] || p['قیمت'];
        if (rawPrice) {
            const s = String(rawPrice).trim();
            if (!isSpecialPrice(s)) {
                const num = Number(s);
                if (!isNaN(num) && num > 0) {
                    priceText = formatPrice(num);
                    priceNumber = num;
                } else {
                    priceText = s;
                }
            }
        }

        // ---- عنوان ----
        const title = safeString(p['نشانه کالا برای تایتل'] ||
            `${p['برند'] || ''} ${p['مدل'] || ''}`.trim() || 'لپ‌تاپ');

        // ---- برند و مدل برای لینک اطلاعات بیشتر ----
        const brand = safeString(p['برند']);
        const model = safeString(p['مدل']);
        document.getElementById('laptopMediaLink').href = 'https://laptopmedia.com/?s=' + encodeURIComponent(brand + ' ' +
            model);

        // ============================================================
        //  ★★★ مشخصات با کلیدهای استاندارد ترب ★★★
        // ============================================================
        const specEntries = [];

        // 1. پردازنده
        if (p['سی پی یو']) {
            specEntries.push({
                key: 'پردازنده',
                icon: 'fa-microchip',
                value: safeString(p['سی پی یو'])
            });
        }

        // 2. مدل پردازنده (اگر ستون جداگانه دارید، وگرنه می‌توانید از سی پی یو استفاده کنید)
        // در شیت شما ممکن است این ستون نباشد، از سی پی یو استفاده می‌کنیم
        if (p['سی پی یو']) {
            // اگر مدل پردازنده جدا دارید، از آن استفاده کنید
            // در غیر این صورت همان سی پی یو را با کلید مدل پردازنده نمایش می‌دهیم
            specEntries.push({
                key: 'مدل پردازنده',
                icon: 'fa-microchip',
                value: safeString(p['سی پی یو'])
            });
        }

        // 3. حافظه رم
        if (p['رم']) {
            specEntries.push({
                key: 'حافظه رم',
                icon: 'fa-memory',
                value: formatSpecValue('رم', p['رم'])
            });
        }

        // 4. حافظه داخلی
        if (p['هارد']) {
            specEntries.push({
                key: 'حافظه داخلی',
                icon: 'fa-hdd',
                value: formatSpecValue('هارد', p['هارد'])
            });
        }

        // 5. نوع حافظه داخلی
        const storageType = detectStorageType(p['هارد']);
        if (storageType) {
            specEntries.push({
                key: 'نوع حافظه داخلی',
                icon: 'fa-database',
                value: storageType
            });
        }

        // 6. سایز صفحه نمایش
        if (p['اینچ']) {
            specEntries.push({
                key: 'سایز صفحه نمایش',
                icon: 'fa-expand',
                value: formatSpecValue('اینچ', p['اینچ'])
            });
        }

        // 7. مدل پردازنده گرافیکی
        if (p['گرافیک']) {
            specEntries.push({
                key: 'مدل پردازنده گرافیکی',
                icon: 'fa-tv',
                value: safeString(p['گرافیک'])
            });
        }

        // 8. حافظه پردازنده گرافیکی (اگر عددی است)
        if (p['گرافیک']) {
            const gpu = safeString(p['گرافیک']);
            const match = gpu.match(/(\d+)/);
            if (match) {
                specEntries.push({
                    key: 'حافظه پردازنده گرافیکی',
                    icon: 'fa-tv',
                    value: match[1] + ' گیگ'
                });
            }
        }

        // ---- وضعیت (نو/استوک) به عنوان یک مشخصه اضافی ----
        if (conditionText) {
            specEntries.push({
                key: 'وضعیت',
                icon: 'fa-check-circle',
                value: conditionText
            });
        }

        // ===== نمایش مشخصات =====
        const specsContainer = document.getElementById('specsContainer');
        specsContainer.innerHTML = '';
        specEntries.forEach(item => {
            const row = document.createElement('div');
            row.className = 'spec-row';
            row.innerHTML = `
                <span class="spec-label"><i class="fas ${item.icon}"></i> ${item.key}</span>
                <span class="spec-value">${item.value}</span>
            `;
            specsContainer.appendChild(row);
        });

        // ---- گارانتی و توضیحات ----
        const desc = safeString(p['توضیحات']);
        const guarantee = desc.includes('گارانتی') ? '✅ گارانتی دارد' : '🛡️ مهلت تست';
        document.getElementById('guaranteeContainer').querySelector('span').textContent = guarantee;

        const descContainer = document.getElementById('descriptionContainer');
        if (desc) {
            descContainer.textContent = desc;
            descContainer.style.display = 'block';
        } else {
            descContainer.style.display = 'none';
        }

        // ---- نمایش عنوان و وضعیت ----
        document.getElementById('productTitle').textContent = title;

        const statusEl = document.getElementById('productStatus');
        statusEl.textContent = statusText;
        statusEl.className = 'detail-status' + (statusClass ? ' ' + statusClass : '');

        const conditionEl = document.getElementById('conditionText');
        conditionEl.textContent = conditionText || (statusText === 'نو' ? 'نو' : 'کارکرده');

        // ---- نمایش قیمت ----
        const priceEl = document.getElementById('priceValue');
        if (priceText === 'تماس بگیرید') {
            priceEl.textContent = 'تماس بگیرید';
        } else {
            priceEl.innerHTML = priceText + ' <small>تومان</small>';
        }

        // ---- تصاویر ----
        const mainImg = safeString(p['تصویر بند انگشتی']);
        const galleryRaw = safeString(p['تصویرهای گالری فروشگاه از ۱ تا ۳']);
        let galleryImages = [];
        if (galleryRaw) {
            galleryImages = galleryRaw.split(/[,;\n]+/).map(s => s.trim()).filter(s => s.startsWith('http'));
        }
        if (mainImg.startsWith('http') && !galleryImages.includes(mainImg)) {
            galleryImages.unshift(mainImg);
        }
        if (galleryImages.length === 0) galleryImages = [''];

        const mainContainer = document.getElementById('mainImageContainer');
        if (galleryImages[0] && galleryImages[0].startsWith('http')) {
            mainContainer.innerHTML = `<img src="${galleryImages[0]}" alt="${title}" id="mainImage">`;
        } else {
            mainContainer.innerHTML = `<i class="fas fa-laptop"></i>`;
        }

        const thumbsContainer = document.getElementById('thumbnailsContainer');
        thumbsContainer.innerHTML = '';
        galleryImages.forEach((url, index) => {
            if (!url) return;
            const img = document.createElement('img');
            img.src = url;
            img.alt = 'تصویر ' + (index + 1);
            img.className = index === 0 ? 'active' : '';
            img.onclick = function() { changeMainImage(this); };
            thumbsContainer.appendChild(img);
        });

        // ---- دکمه پرداخت ----
        const payBtn = document.getElementById('payButton');
        if (priceNumber <= 0 || rawPrice == '99999999999') {
            payBtn.style.display = 'none';
        } else {
            payBtn.style.display = 'inline-flex';
        }
    }

    function changeMainImage(el) {
        const src = el.getAttribute('src');
        if (!src) return;
        const mainContainer = document.getElementById('mainImageContainer');
        const existingImg = mainContainer.querySelector('img');
        if (existingImg) {
            existingImg.setAttribute('src', src);
        } else {
            mainContainer.innerHTML = `<img src="${src}" alt="تصویر اصلی" id="mainImage">`;
        }
        document.querySelectorAll('.thumbnails img').forEach(img => img.classList.remove('active'));
        el.classList.add('active');
    }

    // ================================================================
    //  JSON-LD برای ترب
    // ================================================================
    function addJsonLd(p) {
        const script = document.createElement('script');
        script.type = 'application/ld+json';

        const price = p['مبلغ(تومان)'] || p['قیمت'] || '0';
        const priceNum = parseInt(String(price).replace(/[^0-9]/g, ''));

        const data = {
            '@context': 'https://schema.org/',
            '@type': 'Product',
            'name': safeString(p['نشانه کالا برای تایتل'] || p['مدل'] || 'لپ‌تاپ'),
            'image': safeString(p['تصویر بند انگشتی'] || ''),
            'brand': { '@type': 'Brand', 'name': safeString(p['برند'] || '') },
            'offers': {
                '@type': 'Offer',
                'priceCurrency': 'IRR',
                'price': priceNum > 0 ? priceNum : 0,
                'availability': 'https://schema.org/InStock'
            }
        };

        script.textContent = JSON.stringify(data);
        document.head.appendChild(script);
    }

    // ================================================================
    //  مودال‌ها (همانند قبل)
    // ================================================================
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
                    product_id: productId,
                    product_title: document.getElementById('productTitle').textContent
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
            window.location.href = 'payment.php?product_id=' + encodeURIComponent(productId);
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

        window.location.href = 'payment.php?product_id=' + encodeURIComponent(productId) + '&phone=' + encodeURIComponent(
        phone);
    }

    document.getElementById('paymentModal').addEventListener('click', function(e) {
        if (e.target === this) closePaymentModal();
    });

    document.addEventListener('DOMContentLoaded', loadProductDetail);
</script>

<?php include 'footer.php'; ?>