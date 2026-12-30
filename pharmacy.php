<?php
require_once 'config/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$region = isset($_GET['region']) ? trim($_GET['region']) : '';
$township = isset($_GET['township']) ? trim($_GET['township']) : '';
$subCategory = isset($_GET['sub_category']) ? trim($_GET['sub_category']) : 'all';
$openNow = isset($_GET['open_now']) && $_GET['open_now'] === '1';
$is24Hr = isset($_GET['is_24hr']) && $_GET['is_24hr'] === '1';

$regionsList = [
    'မန္တလေးတိုင်းဒေသကြီး',
    'ရန်ကုန်တိုင်းဒေသကြီး',
    'မကွေးတိုင်းဒေသကြီး',
    'မွန်ပြည်နယ်',
    'နေပြည်တော်ကောင်စီနယ်',
    'စစ်ကိုင်းတိုင်းဒေသကြီး',
    'ပဲခူးတိုင်းဒေသကြီး',
    'တနင်္သာရီတိုင်းဒေသကြီး',
    'ဧရာဝတီတိုင်းဒေသကြီး',
    'ကချင်ပြည်နယ်',
    'ကယားပြည်နယ်',
    'ကရင်ပြည်နယ်',
    'ချင်းပြည်နယ်',
    'ရခိုင်ပြည်နယ်',
    'ရှမ်းပြည်နယ်'
];

$regionTownships = [
    'မန္တလေးတိုင်းဒေသကြီး' => ['မိတ္ထီလာမြို့နယ်', 'မန္တလေးမြို့', 'ချမ်းအေးသာစံမြို့နယ်', 'ပြင်ဦးလွင်မြို့', 'ကျောက်ဆည်မြို့', 'ညောင်ဦးမြို့'],
    'ရန်ကုန်တိုင်းဒေသကြီး' => ['ရန်ကုန်မြို့', 'မြောက်ဒဂုံမြို့နယ်', 'သင်္ဃန်းကျွန်းမြို့နယ်', 'လသာမြို့နယ်', 'ဗဟန်းမြို့နယ်', 'လမ်းမတော်မြို့နယ်'],
    'မကွေးတိုင်းဒေသကြီး' => ['မကွေးမြို့', 'ပခုက္ကူမြို့', 'မင်းဘူးမြို့', 'နတ်မောက်မြို့'],
    'မွန်ပြည်နယ်' => ['မော်လမြိုင်မြို့', 'သထုံမြို့', 'ရေးမြို့'],
    'နေပြည်တော်ကောင်စီနယ်' => ['ဇမ္ဗူသီရိမြို့နယ်', 'ဇေယျာသီရိမြို့နယ်', 'ပုဗ္ဗသီရိမြို့နယ်', 'ဥတ္တရသီရိမြို့နယ်', 'ဒက္ခိဏသီရိမြို့နယ်'],
    'စစ်ကိုင်းတိုင်းဒေသကြီး' => ['မုံရွာမြို့', 'စစ်ကိုင်းမြို့', 'ရွှေဘိုမြို့', 'ကလေးမြို့'],
    'ပဲခူးတိုင်းဒေသကြီး' => ['ပဲခူးမြို့', 'ပြည်မြို့', 'တောင်ငူမြို့'],
    'တနင်္သာရီတိုင်းဒေသကြီး' => ['ထားဝယ်မြို့', 'မြိတ်မြို့', 'ကော့သောင်းမြို့'],
    'ဧရာဝတီတိုင်းဒေသကြီး' => ['ပုသိမ်မြို့', 'ဟင်္သာတမြို့', 'မအူပင်မြို့'],
    'ကချင်ပြည်နယ်' => ['မြစ်ကြီးနားမြို့', 'ဗန်းမော်မြို့', 'မိုးညှင်းမြို့'],
    'ကယားပြည်နယ်' => ['လွိုင်ကော်မြို့', 'ဒီးမော့ဆိုမြို့'],
    'ကရင်ပြည်နယ်' => ['ဘားအံမြို့', 'မြဝတီမြို့'],
    'ချင်းပြည်နယ်' => ['ဟားခါးမြို့', 'ဖလမ်းမြို့', 'တီးတိန်မြို့'],
    'ရခိုင်ပြည်နယ်' => ['စစ်တွေမြို့', 'ကျောက်ဖြူမြို့', 'သံတွဲမြို့'],
    'ရှမ်းပြည်နယ်' => ['တောင်ကြီးမြို့', 'လားရှိုးမြို့', 'ကျိုင်းတုံမြို့', 'မူဆယ်မြို့']
];

// Database ထဲရှိ pharmacy မှတ်တမ်းများမှ တိုင်း/မြို့နယ်များကိုလည်း ပေါင်းထည့်ခြင်း
$dbLocRes = $conn->query("SELECT DISTINCT region_my, township_my FROM services WHERE category = 'pharmacy' AND verified = 1");
if ($dbLocRes) {
    while ($locRow = $dbLocRes->fetch_assoc()) {
        $regName = trim((string)($locRow['region_my'] ?? ''));
        $twName = trim((string)($locRow['township_my'] ?? ''));
        if ($regName !== '') {
            if (!in_array($regName, $regionsList, true)) {
                $regionsList[] = $regName;
            }
            if (!isset($regionTownships[$regName])) {
                $regionTownships[$regName] = [];
            }
            if ($twName !== '' && !in_array($twName, $regionTownships[$regName], true)) {
                $regionTownships[$regName][] = $twName;
            }
        }
    }
}

$allTownships = [];
foreach ($regionTownships as $twArr) {
    foreach ($twArr as $twItem) {
        if (!in_array($twItem, $allTownships, true)) {
            $allTownships[] = $twItem;
        }
    }
}
$visibleTownships = ($region !== '' && isset($regionTownships[$region])) ? $regionTownships[$region] : $allTownships;

// Sub-category များအတွက် သက်ဆိုင်ရာ keywords
$subCategoryMap = [
    'အထွေထွေ ဆေးဆိုင်' => ['အထွေထွေ ဆေးဆိုင်', 'အထွေထွေဆေးဆိုင်', 'General Pharmacy', 'General'],
    '၂၄ နာရီ ဆေးဆိုင်'   => ['၂၄ နာရီ ဆေးဆိုင်', '၂၄နာရီဆေးဆိုင်', '၂၄ နာရီ', '24-Hour Pharmacy', '24 Hour', '24 Hours'],
    'ဆေးရုံစွဲဆေးဆိုင်'   => ['ဆေးရုံစွဲဆေးဆိုင်', 'ဆေးရုံဖွဲ့ဆေးဆိုင်', 'Hospital Pharmacy', 'Hospital'],
    'ရပ်ကွက်ဆေးဆိုင်'    => ['ရပ်ကွက်ဆေးဆိုင်', 'ရပ်ကွက် ဆေးဆိုင်', 'Community Pharmacy', 'Community']
];

$sql = "SELECT * FROM services WHERE category = 'pharmacy' AND verified = 1";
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
    if ($subCategory === '၂၄ နာရီ ဆေးဆိုင်') {
        $sql .= " AND (sub_category LIKE ? OR sub_category LIKE ? OR sub_category LIKE ? OR sub_category LIKE ? OR hours_my LIKE ? OR hours_my LIKE ? OR hours_my LIKE ?)";
        $params[] = "%၂၄%";
        $params[] = "%24-Hour%";
        $params[] = "%24 Hour%";
        $params[] = "%24 Hours%";
        $params[] = "%၂၄%";
        $params[] = "%24%";
        $params[] = "%24%";
        $types .= "sssssss";
    } elseif (isset($subCategoryMap[$subCategory])) {
        $kwList = $subCategoryMap[$subCategory];
        $conds = [];
        foreach ($kwList as $kw) {
            $conds[] = "(sub_category LIKE ? OR name_my LIKE ? OR name_en LIKE ?)";
            $likeKw = "%" . $kw . "%";
            $params[] = $likeKw;
            $params[] = $likeKw;
            $params[] = $likeKw;
            $types .= "sss";
        }
        $sql .= " AND (" . implode(" OR ", $conds) . ")";
    } else {
        $sql .= " AND sub_category LIKE ?";
        $params[] = "%" . $subCategory . "%";
        $types .= "s";
    }
}

if ($is24Hr || $openNow) {
    $sql .= " AND (hours_my LIKE ? OR hours_my LIKE ? OR hours_my LIKE ?)";
    $params[] = "%၂၄%";
    $params[] = "%24%";
    $params[] = "%AM%";
    $types .= "sss";
}

$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$pharmacies = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$fallbackSvg = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22220%22><rect width=%22100%25%22 height=%22100%25%22 fill=%22%23DCFCE7%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23166534%22 font-size=%2220%22 font-weight=%22bold%22 font-family=%22sans-serif%22>SwiftAid Pharmacy</text></svg>";
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ဆေးဆိုင် ဝန်ဆောင်မှုများ (Pharmacy Services) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .pharm-hero {
            background: linear-gradient(95deg, rgba(240,247,255,0.97) 0%, rgba(219,236,253,0.86) 52%, rgba(200,226,250,0.65) 100%),
                        url('assets/images/pharmacy-hero.jpg') right center / cover no-repeat;
            border-bottom: 1px solid var(--border-light);
            padding: 26px 0;
        }
        .pharm-hero-inner {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .pharm-hero-badge-circle {
            width: 82px;
            height: 82px;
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
        .pharm-hero-title-en {
            font-size: 40px;
            font-weight: 900;
            color: var(--navy-primary);
            line-height: 1.05;
        }
        .pharm-hero-title-my {
            font-size: 26px;
            font-weight: 800;
            color: var(--red-primary);
            line-height: 1.3;
            margin: 3px 0;
        }
        .pharm-hero-sub {
            font-size: 14px;
            color: #1E293B;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .pharm-trust-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .pharm-trust-pill {
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: var(--navy-primary);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            box-shadow: 0 2px 6px rgba(10,37,64,0.05);
        }
        .pharm-filter-bar {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }
        .pharm-search-input {
            flex: 1.5;
            min-width: 190px;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 0 11px;
            background: #FFFFFF;
        }
        .pharm-search-input input {
            width: 100%;
            border: none;
            outline: none;
            padding: 8px 0;
            font-family: inherit;
            font-size: 13.5px;
        }
        .pharm-mini-select {
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: var(--navy-primary);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
        }
        .pharm-toggle-pill {
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1.5px solid;
            background: #FFFFFF;
            font-family: inherit;
        }
        .pill-open { border-color: #2E8B57; color: #166534; }
        .pill-open.active { background: #2E8B57; color: #FFFFFF; }
        .pill-24h { border-color: #2563EB; color: #1D4ED8; }
        .pill-24h.active { background: #2563EB; color: #FFFFFF; }
        .pharm-subcats-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }
        .pharm-subcat-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.15s ease, border-color 0.15s ease;
        }
        .pharm-subcat-card:hover, .pharm-subcat-card.active {
            transform: translateY(-2px);
            border-color: var(--blue-btn);
        }
        .pharm-subcat-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pharm-subcat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .pharm-subcat-card h3 {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--navy-primary);
            line-height: 1.2;
        }
        .pharm-subcat-card p {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
        }
        .pharm-workspace {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 18px;
            align-items: start;
        }
        .pharm-list-panel {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 16px;
            box-shadow: var(--shadow-sm);
        }
        .pharm-list-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }
        .pharm-horizontal-card {
            display: grid;
            grid-template-columns: 165px 1fr auto;
            gap: 14px;
            align-items: center;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 10px;
            margin-bottom: 12px;
            background: #FFFFFF;
            box-shadow: 0 2px 6px rgba(10,37,64,0.04);
        }
        .pharm-horizontal-card:last-child {
            margin-bottom: 0;
        }
        .pharm-thumb-wrap {
            position: relative;
            height: 112px;
            border-radius: 8px;
            overflow: hidden;
            background: #E2E8F0;
        }
        .pharm-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .pharm-info h3 {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--navy-primary);
            margin-bottom: 4px;
        }
        .pharm-right-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            min-width: 175px;
        }
        .pharm-perks {
            list-style: none;
            font-size: 12px;
            font-weight: 700;
            color: #1E293B;
            text-align: left;
        }
        .pharm-perks li::before {
            content: "✓ ";
            color: var(--green-check);
            font-weight: 900;
        }
        .pharm-card-btns {
            display: flex;
            gap: 6px;
        }
        .pharm-card-btns .btn {
            padding: 6px 11px;
            font-size: 12px;
            border-radius: 8px;
        }
        .pharm-side-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .pharm-map-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .pharm-map-head {
            background: var(--navy-primary);
            color: #FFFFFF;
            padding: 11px 15px;
            font-size: 15px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #pharmacyLeafletMap {
            height: 235px;
            width: 100%;
            z-index: 1;
        }
        .pharm-info-grid-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 14px;
            box-shadow: var(--shadow-sm);
        }
        .pharm-info-grid-head {
            font-size: 15px;
            font-weight: 800;
            color: var(--navy-primary);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .pharm-6-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 9px;
        }
        .pharm-6-tile {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 10px 8px;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            color: var(--navy-primary);
        }
        .pharm-6-tile span {
            display: block;
            font-size: 20px;
            margin-bottom: 4px;
        }
        @media (max-width: 1050px) {
            .pharm-subcats-4 { grid-template-columns: repeat(2, 1fr); }
            .pharm-workspace { grid-template-columns: 1fr; }
        }
        @media (max-width: 720px) {
            .pharm-horizontal-card { grid-template-columns: 1fr; }
            .pharm-right-col { align-items: stretch; }
            .pharm-subcats-4 { grid-template-columns: 1fr; }
            .pharm-6-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="pharm-hero">
        <div class="container pharm-hero-inner">
            <div class="pharm-hero-badge-circle">💊</div>
            <div>
                <h1 class="pharm-hero-title-en">Pharmacy Services</h1>
                <h2 class="pharm-hero-title-my">ဆေးဆိုင်ဝန်ဆောင်မှုများ</h2>
                <p class="pharm-hero-sub">ဆေးဆိုင်များကို အလွယ်တကူ ရှာဖွေနိုင်ပါသည်။</p>
                <div class="pharm-trust-pills">
                    <span class="pharm-trust-pill">🛡️ Trusted Data</span>
                    <span class="pharm-trust-pill">🕒 24/7 Access</span>
                    <span class="pharm-trust-pill">📍 Nationwide Coverage</span>
                </div>
            </div>
        </div>
    </section>

    <main class="container main-content">

        <form action="pharmacy.php" method="GET" class="pharm-filter-bar" id="pharmFilterForm">
            <div class="pharm-search-input">
                <span>🔍</span>
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="ဆေးဆိုင်အမည် သို့မဟုတ် လိပ်စာ ရှာရန်...">
            </div>

            <select name="region" id="pharmRegionSelect" class="pharm-mini-select">
                <option value="">📍 တိုင်း/ပြည်နယ်အားလုံး</option>
                <?php foreach ($regionsList as $reg): ?>
                    <option value="<?= htmlspecialchars($reg) ?>" <?= $region === $reg ? 'selected' : '' ?>>
                        <?= htmlspecialchars($reg) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="township" id="pharmTownshipSelect" class="pharm-mini-select" data-selected="<?= htmlspecialchars($township) ?>">
                <option value="">🏢 မြို့နယ်အားလုံး</option>
                <?php foreach ($visibleTownships as $tw): ?>
                    <option value="<?= htmlspecialchars($tw) ?>" <?= $township === $tw ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tw) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="sub_category" class="pharm-mini-select">
                <option value="all">⊞ အမျိုးအစားအားလုံး</option>
                <option value="အထွေထွေ ဆေးဆိုင်" <?= $subCategory === 'အထွေထွေ ဆေးဆိုင်' ? 'selected' : '' ?>>အထွေထွေ ဆေးဆိုင်</option>
                <option value="၂၄ နာရီ ဆေးဆိုင်" <?= $subCategory === '၂၄ နာရီ ဆေးဆိုင်' ? 'selected' : '' ?>>၂၄ နာရီ ဆေးဆိုင်</option>
                <option value="ဆေးရုံစွဲဆေးဆိုင်" <?= $subCategory === 'ဆေးရုံစွဲဆေးဆိုင်' ? 'selected' : '' ?>>ဆေးရုံစွဲဆေးဆိုင်</option>
                <option value="ရပ်ကွက်ဆေးဆိုင်" <?= $subCategory === 'ရပ်ကွက်ဆေးဆိုင်' ? 'selected' : '' ?>>ရပ်ကွက်ဆေးဆိုင်</option>
            </select>

            <input type="hidden" name="open_now" id="openNowInput" value="<?= $openNow ? '1' : '0' ?>">
            <input type="hidden" name="is_24hr" id="is24HrInput" value="<?= $is24Hr ? '1' : '0' ?>">

            <button type="button" id="openNowBtn" class="pharm-toggle-pill pill-open <?= $openNow ? 'active' : '' ?>">🕒 Open Now</button>
            <button type="button" id="is24HrBtn" class="pharm-toggle-pill pill-24h <?= $is24Hr ? 'active' : '' ?>">☀️ 24 Hours</button>
            <button type="submit" class="btn btn-red" style="border-radius:8px; padding:8px 18px;">🔍 Search</button>
        </form>

        <section class="pharm-subcats-4">
            <a href="pharmacy.php?sub_category=<?= urlencode('အထွေထွေ ဆေးဆိုင်') ?>" class="pharm-subcat-card <?= $subCategory === 'အထွေထွေ ဆေးဆိုင်' ? 'active' : '' ?>">
                <div class="pharm-subcat-left">
                    <span class="pharm-subcat-icon" style="background:#EFF6FF; color:#1D4ED8;">💊</span>
                    <div>
                        <h3>General Pharmacy</h3>
                        <p>အထွေထွေ ဆေးဆိုင်များ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="pharmacy.php?sub_category=<?= urlencode('၂၄ နာရီ ဆေးဆိုင်') ?>&is_24hr=1" class="pharm-subcat-card <?= ($subCategory === '၂၄ နာရီ ဆေးဆိုင်' || $is24Hr) ? 'active' : '' ?>">
                <div class="pharm-subcat-left">
                    <span class="pharm-subcat-icon" style="background:#FEF2F2; color:#DC2626;">🕒</span>
                    <div>
                        <h3>24-Hour Pharmacy</h3>
                        <p>၂၄ နာရီ ဆေးဆိုင်များ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="pharmacy.php?sub_category=<?= urlencode('ဆေးရုံစွဲဆေးဆိုင်') ?>" class="pharm-subcat-card <?= $subCategory === 'ဆေးရုံစွဲဆေးဆိုင်' ? 'active' : '' ?>">
                <div class="pharm-subcat-left">
                    <span class="pharm-subcat-icon" style="background:#F0FDF4; color:#16A34A;">🏥</span>
                    <div>
                        <h3>Hospital Pharmacy</h3>
                        <p>ဆေးရုံစွဲဆေးဆိုင်များ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="pharmacy.php?sub_category=<?= urlencode('ရပ်ကွက်ဆေးဆိုင်') ?>" class="pharm-subcat-card <?= $subCategory === 'ရပ်ကွက်ဆေးဆိုင်' ? 'active' : '' ?>">
                <div class="pharm-subcat-left">
                    <span class="pharm-subcat-icon" style="background:#FFFBEB; color:#D97706;">👥</span>
                    <div>
                        <h3>Community Pharmacy</h3>
                        <p>ရပ်ကွက်ဆေးဆိုင်များ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>
        </section>

        <section class="pharm-workspace">
            <div class="pharm-list-panel">
                <div class="pharm-list-header">
                    <h2 style="font-size:17px; font-weight:800; color:var(--navy-primary);">
                        📍 အနီးနား ဆေးဆိုင်များ (<?= count($pharmacies) ?> Results)
                    </h2>
                    <a href="pharmacy.php" class="view-all-link">အားလုံးကြည့်ရန် ›</a>
                </div>

                <?php if (empty($pharmacies)): ?>
                    <div style="padding:28px; text-align:center; background:#F8FAFC; border-radius:10px; border:1px dashed #CBD5E1;">
                        <p style="font-weight:700; color:var(--navy-primary); margin-bottom:10px;">ကိုက်ညီသော ဆေးဆိုင် မတွေ့ရှိပါ</p>
                        <a href="pharmacy.php" class="btn btn-blue">↻ ပြန်လည် ရှာဖွေရန်</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($pharmacies as $p): ?>
                        <?php
                        $perks = !empty($p['services_offered'])
                            ? array_filter(array_map('trim', explode('|', $p['services_offered'])))
                            : ['ဆေးဝါးရရှိနိုင်မှု'];
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$p['phone']);
                        ?>
                        <article class="pharm-horizontal-card">
                            <div class="pharm-thumb-wrap">
                                <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name_my']) ?>" onerror="this.onerror=null; this.src='<?= $fallbackSvg ?>';">
                                <?php if (!empty($p['verified'])): ?>
                                    <span class="verified-badge">✓ အတည်ပြုပြီး</span>
                                <?php endif; ?>
                            </div>

                            <div class="pharm-info">
                                <h3><?= htmlspecialchars($p['name_my']) ?> <small style="font-size:12px; color:#475569;">(<?= htmlspecialchars($p['name_en']) ?>)</small></h3>
                                <p class="meta-line"><span>📍</span><span><?= htmlspecialchars($p['township_my']) ?>၊ <?= htmlspecialchars($p['region_my']) ?> • <?= htmlspecialchars($p['address_my']) ?></span></p>
                                <p class="meta-line"><span>🕒</span><span><?= htmlspecialchars($p['hours_my']) ?></span></p>
                                <p class="meta-line"><span>📞</span><span><?= htmlspecialchars($p['phone']) ?></span></p>
                            </div>

                            <div class="pharm-right-col">
                                <ul class="pharm-perks">
                                    <?php foreach (array_slice($perks, 0, 3) as $pk): ?>
                                        <li><?= htmlspecialchars($pk) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <div class="pharm-card-btns">
                                    <a href="service-detail.php?db_id=<?= (int)$p['id'] ?>" class="btn btn-white-outline" style="color:#0D47A1; border-color:#93C5FD;">👁 View Details</a>
                                    <?php if ($cleanPhone !== ''): ?>
                                        <a href="tel:<?= htmlspecialchars($cleanPhone) ?>" class="btn btn-red">📞 Call Now</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="pharm-side-stack">
                <div class="pharm-map-box">
                    <div class="pharm-map-head">
                        <span>📍</span>
                        <span>Pharmacy Locations (Map View)</span>
                    </div>
                    <div id="pharmacyLeafletMap"></div>
                </div>

                <div class="pharm-info-grid-box">
                    <div class="pharm-info-grid-head">
                        <span>ℹ️</span>
                        <span>Pharmacy Services</span>
                    </div>
                    <div class="pharm-6-grid">
                        <div class="pharm-6-tile"><span>💊</span>ဆေးဝါးရရှိနိုင်မှု</div>
                        <div class="pharm-6-tile"><span>🕒</span>၂၄ နာရီ ဝန်ဆောင်မှု</div>
                        <div class="pharm-6-tile"><span>🌡️</span>အခြေခံ ကျန်းမာရေးပစ္စည်း</div>
                        <div class="pharm-6-tile"><span>💬</span>ဆေးဆိုင် ဆက်သွယ်ရန်</div>
                        <div class="pharm-6-tile"><span>📍</span>တည်နေရာနှင့် လမ်းညွှန်</div>
                        <div class="pharm-6-tile"><span>🛡️</span>လိုင်စင်ရ ဆေးဆိုင်</div>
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
            const regionTownships = <?= json_encode($regionTownships, JSON_UNESCAPED_UNICODE) ?>;
            const allTownships = <?= json_encode($allTownships, JSON_UNESCAPED_UNICODE) ?>;
            const regionSelect = document.getElementById("pharmRegionSelect");
            const townshipSelect = document.getElementById("pharmTownshipSelect");
            const selectedTownship = townshipSelect ? (townshipSelect.getAttribute("data-selected") || "") : "";

            function syncTownships(regionVal, preselectVal) {
                if (!townshipSelect) return;
                townshipSelect.innerHTML = '<option value="">🏢 မြို့နယ်အားလုံး</option>';
                const list = (regionVal && regionTownships[regionVal]) ? regionTownships[regionVal] : allTownships;
                list.forEach(function (tw) {
                    const opt = document.createElement("option");
                    opt.value = tw;
                    opt.textContent = tw;
                    if (preselectVal && tw === preselectVal) {
                        opt.selected = true;
                    }
                    townshipSelect.appendChild(opt);
                });
            }

            if (regionSelect && townshipSelect) {
                syncTownships(regionSelect.value, selectedTownship);
                regionSelect.addEventListener("change", function () {
                    syncTownships(regionSelect.value, "");
                });
            }

            const openNowBtn = document.getElementById("openNowBtn");
            const is24HrBtn = document.getElementById("is24HrBtn");
            const openNowInput = document.getElementById("openNowInput");
            const is24HrInput = document.getElementById("is24HrInput");
            const filterForm = document.getElementById("pharmFilterForm");

            if (openNowBtn && openNowInput && filterForm) {
                openNowBtn.addEventListener("click", function () {
                    openNowInput.value = openNowInput.value === "1" ? "0" : "1";
                    filterForm.submit();
                });
            }

            if (is24HrBtn && is24HrInput && filterForm) {
                is24HrBtn.addEventListener("click", function () {
                    is24HrInput.value = is24HrInput.value === "1" ? "0" : "1";
                    filterForm.submit();
                });
            }

            const mapEl = document.getElementById("pharmacyLeafletMap");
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
                }, $pharmacies))), JSON_UNESCAPED_UNICODE) ?>;

                const startLat = points.length ? points[0].lat : 20.8778;
                const startLng = points.length ? points[0].lng : 95.8583;
                const map = L.map("pharmacyLeafletMap").setView([startLat, startLng], points.length > 1 ? 6 : 13);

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