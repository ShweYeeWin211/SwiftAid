<?php
// About Us Page — SwiftAid
$heroFallback = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22460%22><defs><linearGradient id=%22g%22 x1=%220%22 y1=%220%22 x2=%221%22 y2=%220%22><stop offset=%220%25%22 stop-color=%22%23EFF6FF%22/><stop offset=%2255%25%22 stop-color=%22%23DBEAFE%22/><stop offset=%22100%25%22 stop-color=%22%230D47A1%22/></linearGradient></defs><rect width=%22100%25%22 height=%22100%25%22 fill=%22url(%23g)%22/><text x=%2272%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23FFFFFF%22 font-size=%2228%22 font-weight=%22bold%22 font-family=%22sans-serif%22>assets/images/about-hero.jpg</text></svg>";
$missionFallback = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22340%22><rect width=%22100%25%22 height=%22100%25%22 rx=%2214%22 fill=%22%23DBEAFE%22/><text x=%2250%25%22 y=%2246%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%230A2540%22 font-size=%2224%22 font-weight=%22bold%22 font-family=%22sans-serif%22>SwiftAid Mission</text><text x=%2250%25%22 y=%2260%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23334155%22 font-size=%2214%22 font-family=%22sans-serif%22>assets/images/about-mission.jpg</text></svg>";
$visionFallback = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22320%22><rect width=%22100%25%22 height=%22100%25%22 rx=%2214%22 fill=%22%23E0E7FF%22/><text x=%2250%25%22 y=%2246%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%230A2540%22 font-size=%2224%22 font-weight=%22bold%22 font-family=%22sans-serif%22>SwiftAid Vision</text><text x=%2250%25%22 y=%2260%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23334155%22 font-size=%2214%22 font-family=%22sans-serif%22>assets/images/about-vision.jpg</text></svg>";
?>
<!DOCTYPE html>
<html lang="my">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ကျွန်ုပ်တို့အကြောင်း (About Us) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        /* Full-Bleed Hero Banner with <img src> */
        .about-hero {
            position: relative;
            min-height: 360px;
            display: flex;
            align-items: center;
            overflow: hidden;
            border-bottom: 1px solid var(--border-light);
            background: linear-gradient(90deg, #F4F8FD 0%, #E7F1FC 48%, #BFD8F5 100%);
        }

        .about-hero-bg-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: right center;
            z-index: 0;
        }

        .about-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg,
                    rgba(244, 248, 253, 0.97) 0%,
                    rgba(235, 244, 253, 0.88) 44%,
                    rgba(235, 244, 253, 0.14) 76%,
                    rgba(10, 37, 64, 0.08) 100%);
            z-index: 1;
        }

        .about-hero-ribbon {
            position: absolute;
            right: -70px;
            bottom: -45px;
            width: 390px;
            height: 110px;
            border-radius: 50px;
            background: linear-gradient(90deg, #E11D48 0%, #1D4ED8 100%);
            transform: rotate(-16deg);
            z-index: 2;
            box-shadow: 0 8px 20px rgba(10, 37, 64, 0.22);
            pointer-events: none;
        }

        .about-hero-inner {
            position: relative;
            z-index: 3;
            padding: 36px 0;
            width: 100%;
        }

        .about-hero-content {
            max-width: 520px;
        }

        .about-pill {
            display: inline-block;
            background: #E11D48;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            padding: 5px 16px;
            border-radius: 999px;
            margin-bottom: 12px;
            box-shadow: 0 3px 10px rgba(225, 29, 72, 0.25);
        }

        .about-hero-my {
            font-size: 40px;
            font-weight: 900;
            color: #0A2540;
            line-height: 1.35;
            margin-bottom: 2px;
        }

        .about-hero-en {
            font-size: 48px;
            font-weight: 900;
            line-height: 1.1;
            color: #0A2540;
            margin-bottom: 12px;
        }

        .about-hero-en span {
            color: #E11D48;
        }

        .about-hero-sub {
            font-size: 15.5px;
            line-height: 1.85;
            color: #1E293B;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .about-hero-line {
            display: flex;
            width: 105px;
            height: 4px;
            border-radius: 999px;
            overflow: hidden;
        }

        .about-hero-line .red {
            width: 50%;
            background: #E11D48;
        }

        .about-hero-line .blue {
            width: 50%;
            background: #1D4ED8;
        }

        /* Mission Section (Image Only on Left) */
        .about-mission {
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 32px;
            align-items: center;
            margin: 38px 0;
        }

        .about-mission-photo {
            width: 100%;
            height: 270px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(10, 37, 64, 0.12);
            border: 1px solid #CBD5E1;
            display: block;
        }

        .about-sec-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .about-sec-icon {
            font-size: 34px;
            line-height: 1;
        }

        .about-sec-head h2 {
            font-size: 20px;
            font-weight: 800;
            color: #0A2540;
            line-height: 1.4;
            margin: 0;
        }

        .about-sec-head .en-title {
            font-size: 28px;
            font-weight: 900;
            color: #0A2540;
            line-height: 1.15;
        }

        .about-sec-head .en-title span {
            color: #DC2626;
        }

        .about-desc {
            font-size: 14.5px;
            line-height: 1.9;
            color: #1E293B;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .about-check-list {
            list-style: none;
            padding: 0;
            margin: 0 0 18px;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .about-check-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
            line-height: 1.75;
            color: #0F172A;
            font-weight: 700;
        }

        .about-check-list li::before {
            content: "✓";
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #DC2626;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .about-quote-box {
            background: #FEE2E2;
            border-radius: 12px;
            padding: 16px 20px;
            text-align: center;
            border: 1px solid #FECACA;
        }

        .about-quote-box p {
            font-size: 16px;
            line-height: 1.7;
            font-weight: 800;
            color: #DC2626;
            margin-bottom: 4px;
        }

        .about-quote-box small {
            font-size: 12.5px;
            font-weight: 700;
            color: #0A2540;
        }

        /* Values Section */
        .about-values {
            background: linear-gradient(180deg, #F8FAFC 0%, #EEF6FF 100%);
            border-radius: 18px;
            padding: 32px 24px;
            margin: 32px 0 38px;
            border: 1px solid #E2E8F0;
        }

        .about-values-head {
            text-align: center;
            margin-bottom: 24px;
        }

        .about-values-head .title-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 800;
            color: #0A2540;
        }

        .about-values-head .en-big {
            font-size: 32px;
            font-weight: 900;
            color: #0A2540;
            line-height: 1.2;
        }

        .about-values-head .en-big span {
            color: #DC2626;
        }

        .about-values-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
        }

        .about-value-card {
            background: #FFFFFF;
            border: 1px solid #DBEAFE;
            border-radius: 14px;
            padding: 20px 14px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(10, 37, 64, 0.05);
            transition: transform 0.15s ease, border-color 0.15s ease;
        }

        .about-value-card:hover {
            transform: translateY(-3px);
            border-color: #0D47A1;
        }

        .about-value-icon {
            font-size: 34px;
            margin-bottom: 10px;
            display: block;
        }

        .about-value-card h3 {
            font-size: 14.5px;
            line-height: 1.6;
            font-weight: 800;
            color: #0A2540;
            margin-bottom: 3px;
        }

        .about-value-card p {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            margin: 0;
        }

        /* Vision Section */
        .about-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            align-items: center;
            margin: 24px 0 42px;
        }

        .about-vision-img {
            width: 100%;
            height: 265px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(10, 37, 64, 0.12);
            border: 1px solid #CBD5E1;
            display: block;
        }

        .about-vision-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #0A2540;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            padding: 11px 24px;
            border-radius: 999px;
            text-decoration: none;
            margin-top: 8px;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .about-vision-btn:hover {
            background: #0D47A1;
            transform: translateX(2px);
        }

        @media (max-width: 1024px) {

            .about-mission,
            .about-vision {
                grid-template-columns: 1fr;
            }

            .about-values-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 640px) {
            .about-hero-my {
                font-size: 30px;
            }

            .about-hero-en {
                font-size: 36px;
            }

            .about-hero-overlay {
                background: linear-gradient(180deg, rgba(244, 248, 253, 0.96) 0%, rgba(235, 244, 253, 0.85) 100%);
            }

            .about-values-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Banner -->
    <section class="about-hero">
        <img
            src="assets/images/about-hero.jpg"
            alt="SwiftAid အရေးပေါ်ကယ်ဆယ်ရေး ယာဉ်နှင့် အဖွဲ့"
            class="about-hero-bg-img"
            onerror="this.onerror=null; this.src='<?= $heroFallback ?>';">
        <div class="about-hero-overlay"></div>
        <div class="about-hero-ribbon"></div>

        <div class="container about-hero-inner">
            <div class="about-hero-content">
                <span class="about-pill">About SwiftAid</span>
                <h1 class="about-hero-my">ကျွန်ုပ်တို့အကြောင်း</h1>
                <div class="about-hero-en">About <span>Us</span></div>
                <p class="about-hero-sub">
                    အရေးပေါ်အချိန်တိုင်းတွင် လူ့အသက်ကို ကူညီပေးရန် ကျွန်ုပ်တို့၏ ရည်ရွယ်ချက်ဖြစ်သည်။
                </p>
                <div class="about-hero-line">
                    <span class="red"></span>
                    <span class="blue"></span>
                </div>
            </div>
        </div>
    </section>

    <main class="container main-content">

        <!-- Our Mission -->
        <section class="about-mission">
            <div>
                <img
                    src="assets/images/mission.jpg"
                    alt="SwiftAid Mission"
                    class="about-mission-photo"
                    onerror="this.onerror=null; this.src='<?= $missionFallback ?>';">
            </div>

            <div>
                <div class="about-sec-head">
                    <span class="about-sec-icon">❤️</span>
                    <div>
                        <h2>ကျွန်ုပ်တို့၏ ရည်ရွယ်ချက်</h2>
                        <div class="en-title">Our <span>Mission</span></div>
                    </div>
                </div>

                <p class="about-desc">
                    မြန်မာနိုင်ငံတစ်ဝန်းရှိ ပြည်သူများအတွက် အရေးပေါ်အကူအညီများကို လွယ်ကူမြန်ဆန်စွာ ရှာဖွေ၍ ရရှိနိုင်စေရန် SwiftAid ကို တည်ထောင်ခဲ့ပါသည်။
                </p>

                <ul class="about-check-list">
                    <li>အရေးပေါ်ဝန်ဆောင်မှုများကို အလွယ်တကူ ရှာဖွေရယူနိုင်စေရန်</li>
                    <li>လူ့အသက်ကို ကာကွယ်ပြီး ကူညီပေးရန်</li>
                    <li>လုံခြုံပြီး ယုံကြည်ရသော သတင်းအချက်အလက်များ ပေးအပ်ရန်</li>
                </ul>

                <div class="about-quote-box">
                    <p>“ လူတိုင်းအတွက် လုံခြုံသော အသိုင်းအဝိုင်းတစ်ခုဖန်တီးရန် ”</p>
                    <small>— SwiftAid Team</small>
                </div>
            </div>
        </section>

        <!-- Our Values -->
        <section class="about-values">
            <div class="about-values-head">
                <div class="title-row">💎 ကျွန်ုပ်တို့၏ တန်ဖိုးများ</div>
                <div class="en-big">Our <span>Values</span></div>
            </div>

            <div class="about-values-grid">
                <div class="about-value-card">
                    <span class="about-value-icon">🛡️</span>
                    <h3>ယုံကြည်မှု</h3>
                    <p>Trust</p>
                </div>

                <div class="about-value-card">
                    <span class="about-value-icon">🤝</span>
                    <h3>ကူညီမှု</h3>
                    <p>Compassion</p>
                </div>

                <div class="about-value-card">
                    <span class="about-value-icon">👥</span>
                    <h3>ပူးပေါင်းဆောင်ရွက်မှု</h3>
                    <p>Collaboration</p>
                </div>

                <div class="about-value-card">
                    <span class="about-value-icon">💡</span>
                    <h3>ဆန်းသစ်တီထွင်မှု</h3>
                    <p>Innovation</p>
                </div>

                <div class="about-value-card">
                    <span class="about-value-icon">❤️</span>
                    <h3>လူ့အသက်ကို ကာကွယ်ခြင်း</h3>
                    <p>Life First</p>
                </div>
            </div>
        </section>

        <!-- Our Vision -->
        <section class="about-vision">
            <div>
                <img
                    src="assets/images/about-vision.jpg"
                    alt="SwiftAid ရဲ၊ မီးသတ်နှင့် ကယ်ဆယ်ရေး ပူးပေါင်းအဖွဲ့"
                    class="about-vision-img"
                    onerror="this.onerror=null; this.src='<?= $visionFallback ?>';">
            </div>

            <div>
                <div class="about-sec-head">
                    <span class="about-sec-icon">🏆</span>
                    <div>
                        <h2>ကျွန်ုပ်တို့၏ ရည်မှန်းချက်</h2>
                        <div class="en-title">Our <span>Vision</span></div>
                    </div>
                </div>

                <p class="about-desc">
                    မြန်မာနိုင်ငံတစ်ဝန်းရှိ အရေးပေါ်ဝန်ဆောင်မှုများကို တစ်နေရာတည်းတွင် လွယ်ကူစွာ ရရှိနိုင်သော ဒစ်ဂျစ်တယ်ပလက်ဖောင်းတစ်ခု ဖြစ်လာနိုင်ရန်။
                </p>

                <a href="learn-more.php" class="about-vision-btn">ပိုမိုသိရှိရန် →</a>
            </div>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

</body>

</html>