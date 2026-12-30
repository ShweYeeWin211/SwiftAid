<?php
require_once 'config/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$region = isset($_GET['region']) ? trim($_GET['region']) : '';
$township = isset($_GET['township']) ? trim($_GET['township']) : '';
$subCategory = isset($_GET['sub_category']) ? trim($_GET['sub_category']) : 'all';
$open24 = isset($_GET['open_24']) && $_GET['open_24'] === '1';

$regionsList = [
    'မန္တလေးတိုင်းဒေသကြီး',
    'ရန်ကုန်တိုင်းဒေသကြီး',
    'နေပြည်တော်ကောင်စီနယ်',
    'မကွေးတိုင်းဒေသကြီး',
    'စစ်ကိုင်းတိုင်းဒေသကြီး',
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

$townshipsList = [
    'မိတ္ထီလာမြို့နယ်',
    'ပြင်ဦးလွင်မြို့',
    'ကျောက်ဆည်မြို့',
    'ညောင်ဦးမြို့',
    'သာစည်မြို့',
    'ချမ်းအေးသာစံမြို့နယ်',
    'ပန်းဘဲတန်းမြို့နယ်',
    'အင်းစိန်မြို့နယ်',
    'သင်္ဃန်းကျွန်းမြို့နယ်',
    'လှိုင်သာယာမြို့နယ်',
    'ဇမ္ဗူသီရိမြို့နယ်',
    'မကွေးမြို့',
    'ပခုက္ကူမြို့',
    'ရေနံချောင်းမြို့',
    'မုံရွာမြို့',
    'စစ်ကိုင်းမြို့',
    'ပဲခူးမြို့',
    'ပြည်မြို့',
    'ထားဝယ်မြို့',
    'ပုသိမ်မြို့',
    'မြစ်ကြီးနားမြို့',
    'လွိုင်ကော်မြို့',
    'ဘားအံမြို့',
    'မော်လမြိုင်မြို့',
    'တောင်ကြီးမြို့'
];

$sql = "SELECT * FROM services WHERE category = 'police' AND verified = 1";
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

if ($open24) {
    $sql .= " AND (hours_my LIKE ? OR hours_en LIKE ?)";
    $params[] = "%၂၄ နာရီ%";
    $params[] = "%24%";
    $types .= "ss";
}

$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$stations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$fallbackSvg = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22220%22><rect width=%22100%25%22 height=%22100%25%22 fill=%22%23DBEAFE%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%231E40AF%22 font-size=%2220%22 font-weight=%22bold%22 font-family=%22sans-serif%22>SwiftAid Police</text></svg>";
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ရဲတပ်ဖွဲ့ ဝန်ဆောင်မှုများ (Police Services) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .pol-hero {
            background: linear-gradient(95deg, rgba(240,247,255,0.97) 0%, rgba(214,232,252,0.88) 55%, rgba(191,219,254,0.72) 100%),
                        url('assets/images/police-hero.jpg') right center / cover no-repeat;
            border-bottom: 1px solid var(--border-light);
            padding: 32px 0;
        }
        .pol-hero-inner {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .pol-hero-shield {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: #0D47A1;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(13, 71, 161, 0.25);
        }
        .pol-hero-title-en {
            font-size: 40px;
            font-weight: 900;
            color: var(--navy-primary);
            line-height: 1.15;
            margin-bottom: 6px;
        }
        .pol-hero-title-my {
            font-size: 27px;
            font-weight: 800;
            color: var(--red-primary);
            line-height: 1.5;
            margin: 0 0 8px;
        }
        .pol-hero-sub {
            font-size: 14.5px;
            line-height: 1.8;
            color: #1E293B;
            font-weight: 600;
            margin-bottom: 14px;
        }
        .pol-trust-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .pol-trust-pill {
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: var(--navy-primary);
            font-size: 13px;
            line-height: 1.6;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
            box-shadow: 0 2px 6px rgba(10,37,64,0.05);
        }

        .pol-filter-bar {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }
        .pol-search-input {
            flex: 1.5;
            min-width: 210px;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 0 12px;
            background: #FFFFFF;
        }
        .pol-search-input input {
            width: 100%;
            border: none;
            outline: none;
            padding: 9px 0;
            line-height: 1.6;
            font-family: inherit;
            font-size: 13.5px;
        }
        .pol-mini-select {
            padding: 9px 12px;
            line-height: 1.6;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: var(--navy-primary);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
        }
        .pol-24h-btn {
            padding: 8px 15px;
            line-height: 1.6;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1.5px solid #2563EB;
            background: #FFFFFF;
            color: #1D4ED8;
            font-family: inherit;
        }
        .pol-24h-btn.active {
            background: #2563EB;
            color: #FFFFFF;
        }

        .pol-subcats-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .pol-subcat-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 14px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.15s ease, border-color 0.15s ease;
        }
        .pol-subcat-card:hover, .pol-subcat-card.active {
            transform: translateY(-2px);
            border-color: var(--blue-btn);
        }
        .pol-subcat-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }
        .pol-subcat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #0D47A1;
            background: #EFF6FF;
            flex-shrink: 0;
        }
        .pol-subcat-card h3 {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--navy-primary);
            line-height: 1.4;
            margin-bottom: 2px;
        }
        .pol-subcat-card p {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .pol-workspace {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 18px;
            align-items: start;
        }
        .pol-list-panel {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--shadow-sm);
        }
        .pol-list-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }
        .pol-horizontal-card {
            display: grid;
            grid-template-columns: 170px 1fr auto;
            gap: 16px;
            align-items: center;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 14px;
            background: #FFFFFF;
            box-shadow: 0 2px 6px rgba(10,37,64,0.04);
        }
        .pol-horizontal-card:last-child {
            margin-bottom: 0;
        }
        .pol-thumb-wrap {
            position: relative;
            height: 118px;
            border-radius: 8px;
            overflow: hidden;
            background: #E2E8F0;
        }
        .pol-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .status-open-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #2E8B57;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
        }
        .status-muted-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #64748B;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
        }
        .pol-info h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--navy-primary);
            line-height: 1.5;
            margin-bottom: 6px;
        }
        .pol-info .meta-line {
            line-height: 1.75;
            margin-bottom: 4px;
        }
        .pol-right-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            min-width: 185px;
        }
        .pol-perks {
            list-style: none;
            font-size: 12.5px;
            line-height: 1.8;
            font-weight: 700;
            color: #1E293B;
            text-align: left;
            width: 100%;
        }
        .pol-perks li::before {
            content: "✓ ";
            color: var(--green-check);
            font-weight: 900;
        }
        .pol-card-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .pol-card-btns .btn {
            padding: 7px 12px;
            font-size: 12px;
            line-height: 1.5;
            border-radius: 8px;
        }

        .pol-side-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .pol-map-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .pol-map-head {
            background: var(--navy-primary);
            color: #FFFFFF;
            padding: 12px 16px;
            font-size: 15px;
            line-height: 1.5;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #policeLeafletMap {
            height: 245px;
            width: 100%;
            z-index: 1;
        }
        .pol-info-grid-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 16px;
            box-shadow: var(--shadow-sm);
        }
        .pol-info-grid-head {
            font-size: 15px;
            line-height: 1.5;
            font-weight: 800;
            color: var(--navy-primary);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .pol-6-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .pol-6-tile {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px 8px;
            text-align: center;
            font-size: 12.5px;
            line-height: 1.65;
            font-weight: 700;
            color: var(--navy-primary);
        }
        .pol-6-tile span {
            display: block;
            font-size: 20px;
            margin-bottom: 4px;
        }

        @media (max-width: 1050px) {
            .pol-subcats-4 { grid-template-columns: repeat(2, 1fr); }
            .pol-workspace { grid-template-columns: 1fr; }
        }
        @media (max-width: 720px) {
            .pol-horizontal-card { grid-template-columns: 1fr; }
            .pol-right-col { align-items: stretch; }
            .pol-subcats-4 { grid-template-columns: 1fr; }
            .pol-6-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="pol-hero">
        <div class="container pol-hero-inner">
            <div class="pol-hero-shield">🛡️</div>
            <div>
                <h1 class="pol-hero-title-en">Police Services</h1>
                <h2 class="pol-hero-title-my">ရဲတပ်ဖွဲ့ဝန်ဆောင်မှုများ</h2>
                <p class="pol-hero-sub">အရေးပေါ်အခြေအနေများတွင် ရဲတပ်ဖွဲ့ကို အလွယ်တကူ ဆက်သွယ်နိုင်ပါသည်။</p>
                <div class="pol-trust-pills">
                    <span class="pol-trust-pill">🛡️ ယုံကြည်စိတ်ချရသော ဒေတာ</span>
                    <span class="pol-trust-pill">📍 တစ်နိုင်ငံလုံး လွှမ်းခြုံမှု</span>
                    <span class="pol-trust-pill">🕒 ၂၄/၇ အကူအညီ</span>
                </div>
            </div>
        </div>
    </section>

    <main class="container main-content">

        <form action="police.php" method="GET" class="pol-filter-bar" id="polFilterForm">
            <div class="pol-search-input">
                <span>🔍</span>
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="ရဲစခန်းအမည် သို့မဟုတ် လိပ်စာ ရှာရန်...">
            </div>

            <select name="region" id="polRegionSelect" class="pol-mini-select">
                <option value="">📍 တိုင်း/ပြည်နယ်အားလုံး</option>
                <?php foreach ($regionsList as $reg): ?>
                    <option value="<?= htmlspecialchars($reg) ?>" <?= $region ===$reg ? 'selected' : '' ?>>
                        <?= htmlspecialchars($reg) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="township" id="polTownshipSelect" class="pol-mini-select" data-selected="<?= htmlspecialchars($township) ?>">
                <option value="">🏢 မြို့နယ်အားလုံး</option>
                <?php foreach ($townshipsList as$tw): ?>
                    <option value="<?= htmlspecialchars($tw) ?>" <?= $township ===$tw ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tw) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="sub_category" class="pol-mini-select">
                <option value="all">🛡️ စခန်းအမျိုးအစားအားလုံး</option>
                <option value="ရဲစခန်းများ" <?= $subCategory === 'ရဲစခန်းများ' ? 'selected' : '' ?>>ရဲစခန်းများ</option>
                <option value="ယာဉ်ထိန်းရဲ" <?= $subCategory === 'ယာဉ်ထိန်းရဲ' ? 'selected' : '' ?>>ယာဉ်ထိန်းရဲ</option>
                <option value="အထူးရဲ" <?= $subCategory === 'အထူးရဲ' ? 'selected' : '' ?>>အထူးရဲ</option>
                <option value="ရဲတပ်ဖွဲ့ဌာနများ" <?= $subCategory === 'ရဲတပ်ဖွဲ့ဌာနများ' ? 'selected' : '' ?>>ရဲတပ်ဖွဲ့ဌာနများ</option>
            </select>

            <input type="hidden" name="open_24" id="open24Input" value="<?= $open24 ? '1' : '0' ?>">
            <button type="button" id="open24Btn" class="pol-24h-btn <?= $open24 ? 'active' : '' ?>">🕒 ၂၄ နာရီ ဖွင့်</button>
            <button type="submit" class="btn btn-red" style="border-radius:8px; padding:9px 18px;">🔍 ရှာရန်</button>
        </form>

        <section class="pol-subcats-4">
            <a href="police.php?sub_category=<?= urlencode('ရဲစခန်းများ') ?>" class="pol-subcat-card <?= $subCategory === 'ရဲစခန်းများ' ? 'active' : '' ?>">
                <div class="pol-subcat-left">
                    <span class="pol-subcat-icon">👮</span>
                    <div>
                        <h3>Police Stations</h3>
                        <p>ရဲစခန်းများ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="police.php?sub_category=<?= urlencode('ယာဉ်ထိန်းရဲ') ?>" class="pol-subcat-card <?= $subCategory === 'ယာဉ်ထိန်းရဲ' ? 'active' : '' ?>">
                <div class="pol-subcat-left">
                    <span class="pol-subcat-icon">🚓</span>
                    <div>
                        <h3>Traffic Police</h3>
                        <p>ယာဉ်ထိန်းရဲ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="police.php?sub_category=<?= urlencode('အထူးရဲ') ?>" class="pol-subcat-card <?= $subCategory === 'အထူးရဲ' ? 'active' : '' ?>">
                <div class="pol-subcat-left">
                    <span class="pol-subcat-icon">🛡️</span>
                    <div>
                        <h3>Special Police</h3>
                        <p>အထူးရဲ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="police.php?sub_category=<?= urlencode('ရဲတပ်ဖွဲ့ဌာနများ') ?>" class="pol-subcat-card <?= $subCategory === 'ရဲတပ်ဖွဲ့ဌာနများ' ? 'active' : '' ?>">
                <div class="pol-subcat-left">
                    <span class="pol-subcat-icon">👥</span>
                    <div>
                        <h3>Police Force</h3>
                        <p>ရဲတပ်ဖွဲ့ဌာနများ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>
        </section>

        <section class="pol-workspace">
            <div class="pol-list-panel">
                <div class="pol-list-header">
                    <h2 style="font-size:17.5px; line-height:1.6; font-weight:800; color:var(--navy-primary);">
                        📍 အနီးနား ရဲစခန်းများ (<?= count($stations) ?> ခု)
                    </h2>
                    <a href="police.php" class="view-all-link">အားလုံးကြည့်ရန် ›</a>
                </div>

                <?php if (empty($stations)): ?>
                    <div style="padding:28px; text-align:center; background:#F8FAFC; border-radius:10px; border:1px dashed #CBD5E1;">
                        <p style="font-weight:700; color:var(--navy-primary); margin-bottom:12px;">ကိုက်ညီသော ရဲစခန်း မတွေ့ရှိပါ</p>
                        <a href="police.php" class="btn btn-blue">↻ ပြန်လည် ရှာဖွေရန်</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($stations as$st): ?>
                        <?php
                        $perks = !empty($st['services_offered'])
                            ? array_filter(array_map('trim', explode('|', $st['services_offered'])))
                            : ['ဥပဒေစိုးမိုးရေး', 'ပြည်သူ့အကူအညီ'];
                        $is24 = (strpos($st['hours_my'], '၂၄') !== false);
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$st['phone']);
                        ?>
                        <article class="pol-horizontal-card">
                            <div class="pol-thumb-wrap">
                                <img src="<?= htmlspecialchars($st['image']) ?>" alt="<?= htmlspecialchars($st['name_my']) ?>" onerror="this.onerror=null; this.src='<?= $fallbackSvg ?>';">
                                <?php if ($is24): ?>
                                    <span class="status-open-badge">• ၂၄ နာရီ ဖွင့်</span>
                                <?php else: ?>
                                    <span class="status-muted-badge">• စခန်း</span>
                                <?php endif; ?>
                            </div>

                            <div class="pol-info">
                                <h3><?= htmlspecialchars($st['name_my']) ?> <small style="font-size:12px; color:#475569;">(<?= htmlspecialchars($st['name_en']) ?>)</small></h3>
                                <p class="meta-line"><span>📍</span><span><?= htmlspecialchars($st['township_my']) ?>၊ <?= htmlspecialchars($st['region_my']) ?> • <?= htmlspecialchars($st['address_my']) ?></span></p>
                                <p class="meta-line"><span>📞</span><span><?= htmlspecialchars($st['phone']) ?></span></p>
                                <p class="meta-line"><span>🕒</span><span><?= htmlspecialchars($st['hours_my']) ?></span></p>
                            </div>

                            <div class="pol-right-col">
                                <ul class="pol-perks">
                                    <?php foreach (array_slice($perks, 0, 3) as$pk): ?>
                                        <li><?= htmlspecialchars($pk) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <div class="pol-card-btns">
                                    <a href="service-detail.php?db_id=<?= (int)$st['id'] ?>" class="btn btn-white-outline" style="color:#0D47A1; border-color:#93C5FD;">👁 အသေးစိတ်</a>
                                    <a href="tel:<?= htmlspecialchars($cleanPhone ?: '199') ?>" class="btn btn-red">📞 ဖုန်းခေါ် <?= htmlspecialchars($st['phone']) ?></a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="pol-side-stack">
                <div class="pol-map-box">
                    <div class="pol-map-head">
                        <span>📍</span>
                        <span>ရဲစခန်း တည်နေရာ မြေပုံ (Map View)</span>
                    </div>
                    <div id="policeLeafletMap"></div>
                </div>

                <div class="pol-info-grid-box">
                    <div class="pol-info-grid-head">
                        <span>ℹ️</span>
                        <span>ရဲတပ်ဖွဲ့ ဝန်ဆောင်မှုများ</span>
                    </div>
                    <div class="pol-6-grid">
                        <div class="pol-6-tile"><span>📄</span>မှုခင်းတိုင်ကြားမှု</div>
                        <div class="pol-6-tile"><span>🚓</span>ယာဉ်ထိန်းအကူအညီ</div>
                        <div class="pol-6-tile"><span>🛡️</span>အရေးပေါ်အကူအညီ</div>
                        <div class="pol-6-tile"><span>🔍</span>ပျောက်ဆုံး/တွေ့ရှိ</div>
                        <div class="pol-6-tile"><span>⚖️</span>လုံခြုံရေးအကြံပြုချက်</div>
                        <div class="pol-6-tile"><span>📍</span>အနီးဆုံးစခန်း</div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/search.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const open24Btn = document.getElementById("open24Btn");
            const open24Input = document.getElementById("open24Input");
            const filterForm = document.getElementById("polFilterForm");

            if (open24Btn && open24Input && filterForm) {
                open24Btn.addEventListener("click", function () {
                    open24Input.value = open24Input.value === "1" ? "0" : "1";
                    filterForm.submit();
                });
            }

            const polRegionTownships = {
                "မန္တလေးတိုင်းဒေသကြီး": ["မိတ္ထီလာမြို့နယ်", "ပြင်ဦးလွင်မြို့", "ကျောက်ဆည်မြို့", "ညောင်ဦးမြို့", "သာစည်မြို့", "ချမ်းအေးသာစံမြို့နယ်"],
                "ရန်ကုန်တိုင်းဒေသကြီး": ["ပန်းဘဲတန်းမြို့နယ်", "အင်းစိန်မြို့နယ်", "သင်္ဃန်းကျွန်းမြို့နယ်", "လှိုင်သာယာမြို့နယ်"],
                "နေပြည်တော်ကောင်စီနယ်": ["ဇမ္ဗူသီရိမြို့နယ်"],
                "မကွေးတိုင်းဒေသကြီး": ["မကွေးမြို့", "ပခုက္ကူမြို့", "ရေနံချောင်းမြို့"],
                "စစ်ကိုင်းတိုင်းဒေသကြီး": ["မုံရွာမြို့", "စစ်ကိုင်းမြို့"],
                "ပဲခူးတိုင်းဒေသကြီး": ["ပဲခူးမြို့", "ပြည်မြို့"],
                "တနင်္သာရီတိုင်းဒေသကြီး": ["ထားဝယ်မြို့"],
                "ဧရာဝတီတိုင်းဒေသကြီး": ["ပုသိမ်မြို့"],
                "ကချင်ပြည်နယ်": ["မြစ်ကြီးနားမြို့"],
                "ကယားပြည်နယ်": ["လွိုင်ကော်မြို့"],
                "ကရင်ပြည်နယ်": ["ဘားအံမြို့"],
                "မွန်ပြည်နယ်": ["မော်လမြိုင်မြို့"],
                "ရှမ်းပြည်နယ်": ["တောင်ကြီးမြို့"]
            };

            const polRegionSelect = document.getElementById("polRegionSelect");
            const polTownshipSelect = document.getElementById("polTownshipSelect");
            const selectedPolTownship = polTownshipSelect ? (polTownshipSelect.getAttribute("data-selected") || "") : "";

            function syncPolTownships(regionVal, preselectVal) {
                if (!polTownshipSelect) return;
                polTownshipSelect.innerHTML = '<option value="">🏢 မြို့နယ်အားလုံး</option>';
                const list = regionVal ? (polRegionTownships[regionVal] || []) : Object.values(polRegionTownships).flat();
                list.forEach(function (tw) {
                    const opt = document.createElement("option");
                    opt.value = tw;
                    opt.textContent = tw;
                    if (preselectVal && tw === preselectVal) {
                        opt.selected = true;
                    }
                    polTownshipSelect.appendChild(opt);
                });
            }

            if (polRegionSelect && polTownshipSelect) {
                syncPolTownships(polRegionSelect.value, selectedPolTownship);
                polRegionSelect.addEventListener("change", function () {
                    syncPolTownships(polRegionSelect.value, "");
                });
            }

            const mapEl = document.getElementById("policeLeafletMap");
            if (mapEl && typeof L !== "undefined") {
                const points = <?= json_encode(array_values(array_filter(array_map(function ($item) {
                    if ($item["lat"] === null || $item["lng"] === null) return null;
                    return [
                        "name" => $item["name_my"],
                        "township" => $item["township_my"],
                        "phone" => $item["phone"],
                        "lat" => (float)$item["lat"],
                        "lng" => (float)$item["lng"]
                    ];
                }, $stations))), JSON_UNESCAPED_UNICODE) ?>;

                const startLat = points.length ? points[0].lat : 20.8778;
                const startLng = points.length ? points[0].lng : 95.8583;
                const map = L.map("policeLeafletMap").setView([startLat, startLng], points.length > 1 ? 6 : 13);

                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    attribution: "© OpenStreetMap"
                }).addTo(map);

                points.forEach(function (pt) {
                    L.marker([pt.lat, pt.lng])
                        .addTo(map)
                        .bindPopup("<strong>" + pt.name + "</strong><br>" + pt.township + "<br>📞 " + pt.phone);
                });
            }
        });
    </script>
</body>
</html>