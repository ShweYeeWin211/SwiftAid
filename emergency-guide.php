<?php
require_once 'config/db.php';

// Database ထဲမှ အနီးအနား ဝန်ဆောင်မှုများ (ရှိပါက ဆွဲယူရန်)
$nearbyServices = [];
if (isset($conn) && !$conn->connect_error) {
    $chkSrv = $conn->query("SHOW TABLES LIKE 'services'");
    if ($chkSrv && $chkSrv->num_rows > 0) {
        $res = $conn->query("SELECT id, category, name_my, township_my, region_my, phone, lat, lng FROM services ORDER BY id ASC LIMIT 12");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $nearbyServices[] = $r;
            }
        }
    }
}

$heroFallback = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22420%22><defs><linearGradient id=%22g%22 x1=%220%22 y1=%220%22 x2=%221%22 y2=%220%22><stop offset=%220%25%22 stop-color=%22%23EFF6FF%22/><stop offset=%2255%25%22 stop-color=%22%23DBEAFE%22/><stop offset=%22100%25%22 stop-color=%22%230D47A1%22/></linearGradient></defs><rect width=%22100%25%22 height=%22100%25%22 fill=%22url(%23g)%22/><text x=%2272%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23FFFFFF%22 font-size=%2228%22 font-weight=%22bold%22 font-family=%22sans-serif%22>assets/images/emergency-hero.jpg</text></svg>";
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>အရေးပေါ်လမ်းညွှန် (Emergency Guide) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        /* Hero Banner */
        /* Hero Banner */
        .eg-hero {
            position: relative;
            min-height: 340px;
            display: flex;
            align-items: center;
            overflow: hidden;
            border-bottom: 1px solid var(--border-light);
            background: linear-gradient(95deg, #F0F7FF 0%, #E1EFFD 50%, #C7E0F9 100%);
        }
        .eg-hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: right center;
            z-index: 0;
        }
        .eg-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(243, 249, 255, 0.98) 0%,
                rgba(235, 245, 255, 0.94) 42%,
                rgba(225, 240, 255, 0.35) 68%,
                rgba(225, 240, 255, 0.05) 100%
            );
            z-index: 1;
        }
        .eg-hero-ribbon {
            position: absolute;
            right: -75px;
            bottom: -48px;
            width: 400px;
            height: 105px;
            border-radius: 50px;
            background: linear-gradient(90deg, #E11D48 0%, #1D4ED8 100%);
            transform: rotate(-16deg);
            z-index: 2;
            pointer-events: none;
        }
        .eg-hero-inner {
            position: relative;
            z-index: 3;
            padding: 36px 0;
            width: 100%;
        }
        .eg-hero-content {
            max-width: 500px;
            background: rgba(244, 249, 255, 0.78);
            backdrop-filter: blur(4px);
            padding: 18px 22px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: 0 8px 24px rgba(10, 37, 64, 0.06);
        }
        .eg-hero-my {
            font-size: 38px;
            font-weight: 900;
            color: #0A2540;
            line-height: 1.35;
            margin-bottom: 2px;
        }
        .eg-hero-en {
            font-size: 46px;
            font-weight: 900;
            color: #0A2540;
            line-height: 1.12;
            margin-bottom: 10px;
        }
        .eg-hero-en span {
            color: #E11D48;
        }
        .eg-hero-sub {
            font-size: 14.5px;
            line-height: 1.8;
            color: #1E293B;
            font-weight: 600;
            margin: 0;
        }

        /* Alert Strip */
        .eg-alert-bar {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 12px;
            padding: 12px 18px;
            margin: 18px 0 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 700;
            color: #991B1B;
        }

        /* Top 2-Column Grid (Steps Card + Map Card) */
        .eg-top-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }
        .eg-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .eg-box-head {
            background: linear-gradient(90deg, #0D47A1 0%, #1565C0 100%);
            color: #FFFFFF;
            padding: 13px 18px;
            font-size: 16px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .eg-step-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px;
            border-bottom: 1px solid #E2E8F0;
        }
        .eg-step-row:last-child {
            border-bottom: none;
        }
        .eg-step-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .eg-step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #DC2626;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .eg-step-icon {
            font-size: 24px;
            flex-shrink: 0;
        }
        .eg-step-title {
            font-size: 15px;
            font-weight: 800;
            color: #0A2540;
        }
        .eg-step-desc {
            font-size: 12.5px;
            color: #475569;
            font-weight: 600;
        }
        .eg-call-pill {
            background: #FEE2E2;
            border: 1px solid #FECACA;
            color: #DC2626;
            border-radius: 10px;
            padding: 6px 12px;
            text-align: center;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
        }
        .eg-map-wrap {
            padding: 14px;
        }
        #egLeafletMap {
            height: 250px;
            width: 100%;
            border-radius: 12px;
            z-index: 1;
            margin-bottom: 12px;
        }
        .eg-map-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: #0D47A1;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 800;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
        }

        /* 3-Column Quick Strip */
        .eg-three-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }
        .eg-mini-card {
            border-radius: 14px;
            padding: 16px 18px;
            border: 1px solid #E2E8F0;
            box-shadow: var(--shadow-sm);
        }
        .eg-mini-green { background: #ECFDF5; border-color: #A7F3D0; }
        .eg-mini-amber { background: #FFFBEB; border-color: #FDE68A; }
        .eg-mini-indigo { background: #EEF2FF; border-color: #C7D2FE; }
        .eg-mini-title {
            font-size: 15px;
            font-weight: 800;
            color: #0A2540;
            margin-bottom: 10px;
        }
        .eg-mini-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #1E293B;
        }
        .eg-num-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            text-align: center;
        }
        .eg-num-item {
            background: #FFFFFF;
            border-radius: 10px;
            padding: 8px 6px;
            border: 1px solid #FDE68A;
        }
        .eg-num-val {
            font-size: 18px;
            font-weight: 900;
            color: #DC2626;
            display: block;
        }
        .eg-num-lbl {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
        }

        /* Section Headings */
        .eg-sec-title {
            font-size: 20px;
            font-weight: 900;
            color: #0A2540;
            margin: 28px 0 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* 01. Six Emergency Categories */
        .eg-cat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }
        .eg-cat-card {
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            border-radius: 14px;
            padding: 16px;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .eg-cat-card:hover, .eg-cat-card.active {
            transform: translateY(-2px);
            border-color: #0D47A1;
            box-shadow: 0 8px 18px rgba(13, 71, 161, 0.12);
        }
        .eg-cat-card.active {
            background: #EFF6FF;
        }
        .eg-cat-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }
        .eg-cat-icon {
            font-size: 24px;
        }
        .eg-cat-name {
            font-size: 16px;
            font-weight: 800;
            color: #0A2540;
        }
        .eg-cat-sub {
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            line-height: 1.6;
        }

        /* 02. Detailed Emergency Guide Panel */
        .eg-detail-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 22px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 28px;
        }
        .eg-detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-bottom: 1px solid #E2E8F0;
        }
        .eg-detail-title {
            font-size: 20px;
            font-weight: 900;
            color: #0A2540;
        }
        .eg-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        .eg-sub-block {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .eg-sub-block.full {
            grid-column: 1 / -1;
        }
        .eg-sub-block h4 {
            font-size: 14.5px;
            font-weight: 800;
            color: #0D47A1;
            margin-bottom: 8px;
        }
        .eg-sub-block.danger h4 {
            color: #DC2626;
        }
        .eg-sub-block ul {
            margin: 0;
            padding-left: 18px;
            font-size: 13.5px;
            line-height: 1.8;
            color: #1E293B;
            font-weight: 600;
        }

        /* 03. Checklist + 04. Emergency Contacts Grid */
        .eg-two-col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }
        .eg-check-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 13.5px;
            font-weight: 700;
            color: #0F172A;
            cursor: pointer;
        }
        .eg-check-item:last-child {
            border-bottom: none;
        }
        .eg-check-item input {
            margin-top: 3px;
            width: 17px;
            height: 17px;
            accent-color: #0D47A1;
            cursor: pointer;
        }
        .eg-contact-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .eg-contact-row:last-child {
            border-bottom: none;
        }
        .eg-contact-name {
            font-size: 14.5px;
            font-weight: 800;
            color: #0A2540;
        }
        .eg-contact-sub {
            font-size: 12.5px;
            color: #475569;
            font-weight: 600;
        }
        .eg-tel-btn {
            background: #DC2626;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
            padding: 7px 14px;
            border-radius: 999px;
            text-decoration: none;
            white-space: nowrap;
        }

        /* 05. Nearby Help Grid */
        .eg-nearby-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }
        .eg-nearby-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 16px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }
        .eg-nearby-card h3 {
            font-size: 15.5px;
            font-weight: 800;
            color: #0A2540;
            margin-bottom: 4px;
        }
        .eg-nearby-card p {
            font-size: 13px;
            color: #475569;
            font-weight: 600;
            line-height: 1.65;
        }
        .eg-nearby-link {
            font-size: 13px;
            font-weight: 800;
            color: #0D47A1;
            text-decoration: none;
        }
        .eg-db-list {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 36px;
        }
        .eg-db-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 13.5px;
        }
        .eg-db-item:last-child {
            border-bottom: none;
        }

        @media (max-width: 1024px) {
            .eg-top-grid,
            .eg-three-strip,
            .eg-cat-grid,
            .eg-detail-grid,
            .eg-two-col,
            .eg-nearby-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 640px) {
            .eg-hero-my { font-size: 30px; }
            .eg-hero-en { font-size: 36px; }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Banner -->
    <section class="eg-hero">
        <img
            src="assets/Images/emergency-hero.jpg"
            alt="SwiftAid Emergency Guide"
            class="eg-hero-bg"
            onerror="this.onerror=null; this.src='<?= $heroFallback ?>';"
        >
        <div class="eg-hero-overlay"></div>
        <div class="eg-hero-ribbon"></div>

        <div class="container eg-hero-inner">
            <div class="eg-hero-content">
                <h1 class="eg-hero-my">အရေးပေါ်လမ်းညွှန်</h1>
                <div class="eg-hero-en">Emergency <span>Guide</span></div>
                <p class="eg-hero-sub">
                    အရေးပေါ်အခြေအနေများတွင် ဘာလုပ်ရမည်ကို လွယ်ကူစွာ နားလည်နိုင်ရန် ဤလမ်းညွှန်ကို အသုံးပြုပါ။
                </p>
            </div>
        </div>
    </section>

    <main class="container main-content">

        <!-- Alert Strip -->
        <div class="eg-alert-bar">
            <div>🚨 <strong>အရေးပေါ်သတိပေးချက်</strong> — အရေးပေါ်အခြေအနေများတွင် သက်ဆိုင်ရာ အရေးပေါ်ဖုန်းနံပါတ်များသို့ အမြန်ဆုံး ဆက်သွယ်ပါ။</div>
            <span>📞 မီးသတ်: 191 | လူနာတင်ယာဉ်: 192 | ရဲ: 199</span>
        </div>

        <!-- Top 2-Column Grid (Steps Card + Nearby Map Card) -->
        <section class="eg-top-grid">
            <div class="eg-box">
                <div class="eg-box-head">✚ အရေးပေါ်အခြေအနေများ ဘာလုပ်ရမလဲ?</div>

                <div class="eg-step-row">
                    <div class="eg-step-left">
                        <span class="eg-step-num">1</span>
                        <span class="eg-step-icon">📞</span>
                        <div>
                            <div class="eg-step-title">အကူအညီ ခေါ်ဆိုပါ</div>
                            <div class="eg-step-desc">လိုအပ်သော ဝန်ဆောင်မှုကို ဆက်သွယ်ပါ။</div>
                        </div>
                    </div>
                    <a href="tel:192" class="eg-call-pill">📞 192 / 199</a>
                </div>

                <div class="eg-step-row">
                    <div class="eg-step-left">
                        <span class="eg-step-num">2</span>
                        <span class="eg-step-icon">🩺</span>
                        <div>
                            <div class="eg-step-title">ပထမဦးဆုံး ကူညီပေးပါ</div>
                            <div class="eg-step-desc">သွေးထွက်ခြင်းကို ဖိထားခြင်းနှင့် လေလမ်းကြောင်း ရှင်းလင်းခြင်းကဲ့သို့ ရှေးဦးသူနာပြုစုမှု ပြုလုပ်ပါ။</div>
                        </div>
                    </div>
                </div>

                <div class="eg-step-row">
                    <div class="eg-step-left">
                        <span class="eg-step-num">3</span>
                        <span class="eg-step-icon">🛡️</span>
                        <div>
                            <div class="eg-step-title">လုံခြုံသော နေရာသို့ ရောက်ပါ</div>
                            <div class="eg-step-desc">အန္တရာယ်ကင်းသော နေရာသို့ ချက်ချင်းပြောင်းရွှေ့ပါ။</div>
                        </div>
                    </div>
                </div>

                <div class="eg-step-row">
                    <div class="eg-step-left">
                        <span class="eg-step-num">4</span>
                        <span class="eg-step-icon">ℹ️</span>
                        <div>
                            <div class="eg-step-title">တိကျသော သတင်းအချက်အလက်ပေးပါ</div>
                            <div class="eg-step-desc">ဖြစ်ပွားရာနေရာ၊ အခြေအနေနှင့် လိုအပ်ချက်ကို ရှင်းလင်းစွာ ပြောပြပါ။</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="eg-box">
                <div class="eg-box-head">📍 အနီးအနား ဝန်ဆောင်မှုများ</div>
                <div class="eg-map-wrap">
                    <div id="egLeafletMap"></div>
                    <a href="hospitals.php" class="eg-map-btn">🗺️ ဝန်ဆောင်မှုမြေပုံ ကြည့်ရန် →</a>
                </div>
            </div>
        </section>

        <!-- 3-Column Summary Strip -->
        <section class="eg-three-strip">
            <div class="eg-mini-card eg-mini-green">
                <div class="eg-mini-title">✅ ဘေးကင်းရေး လမ်းညွှန်ချက်များ</div>
                <ul class="eg-mini-list">
                    <li>• မီးဘေးနှင့် မီးလောင်မှုကို သတိပြုပါ။</li>
                    <li>• ငလျင်လှုပ်ချိန်တွင် ခေါင်းနှင့် လည်ပင်းကို ကာကွယ်ပါ။</li>
                    <li>• အရေးပေါ်ပစ္စည်းများ အဆင်သင့်ထားပါ။</li>
                    <li>• ရာသီဥတုသတိပေးချက်များကို လိုက်နာပါ။</li>
                </ul>
            </div>

            <div class="eg-mini-card eg-mini-amber">
                <div class="eg-mini-title">📞 အရေးပေါ် ဆက်သွယ်ရန်နံပါတ်များ</div>
                <div class="eg-num-grid">
                    <div class="eg-num-item">
                        <span class="eg-num-val">192</span>
                        <span class="eg-num-lbl">လူနာတင်ယာဉ်</span>
                    </div>
                    <div class="eg-num-item">
                        <span class="eg-num-val">191</span>
                        <span class="eg-num-lbl">မီးသတ်တပ်ဖွဲ့</span>
                    </div>
                    <div class="eg-num-item">
                        <span class="eg-num-val">199</span>
                        <span class="eg-num-lbl">ရဲတပ်ဖွဲ့</span>
                    </div>
                </div>
            </div>

            <div class="eg-mini-card eg-mini-indigo">
                <div class="eg-mini-title">⚠️ အရေးပေါ်အခြေအနေ ၆ မျိုး</div>
                <ul class="eg-mini-list">
                    <li>• ကျန်းမာရေးအရေးပေါ် / ယာဉ်မတော်တဆမှု</li>
                    <li>• မီးဘေးအန္တရာယ် / လုံခြုံရေးအန္တရာယ်</li>
                    <li>• ရေဘေးနှင့် မုန်တိုင်း / ငလျင်ဘေးအန္တရာယ်</li>
                </ul>
            </div>
        </section>

        <!-- 01. အရေးပေါ်အခြေအနေ အမျိုးအစားများ -->
        <h2 class="eg-sec-title">01. အရေးပေါ်အခြေအနေ အမျိုးအစားများ</h2>
        <section class="eg-cat-grid" id="egCategoryGrid">
            <button type="button" class="eg-cat-card active" data-key="health">
                <div class="eg-cat-top">
                    <span class="eg-cat-icon">🏥</span>
                    <span class="eg-cat-name">ကျန်းမာရေးအရေးပေါ်</span>
                </div>
                <div class="eg-cat-sub">ဒဏ်ရာရခြင်း၊ သတိလစ်ခြင်း၊ အသက်ရှူခက်ခြင်း</div>
            </button>

            <button type="button" class="eg-cat-card" data-key="fire">
                <div class="eg-cat-top">
                    <span class="eg-cat-icon">🔥</span>
                    <span class="eg-cat-name">မီးဘေးအန္တရာယ်</span>
                </div>
                <div class="eg-cat-sub">မီးလောင်ခြင်း၊ မီးခိုးငွေ့၊ မီးဘေးကာကွယ်ရေး</div>
            </button>

            <button type="button" class="eg-cat-card" data-key="traffic">
                <div class="eg-cat-top">
                    <span class="eg-cat-icon">🚗</span>
                    <span class="eg-cat-name">ယာဉ်မတော်တဆမှု</span>
                </div>
                <div class="eg-cat-sub">ယာဉ်တိုက်မှု၊ ဒဏ်ရာရသူကို ကူညီခြင်း</div>
            </button>

            <button type="button" class="eg-cat-card" data-key="security">
                <div class="eg-cat-top">
                    <span class="eg-cat-icon">🛡️</span>
                    <span class="eg-cat-name">လုံခြုံရေးအန္တရာယ်</span>
                </div>
                <div class="eg-cat-sub">ခိုးမှု၊ ခြိမ်းခြောက်မှု၊ အန္တရာယ်ရှိသောအခြေအနေ</div>
            </button>

            <button type="button" class="eg-cat-card" data-key="flood">
                <div class="eg-cat-top">
                    <span class="eg-cat-icon">🌊</span>
                    <span class="eg-cat-name">ရေဘေးနှင့် မုန်တိုင်း</span>
                </div>
                <div class="eg-cat-sub">ရေကြီးခြင်း၊ မုန်တိုင်း၊ ရာသီဥတုဘေး</div>
            </button>

            <button type="button" class="eg-cat-card" data-key="earthquake">
                <div class="eg-cat-top">
                    <span class="eg-cat-icon">🌍</span>
                    <span class="eg-cat-name">ငလျင်ဘေးအန္တရာယ်</span>
                </div>
                <div class="eg-cat-sub">ငလျင်မဖြစ်မီ၊ ဖြစ်နေစဉ်နှင့် ဖြစ်ပြီးနောက်</div>
            </button>
        </section>

        <!-- 02. အရေးပေါ်အခြေအနေတစ်ခုချင်းစီရဲ့ အသေးစိတ် -->
        <h2 class="eg-sec-title">02. အရေးပေါ်အခြေအနေတစ်ခုချင်းစီရဲ့ အသေးစိတ်</h2>
        <section class="eg-detail-card" id="egDetailPanel">
            <div class="eg-detail-header">
                <div class="eg-detail-title" id="detailTitle">🏥 ကျန်းမာရေးအရေးပေါ်</div>
                <span style="font-size:12.5px; font-weight:700; color:#0D47A1;">WHO ရှေးဦးသူနာပြုစုနည်း အခြေခံလမ်းညွှန်အချက်များနှင့် ကိုက်ညီစွာ စီစဉ်ထားပါသည်</span>
            </div>

            <div class="eg-detail-grid">
                <div class="eg-sub-block">
                    <h4>• ဘာတွေဖြစ်နိုင်သလဲ။</h4>
                    <ul id="detailPossible"></ul>
                </div>

                <div class="eg-sub-block">
                    <h4>• ပထမဆုံး ဘာလုပ်ရမလဲ။</h4>
                    <ul id="detailFirst"></ul>
                </div>

                <div class="eg-sub-block danger">
                    <h4>• ဘာတွေ မလုပ်သင့်ဘူးလဲ။</h4>
                    <ul id="detailDont"></ul>
                </div>

                <div class="eg-sub-block">
                    <h4>• ဘယ်ဝန်ဆောင်မှုကို ဆက်သွယ်ရမလဲ။</h4>
                    <ul id="detailContact"></ul>
                </div>

                <div class="eg-sub-block full">
                    <h4>• ဘာတွေ ကြိုတင်ပြင်ဆင်ထားရမလဲ။</h4>
                    <ul id="detailPrepare"></ul>
                </div>
            </div>
        </section>

        <!-- 03. အရေးပေါ်ပြင်ဆင်ရေး Checklist & 04. အရေးပေါ်ဆက်သွယ်ရန် -->
        <section class="eg-two-col">
            <div>
                <h2 class="eg-sec-title" style="margin-top:0;">03. အရေးပေါ်ပြင်ဆင်ရေး Checklist</h2>
                <div class="eg-box" style="padding:16px 18px;">
                    <label class="eg-check-item">
                        <input type="checkbox">
                        <span>ရှေးဦးသူနာပြုစုနည်းပစ္စည်း (ပတ်တီး၊ ပိုးသတ်ဆေး၊ ပလာစတာ၊ လက်အိတ်)</span>
                    </label>
                    <label class="eg-check-item">
                        <input type="checkbox">
                        <span>သောက်ရေ၊ အစားအသောက် (သောက်ရေသန့်နှင့် အခြောက်အခံ အစားအစာ)</span>
                    </label>
                    <label class="eg-check-item">
                        <input type="checkbox">
                        <span>ဓာတ်မီး၊ Power Bank (အားအပြည့်သွင်းထားသော ဓာတ်မီးနှင့် ဖုန်းအားသွင်းကိရိယာ)</span>
                    </label>
                    <label class="eg-check-item">
                        <input type="checkbox">
                        <span>မှတ်ပုံတင်နှင့် အရေးကြီးစာရွက်စာတမ်း (မှတ်ပုံတင်၊ ဆေးမှတ်တမ်းမိတ္တူ၊ ငွေသားအနည်းငယ်)</span>
                    </label>
                    <label class="eg-check-item">
                        <input type="checkbox">
                        <span>အရေးပေါ်ဆက်သွယ်ရန် ဖုန်းနံပါတ်များ (191၊ 192၊ 199 နှင့် မိသားစု/ဆေးရုံနံပါတ်များ)</span>
                    </label>
                </div>
            </div>

            <div>
                <h2 class="eg-sec-title" style="margin-top:0;">04. အရေးပေါ်ဆက်သွယ်ရန်</h2>
                <div class="eg-box" style="padding:16px 18px;">
                    <div class="eg-contact-row">
                        <div>
                            <div class="eg-contact-name">🏥 ဆေးရုံနှင့် လူနာတင်ယာဉ်</div>
                            <div class="eg-contact-sub">အရေးပေါ်ဆေးကုသမှုနှင့် လူနာတင်ယာဉ် ခေါ်ဆိုရန်</div>
                        </div>
                        <a href="tel:192" class="eg-tel-btn">📞 192</a>
                    </div>

                    <div class="eg-contact-row">
                        <div>
                            <div class="eg-contact-name">👮 ရဲတပ်ဖွဲ့</div>
                            <div class="eg-contact-sub">လုံခြုံရေး၊ ယာဉ်မတော်တဆမှုနှင့် အရေးပေါ်အကူအညီ</div>
                        </div>
                        <a href="tel:199" class="eg-tel-btn">📞 199</a>
                    </div>

                    <div class="eg-contact-row">
                        <div>
                            <div class="eg-contact-name">🚒 မီးသတ်တပ်ဖွဲ့</div>
                            <div class="eg-contact-sub">မီးလောင်မှု၊ မီးဘေးနှင့် ရှာဖွေကယ်ဆယ်ရေး</div>
                        </div>
                        <a href="tel:191" class="eg-tel-btn">📞 191</a>
                    </div>

                    <div class="eg-contact-row">
                        <div>
                            <div class="eg-contact-name">🚑 အနီးအနားရှိ ကယ်ဆယ်ရေးဝန်ဆောင်မှုများ</div>
                            <div class="eg-contact-sub">အနီးဆုံး ဆေးရုံ၊ ဆေးဆိုင်နှင့် စခန်းများကို ရှာဖွေရန်</div>
                        </div>
                        <a href="hospitals.php" class="eg-tel-btn" style="background:#0D47A1;">ရှာရန် →</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 05. အနီးအနားရှိ အကူအညီများ -->
        <h2 class="eg-sec-title">05. အနီးအနားရှိ အကူအညီများ</h2>
        <section class="eg-nearby-grid">
            <div class="eg-nearby-card">
                <div>
                    <h3>🏥 Nearby Hospitals</h3>
                    <p>အနီးနားရှိ ဆေးရုံနှင့် ဆေးခန်းများ၏ လိပ်စာနှင့် ဆက်သွယ်ရန်အချက်အလက်များ။</p>
                </div>
                <a href="hospitals.php" class="eg-nearby-link">ဆေးရုံများ ကြည့်ရန် →</a>
            </div>

            <div class="eg-nearby-card">
                <div>
                    <h3>💊 Nearby Pharmacies</h3>
                    <p>အနီးနားရှိ ဆေးဆိုင်များနှင့် ၂၄ နာရီ ဆေးဆိုင်များကို ရှာဖွေရန်။</p>
                </div>
                <a href="pharmacy.php" class="eg-nearby-link">ဆေးဆိုင်များ ကြည့်ရန် →</a>
            </div>

            <div class="eg-nearby-card">
                <div>
                    <h3>👮 Nearby Police Stations</h3>
                    <p>အနီးနားရှိ ရဲစခန်းများနှင့် လုံခြုံရေးဆက်သွယ်ရန် အချက်အလက်များ။</p>
                </div>
                <a href="police.php" class="eg-nearby-link">ရဲစခန်းများ ကြည့်ရန် →</a>
            </div>

            <div class="eg-nearby-card">
                <div>
                    <h3>🚒 Nearby Fire Stations</h3>
                    <p>အနီးနားရှိ မီးသတ်စခန်းများနှင့် ကယ်ဆယ်ရေးအဖွဲ့များကို ကြည့်ရန်။</p>
                </div>
                <a href="fire.php" class="eg-nearby-link">မီးသတ်စခန်းများ ကြည့်ရန် →</a>
            </div>
        </section>

        <?php if (!empty($nearbyServices)): ?>
            <div class="eg-db-list">
                <div style="font-size:15px; font-weight:800; color:#0A2540; margin-bottom:10px;">
                    📍 Database ထဲမှ မှတ်တမ်းတင်ထားသော ဝန်ဆောင်မှုများ (မြေပုံနှင့် လမ်းညွှန်ချက်)
                </div>
                <?php foreach ($nearbyServices as $srv): ?>
                    <div class="eg-db-item">
                        <div>
                            <strong><?= htmlspecialchars($srv['name_my'] ?? '') ?></strong>
                            <span style="color:#475569;"> — <?= htmlspecialchars(implode('၊ ', array_filter([$srv['township_my'] ?? '', $srv['region_my'] ?? '']))) ?></span>
                        </div>
                        <div style="display:flex; gap:10px; align-items:center;">
                            <?php if (!empty($srv['phone'])): ?>
                                <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', (string)$srv['phone'])) ?>" style="color:#DC2626; font-weight:700; text-decoration:none;">📞 <?= htmlspecialchars($srv['phone']) ?></a>
                            <?php endif; ?>
                            <a href="service-detail.php?db_id=<?= (int)$srv['id'] ?>" style="color:#0D47A1; font-weight:700; text-decoration:none;">အသေးစိတ် →</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const guideData = {
                health: {
                    title: "🏥 ကျန်းမာရေးအရေးပေါ် (ဒဏ်ရာရခြင်း၊ သတိလစ်ခြင်း၊ အသက်ရှူခက်ခြင်း)",
                    possible: [
                        "သွေးထွက်များခြင်း၊ ဒဏ်ရာပြင်းထန်ခြင်း သို့မဟုတ် shock ဝင်ခြင်း",
                        "သတိလစ်ခြင်း သို့မဟုတ် လေလမ်းကြောင်း ပိတ်ဆို့ခြင်း",
                        "အသက်ရှူခက်ခြင်း၊ ရင်ဘတ်အောင့်ခြင်း သို့မဟုတ် မူးဝေမေ့လဲခြင်း"
                    ],
                    first: [
                        "ပတ်ဝန်းကျင် ဘေးကင်းမှုကို အရင်စစ်ဆေးပြီး အကူအညီခေါ်ပါ။",
                        "သွေးထွက်နေပါက သန့်ရှင်းသော အဝတ်/ပတ်တီးဖြင့် တိုက်ရိုက် ဖိထားပါ (WHO ရှေးဦးသူနာပြုစုနည်း)။",
                        "သတိလစ်နေပြီး ထိခိုက်ဒဏ်ရာ ရှိမရှိ စစ်ဆေး၍ လေလမ်းကြောင်း ပွင့်စေရန် ကူညီပါ။"
                    ],
                    dont: [
                        "သတိလစ်နေသူ သို့မဟုတ် အသက်ရှူခက်နေသူကို အစားအသောက်/ရေ အတင်းမတိုက်ပါနှင့်။",
                        "ကျောရိုး သို့မဟုတ် လည်ပင်း ထိခိုက်နိုင်ခြေ ရှိလျှင် မလိုအပ်ဘဲ မရွှေ့ပါနှင့်။",
                        "သွေးယိုစီးမှု အလွန်များနေချိန် ဆေးကုသမှု ခေါ်ယူရန် မနှောင့်နှေးပါနှင့်။"
                    ],
                    contact: [
                        "လူနာတင်ယာဉ် / ဆေးရုံ အရေးပေါ်: 192 သို့မဟုတ် အနီးဆုံး ဆေးရုံ",
                        "SwiftAid ဆေးရုံစာမျက်နှာ: hospitals.php"
                    ],
                    prepare: [
                        "ပတ်တီး၊ ပိုးသတ်ဆေး၊ လက်အိတ်နှင့် ပလာစတာ ပါဝင်သော First Aid Kit",
                        "မိသားစုဝင်များ၏ ဆေးမှတ်တမ်း၊ သွေးအုပ်စုနှင့် အရေးပေါ်ဖုန်းနံပါတ်များ"
                    ]
                },
                fire: {
                    title: "🔥 မီးဘေးအန္တရာယ် (မီးလောင်ခြင်း၊ မီးခိုးငွေ့၊ မီးဘေးကာကွယ်ရေး)",
                    possible: [
                        "မီးလောင်ကျွမ်းခြင်း၊ မီးခိုးငွေ့ရှူရှိုက်မိခြင်းနှင့် အသက်ရှူလမ်းကြောင်း ထိခိုက်ခြင်း",
                        "လျှပ်စစ်ရှော့ဖြစ်ခြင်း သို့မဟုတ် အဆောက်အအုံအတွင်း ပိတ်မိခြင်း"
                    ],
                    first: [
                        "မီးသတ်တပ်ဖွဲ့ (191) သို့ ချက်ချင်း ဖုန်းဆက်အကြောင်းကြားပါ။",
                        "မီးခိုးငွေ့များနေပါက ကြမ်းပြင်နှင့် နီးနိုင်သမျှ နိမ့်နိမ့်သွား၍ လုံခြုံသော ထွက်ပေါက်မှ ထွက်ခွာပါ။",
                        "မီးလောင်ဒဏ်ရာ ရရှိပါက အေးမြသော ရေသန့်ဖြင့် အချိန်အတန်ကြာ ဆေးကြောပေးပါ။"
                    ],
                    dont: [
                        "မီးလောင်နေစဉ် ဓာတ်လှေကားကို လုံးဝ အသုံးမပြုပါနှင့်။",
                        "တံခါးလက်ကိုင် ပူနေပါက မီးရှိနေနိုင်သဖြင့် တံခါးကို ချက်ချင်း ဆွဲမဖွင့်ပါနှင့်။",
                        "မီးလောင်ဒဏ်ရာပေါ်တွင် ဆီ၊ ခရင်မ် သို့မဟုတ် အိမ်သုံးပစ္စည်းများ မလိမ်းပါနှင့်။"
                    ],
                    contact: [
                        "မီးသတ်တပ်ဖွဲ့ အရေးပေါ်: 191",
                        "SwiftAid မီးသတ်စခန်းစာမျက်နှာ: fire.php"
                    ],
                    prepare: [
                        "မီးသတ်ဆေးဗူးနှင့် မီးခိုးအာရုံခံကိရိယာ (Smoke Alarm)",
                        "မိသားစု အရေးပေါ်ထွက်ပေါက် လမ်းကြောင်းနှင့် ဓာတ်မီး"
                    ]
                },
                traffic: {
                    title: "🚗 ယာဉ်မတော်တဆမှု (ယာဉ်တိုက်မှု၊ ဒဏ်ရာရသူကို ကူညီခြင်း)",
                    possible: [
                        "ယာဉ်ထိခိုက်ပျက်စီးခြင်းနှင့် လမ်းပိတ်ဆို့မှု သို့မဟုတ် ထပ်ဆင့်ယာဉ်တိုက်မှု ဖြစ်နိုင်ခြေ",
                        "သွေးထွက်ခြင်း၊ အရိုးကျိုးခြင်း သို့မဟုတ် လည်ပင်း/ကျောရိုး ထိခိုက်ခြင်း"
                    ],
                    first: [
                        "မိမိကိုယ်ကိုနှင့် အခြားသူများကို ယာဉ်အန္တရာယ်မှ ကင်းဝေးစေရန် သတိပေးအချက်ပြပါ။",
                        "လူနာတင်ယာဉ် (192) နှင့် ရဲတပ်ဖွဲ့ (199) သို့ ဆက်သွယ်ပါ။",
                        "ဒဏ်ရာရသူ သတိရှိမရှိနှင့် အသက်ရှူနေမနေ စစ်ဆေးပြီး သွေးထွက်နေပါက ဖိထားပေးပါ။"
                    ],
                    dont: [
                        "လည်ပင်း သို့မဟုတ် ကျောရိုး ထိခိုက်နိုင်သည့် ဒဏ်ရာရသူကို မလိုအပ်ဘဲ ဆွဲမရွှေ့ပါနှင့်။",
                        "ယာဉ်ကြောပိတ်ဆို့နေသော လမ်းမပေါ်တွင် အကာအကွယ်မဲ့ ရပ်မနေပါနှင့်။"
                    ],
                    contact: [
                        "ရဲတပ်ဖွဲ့: 199 | လူနာတင်ယာဉ်: 192",
                        "SwiftAid ရဲတပ်ဖွဲ့နှင့် ဆေးရုံစာမျက်နှာများ: police.php / hospitals.php"
                    ],
                    prepare: [
                        "ယာဉ်ပေါ်တွင် First Aid Kit၊ ဓာတ်မီးနှင့် အရေးပေါ်သတိပေးပစ္စည်းများ ထားရှိခြင်း",
                        "အရေးပေါ်ဖုန်းနံပါတ်များကို ဖုန်းထဲတွင် မှတ်သားထားခြင်း"
                    ]
                },
                security: {
                    title: "🛡️ လုံခြုံရေးအန္တရာယ် (ခိုးမှု၊ ခြိမ်းခြောက်မှု၊ အန္တရာယ်ရှိသောအခြေအနေ)",
                    possible: [
                        "ပစ္စည်းဆုံးရှုံးခြင်း၊ ခြိမ်းခြောက်ခံရခြင်း သို့မဟုတ် လုံခြုံရေးမလုံခြုံသော အခြေအနေ ကြုံတွေ့ခြင်း",
                        "စိတ်ပိုင်းဆိုင်ရာ ထိတ်လန့်မှု သို့မဟုတ် ထိခိုက်ဒဏ်ရာရမှု"
                    ],
                    first: [
                        "အန္တရာယ်ရှိသော နေရာမှ ချက်ချင်း ခွာ၍ လူစည်ကားသော သို့မဟုတ် လုံခြုံသော နေရာသို့ သွားပါ။",
                        "ရဲတပ်ဖွဲ့ (199) သို့ ဖြစ်စဉ်နေရာနှင့် အခြေအနေကို အမြန်ဆုံး အကြောင်းကြားပါ။",
                        "အနီးနားရှိ ယုံကြည်စိတ်ချရသူ သို့မဟုတ် မိသားစုထံ အခြေအနေ အသိပေးပါ။"
                    ],
                    dont: [
                        "အန္တရာယ်ရှိသူနှင့် တိုက်ရိုက် ထိပ်တိုက်မရင်ဆိုင်ပါနှင့် (မိမိအသက်နှင့် ဘေးကင်းရေးကို ဦးစားပေးပါ)။",
                        "တစ်ယောက်တည်း မှောင်မိုက်ပြီး လူပြတ်သော နေရာများသို့ မသွားပါနှင့်။"
                    ],
                    contact: [
                        "ရဲတပ်ဖွဲ့ အရေးပေါ်: 199",
                        "SwiftAid ရဲတပ်ဖွဲ့စာမျက်နှာ: police.php"
                    ],
                    prepare: [
                        "မိသားစုနှင့် ယုံကြည်ရသူများ၏ အရေးပေါ်ဆက်သွယ်ရန် နံပါတ်များ",
                        "ဖုန်း battery အလုံအလောက်ရှိစေရန်နှင့် တည်နေရာမျှဝေနိုင်ရန် ပြင်ဆင်ထားခြင်း"
                    ]
                },
                flood: {
                    title: "🌊 ရေဘေးနှင့် မုန်တိုင်း (ရေကြီးခြင်း၊ မုန်တိုင်း၊ ရာသီဥတုဘေး)",
                    possible: [
                        "ရေကြီးရေလျှံခြင်း၊ လေပြင်းတိုက်ခတ်ခြင်း၊ သစ်ပင်/ဓာတ်တိုင်ပြိုလဲခြင်း",
                        "သောက်ရေသန့် ရှားပါးခြင်းနှင့် ရေကြောင့်ဖြစ်သော ကျန်းမာရေးပြဿနာများ"
                    ],
                    first: [
                        "ကုန်းမြင့် သို့မဟုတ် လုံခြုံသော ဘေးကင်းရာ နေရာသို့ ကြိုတင်ရွှေ့ပြောင်းပါ။",
                        "လျှပ်စစ်မိန်းခလုတ်ကို ပိတ်ထားပြီး ရေနှင့်ထိတွေ့နိုင်သော လျှပ်စစ်ပစ္စည်းများကို ရှောင်ရှားပါ။",
                        "သောက်ရေသန့်နှင့် အစားအသောက်ကို သန့်ရှင်းလုံခြုံစွာ ထိန်းသိမ်းပါ။"
                    ],
                    dont: [
                        "ရေစီးသန်နေသော ရေထဲသို့ ဖြတ်လျှောက်ခြင်း သို့မဟုတ် ယာဉ်မောင်းနှင်ခြင်း မပြုပါနှင့်။",
                        "ပြတ်ကျနေသော လျှပ်စစ်ဝါယာကြိုးများနှင့် သစ်ကိုင်းကျိုးများအနီး မသွားပါနှင့်။"
                    ],
                    contact: [
                        "အရေးပေါ်ကယ်ဆယ်ရေးနှင့် မီးသတ်: 191 / 192",
                        "အနီးအနားရှိ ဝန်ဆောင်မှုများ: hospitals.php / pharmacy.php"
                    ],
                    prepare: [
                        "သောက်ရေသန့်၊ အခြောက်အခံ အစားအစာ၊ ဓာတ်မီး၊ Power Bank နှင့် မှတ်ပုံတင်/စာရွက်စာတမ်းများ",
                        "ရေမစိုနိုင်သော အိတ် (Waterproof bag) ဖြင့် အရေးကြီးပစ္စည်းများ သိမ်းဆည်းခြင်း"
                    ]
                },
                earthquake: {
                    title: "🌍 ငလျင်ဘေးအန္တရာယ် (ငလျင်မဖြစ်မီ၊ ဖြစ်နေစဉ်နှင့် ဖြစ်ပြီးနောက်)",
                    possible: [
                        "ငလျင်လှုပ်ခတ်ခြင်းနှင့် နောက်ဆက်တွဲ ငလျင်ငယ်များ (Aftershocks) ဖြစ်ပေါ်ခြင်း",
                        "ပစ္စည်းပြုတ်ကျခြင်း၊ မှန်ကွဲခြင်း သို့မဟုတ် အဆောက်အအုံ ထိခိုက်ပျက်စီးခြင်း"
                    ],
                    first: [
                        "ငလျင်လှုပ်နေစဉ် ခိုင်ခံ့သော စားပွဲအောက် သို့မဟုတ် ဘေးကင်းရာနေရာတွင် ဝပ်၊ ခို၊ ကိုင် (Drop, Cover, Hold On) ပြုလုပ်ပါ။",
                        "လှုပ်ခတ်မှု ရပ်သွားပါက အဆောက်အအုံထဲမှ သတိထားထွက်ခွာပြီး လွင်ပြင်/ဘေးကင်းရာသို့ သွားပါ။",
                        "ဒဏ်ရာရသူရှိပါက ရှေးဦးသူနာပြုစုမှု ပြုလုပ်ပြီး 192 / 191 သို့ ဆက်သွယ်ပါ။"
                    ],
                    dont: [
                        "ငလျင်လှုပ်နေစဉ် ဓာတ်လှေကား အသုံးမပြုပါနှင့်။",
                        "ပြတင်းပေါက်၊ မှန်နှင့် ပြုတ်ကျနိုင်သော ဗီရို/ပစ္စည်းများအနီး မနေပါနှင့်။",
                        "ထိခိုက်ပျက်စီးမှု ရှိနေနိုင်သော အဆောက်အအုံများထဲသို့ ချက်ချင်း ပြန်မဝင်ပါနှင့်။"
                    ],
                    contact: [
                        "လူနာတင်ယာဉ်: 192 | မီးသတ်နှင့် ကယ်ဆယ်ရေး: 191 | ရဲတပ်ဖွဲ့: 199",
                        "SwiftAid ဝန်ဆောင်မှုများ: hospitals.php / fire.php"
                    ],
                    prepare: [
                        "အရေးပေါ် Checklist ပစ္စည်းများ (ရေ၊ အစာ၊ ဓာတ်မီး၊ Power Bank၊ First Aid Kit၊ စာရွက်စာတမ်း)",
                        "မိသားစု ပြန်လည်ဆုံတွေ့မည့် နေရာနှင့် ဆက်သွယ်ရန် နံပါတ်များ ကြိုတင်သတ်မှတ်ထားခြင်း"
                    ]
                }
            };

            const titleEl = document.getElementById("detailTitle");
            const possibleEl = document.getElementById("detailPossible");
            const firstEl = document.getElementById("detailFirst");
            const dontEl = document.getElementById("detailDont");
            const contactEl = document.getElementById("detailContact");
            const prepareEl = document.getElementById("detailPrepare");

            function renderList(target, items) {
                if (!target) return;
                target.innerHTML = "";
                items.forEach(function (txt) {
                    const li = document.createElement("li");
                    li.textContent = txt;
                    target.appendChild(li);
                });
            }

            function selectCategory(key) {
                const item = guideData[key] || guideData.health;
                if (titleEl) titleEl.textContent = item.title;
                renderList(possibleEl, item.possible);
                renderList(firstEl, item.first);
                renderList(dontEl, item.dont);
                renderList(contactEl, item.contact);
                renderList(prepareEl, item.prepare);

                document.querySelectorAll(".eg-cat-card").forEach(function (btn) {
                    btn.classList.toggle("active", btn.getAttribute("data-key") === key);
                });
            }

            selectCategory("health");

            document.querySelectorAll(".eg-cat-card").forEach(function (btn) {
                btn.addEventListener("click", function () {
                    const key = this.getAttribute("data-key");
                    selectCategory(key);
                    const panel = document.getElementById("egDetailPanel");
                    if (panel) {
                        panel.scrollIntoView({ behavior: "smooth", block: "nearest" });
                    }
                });
            });

            // Leaflet Map
            const mapEl = document.getElementById("egLeafletMap");
            if (mapEl && typeof L !== "undefined") {
                const dbPoints = <?= json_encode(array_values(array_filter(array_map(function ($row) {
                    if (!isset($row["lat"], $row["lng"]) || !is_numeric($row["lat"]) || !is_numeric($row["lng"])) return null;
                    return [
                        "name" => $row["name_my"] ?? "Service",
                        "township" => $row["township_my"] ?? "",
                        "phone" => $row["phone"] ?? "",
                        "lat" => (float)$row["lat"],
                        "lng" => (float)$row["lng"]
                    ];
                }, $nearbyServices))), JSON_UNESCAPED_UNICODE) ?>;

                const defaultLat = dbPoints.length ? dbPoints[0].lat : 16.8409;
                const defaultLng = dbPoints.length ? dbPoints[0].lng : 96.1735;
                const map = L.map("egLeafletMap").setView([defaultLat, defaultLng], dbPoints.length ? 11 : 6);

                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    attribution: "© OpenStreetMap"
                }).addTo(map);

                dbPoints.forEach(function (pt) {
                    L.marker([pt.lat, pt.lng])
                        .addTo(map)
                        .bindPopup("<strong>" + pt.name + "</strong><br>" + pt.township + (pt.phone ? "<br>📞 " + pt.phone : ""));
                });
            }
        });
    </script>
</body>
</html>