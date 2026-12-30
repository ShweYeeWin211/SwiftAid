<?php
require_once 'config/db.php';

// Form ပို့လာသော မက်ဆေ့ခ်ျများကို Database ထဲ သိမ်းဆည်းရန်
$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($conn) && !$conn->connect_error) {
    // contact_messages table မရှိသေးပါက အလိုအလျောက် ဖန်တီးပေးခြင်း
    $conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        email VARCHAR(150) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        category VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $message === '') {
        $errorMsg = 'ကျေးဇူးပြု၍ လိုအပ်သော အချက်အလက်အားလုံးကို ပြည့်စုံစွာ ဖြည့်စွက်ပါ။';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'မှန်ကန်သော အီးမေးလ်လိပ်စာကို ထည့်သွင်းပေးပါ။';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, category, message) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $name, $email, $phone, $category, $message);
            if ($stmt->execute()) {
                $successMsg = 'သင်၏ မက်ဆေ့ခ်ျကို အောင်မြင်စွာ ပေးပို့ပြီးပါပြီ။ SwiftAid အဖွဲ့မှ အမြန်ဆုံး ပြန်လည်ဆက်သွယ်ပေးပါမည်။';
                $_POST = [];
            } else {
                $errorMsg = 'မက်ဆေ့ခ်ျ ပေးပို့ရာတွင် အခက်အခဲရှိနေပါသည်။ ထပ်မံကြိုးစားကြည့်ပါ။';
            }
            $stmt->close();
        } else {
            $errorMsg = 'Database ချိတ်ဆက်မှု အမှားအယွင်း ဖြစ်ပေါ်နေပါသည်။';
        }
    }
}

$heroFallback = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22400%22><defs><linearGradient id=%22g%22 x1=%220%22 y1=%220%22 x2=%221%22 y2=%220%22><stop offset=%220%25%22 stop-color=%22%23F0F7FF%22/><stop offset=%2260%25%22 stop-color=%22%23DBEAFE%22/><stop offset=%22100%25%22 stop-color=%22%230D47A1%22/></linearGradient></defs><rect width=%22100%25%22 height=%22100%25%22 fill=%22url(%23g)%22/><text x=%2274%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23FFFFFF%22 font-size=%2224%22 font-weight=%22bold%22 font-family=%22sans-serif%22>assets/images/contact-hero.jpg</text></svg>";
$officeFallback = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22260%22><rect width=%22100%25%22 height=%22100%25%22 rx=%2212%22 fill=%22%23DBEAFE%22/><text x=%2250%25%22 y=%2246%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%230A2540%22 font-size=%2222%22 font-weight=%22bold%22 font-family=%22sans-serif%22>SwiftAid Office</text><text x=%2250%25%22 y=%2260%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23334155%22 font-size=%2213%22 font-family=%22sans-serif%22>assets/images/contact-office.jpg</text></svg>";
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ဆက်သွယ်ရန် (Contact Us) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        /* Hero Banner */
        .ct-hero {
            position: relative;
            min-height: 310px;
            display: flex;
            align-items: center;
            overflow: hidden;
            border-bottom: 1px solid var(--border-light);
            background: linear-gradient(95deg, #F0F7FF 0%, #DFECFD 50%, #C4DEF8 100%);
        }
        .ct-hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: right center;
            z-index: 0;
        }
        .ct-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(243, 249, 255, 0.97) 0%,
                rgba(235, 245, 255, 0.88) 44%,
                rgba(225, 240, 255, 0.14) 76%,
                rgba(10, 37, 64, 0.08) 100%
            );
            z-index: 1;
        }
        .ct-hero-ribbon {
            position: absolute;
            right: -75px;
            bottom: -48px;
            width: 390px;
            height: 105px;
            border-radius: 50px;
            background: linear-gradient(90deg, #E11D48 0%, #1D4ED8 100%);
            transform: rotate(-16deg);
            z-index: 2;
            pointer-events: none;
        }
        .ct-hero-inner {
            position: relative;
            z-index: 3;
            padding: 34px 0;
            width: 100%;
        }
        .ct-pill {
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
        .ct-hero-title {
            font-size: 38px;
            font-weight: 900;
            color: #0A2540;
            line-height: 1.3;
            margin-bottom: 8px;
        }
        .ct-hero-title span {
            color: #E11D48;
        }
        .ct-hero-sub {
            font-size: 15px;
            line-height: 1.8;
            color: #1E293B;
            font-weight: 600;
            max-width: 490px;
            margin-bottom: 12px;
        }
        .ct-hero-line {
            width: 130px;
            height: 4px;
            background: #E11D48;
            border-radius: 999px;
        }

        /* 4 Info Cards */
        .ct-info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin: 22px 0;
        }
        .ct-info-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 15px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--shadow-sm);
        }
        .ct-info-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #FFFFFF;
            flex-shrink: 0;
        }
        .bg-red { background: #E11D48; }
        .bg-blue { background: #0D47A1; }
        .ct-info-lbl {
            font-size: 12px;
            font-weight: 700;
            color: #64748B;
            margin-bottom: 2px;
        }
        .ct-info-val {
            font-size: 14.5px;
            font-weight: 800;
            color: #0A2540;
            line-height: 1.35;
        }
        .ct-info-sub {
            font-size: 11.5px;
            color: #475569;
            font-weight: 600;
        }

        /* Main 2-Column Workspace */
        .ct-main-grid {
            display: grid;
            grid-template-columns: 1.12fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
            align-items: start;
        }
        .ct-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .ct-box-head {
            background: linear-gradient(90deg, #0A2540 0%, #0D47A1 100%);
            color: #FFFFFF;
            padding: 13px 18px;
            font-size: 16px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ct-box-head.red-head {
            background: linear-gradient(90deg, #E11D48 0%, #DC2626 100%);
        }
        .ct-box-body {
            padding: 18px;
        }
        .ct-form-desc {
            font-size: 13px;
            color: #475569;
            font-weight: 600;
            margin-bottom: 14px;
        }
        .ct-alert {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .ct-alert-success {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
        }
        .ct-alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }
        .ct-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }
        .ct-input-wrap {
            position: relative;
        }
        .ct-input-wrap input,
        .ct-input-wrap select,
        .ct-input-wrap textarea {
            width: 100%;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            padding: 11px 13px;
            font-family: inherit;
            font-size: 13.5px;
            color: #0F172A;
            background: #FFFFFF;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.15s ease;
        }
        .ct-input-wrap input:focus,
        .ct-input-wrap select:focus,
        .ct-input-wrap textarea:focus {
            border-color: #0D47A1;
        }
        .ct-input-wrap textarea {
            min-height: 118px;
            resize: vertical;
        }
        .ct-submit-btn {
            width: 100%;
            background: #E11D48;
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 12px;
            transition: background 0.15s ease;
        }
        .ct-submit-btn:hover {
            background: #BE123C;
        }

        /* Our Office */
        .ct-office-img {
            width: 100%;
            height: 175px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 12px;
            display: block;
            border: 1px solid #E2E8F0;
        }
        .ct-office-addr {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0A2540;
            margin-bottom: 12px;
        }
        #contactLeafletMap {
            height: 205px;
            width: 100%;
            border-radius: 12px;
            z-index: 1;
            margin-bottom: 10px;
        }
        .ct-map-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #0A2540;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 8px;
            text-decoration: none;
        }

        /* Bottom 2-Column (FAQ + Follow Us) */
        .ct-bottom-grid {
            display: grid;
            grid-template-columns: 1.12fr 1fr;
            gap: 20px;
            margin-bottom: 36px;
        }
        .ct-faq-item {
            border-bottom: 1px solid #E2E8F0;
        }
        .ct-faq-item:last-child {
            border-bottom: none;
        }
        .ct-faq-item summary {
            padding: 13px 0;
            font-size: 14px;
            font-weight: 800;
            color: #0A2540;
            cursor: pointer;
            list-style: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .ct-faq-item summary::after {
            content: "⌄";
            font-size: 16px;
            color: #0D47A1;
            font-weight: 900;
        }
        .ct-faq-item[open] summary::after {
            content: "⌃";
        }
        .ct-faq-ans {
            font-size: 13.5px;
            line-height: 1.8;
            color: #334155;
            font-weight: 600;
            padding-bottom: 12px;
        }
        .ct-social-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 12px;
        }
        .ct-social-icons {
            display: flex;
            gap: 10px;
        }
        .ct-social-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
        }
        .soc-fb { background: #1877F2; }
        .soc-yt { background: #FF0000; }
        .soc-tg { background: #26A5E4; }
        .soc-mail { background: #0D47A1; }

        @media (max-width: 1024px) {
            .ct-info-grid { grid-template-columns: repeat(2, 1fr); }
            .ct-main-grid,
            .ct-bottom-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 640px) {
            .ct-info-grid,
            .ct-form-row {
                grid-template-columns: 1fr;
            }
            .ct-hero-title { font-size: 30px; }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Banner -->
    <section class="ct-hero">
        <img
            src="assets/images/contact-hero.jpg"
            alt="SwiftAid ဆက်သွယ်ရန်"
            class="ct-hero-bg"
            onerror="this.onerror=null; this.src='<?= $heroFallback ?>';"
        >
        <div class="ct-hero-overlay"></div>
        <div class="ct-hero-ribbon"></div>

        <div class="container ct-hero-inner">
            <span class="ct-pill">ဆက်သွယ်ရန် (Contact Us)</span>
            <h1 class="ct-hero-title"><span>SwiftAid</span> နှင့် ဆက်သွယ်ပါ</h1>
            <p class="ct-hero-sub">
                သင်လိုအပ်သော အကူအညီ၊ အကြံပြုချက် သို့မဟုတ် မေးမြန်းလိုသည်များ ရှိပါက အချိန်မရွေး ဆက်သွယ်နိုင်ပါသည်။
            </p>
            <div class="ct-hero-line"></div>
        </div>
    </section>

    <main class="container main-content">

        <!-- 4 Info Cards -->
        <section class="ct-info-grid">
            <div class="ct-info-card">
                <div class="ct-info-icon bg-red">📞</div>
                <div>
                    <div class="ct-info-lbl">အရေးပေါ်ဖုန်း</div>
                    <div class="ct-info-val">192 / 199 / 191</div>
                    <div class="ct-info-sub">လူနာတင်ယာဉ် • ရဲ • မီးသတ်</div>
                </div>
            </div>

            <div class="ct-info-card">
                <div class="ct-info-icon bg-blue">✉️</div>
                <div>
                    <div class="ct-info-lbl">အီးမေးလ်</div>
                    <div class="ct-info-val">info@swiftaid.org</div>
                    <div class="ct-info-sub">၂၄ နာရီအတွင်း ပြန်လည်ဖြေကြားပါသည်</div>
                </div>
            </div>

            <div class="ct-info-card">
                <div class="ct-info-icon bg-red">📍</div>
                <div>
                    <div class="ct-info-lbl">ရုံးတည်နေရာ</div>
                    <div class="ct-info-val">မိတ္ထီလာ </div>
                    <div class="ct-info-sub">မြန်မာနိုင်ငံ</div>
                </div>
            </div>

            <div class="ct-info-card">
                <div class="ct-info-icon bg-blue">🕒</div>
                <div>
                    <div class="ct-info-lbl">ဝန်ဆောင်မှုချိန်</div>
                    <div class="ct-info-val">နံနက် ၈:၀၀ – ည ၈:၀၀</div>
                    <div class="ct-info-sub">တနင်္လာ – တနင်္ဂနွေ (နေ့စဉ်)</div>
                </div>
            </div>
        </section>

        <!-- Main 2-Column Section -->
        <section class="ct-main-grid">
            <!-- Send Us a Message -->
            <div class="ct-box">
                <div class="ct-box-head">✈️ မက်ဆေ့ခ်ျ ပေးပို့ရန်</div>
                <div class="ct-box-body">
                    <p class="ct-form-desc">
                        မေးမြန်းလိုသည်များ၊ အကြံပြုချက်များ သို့မဟုတ် အချက်အလက် ပြင်ဆင်လိုသည်များ ရှိပါက အောက်ပါ ဖောင်တွင် ဖြည့်စွက်ပေးပို့နိုင်ပါသည်။
                    </p>

                    <?php if ($successMsg !== ''): ?>
                        <div class="ct-alert ct-alert-success">✓ <?= htmlspecialchars($successMsg) ?></div>
                    <?php endif; ?>

                    <?php if ($errorMsg !== ''): ?>
                        <div class="ct-alert ct-alert-error">⚠ <?= htmlspecialchars($errorMsg) ?></div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST">
                        <div class="ct-form-row">
                            <div class="ct-input-wrap">
                                <input type="text" name="name" placeholder="သင့်အမည် *" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>
                            <div class="ct-input-wrap">
                                <input type="email" name="email" placeholder="သင့်အီးမေးလ် *" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="ct-form-row">
                            <div class="ct-input-wrap">
                                <input type="tel" name="phone" placeholder="ဖုန်းနံပါတ် *" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                            </div>
                            <div class="ct-input-wrap">
                                <select name="category" required>
                                    <option value="">အမျိုးအစား ရွေးချယ်ပါ</option>
                                    <option value="အထွေထွေမေးမြန်းမှု" <?= (($_POST['category'] ?? '') === 'အထွေထွေမေးမြန်းမှု') ? 'selected' : '' ?>>အထွေထွေမေးမြန်းမှု</option>
                                    <option value="အချက်အလက်မှားယွင်းမှုတိုင်ကြားရန်" <?= (($_POST['category'] ?? '') === 'အချက်အလက်မှားယွင်းမှုတိုင်ကြားရန်') ? 'selected' : '' ?>>အချက်အလက်မှားယွင်းမှုတိုင်ကြားရန်</option>
                                    <option value="ဝန်ဆောင်မှုအသစ်ထည့်သွင်းရန်" <?= (($_POST['category'] ?? '') === 'ဝန်ဆောင်မှုအသစ်ထည့်သွင်းရန်') ? 'selected' : '' ?>>ဝန်ဆောင်မှုအသစ်ထည့်သွင်းရန်</option>
                                    <option value="အကြံပြုချက်" <?= (($_POST['category'] ?? '') === 'အကြံပြုချက်') ? 'selected' : '' ?>>အကြံပြုချက်</option>
                                </select>
                            </div>
                        </div>

                        <div class="ct-input-wrap">
                            <textarea name="message" placeholder="သင့်မက်ဆေ့ခ်ျကို ဤနေရာတွင် ရေးသားပါ *" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="ct-submit-btn">✈️ မက်ဆေ့ခ်ျ ပေးပို့မည်</button>
                    </form>
                </div>
            </div>

            <!-- Our Office -->
            <div class="ct-box">
                <div class="ct-box-head">🏢 ကျွန်ုပ်တို့၏ ရုံးခန်း</div>
                <div class="ct-box-body">
                    <img
                        src="assets/images/contact-off.jpg"
                        alt="SwiftAid ရုံးခန်း"
                        class="ct-office-img"
                        onerror="this.onerror=null; this.src='<?= $officeFallback ?>';"
                    >
                    <div class="ct-office-addr">
                        <span style="color:#E11D48; font-size:18px;">📍</span>
                        <span>SwiftAid ရုံးခန်း — မိတ္ထီလာ / မြန်မာနိုင်ငံ</span>
                    </div>

                    <div id="contactLeafletMap"></div>

                    <a href="https://www.openstreetmap.org/?mlat=20.8778&mlon=95.8583#map=13/20.8778/95.8583" target="_blank" rel="noopener" class="ct-map-link">
                        မြေပုံကြီးကြည့်ရန် ↗
                    </a>
                </div>
            </div>
        </section>

        <!-- Bottom 2-Column Section (FAQ + Follow Us) -->
        <section class="ct-bottom-grid">
            <div class="ct-box">
                <div class="ct-box-head">❓ မကြာခဏ မေးလေ့ရှိသော မေးခွန်းများ</div>
                <div class="ct-box-body" style="padding: 8px 18px;">
                    <details class="ct-faq-item">
                        <summary>အနီးဆုံး ဆေးရုံကို ဘယ်လိုရှာဖွေနိုင်မလဲ။</summary>
                        <div class="ct-faq-ans">
                            ပင်မစာမျက်နှာ သို့မဟုတ် ဆေးရုံဝန်ဆောင်မှုများ (`hospitals.php`) စာမျက်နှာတွင် တိုင်း/ပြည်နယ်နှင့် မြို့နယ်ကို ရွေးချယ်ပြီး အနီးဆုံးဆေးရုံများနှင့် မြေပုံကို လွယ်ကူစွာ ရှာဖွေနိုင်ပါသည်။
                        </div>
                    </details>

                    <details class="ct-faq-item">
                        <summary>ဖော်ပြထားသော အချက်အလက်များ ယုံကြည်စိတ်ချရပါသလား။</summary>
                        <div class="ct-faq-ans">
                            အတည်ပြုပြီး (Verified) အဖြစ် စစ်ဆေးထားသော ဝန်ဆောင်မှုအချက်အလက်များနှင့် အများသုံး အရေးပေါ်ဖုန်းနံပါတ်များ (191၊ 192၊ 199) ကို စနစ်တကျ စုစည်းဖော်ပြပေးထားပါသည်။
                        </div>
                    </details>

                    <details class="ct-faq-item">
                        <summary>အချက်အလက် မှားယွင်းနေပါက အကြောင်းကြားနိုင်ပါသလား။</summary>
                        <div class="ct-faq-ans">
                            ဟုတ်ကဲ့။ အထက်ပါ မက်ဆေ့ခ်ျပေးပို့ရန် ဖောင်တွင် “အချက်အလက်မှားယွင်းမှုတိုင်ကြားရန်” ကို ရွေးချယ်ပြီး မှန်ကန်သော အချက်အလက်များကို ပေးပို့အကြောင်းကြားနိုင်ပါသည်။
                        </div>
                    </details>
                </div>
            </div>

            <div class="ct-box">
                <div class="ct-box-head red-head">🤝 ကျွန်ုပ်တို့ကို Follow လုပ်ရန်</div>
                <div class="ct-box-body">
                    <p class="ct-form-desc">
                        နောက်ဆုံးရ အရေးပေါ်သတိပေးချက်များနှင့် ဘေးကင်းရေး လမ်းညွှန်ချက်များကို သိရှိနိုင်ရန် SwiftAid နှင့် ချိတ်ဆက်ထားပါ။
                    </p>
                    <div class="ct-social-row">
                        <div class="ct-social-icons">
                            <a href="#" class="ct-social-btn soc-fb" title="Facebook">f</a>
                            <a href="#" class="ct-social-btn soc-yt" title="YouTube">▶</a>
                            <a href="#" class="ct-social-btn soc-tg" title="Telegram">✈</a>
                            <a href="mailto:info@swiftaid.org" class="ct-social-btn soc-mail" title="Email">✉</a>
                        </div>
                        <div style="text-align:center; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:8px 14px; font-size:12px; font-weight:700; color:#0A2540;">
                            SwiftAid<br>
                            <span style="color:#64748B; font-size:11px;">Find Help. Save Lives.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const mapEl = document.getElementById("contactLeafletMap");
            if (mapEl && typeof L !== "undefined") {
                const officeLat = 20.8778;
                const officeLng = 95.8583;
                const map = L.map("contactLeafletMap").setView([officeLat, officeLng], 13);

                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    attribution: "© OpenStreetMap"
                }).addTo(map);

                L.marker([officeLat, officeLng])
                    .addTo(map)
                    .bindPopup("<strong>SwiftAid ရုံးခန်း</strong><br>မိတ္ထီလာ / ရန်ကုန်၊ မြန်မာနိုင်ငံ")
                    .openPopup();
            }
        });
    </script>
</body>
</html>