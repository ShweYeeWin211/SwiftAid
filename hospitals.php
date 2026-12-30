<?php
require_once 'config/db.php';

// 1. Search, Region, Township, Hospital Category Parameter များ ရယူခြင်း
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$region = isset($_GET['region']) ? trim($_GET['region']) : '';
$township = isset($_GET['township']) ? trim($_GET['township']) : '';
$subCategory = isset($_GET['sub_category']) ? trim($_GET['sub_category']) : 'all';

// Hospital Categories (အမျိုးအစားခွဲများ)
$hospitalCategories = [
    'all' => '🏥 ဆေးရုံအားလုံး',
    'ပြည်သူ့ဆေးရုံ' => '🏛️ ပြည်သူ့ဆေးရုံများ',
    'အထူးကုဆေးရုံ' => '🩺 အထူးကုဆေးရုံများ',
    'ကျေးလက်ကျန်းမာရေးဌာန' => '🌿 ကျေးလက်ကျန်းမာရေးဌာနများ'
];

// တိုင်း/ပြည်နယ် စာရင်း
$regionsList = [
    'မန္တလေးတိုင်းဒေသကြီး',
    'ရန်ကုန်တိုင်းဒေသကြီး',
    'နေပြည်တော်ကောင်စီနယ်',
    'စစ်ကိုင်းတိုင်းဒေသကြီး',
    'မကွေးတိုင်းဒေသကြီး',
    'ပဲခူးတိုင်းဒေသကြီး',
    'တနင်္သာရီတိုင်းဒေသကြီး',
    'ဧရာဝတီတိုင်းဒေသကြီး',
    'ကချင်ပြည်နယ်',
    'ကယားပြည်နယ်',
    'ကရင်ပြည်နယ်',
    'ချင်းပြည်နယ်',
    'မွန်ပြည်နယ်',
    'ရခိုင်ပြည်နယ်',
    'ရှမ်းပြည်နယ်'
];

// MySQL Database မှ အတည်ပြုထားသော ဆေးရုံများကို Prepared Statement ဖြင့် ရှာဖွေခြင်း
$sql = "SELECT * FROM services WHERE category = 'medical' AND verified = 1";
$params = [];
$types = "";

if ($q !== '') {
    $sql .= " AND (name_my LIKE ? OR name_en LIKE ? OR address_my LIKE ? OR township_my LIKE ?)";
    $likeQ = "%" . $q . "%";
    $params[] = $likeQ;
    $params[] = $likeQ;
    $params[] = $likeQ;
    $params[] = $likeQ;
    $types .= "ssss";
}

if ($region !== '') {
    $sql .= " AND region_my = ?";
    $params[] = $region;
    $types .= "s";
}

if ($township !== '') {
    $sql .= " AND township_my = ?";
    $params[] = $township;
    $types .= "s";
}

if ($subCategory !== '' && $subCategory !== 'all') {
    $sql .= " AND sub_category = ?";
    $params[] = $subCategory;
    $types .= "s";
}

$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$hospitals = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ဆေးရုံ ဝန်ဆောင်မှုများ (Hospitals) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        .hosp-hero {
            background: linear-gradient(120deg, #0A2540 0%, #153E6C 60%, #B71C1C 100%);
            color: #FFFFFF;
            padding: 30px 0;
            margin-bottom: 22px;
        }
        .hosp-hero h1 {
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 6px;
        }
        .hosp-hero p {
            color: #E2E8F0;
            font-size: 14.5px;
        }
        .hosp-filter-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr auto;
            gap: 10px;
            margin-bottom: 14px;
        }
        .hosp-cat-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        .pill-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 999px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: var(--navy-primary);
            font-size: 13.5px;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .pill-link.active, .pill-link:hover {
            background: var(--red-primary);
            border-color: var(--red-primary);
            color: #FFFFFF;
        }
        .hosp-result-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }
        .hosp-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .hosp-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
        }
        .hosp-card-top {
            position: relative;
            height: 155px;
            background: #E2E8F0;
        }
        .hosp-card-top img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .subcat-tag {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(10, 37, 64, 0.88);
            color: #FFFFFF;
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
        }
        .hosp-card-body {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .hosp-card-body h3 {
            font-size: 16.5px;
            font-weight: 800;
            color: var(--navy-primary);
            margin-bottom: 2px;
        }
        .hosp-en-sub {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .hosp-actions-3 {
            margin-top: auto;
            padding-top: 12px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .hosp-actions-3 .btn {
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 12.5px;
        }
        .btn-map-full {
            grid-column: 1 / -1;
            background: #EFF6FF;
            color: var(--blue-btn);
            border: 1px solid #BFDBFE;
        }
        .btn-map-full:hover {
            background: #DBEAFE;
        }
        @media (max-width: 1024px) {
            .hosp-cards-grid { grid-template-columns: repeat(2, 1fr); }
            .hosp-filter-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 680px) {
            .hosp-cards-grid { grid-template-columns: 1fr; }
            .hosp-filter-grid { grid-template-columns: 1fr; }
        }
        .hosp-services-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin: 8px 0 6px;
        }
        .hosp-service-tag {
            background: #F0F7FF;
            color: #0D47A1;
            border: 1px solid #BFDBFE;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="hosp-hero">
        <div class="container">
            <h1>🏥 ဆေးရုံ ဝန်ဆောင်မှုများ (Hospital Services)</h1>
            <p>အတည်ပြုပြီး ပြည်သူ့ဆေးရုံများ၊ အထူးကုဆေးရုံများနှင့် ကျေးလက်ကျန်းမာရေးဌာနများကို တိုင်းဒေသကြီးနှင့် မြို့နယ်အလိုက် ရှာဖွေနိုင်ပါသည်။</p>
        </div>
    </section>

    <main class="container main-content">

        <!-- 1. Search Hospital + 2. Region & Township Filter + 3. Hospital Categories -->
        <section class="search-filter-box">
            <form action="hospitals.php" method="GET">
                <div class="hosp-filter-grid">
                    <div class="search-input-wrap">
                        <span>🔍</span>
                        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="ဆေးရုံအမည် သို့မဟုတ် လိပ်စာ ရိုက်ထည့်ပါ...">
                    </div>

                    <select name="region" id="hospRegionSelect" class="filter-select">
                        <option value="">📍 တိုင်းဒေသကြီး / ပြည်နယ်အားလုံး</option>
                        <?php foreach ($regionsList as $reg): ?>
                            <option value="<?= htmlspecialchars($reg) ?>" <?= $region === $reg ? 'selected' : '' ?>>
                                <?= htmlspecialchars($reg) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="township" id="hospTownshipSelect" class="filter-select" data-selected="<?= htmlspecialchars($township) ?>">
                        <option value="">🏢 မြို့နယ် / မြို့အားလုံး</option>
                    
                        <?php if ($township !== ''): ?>
                            <option value="<?= htmlspecialchars($township) ?>" selected><?= htmlspecialchars($township) ?></option>
                        <?php endif; ?>
                        
                       
                        <option value="မိတ္ထီလာမြို့နယ်" <?= $township === 'မိတ္ထီလာမြို့နယ်' ? 'selected' : '' ?>>မိတ္ထီလာမြို့နယ်</option>
                        <option value="သာစည်မြို့" <?= $township === 'သာစည်မြို့' ? 'selected' : '' ?>>သာစည်မြို့</option>
                        <option value="ဝမ်းတွင်းမြို့" <?= $township === 'ဝမ်းတွင်းမြို့' ? 'selected' : '' ?>>ဝမ်းတွင်းမြို့</option>
                        <option value="မန္တလေးမြို့" <?= $township === 'မန္တလေးမြို့' ? 'selected' : '' ?>>မန္တလေးမြို့</option>
                        <option value="ရန်ကုန်မြို့" <?= $township === 'ရန်ကုန်မြို့' ? 'selected' : '' ?>>ရန်ကုန်မြို့</option>
                        <option value="မကွေးမြို့" <?= $township === 'မကွေးမြို့' ? 'selected' : '' ?>>မကွေးမြို့</option>
                        <option value="ပခုက္ကူမြို့" <?= $township === 'ပခုက္ကူမြို့' ? 'selected' : '' ?>>ပခုက္ကူမြို့</option>
                        <option value="ဇမ္ဗူသီရိမြို့နယ်" <?= $township === 'ဇမ္ဗူသီရိမြို့နယ်' ? 'selected' : '' ?>>ဇမ္ဗူသီရိမြို့နယ်</option>
                        <option value="မုံရွာမြို့" <?= $township === 'မုံရွာမြို့' ? 'selected' : '' ?>>မုံရွာမြို့</option>
                        <option value="ပဲခူးမြို့" <?= $township === 'ပဲခူးမြို့' ? 'selected' : '' ?>>ပဲခူးမြို့</option>
                        <option value="ထားဝယ်မြို့" <?= $township === 'ထားဝယ်မြို့' ? 'selected' : '' ?>>ထားဝယ်မြို့</option>
                        <option value="ပုသိမ်မြို့" <?= $township === 'ပုသိမ်မြို့' ? 'selected' : '' ?>>ပုသိမ်မြို့</option>
                        <option value="မြစ်ကြီးနားမြို့" <?= $township === 'မြစ်ကြီးနားမြို့' ? 'selected' : '' ?>>မြစ်ကြီးနားမြို့</option>
                        <option value="လွိုင်ကော်မြို့" <?= $township === 'လွိုင်ကော်မြို့' ? 'selected' : '' ?>>လွိုင်ကော်မြို့</option>
                        <option value="ဘားအံမြို့" <?= $township === 'ဘားအံမြို့' ? 'selected' : '' ?>>ဘားအံမြို့</option>
                        <option value="ဟားခါးမြို့" <?= $township === 'ဟားခါးမြို့' ? 'selected' : '' ?>>ဟားခါးမြို့</option>
                        <option value="မော်လမြိုင်မြို့" <?= $township === 'မော်လမြိုင်မြို့' ? 'selected' : '' ?>>မော်လမြိုင်မြို့</option>
                        <option value="စစ်တွေမြို့" <?= $township === 'စစ်တွေမြို့' ? 'selected' : '' ?>>စစ်တွေမြို့</option>
                        <option value="တောင်ကြီးမြို့" <?= $township === 'တောင်ကြီးမြို့' ? 'selected' : '' ?>>တောင်ကြီးမြို့</option>
                    
                    </select>

                    <input type="hidden" name="sub_category" value="<?= htmlspecialchars($subCategory) ?>">
                    <button type="submit" class="btn btn-blue search-submit-btn">🔍 ရှာရန်</button>
                </div>

                <!-- 3. Hospital Categories -->
                <div class="hosp-cat-pills">
                    <span style="font-weight:700; color:var(--navy-primary); font-size:13.5px;">ဆေးရုံ အမျိုးအစား -</span>
                    <?php foreach ($hospitalCategories as $catVal => $catLabel): ?>
                        <?php
                        $catUrl = 'hospitals.php?sub_category=' . urlencode($catVal)
                            . ($q !== '' ? '&q=' . urlencode($q) : '')
                            . ($region !== '' ? '&region=' . urlencode($region) : '')
                            . ($township !== '' ? '&township=' . urlencode($township) : '');
                        ?>
                        <a href="<?= htmlspecialchars($catUrl) ?>" class="pill-link <?= $subCategory === $catVal ? 'active' : '' ?>">
                            <?= htmlspecialchars($catLabel) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </form>
        </section>

        <!-- Result Header -->
        <div class="hosp-result-bar">
            <h2 style="font-size:18px; font-weight:800; color:var(--navy-primary);">
                တွေ့ရှိသော ဆေးရုံ စုစုပေါင်း — <?= count($hospitals) ?> ခု
            </h2>
            <div style="display:flex; gap:14px; align-items:center;">
                <?php if ($q !== '' || $region !== '' || $township !== '' || $subCategory !== 'all'): ?>
                    <a href="hospitals.php" style="font-size:13px; font-weight:700; color:#475569;">↻ စစ်ထုတ်မှု ရှင်းလင်းရန်</a>
                <?php endif; ?>
                <a href="index.php" class="view-all-link">← ပင်မစာမျက်နှာသို့</a>
            </div>
        </div>

        <!-- 4. Hospital Cards (5. View Details, 6. Call Now, 7. View Map) -->
        <?php if (empty($hospitals)): ?>
            <div style="background:#FFFFFF; border:1px dashed #CBD5E1; border-radius:16px; padding:36px; text-align:center;">
                <h3 style="color:var(--navy-primary); margin-bottom:8px;">ကိုက်ညီသော ဆေးရုံ မတွေ့ရှိပါ</h3>
                <p style="color:#64748B; margin-bottom:16px;">အခြား မြို့နယ် သို့မဟုတ် ဆေးရုံအမျိုးအစား ပြောင်းလဲရှာဖွေကြည့်ပါ။</p>
                <a href="hospitals.php" class="btn btn-blue">ဆေးရုံအားလုံး ပြန်ကြည့်ရန်</a>
            </div>
        <?php else: ?>
            <section class="hosp-cards-grid">
                <?php foreach ($hospitals as $h): ?>
                    <?php
                    $mapUrl = (!empty($h['lat']) && !empty($h['lng']))
                        ? "https://www.google.com/maps?q=" . urlencode($h['lat'] . "," . $h['lng'])
                        : "https://www.google.com/maps/search/?api=1&query=" . urlencode($h['name_en'] . " " . $h['township_my']);
                    ?>
                    <article class="hosp-card">
                        <div class="hosp-card-top">
                            <img src="<?= htmlspecialchars($h['image']) ?>" alt="<?= htmlspecialchars($h['name_my']) ?>" onerror="this.src='https://placehold.co/400x180/fee2e2/991b1b?text=Hospital'">
                            <span class="verified-badge">အတည်ပြုပြီး ✓</span>
                            <span class="subcat-tag"><?= htmlspecialchars($h['sub_category']) ?></span>
                        </div>

                        <div class="hosp-card-body">
                            <h3><?= htmlspecialchars($h['name_my']) ?></h3>
                            <div class="hosp-en-sub"><?= htmlspecialchars($h['name_en']) ?></div>

                            <p class="meta-line"><span>📍</span><span><?= htmlspecialchars($h['region_my']) ?>၊ <?= htmlspecialchars($h['township_my']) ?></span></p>
                            <p class="meta-line"><span>🏠</span><span><?= htmlspecialchars($h['address_my']) ?></span></p>
                            <p class="meta-line"><span>📞</span><span><?= htmlspecialchars($h['phone']) ?></span></p>
                            <p class="meta-line"><span>🕒</span><span>ဖွင့်ချိန် - <?= htmlspecialchars($h['hours_my']) ?></span></p>

                            <?php
                            $offeredList = !empty($h['services_offered'])
                                ? array_filter(array_map('trim', explode('|', $h['services_offered'])))
                                : [];
                            ?>
                            <?php if (!empty($offeredList)): ?>
                                <div class="hosp-services-list">
                                    <?php foreach (array_slice($offeredList, 0, 3) as $srvItem): ?>
                                        <span class="hosp-service-tag">✓ <?= htmlspecialchars($srvItem) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="hosp-actions-3">
                                <!-- 5. View Details -->
                                <a href="service-detail.php?db_id=<?= (int)$h['id'] ?>" class="btn btn-blue">👁 View Details</a>
                                <!-- 6. Call Now -->
                                <a href="tel:<?= htmlspecialchars($h['phone']) ?>" class="btn btn-red">📞 Call Now</a>
                                <!-- 7. View Map -->
                                <a href="<?= htmlspecialchars($mapUrl) ?>" target="_blank" rel="noopener" class="btn btn-map-full">🗺️ View Map (မြေပုံကြည့်ရန်)</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="js/search.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const regionTownships = {
                "မန္တလေးတိုင်းဒေသကြီး": [
                    "မိတ္ထီလာမြို့နယ်", "မန္တလေးမြို့", "ပြင်ဦးလွင်မြို့", "ကျောက်ဆည်မြို့",
                    "ညောင်ဦးမြို့", "ပုဂံမြို့", "မြင်းခြံမြို့", "တံတားဦးမြို့",
                    "ရမည်းသင်းမြို့", "သာစည်မြို့", "ဝမ်းတွင်းမြို့", "မလှိုင်မြို့",
                    "မိုးကုတ်မြို့", "ကျောက်ပန်းတောင်းမြို့"
                ],
                "ရန်ကုန်တိုင်းဒေသကြီး": [
                    "ရန်ကုန်မြို့", "အင်းစိန်မြို့နယ်", "လှိုင်မြို့နယ်", "ကမာရွတ်မြို့နယ်",
                    "စမ်းချောင်းမြို့နယ်", "ဗဟန်းမြို့နယ်", "ဒဂုံမြို့နယ်", "သင်္ဃန်းကျွန်းမြို့နယ်",
                    "မရမ်းကုန်းမြို့နယ်", "တာမွေမြို့နယ်", "လှိုင်သာယာမြို့နယ်", "သန်လျင်မြို့",
                    "တွံတေးမြို့", "မှော်ဘီမြို့", "ထန်းတပင်မြို့"
                ],
                "နေပြည်တော်ကောင်စီနယ်": [
                    "ဇေယျာသီရိမြို့နယ်", "ပုဗ္ဗသီရိမြို့နယ်", "ဥတ္တရသီရိမြို့နယ်", "ဒက္ခိဏသီရိမြို့နယ်",
                    "လယ်ဝေးမြို့", "ပျဉ်းမနားမြို့", "တပ်ကုန်းမြို့", "ဇမ္ဗူသီရိမြို့နယ်"
                ],
                "စစ်ကိုင်းတိုင်းဒေသကြီး": [
                    "မုံရွာမြို့", "စစ်ကိုင်းမြို့", "ရွှေဘိုမြို့", "ကလေးမြို့",
                    "ကသာမြို့", "တမူးမြို့", "မော်လိုက်မြို့", "ခန္တီးမြို့",
                    "ရေဦးမြို့", "ခင်ဦးမြို့", "ဒီပဲယင်းမြို့", "ကန့်ဘလူမြို့"
                ],
                "မကွေးတိုင်းဒေသကြီး": [
                    "မကွေးမြို့", "ပခုက္ကူမြို့", "သရက်မြို့", "မင်းဘူးမြို့",
                    "နတ်မောက်မြို့", "တောင်တွင်းကြီးမြို့", "ရေနံချောင်းမြို့", "ချောက်မြို့",
                    "အောင်လံမြို့", "ဆင်ပေါင်ဝဲမြို့", "ငဖဲမြို့", "စလင်းမြို့"
                ],
                "ပဲခူးတိုင်းဒေသကြီး": [
                    "ပဲခူးမြို့", "ပြည်မြို့", "တောင်ငူမြို့", "သာယာဝတီမြို့",
                    "ညောင်လေးပင်မြို့", "ဖြူးမြို့", "ကျောက်တံခါးမြို့", "ဝေါမြို့",
                    "ပေါင်းတည်မြို့", "ရွှေတောင်မြို့", "လက်ပံတန်းမြို့", "မင်းလှမြို့"
                ],
                "တနင်္သာရီတိုင်းဒေသကြီး": [
                    "ထားဝယ်မြို့", "မြိတ်မြို့", "ကော့သောင်းမြို့", "လောင်းလုံးမြို့",
                    "သရက်ချောင်းမြို့", "ကျွန်းစုမြို့", "ပုလောမြို့", "တနင်္သာရီမြို့"
                ],
                "ဧရာဝတီတိုင်းဒေသကြီး": [
                    "ပုသိမ်မြို့", "ဟင်္သာတမြို့", "မအူပင်မြို့", "မြောင်းမြမြို့",
                    "ဖျာပုံမြို့", "လပွတ္တာမြို့", "ဝါးခယ်မမြို့", "ကျိုက်လတ်မြို့",
                    "ဘိုကလေးမြို့", "မြန်အောင်မြို့", "ကြံခင်းမြို့", "အိမ်မဲမြို့"
                ],
                "ကချင်ပြည်နယ်": [
                    "မြစ်ကြီးနားမြို့", "ဗန်းမော်မြို့", "မိုးညှင်းမြို့", "မိုးကောင်းမြို့",
                    "ဖားကန့်မြို့", "ပူတာအိုမြို့", "ဝိုင်းမော်မြို့", "တနိုင်းမြို့"
                ],
                "ကယားပြည်နယ်": [
                    "လွိုင်ကော်မြို့", "ဒီးမော့ဆိုမြို့", "ဖရူးဆိုမြို့", "ဘောလခဲမြို့",
                    "ရှားတောမြို့", "မယ်စဲ့မြို့"
                ],
                "ကရင်ပြည်နယ်": [
                    "ဘားအံမြို့", "မြဝတီမြို့", "ကော့ကရိတ်မြို့", "ကြာအင်းဆိပ်ကြီးမြို့",
                    "ဖာပွန်မြို့", "လှိုင်းဘွဲမြို့", "သံတောင်ကြီးမြို့"
                ],
                "ချင်းပြည်နယ်": [
                    "ဟားခါးမြို့", "ဖလမ်းမြို့", "တီးတိန်မြို့", "မတူပီမြို့",
                    "မင်းတပ်မြို့", "ကန်ပက်လက်မြို့", "ထန်တလန်မြို့", "တွန်းဇံမြို့"
                ],
                "မွန်ပြည်နယ်": [
                    "မော်လမြိုင်မြို့", "သထုံမြို့", "ရေးမြို့", "ကျိုက်မရောမြို့",
                    "ချောင်းဆုံမြို့", "ပေါင်မြို့", "ဘီးလင်းမြို့", "ကျိုက်ထိုမြို့"
                ],
                "ရခိုင်ပြည်နယ်": [
                    "စစ်တွေမြို့", "ကျောက်ဖြူမြို့", "သံတွဲမြို့", "မြောက်ဦးမြို့",
                    "မောင်တောမြို့", "ဘူးသီးတောင်မြို့", "မင်းပြားမြို့", "ရမ်းဗြဲမြို့",
                    "တောင်ကုတ်မြို့", "အမ်းမြို့", "ဂွမြို့"
                ],
                "ရှမ်းပြည်နယ်": [
                    "တောင်ကြီးမြို့", "လားရှိုးမြို့", "ကျိုင်းတုံမြို့", "မူဆယ်မြို့",
                    "ညောင်ရွှေမြို့", "ကလောမြို့", "အောင်ပန်းမြို့", "ဟိုပုံးမြို့",
                    "နမ့်ဆန်မြို့", "သီပေါမြို့", "ကျောက်မဲမြို့", "တာချီလိတ်မြို့",
                    "လွိုင်လင်မြို့", "ပင်လုံမြို့"
                ]
            };

            const regionSelect = document.getElementById("hospRegionSelect");
            const townshipSelect = document.getElementById("hospTownshipSelect");
            const selectedTownship = townshipSelect ? (townshipSelect.getAttribute("data-selected") || "") : "";

            function updateTownshipOptions(regionVal, preselectVal) {
                if (!townshipSelect) return;
                townshipSelect.innerHTML = '<option value="">🏢 မြို့နယ် / မြို့အားလုံး</option>';

                const towns = regionVal ? (regionTownships[regionVal] || []) : Object.values(regionTownships).flat();
                towns.forEach(function (town) {
                    const opt = document.createElement("option");
                    opt.value = town;
                    opt.textContent = town;
                    if (preselectVal && town === preselectVal) {
                        opt.selected = true;
                    }
                    townshipSelect.appendChild(opt);
                });
            }

            if (regionSelect && townshipSelect) {
                updateTownshipOptions(regionSelect.value, selectedTownship);

                regionSelect.addEventListener("change", function () {
                    updateTownshipOptions(regionSelect.value, "");
                });
            }
        });
    </script>
</body>
</html>