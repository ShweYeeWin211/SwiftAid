<?php
// Learn More Page — SwiftAid
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ပိုမိုသိရှိရန် (Learn More) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        .lm-hero {
            background: linear-gradient(115deg, #0A2540 0%, #0D47A1 62%, #1565C0 100%);
            color: #FFFFFF;
            padding: 34px 0;
            border-bottom: 4px solid #DC2626;
        }
        .lm-hero-top {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }
        .lm-back-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            text-decoration: none;
            transition: background 0.15s ease, transform 0.15s ease;
        }
        .lm-back-btn:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: translateX(-2px);
        }
        .lm-kicker {
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #FCA5A5;
            margin-bottom: 4px;
        }
        .lm-title {
            font-size: 34px;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 6px;
        }
        .lm-tagline {
            font-size: 16px;
            font-weight: 700;
            color: #E2E8F0;
            margin-bottom: 18px;
        }
        .lm-jump-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .lm-jump-link {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 13px;
            border-radius: 999px;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .lm-jump-link:hover {
            background: #DC2626;
            border-color: #DC2626;
        }

        .lm-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin: 28px 0 36px;
        }
        .lm-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 22px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
            scroll-margin-top: 24px;
        }
        .lm-card-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }
        .lm-num-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #0D47A1;
            font-size: 14px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .lm-card h2 {
            font-size: 18px;
            font-weight: 800;
            color: var(--navy-primary);
            line-height: 1.45;
            margin: 0;
        }
        .lm-card-sub {
            font-size: 13.5px;
            font-weight: 700;
            color: #DC2626;
            line-height: 1.6;
            margin-bottom: 6px;
        }
        .lm-card-desc {
            font-size: 14px;
            line-height: 1.85;
            color: #334155;
            font-weight: 600;
        }
        .lm-card-link {
            align-self: flex-start;
            font-size: 13px;
            font-weight: 700;
            color: #0D47A1;
            text-decoration: none;
            border-bottom: 1.5px solid #93C5FD;
            padding-bottom: 2px;
        }
        .lm-card-link:hover {
            color: #DC2626;
            border-bottom-color: #DC2626;
        }

        @media (max-width: 820px) {
            .lm-grid { grid-template-columns: 1fr; }
            .lm-title { font-size: 26px; }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="lm-hero">
        <div class="container">
            <div class="lm-hero-top">
                <a href="about.php" class="lm-back-btn" title="ကျွန်ုပ်တို့အကြောင်းသို့ ပြန်သွားရန်">←</a>
                <div>
                    <div class="lm-kicker">LEARN MORE</div>
                    <h1 class="lm-title">Discover SwiftAid</h1>
                </div>
            </div>
            <p class="lm-tagline">Find Help. Save Lives.</p>

            <nav class="lm-jump-nav" aria-label="Section Jump">
                <a href="#sec-01" class="lm-jump-link">01. About SwiftAid</a>
                <a href="#sec-02" class="lm-jump-link">02. Our Services</a>
                <a href="#sec-03" class="lm-jump-link">03. Key Features</a>
                <a href="#sec-04" class="lm-jump-link">04. Our Goals</a>
                <a href="#sec-05" class="lm-jump-link">05. How to Use</a>
                <a href="#sec-06" class="lm-jump-link">06. Contact Us</a>
            </nav>
        </div>
    </section>

    <main class="container main-content">
        <div class="lm-grid">
            <article class="lm-card" id="sec-01">
                <div>
                    <div class="lm-card-head">
                        <span class="lm-num-badge">01</span>
                        <h2>About SwiftAid</h2>
                    </div>
                    <div class="lm-card-sub">Project Introduction</div>
                    <p class="lm-card-desc">
                        အရေးပေါ်အခြေအနေများတွင် လိုအပ်သော အကူအညီနှင့် ဝန်ဆောင်မှုအချက်အလက်များကို လျင်မြန်လွယ်ကူစွာ ရှာဖွေနိုင်ရန် ရည်ရွယ်တည်ဆောက်ထားသော SwiftAid ပလက်ဖောင်း မိတ်ဆက်။
                    </p>
                </div>
                <a href="about.php" class="lm-card-link">ကျွန်ုပ်တို့အကြောင်း စာမျက်နှာသို့ →</a>
            </article>

            <article class="lm-card" id="sec-02">
                <div>
                    <div class="lm-card-head">
                        <span class="lm-num-badge">02</span>
                        <h2>Our Services</h2>
                    </div>
                    <div class="lm-card-sub">Four Emergency Service Categories</div>
                    <p class="lm-card-desc">
                        ဆေးရုံဝန်ဆောင်မှုများ၊ ဆေးဆိုင်ဝန်ဆောင်မှုများ၊ ရဲတပ်ဖွဲ့ဝန်ဆောင်မှုများနှင့် မီးသတ်ဝန်ဆောင်မှုများ ဟူ၍ အဓိက အရေးပေါ်ကဏ္ဍ ၄ မျိုးဖြင့် စနစ်တကျ ခွဲခြားဖော်ပြထားပါသည်။
                    </p>
                </div>
                <a href="index.php" class="lm-card-link">ဝန်ဆောင်မှုများ ကြည့်ရန် →</a>
            </article>

            <article class="lm-card" id="sec-03">
                <div>
                    <div class="lm-card-head">
                        <span class="lm-num-badge">03</span>
                        <h2>Key Features</h2>
                    </div>
                    <div class="lm-card-sub">Search · Map · Contact · Checklist</div>
                    <p class="lm-card-desc">
                        အမည်၊ တိုင်း/ပြည်နယ်နှင့် မြို့နယ်အလိုက် ရှာဖွေခြင်း (Search)၊ တည်နေရာမြေပုံ ကြည့်ရှုခြင်း (Map)၊ တိုက်ရိုက်ဆက်သွယ်ခြင်း (Contact) နှင့် အရေးပေါ်စစ်ဆေးချက် (Checklist) တို့ ပါဝင်ပါသည်။
                    </p>
                </div>
                <a href="index.php" class="lm-card-link">ရှာဖွေမှုစာမျက်နှာသို့ →</a>
            </article>

            <article class="lm-card" id="sec-04">
                <div>
                    <div class="lm-card-head">
                        <span class="lm-num-badge">04</span>
                        <h2>Our Goals</h2>
                    </div>
                    <div class="lm-card-sub">Mission &amp; Vision</div>
                    <p class="lm-card-desc">
                        လူ့အသက်ကို ကာကွယ်ကူညီရန် ရည်ရွယ်ချက် (Mission) နှင့် အရေးပေါ်ဝန်ဆောင်မှုများကို တစ်နေရာတည်းတွင် အလွယ်တကူ ရရှိနိုင်သော ယုံကြည်စိတ်ချရသည့် ပလက်ဖောင်းတစ်ခု ဖြစ်လာစေရန် ရည်မှန်းချက် (Vision)။
                    </p>
                </div>
                <a href="about.php" class="lm-card-link">Mission &amp; Vision ကြည့်ရန် →</a>
            </article>

            <article class="lm-card" id="sec-05">
                <div>
                    <div class="lm-card-head">
                        <span class="lm-num-badge">05</span>
                        <h2>How to Use</h2>
                    </div>
                    <div class="lm-card-sub">Step-by-step Guide</div>
                    <p class="lm-card-desc">
                        လိုအပ်သော ဝန်ဆောင်မှုအမျိုးအစားနှင့် တည်နေရာကို ရွေးချယ်ရှာဖွေပါ၊ အသေးစိတ်အချက်အလက်နှင့် မြေပုံကို စစ်ဆေးပါ၊ လိုအပ်ပါက သက်ဆိုင်ရာ ဖုန်းနံပါတ်သို့ ဆက်သွယ်ပါ။
                    </p>
                </div>
                <a href="emergency-guide.php" class="lm-card-link">လမ်းညွှန်စာမျက်နှာသို့ →</a>
            </article>

            <article class="lm-card" id="sec-06">
                <div>
                    <div class="lm-card-head">
                        <span class="lm-num-badge">06</span>
                        <h2>Contact Us</h2>
                    </div>
                    <div class="lm-card-sub">Feedback &amp; Contact Information</div>
                    <p class="lm-card-desc">
                        အကြံပြုချက်များ ပေးပို့ရန်၊ အချက်အလက် မှားယွင်းမှုများ တိုင်ကြားရန်နှင့် ဆက်သွယ်ရန်အချက်အလက်များကို ဤကဏ္ဍမှတစ်ဆင့် ကြည့်ရှုဆက်သွယ်နိုင်ပါသည်။
                    </p>
                </div>
                <a href="contact.php" class="lm-card-link">ဆက်သွယ်ရန် စာမျက်နှာသို့ →</a>
            </article>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>