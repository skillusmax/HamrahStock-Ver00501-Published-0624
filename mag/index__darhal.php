<?php
// تنظیمات تاریخ و زمان
date_default_timezone_set('Asia/Tehran');
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>همراه استوک - مرجع معتبر استوک </title>
    <!-- Font Awesome 6 (رایگان) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- فونت وزیرمتن -->
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        /* تنظیمات پایه */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            background: linear-gradient(145deg, #0b2b44 0%, #1a4b6a 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow-x: hidden;
        }

        /* افکت دایره‌های پس‌زمینه */
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
            pointer-events: none;
            z-index: 0;
        }
        .bg-circle.c1 {
            width: 500px;
            height: 500px;
            top: -200px;
            right: -150px;
        }
        .bg-circle.c2 {
            width: 400px;
            height: 400px;
            bottom: -150px;
            left: -100px;
        }
        .bg-circle.c3 {
            width: 300px;
            height: 300px;
            top: 30%;
            left: 30%;
            background: rgba(255, 215, 0, 0.05);
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 60px 60px 40px 40px;
            padding: 40px 35px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.3s ease;
        }

        /* هدر با لوگو */
        .header {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px 35px;
            border-radius: 80px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .logo-icon {
            font-size: 3.5rem;
            color: #ffc857;
            filter: drop-shadow(0 0 10px rgba(255, 200, 87, 0.3));
        }

        .logo-text {
            font-size: 2.2rem;
            font-weight: 900;
            letter-spacing: 2px;
            background: linear-gradient(to left, #f9e05d, #ffb347);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: none;
        }

        .logo-sub {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
            letter-spacing: 3px;
            font-weight: 400;
            background: rgba(0,0,0,0.2);
            padding: 2px 15px;
            border-radius: 30px;
            margin-top: -5px;
        }

        /* عنوان اصلی */
        .main-title {
            font-size: 2.8rem;
            font-weight: 900;
            text-align: center;
            margin: 15px 0 5px;
            line-height: 1.3;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .main-title span {
            color: #ffc857;
            display: inline-block;
            animation: pulse-glow 2s infinite alternate;
        }

        @keyframes pulse-glow {
            0% { text-shadow: 0 0 5px rgba(255, 200, 87, 0.2); }
            100% { text-shadow: 0 0 30px rgba(255, 200, 87, 0.6), 0 0 60px rgba(255, 200, 87, 0.3); }
        }

        .sub-message {
            text-align: center;
            font-size: 1.2rem;
            color: rgba(255,255,255,0.85);
            background: rgba(0,0,0,0.2);
            padding: 12px 25px;
            border-radius: 50px;
            display: inline-block;
            margin: 5px auto 25px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .sub-message i {
            margin-left: 10px;
            color: #ffc857;
        }

        /* بخش اطلاع‌رسانی */
        .info-box {
            background: rgba(255, 255, 255, 0.07);
            border-radius: 30px;
            padding: 30px 30px;
            margin: 30px 0 35px;
            border-right: 6px solid #ffc857;
            backdrop-filter: blur(5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .info-box p {
            font-size: 1.15rem;
            line-height: 2.1;
            text-align: justify;
            color: #f0f4f8;
        }

        .info-box p i {
            color: #ffc857;
            margin-left: 10px;
        }

        .highlight {
            font-weight: 700;
            color: #ffc857;
        }

        /* کارت‌های تماس */
        .contact-title {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            position: relative;
        }
        .contact-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(to left, #ffc857, #ff8c00);
            margin: 12px auto 0;
            border-radius: 5px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 10px;
        }

        .contact-card {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 30px;
            padding: 25px 20px;
            text-align: center;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .contact-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            background: rgba(255, 255, 255, 0.15);
        }

        .contact-card .icon {
            font-size: 2.5rem;
            color: #ffc857;
            margin-bottom: 12px;
            display: block;
        }

        .contact-card .label {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .contact-card .value {
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            direction: ltr; /* برای شماره و ایمیل */
            word-break: break-word;
        }

        .contact-card .value a {
            color: #ffc857;
            text-decoration: none;
            transition: color 0.2s;
        }
        .contact-card .value a:hover {
            color: #ffa500;
            text-decoration: underline;
        }

        /* کارت آدرس (چون طولانی‌تر) */
        .contact-card.address .value {
            font-size: 1rem;
            direction: rtl;
            line-height: 1.8;
        }

        /* دکمه های شبکه‌های اجتماعی */
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .social-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.1);
            padding: 12px 28px;
            border-radius: 50px;
            border: 1px solid rgba(255,255,255,0.15);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            font-size: 1rem;
        }

        .social-btn i {
            font-size: 1.6rem;
        }

        .social-btn.instagram {
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            border: none;
        }

        .social-btn.torob {
            background: #2b7a8c;
            border: none;
        }

        .social-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        /* فوتر */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.4);
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 25px;
        }

        /* واکنش‌گرایی */
        @media (max-width: 768px) {
            .container {
                padding: 25px 18px;
                border-radius: 40px;
            }
            .logo-wrapper {
                padding: 10px 20px;
                gap: 10px;
                flex-wrap: wrap;
            }
            .logo-icon {
                font-size: 2.5rem;
            }
            .logo-text {
                font-size: 1.8rem;
            }
            .main-title {
                font-size: 2rem;
            }
            .sub-message {
                font-size: 1rem;
                padding: 8px 18px;
            }
            .info-box p {
                font-size: 1rem;
                line-height: 1.9;
            }
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .social-btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .main-title {
                font-size: 1.6rem;
            }
            .logo-text {
                font-size: 1.4rem;
            }
            .contact-card .value {
                font-size: 1rem;
            }
        }

        /* انیمیشن ظاهر شدن */
        .container {
            animation: fadeSlide 0.8s ease forwards;
        }
        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* استایل شماره تلفن با آیکون */
        .phone-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .phone-group .phone-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .phone-group .phone-item i {
            color: #ffc857;
            font-size: 1rem;
        }

        /* برجسته‌سازی ایمیل */
        .email-link {
            direction: ltr;
            unicode-bidi: embed;
        }
    </style>
</head>
<body>

    <!-- دایره‌های تزئینی -->
    <div class="bg-circle c1"></div>
    <div class="bg-circle c2"></div>
    <div class="bg-circle c3"></div>

    <div class="container">

        <!-- هدر با لوگو -->
        <header class="header">
            <div class="logo-wrapper">
                <i class="fas fa-boxes logo-icon"></i>
                <span class="logo-text">همراه استوک</span>
                <i class="fas fa-cog logo-icon" style="font-size: 1.8rem; color: rgba(255,255,255,0.3);"></i>
            </div>
            <div class="logo-sub">
                <i class="fas fa-arrow-left" style="margin-left: 8px;"></i>
                مرجع تخصصی قطعات و لوازم الکترونیک 
            </div>
        </header>

        <!-- عنوان اصلی -->
        <h1 class="main-title">
            <span>در حال بروزرسانی</span> و ارتقا
        </h1>
        <div class="sub-message">
            <i class="fas fa-sync-alt fa-spin"></i>
            زیرساخت‌های نرم‌افزاری مجموعه در حال بهبود است
        </div>

        <!-- باکس اطلاع رسانی -->
        <div class="info-box">
            <p>
                <i class="fas fa-info-circle"></i>
                وب‌سایت <span class="highlight">همراه استوک</span> به‌منظور 
                <strong>تغییر زیرساخت</strong> و <strong>ارتقاء نرم‌افزاری</strong> 
                در حال بروزرسانی می‌باشد. 
                <i class="fas fa-cogs" style="margin-right: 10px;"></i>
                این فرآیند به‌زودی به پایان می‌رسد و با امکاناتی جدید و پیشرفته‌تر 
                در خدمت شما عزیزان خواهیم بود.
                <br>
                <i class="fas fa-handshake" style="margin-left: 10px;"></i>
                از صبر و شکیبایی شما سپاسگزاریم.
            </p>
        </div>

        <!-- بخش تماس -->
        <h2 class="contact-title">
            <i class="fas fa-phone-alt" style="color: #ffc857; margin-left: 10px;"></i>
            با ما تماس بگیرید
        </h2>

        <div class="contact-grid">
            <!-- ایمیل -->
            <div class="contact-card">
                <i class="fas fa-envelope icon"></i>
                <div class="label">ایمیل</div>
                <div class="value email-link">
                    <a href="mailto:support@hamrahstock.com">support@hamrahstock.com</a>
                </div>
            </div>

            <!-- تلفن -->
            <div class="contact-card">
                <i class="fas fa-phone-alt icon"></i>
                <div class="label">تلفن‌های تماس</div>
                <div class="value phone-group">
                    <span class="phone-item">
                        <i class="fas fa-phone"></i> ۰۲۱-۸۸۹۰۲۱۶۰
                    </span>
                    <span class="phone-item">
                        <i class="fas fa-mobile-alt"></i> ۰۹۱۲-۶۳۱۲۱۵۶
                    </span>
                </div>
            </div>

            <!-- آدرس -->
            <div class="contact-card address">
                <i class="fas fa-map-marker-alt icon"></i>
                <div class="label">آدرس</div>
                <div class="value">
                    میدان ولیعصر، مجتمع تجاری ایرانیان، طبقه زیر همکف، واحد 25 BT
                </div>
            </div>
        </div>

        <!-- لینک‌های اجتماعی و ترب -->
        <div class="social-links">
            <a href="https://www.instagram.com/reel/DQEoizHDmq_/" target="_blank" class="social-btn instagram">
                <i class="fab fa-instagram"></i>
                اینستاگرام @HamrahStock.co
            </a>
            <a href="https://torob.com/shop/278731/%D9%87%D9%85%D8%B1%D8%A7%D9%87-%D8%A7%D8%B3%D8%AA%D9%88%DA%A9-%D8%AA%D9%87%D8%B1%D8%A7%D9%86/%D9%85%D8%AD%D8%B5%D9%88%D9%84%D8%A7%D8%AA/" target="_blank" class="social-btn torob">
                <i class="fas fa-store"></i>
                مشاهده محصولات در ترب
            </a>
        </div>

        <!-- فوتر -->
        <footer class="footer">
            <i class="far fa-copyright"></i>
            کلیه حقوق محفوظ است - همراه استوک
            <span style="margin: 0 10px;">|</span>
            <i class="far fa-calendar-alt"></i>
            <?php echo $current_year; ?>
        </footer>

    </div>

    <!-- کد PHP مختصر (همون سال) -->
    <?php
        // اینجا می‌توانید هر گونه تنظیمات PHP اضافه کنید
        // مثلاً اگر نیاز به ارسال ایمیل یا ... دارید
    ?>
</body>
</html>