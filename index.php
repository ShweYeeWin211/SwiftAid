<?php
require_once 'data/services.php';
require_once 'data/checklist.php';

// ပင်မစာမျက်နှာတွင် ပြသမည့် အတည်ပြုပြီး ဝန်ဆောင်မှု ၃ ခု (သို့မဟုတ် အားလုံး)
$featuredServices = array_slice($services, 0, 3);
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftAid — အရေးပေါ် အကူအညီ စာမျက်နှာခွဲ</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- 2. HERO BANNER -->
    <!-- 2. HERO BANNER -->
    <section class="hero-banner">
        <div class="container hero-grid">
            <div class="hero-copy">
                <h1 class="hero-title-en">Swift<span class="aid-red">Aid</span></h1>
                <h2 class="hero-title-my">အရေးပေါ် အကူအညီ စာမျက်နှာခွဲ</h2>
                <p class="hero-desc">
                    သင်၏လက်ဝယ်တွင် အရေးပေါ်အကူအညီကို အမြန်ဆုံး ရှာဖွေပြီး ဘေးကင်းလုံခြုံမှုကို ကူညီပေးပါသည်။
                </p>
                <div class="hero-actions">
                    <a href="tel:192" class="btn btn-red">📞 အရေးပေါ်ဖုန်းခေါ်ရန် 192</a>
                    <a href="search.php" class="btn btn-white-outline">📍 အနီးနား ဝန်ဆောင်မှုရှာရန်</a>
                </div>
            </div>

            <div class="hero-visual">
                <img
                    src="assets/images/hero-banner1.jpg"
                    alt="SwiftAid Emergency Banner"
                    class="hero-banner-img"
                    onerror="this.onerror=null; this.src='assets/images/hero-ambulance1.png';"
                >
                <svg class="hero-map-pulse" viewBox="0 0 180 200" fill="none">
                    <path d="M95 15L125 45L115 80L145 110L110 155L85 185L60 150L70 110L55 75L80 40Z" stroke="#2563EB" stroke-width="2" stroke-dasharray="4 3" fill="rgba(255,255,255,0.25)"/>
                    <path d="M12 95H55L68 70L82 120L96 84L108 95H168" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M132 30C132 23 142 23 142 30C142 23 152 23 152 30C152 38 142 45 142 45C142 45 132 38 132 30Z" fill="#EF4444"/>
                </svg>
            </div>
        </div>
    </section>

    <main class="container main-content">

        <!-- 3. 4 CATEGORY CARDS -->
        <section class="category-cards">
            <a href="hospitals.php?category=medical" class="cat-card">
                <div class="cat-left">
                    <span class="cat-icon icon-red">🏥</span>
                    <div class="cat-text">
                        <h3>ဆေးရုံ ဝန်ဆောင်မှုများ</h3>
                        <p>Hospitals</p>
                    </div>
                </div>
                <img src="assets/images/hospital.jpg" alt="Hospitals" class="cat-right-thumb" onerror="this.src='https://placehold.co/80x85/fee2e2/991b1b?text=Hosp'">
                <span class="cat-arrow">›</span>
            </a>

            <a href="pharmacy.php?category=pharmacy" class="cat-card">
                <div class="cat-left">
                    <span class="cat-icon icon-green">💊</span>
                    <div class="cat-text">
                        <h3>ဆေးဆိုင် ဝန်ဆောင်မှုများ</h3>
                        <p>Pharmacies</p>
                    </div>
                </div>
                <img src="assets/images/pharmacy.jpg" alt="Pharmacies" class="cat-right-thumb" onerror="this.src='https://placehold.co/80x85/dcfce7/166534?text=Pharm'">
                <span class="cat-arrow">›</span>
            </a>

            <a href="police.php?category=police" class="cat-card">
                <div class="cat-left">
                    <span class="cat-icon icon-blue">🛡️</span>
                    <div class="cat-text">
                        <h3>ရဲတပ်ဖွဲ့ ဝန်ဆောင်မှုများ</h3>
                        <p>Police Stations</p>
                    </div>
                </div>
                <img src="assets/images/police.jpg" alt="Police" class="cat-right-thumb" onerror="this.src='https://placehold.co/80x85/dbeafe/1e40af?text=Police'">
                <span class="cat-arrow">›</span>
            </a>

            <a href="fire.php?category=fire" class="cat-card">
                <div class="cat-left">
                    <span class="cat-icon icon-orange">🔥</span>
                    <div class="cat-text">
                        <h3>မီးသတ် ဝန်ဆောင်မှုများ</h3>
                        <p>Fire Services</p>
                    </div>
                </div>
                <img src="assets/images/fire.jpg" alt="Fire" class="cat-right-thumb" onerror="this.src='https://placehold.co/80x85/ffedd5/9a3412?text=Fire'">
                <span class="cat-arrow">›</span>
            </a>
        </section>

        <!-- 4. SEARCH & LOCATION FILTER BOX -->
        <section class="search-filter-box">
            <form action="search.php" method="GET" class="search-top-row">
                <div class="search-input-wrap">
                    <span>🔍</span>
                    <input type="text" id="homeSearchInput" name="q" placeholder="ဝန်ဆောင်မှုအမည်, နေရာ သို့မဟုတ် မြို့နယ်ကို ရှာဖွေပါ...">
                </div>
                <button type="submit" class="btn btn-blue search-submit-btn">🔍 ရှာရန်</button>
            </form>

            <div class="filter-bottom-row">
                <select id="regionSelect" class="filter-select">
                    <option value="">📍 တိုင်းဒေသကြီးရွေးချယ်ရန်</option>
                    <option value="">📍 တိုင်းဒေသကြီး / ပြည်နယ်ရွေးချယ်ရန်</option>
                    <option value="မန္တလေးတိုင်းဒေသကြီး" selected>မန္တလေးတိုင်းဒေသကြီး</option>
                    <option value="ရန်ကုန်တိုင်းဒေသကြီး">ရန်ကုန်တိုင်းဒေသကြီး</option>
                    <option value="နေပြည်တော်ကောင်စီနယ်">နေပြည်တော်ကောင်စီနယ်</option>
                    <option value="စစ်ကိုင်းတိုင်းဒေသကြီး">စစ်ကိုင်းတိုင်းဒေသကြီး</option>
                    <option value="မကွေးတိုင်းဒေသကြီး">မကွေးတိုင်းဒေသကြီး</option>
                    <option value="ပဲခူးတိုင်းဒေသကြီး">ပဲခူးတိုင်းဒေသကြီး</option>
                    <option value="တနင်္သာရီတိုင်းဒေသကြီး">တနင်္သာရီတိုင်းဒေသကြီး</option>
                    <option value="ဧရာဝတီတိုင်းဒေသကြီး">ဧရာဝတီတိုင်းဒေသကြီး</option>
                    <option value="ကချင်ပြည်နယ်">ကချင်ပြည်နယ်</option>
                    <option value="ကယားပြည်နယ်">ကယားပြည်နယ်</option>
                    <option value="ကရင်ပြည်နယ်">ကရင်ပြည်နယ်</option>
                    <option value="ချင်းပြည်နယ်">ချင်းပြည်နယ်</option>
                    <option value="မွန်ပြည်နယ်">မွန်ပြည်နယ်</option>
                    <option value="ရခိုင်ပြည်နယ်">ရခိုင်ပြည်နယ်</option>
                    <option value="ရှမ်းပြည်နယ်">ရှမ်းပြည်နယ်</option>
                </select>

                <select id="townshipSelect" class="filter-select" name="township">
                    <option value="">🏢 မြို့နယ် / မြို့ရွေးချယ်ရန်</option>
                    <option value="မိတ္ထီလာမြို့နယ်" selected>မိတ္ထီလာမြို့နယ်</option>
                    <option value="မန္တလေးမြို့">မန္တလေးမြို့</option>
                    <option value="ပြင်ဦးလွင်မြို့">ပြင်ဦးလွင်မြို့</option>
                    <option value="ကျောက်ဆည်မြို့">ကျောက်ဆည်မြို့</option>
                    <option value="ညောင်ဦးမြို့">ညောင်ဦးမြို့</option>
                    <option value="ပုဂံမြို့">ပုဂံမြို့</option>
                    <option value="မြင်းခြံမြို့">မြင်းခြံမြို့</option>
                    <option value="တံတားဦးမြို့">တံတားဦးမြို့</option>
                    <option value="ရမည်းသင်းမြို့">ရမည်းသင်းမြို့</option>
                    <option value="သာစည်မြို့">သာစည်မြို့</option>
                    <option value="ဝမ်းတွင်းမြို့">ဝမ်းတွင်းမြို့</option>
                    <option value="မလှိုင်မြို့">မလှိုင်မြို့</option>
                    <option value="မိုးကုတ်မြို့">မိုးကုတ်မြို့</option>
                    <option value="ကျောက်ပန်းတောင်းမြို့">ကျောက်ပန်းတောင်းမြို့</option>
                </select>

                

                <select id="categorySelect" class="filter-select">
                    <option value="all">⊞ အမျိုးအစား</option>
                    <option value="medical">ဆေးရုံ / ဆေးခန်း</option>
                    <option value="pharmacy">ဆေးဆိုင်</option>
                    <option value="police">ရဲစခန်း</option>
                    <option value="fire">မီးသတ်</option>
                    <option value="emergency">လူနာတင်ယာဉ်</option>
                </select>

                <button type="button" id="useLocationBtn" class="location-btn">
                    🎯 ကျွန်ုပ်၏ တည်နေရာကို အသုံးပြုမည်
                </button>
            </div>
        </section>

        <!-- 5. TWO-COLUMN WORKSPACE -->
        <section class="two-col-workspace">

            <!-- Left Column: Nearby Emergency Services -->
            <div class="services-panel">
                <div class="panel-header">
                    <div class="panel-header-left">
                        <span style="color:#D9232E; font-size:18px;">📍</span>
                        <h2>အနီးနား အရေးပေါ် ဝန်ဆောင်မှုများ</h2>
                    </div>
                    <a href="search.php" class="view-all-link">အားလုံးကြည့်ရန် →</a>
                </div>

                <div class="service-cards-grid" id="homeServiceGrid">
                    <?php foreach ($featuredServices as $srv): ?>
                        <article class="service-card" data-category="<?= htmlspecialchars($srv['category']) ?>" data-name="<?= htmlspecialchars($srv['name_my'] . ' ' . $srv['name_en'] . ' ' . $srv['township_my']) ?>">
                            <div class="card-img-wrap">
                                <img src="<?= htmlspecialchars($srv['image']) ?>" alt="<?= htmlspecialchars($srv['name_my']) ?>" onerror="this.src='https://placehold.co/320x140/e2e8f0/0a2540?text=SwiftAid'">
                                <?php if (!empty($srv['verified'])): ?>
                                    <span class="verified-badge">အတည်ပြုပြီး ✓</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h3><?= htmlspecialchars($srv['name_en']) ?></h3>
                                <p class="meta-line"><span>📍</span><span><?= htmlspecialchars($srv['township_my']) ?> • <?= htmlspecialchars($srv['address_my']) ?></span></p>
                                <p class="meta-line"><span>📞</span><span><?= htmlspecialchars($srv['phone']) ?></span></p>
                                <p class="meta-line"><span>🕒</span><span>ဖွင့်ချိန် - <?= htmlspecialchars($srv['hours_my']) ?></span></p>
                                <div class="card-actions">
                                    <a href="service-detail.php?id=<?= urlencode($srv['id']) ?>" class="btn btn-blue">👁 အသေးစိတ်ကြည့်ရန်</a>
                                    <a href="tel:<?= htmlspecialchars($srv['phone']) ?>" class="btn btn-red">📞 ဖုန်းခေါ်ရန်</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="map-view-bar">
                    <a href="map-view.php" class="btn btn-blue map-view-btn">📍 Map ဖြင့်ကြည့်ရန် ›</a>
                </div>
            </div>

            <!-- Right Column: Triage Checklist -->
            <aside class="checklist-panel">
                <div class="checklist-header">
                    <div class="checklist-icon-box">📋</div>
                    <div>
                        <h2>အရေးပေါ် အခြေအနေ စစ်ဆေးရန်</h2>
                        <p>သင့်အခြေအနေကို စစ်ဆေးပြီး လုံခြုံစွာဆောင်ရွက်ပါ.</p>
                    </div>
                </div>

                <div class="checklist-body">
                    <div class="progress-row">
                        <div class="progress-track">
                            <div class="progress-fill" id="triageProgressBar" style="width: 60%;"></div>
                        </div>
                        <span class="progress-percent" id="triageProgressText">60%</span>
                    </div>

                    <ul class="triage-list" id="triageChecklist">
                        <?php foreach ($checklistItems as $index => $chk): ?>
                            <?php $isChecked = ($index < 3); ?>
                            <li class="triage-item <?= $isChecked ? 'checked' : '' ?>" data-id="<?= htmlspecialchars($chk['id']) ?>">
                                <label>
                                    <input type="checkbox" <?= $isChecked ? 'checked' : '' ?>>
                                    <span class="custom-check"></span>
                                    <span><?= htmlspecialchars($chk['text_my']) ?></span>
                                </label>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="checklist-actions">
                        <button type="button" id="resetChecklistBtn" class="btn btn-white-outline">↻ ပြန်ရန်</button>
                        <button type="button" id="saveChecklistBtn" class="btn btn-blue">💾 သိမ်းဆည်းမည်</button>
                    </div>
                    <div id="saveFeedback" class="save-feedback"></div>
                </div>
            </aside>

        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/search.js"></script>
    <script src="js/checklist.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const closeAlertBtn = document.getElementById("closeAlertBtn");
            const alertBar = document.getElementById("emergencyAlertBar");
            if (closeAlertBtn && alertBar) {
                closeAlertBtn.addEventListener("click", function () {
                    alertBar.style.display = "none";
                });
            }

            const categorySelect = document.getElementById("categorySelect");
            if (categorySelect) {
                categorySelect.addEventListener("change", function () {
                    const val = categorySelect.value;
                    if (val && val !== "all") {
                        window.location.href = "search.php?category=" + encodeURIComponent(val);
                    }
                });
            }

            const locBtn = document.getElementById("useLocationBtn");
            if (locBtn) {
                locBtn.addEventListener("click", function () {
                    locBtn.textContent = "📍 မိတ္ထီလာမြို့နယ် တည်နေရာ ရွေးချယ်ပြီးပါပြီ";
                });
            }
        });
    </script>
</body>
</html>