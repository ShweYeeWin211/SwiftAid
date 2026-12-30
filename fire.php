<?php
require_once 'config/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$region = isset($_GET['region']) ? trim($_GET['region']) : '';
$township = isset($_GET['township']) ? trim($_GET['township']) : '';
$stationType = isset($_GET['station_type']) ? trim($_GET['station_type']) : 'all';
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

$regionTownships = [
    'မန္တလေးတိုင်းဒေသကြီး' => ['မိတ္ထီလာမြို့နယ်', 'မန္တလေးမြို့', 'ပြင်ဦးလွင်မြို့', 'ကျောက်ဆည်မြို့', 'ညောင်ဦးမြို့', 'သာစည်မြို့', 'ဝမ်းတွင်းမြို့', 'မြင်းခြံမြို့'],
    'ရန်ကုန်တိုင်းဒေသကြီး' => ['ရန်ကုန်မြို့', 'အင်းစိန်မြို့နယ်', 'လှိုင်မြို့နယ်', 'သင်္ဃန်းကျွန်းမြို့နယ်', 'လှိုင်သာယာမြို့နယ်', 'မရမ်းကုန်းမြို့နယ်', 'တာမွေမြို့နယ်'],
    'နေပြည်တော်ကောင်စီနယ်' => ['ဇမ္ဗူသီရိမြို့နယ်', 'ဇေယျာသီရိမြို့နယ်', 'ပုဗ္ဗသီရိမြို့နယ်', 'ဥတ္တရသီရိမြို့နယ်', 'ဒက္ခိဏသီရိမြို့နယ်', 'ပျဉ်းမနားမြို့', 'လယ်ဝေးမြို့'],
    'မကွေးတိုင်းဒေသကြီး' => ['မကွေးမြို့', 'ပခုက္ကူမြို့', 'မင်းဘူးမြို့', 'နတ်မောက်မြို့', 'တောင်တွင်းကြီးမြို့', 'ရေနံချောင်းမြို့', 'ချောက်မြို့', 'သရက်မြို့'],
    'စစ်ကိုင်းတိုင်းဒေသကြီး' => ['မုံရွာမြို့', 'စစ်ကိုင်းမြို့', 'ရွှေဘိုမြို့', 'ကလေးမြို့', 'ကသာမြို့', 'တမူးမြို့'],
    'ပဲခူးတိုင်းဒေသကြီး' => ['ပဲခူးမြို့', 'ပြည်မြို့', 'တောင်ငူမြို့', 'သာယာဝတီမြို့', 'ညောင်လေးပင်မြို့'],
    'တနင်္သာရီတိုင်းဒေသကြီး' => ['ထားဝယ်မြို့', 'မြိတ်မြို့', 'ကော့သောင်းမြို့', 'လောင်းလုံးမြို့'],
    'ဧရာဝတီတိုင်းဒေသကြီး' => ['ပုသိမ်မြို့', 'ဟင်္သာတမြို့', 'မအူပင်မြို့', 'မြောင်းမြမြို့', 'ဖျာပုံမြို့'],
    'ကချင်ပြည်နယ်' => ['မြစ်ကြီးနားမြို့', 'ဗန်းမော်မြို့', 'မိုးညှင်းမြို့', 'ဖားကန့်မြို့'],
    'ကယားပြည်နယ်' => ['လွိုင်ကော်မြို့', 'ဒီးမော့ဆိုမြို့', 'ဖရူးဆိုမြို့'],
    'ကရင်ပြည်နယ်' => ['ဘားအံမြို့', 'မြဝတီမြို့', 'ကော့ကရိတ်မြို့'],
    'ချင်းပြည်နယ်' => ['ဟားခါးမြို့', 'ဖလမ်းမြို့', 'တီးတိန်မြို့', 'မင်းတပ်မြို့'],
    'မွန်ပြည်နယ်' => ['မော်လမြိုင်မြို့', 'သထုံမြို့', 'ရေးမြို့', 'ကျိုက်မရောမြို့'],
    'ရခိုင်ပြည်နယ်' => ['စစ်တွေမြို့', 'ကျောက်ဖြူမြို့', 'သံတွဲမြို့', 'မြောက်ဦးမြို့'],
    'ရှမ်းပြည်နယ်' => ['တောင်ကြီးမြို့', 'လားရှိုးမြို့', 'ကျိုင်းတုံမြို့', 'မူဆယ်မြို့', 'ညောင်ရွှေမြို့', 'ကလောမြို့']
];

$allTownships = [];
foreach ($regionTownships as $twList) {
    foreach ($twList as $twName) {
        $allTownships[] = $twName;
    }
}
$visibleTownships = ($region !== '' && isset($regionTownships[$region])) ? $regionTownships[$region] : $allTownships;

// Verified ဖြစ်ပြီး is_active = 1 ဖြစ်သော မီးသတ်စခန်းများကိုသာ ယူခြင်း
$sql = "SELECT * FROM fire_stations WHERE verification_status = 'Verified' AND is_active = 1";
$params = [];
$types = "";

if ($q !== '') {
    $sql .= " AND (station_name LIKE ? OR station_code LIKE ? OR address LIKE ? OR township_id LIKE ?)";
    $likeQ = "%" . $q . "%";
    $params[] = $likeQ;
    $params[] = $likeQ;
    $params[] = $likeQ;
    $params[] = $likeQ;
    $types .= "ssss";
}

if ($region !== '') {
    $sql .= " AND region_id = ?";
    $params[] = $region;
    $types .= "s";
}

if ($township !== '') {
    $sql .= " AND township_id = ?";
    $params[] = $township;
    $types .= "s";
}

if ($stationType !== '' && $stationType !== 'all') {
    $sql .= " AND station_type = ?";
    $params[] = $stationType;
    $types .= "s";
}

if ($open24) {
    $sql .= " AND (opening_hours LIKE ? OR opening_hours LIKE ?)";
    $params[] = "%၂၄%";
    $params[] = "%24%";
    $types .= "ss";
}

$sql .= " ORDER BY fire_station_id ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$fireStations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// GPS Coordinates ရှိသော စခန်းများကိုသာ Map Pin အတွက် စစ်ထုတ်ခြင်း
$mapStations = [];
foreach ($fireStations as $fs) {
    if ($fs['latitude'] !== null && $fs['latitude'] !== '' && $fs['longitude'] !== null && $fs['longitude'] !== '' && is_numeric($fs['latitude']) && is_numeric($fs['longitude'])) {
        $mapStations[] = [
            'id' => (int)$fs['fire_station_id'],
            'name' => $fs['station_name'],
            'township' => $fs['township_id'] ?? '',
            'phone' => $fs['phone'] ?? '',
            'lat' => (float)$fs['latitude'],
            'lng' => (float)$fs['longitude']
        ];
    }
}

$fallbackImg = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22220%22><rect width=%22100%25%22 height=%22100%25%22 fill=%22%23FFEDD5%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239A3412%22 font-size=%2220%22 font-weight=%22bold%22 font-family=%22sans-serif%22>SwiftAid Fire</text></svg>";
$heroFallbackImg = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22520%22 height=%22220%22><defs><linearGradient id=%22g%22 x1=%220%22 y1=%220%22 x2=%221%22 y2=%221%22><stop offset=%220%25%22 stop-color=%22%23DC2626%22/><stop offset=%22100%25%22 stop-color=%22%23EA580C%22/></linearGradient></defs><rect width=%22100%25%22 height=%22100%25%22 rx=%2214%22 fill=%22url(%23g)%22/><text x=%2250%25%22 y=%2246%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23FFFFFF%22 font-size=%2226%22 font-weight=%22bold%22 font-family=%22sans-serif%22>🚒 Fire &amp; Rescue</text><text x=%2250%25%22 y=%2264%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23FFEDD5%22 font-size=%2215%22 font-family=%22sans-serif%22>assets/images/fire-hero.jpg</text></svg>";
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>မီးသတ် ဝန်ဆောင်မှုများ (Fire Services) — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .fire-hero {
            background: linear-gradient(120deg, #E8F2FC 0%, #D6E8FA 55%, #C4DDF7 100%);
            border-bottom: 1px solid var(--border-light);
            padding: 28px 0;
        }
        .fire-hero-inner {
            display: grid;
            grid-template-columns: auto 1.15fr 0.85fr;
            align-items: center;
            gap: 22px;
        }
        .fire-emblem-circle {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: linear-gradient(135deg, #DC2626 0%, #EA580C 100%);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.25);
        }
        .fire-hero-title-en {
            font-size: 40px;
            font-weight: 900;
            color: var(--navy-primary);
            line-height: 1.15;
            margin-bottom: 6px;
        }
        .fire-hero-title-my {
            font-size: 26px;
            font-weight: 800;
            color: var(--red-primary);
            line-height: 1.5;
            margin: 0 0 8px;
        }
        .fire-hero-sub {
            font-size: 14.5px;
            line-height: 1.8;
            color: #1E293B;
            font-weight: 600;
            margin-bottom: 14px;
        }
        .fire-trust-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .fire-trust-pill {
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            color: var(--navy-primary);
            font-size: 13px;
            line-height: 1.6;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 999px;
            box-shadow: 0 2px 6px rgba(10,37,64,0.05);
        }
        .fire-hero-visual {
            display: flex;
            justify-content: flex-end;
        }
        .fire-hero-img {
            width: 100%;
            max-width: 460px;
            height: 215px;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(10, 37, 64, 0.14);
            border: 2px solid rgba(255, 255, 255, 0.8);
        }

        /* Search & Filter Bar - ညီညီညာညာ ဖြစ်စေရန် */
        .fire-filter-bar {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .fire-search-input {
            flex: 1.4;
            min-width: 200px;
            height: 40px;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 0 12px;
            background: #FFFFFF;
            box-sizing: border-box;
        }
        .fire-search-input input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            line-height: 1.4;
            font-family: inherit;
            font-size: 13.5px;
            background: transparent;
        }
        .fire-mini-select {
            height: 40px;
            max-width: 190px;
            padding: 0 10px;
            line-height: 1.4;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: var(--navy-primary);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            box-sizing: border-box;
        }
        .fire-24h-btn {
            height: 40px;
            padding: 0 14px;
            line-height: 1.4;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1.5px solid #2563EB;
            background: #FFFFFF;
            color: #1D4ED8;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
        }
        .fire-24h-btn.active {
            background: #2563EB;
            color: #FFFFFF;
        }
        .fire-submit-btn {
            height: 40px;
            padding: 0 18px;
            line-height: 1.4;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .fire-subcats-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .fire-subcat-card {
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
        .fire-subcat-card:hover, .fire-subcat-card.active {
            transform: translateY(-2px);
            border-color: var(--red-primary);
        }
        .fire-subcat-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }
        .fire-subcat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            background: #FFF7ED;
            color: #C2410C;
            flex-shrink: 0;
        }
        .fire-subcat-card h3 {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--navy-primary);
            line-height: 1.4;
            margin-bottom: 2px;
        }
        .fire-subcat-card p {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .fire-workspace {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 18px;
            align-items: start;
        }
        .fire-list-panel {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--shadow-sm);
        }
        .fire-list-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }
        .fire-horizontal-card {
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
        .fire-horizontal-card:last-child {
            margin-bottom: 0;
        }
        .fire-thumb-wrap {
            position: relative;
            height: 118px;
            border-radius: 8px;
            overflow: hidden;
            background: #E2E8F0;
        }
        .fire-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .fire-open-badge {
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
        .fire-info h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--navy-primary);
            line-height: 1.5;
            margin-bottom: 6px;
        }
        .fire-info .meta-line {
            line-height: 1.75;
            margin-bottom: 4px;
        }
        .fire-right-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            min-width: 185px;
        }
        .fire-perks {
            list-style: none;
            font-size: 12.5px;
            line-height: 1.8;
            font-weight: 700;
            color: #1E293B;
            text-align: left;
            width: 100%;
        }
        .fire-perks li::before {
            content: "✓ ";
            color: var(--green-check);
            font-weight: 900;
        }
        .fire-card-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .fire-card-btns .btn {
            padding: 7px 12px;
            font-size: 12px;
            line-height: 1.5;
            border-radius: 8px;
        }

        .fire-side-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .fire-map-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .fire-map-head {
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
        #fireLeafletMap {
            height: 245px;
            width: 100%;
            z-index: 1;
        }
        .fire-quick-box {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 16px;
            box-shadow: var(--shadow-sm);
        }
        .fire-quick-head {
            font-size: 15px;
            line-height: 1.5;
            font-weight: 800;
            color: var(--navy-primary);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .fire-quick-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .fire-quick-tile {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px 10px;
            text-align: center;
            font-size: 12.5px;
            line-height: 1.7;
            font-weight: 700;
            color: var(--navy-primary);
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .fire-quick-tile:hover {
            border-color: var(--red-primary);
            background: #FFF7ED;
        }
        .fire-quick-tile span {
            display: block;
            font-size: 20px;
            margin-bottom: 4px;
        }

        .fire-notice-bar {
            margin-top: 18px;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #991B1B;
            font-size: 13.5px;
            line-height: 1.75;
            font-weight: 700;
        }

        @media (max-width: 1050px) {
            .fire-hero-inner { grid-template-columns: 1fr; }
            .fire-hero-visual { justify-content: flex-start; }
            .fire-subcats-4 { grid-template-columns: repeat(2, 1fr); }
            .fire-workspace { grid-template-columns: 1fr; }
        }
        @media (max-width: 720px) {
            .fire-horizontal-card { grid-template-columns: 1fr; }
            .fire-right-col { align-items: stretch; }
            .fire-subcats-4 { grid-template-columns: 1fr; }
            .fire-quick-grid { grid-template-columns: 1fr; }
            .fire-mini-select { max-width: 100%; width: 100%; }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- 1. Hero Section -->
    <section class="fire-hero">
        <div class="container fire-hero-inner">
            <div class="fire-emblem-circle">🚒</div>
            <div>
                <h1 class="fire-hero-title-en">Fire Services</h1>
                <h2 class="fire-hero-title-my">မီးသတ်ဝန်ဆောင်မှုများ</h2>
                <p class="fire-hero-sub">အရေးပေါ်အခြေအနေများတွင် မီးသတ်နှင့် ကယ်ဆယ်ရေး ဝန်ဆောင်မှုများကို ရှာဖွေနိုင်ပါသည်။</p>
                <div class="fire-trust-pills">
                    <span class="fire-trust-pill">🛡️ စစ်ဆေးပြီး ဒေတာစနစ်</span>
                    <span class="fire-trust-pill">🕒 ၂၄/၇ အရေးပေါ်တုံ့ပြန်မှု</span>
                    <span class="fire-trust-pill">📍 တည်နေရာအလိုက် ရှာဖွေမှု</span>
                </div>
            </div>
            <div class="fire-hero-visual">
                <img
                    src="assets/images/fireservices.jpg"
                    alt="မီးသတ်ကားနှင့် မီးသတ်တပ်ဖွဲ့"
                    class="fire-hero-img"
                    onerror="this.onerror=null; this.src='<?= $heroFallbackImg ?>';"
                >
            </div>
        </div>
    </section>

    <main class="container main-content">

        <!-- 2. Search & Filter -->
        <form action="fire.php" method="GET" class="fire-filter-bar" id="fireFilterForm">
            <div class="fire-search-input">
                <span>🔍</span>
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="မီးသတ်စခန်းအမည် သို့မဟုတ် လိပ်စာ ရှာရန်...">
            </div>

            <select name="region" id="fireRegionSelect" class="fire-mini-select">
                <option value="">📍 တိုင်း/ပြည်နယ်အားလုံး</option>
                <?php foreach ($regionsList as $reg): ?>
                    <option value="<?= htmlspecialchars($reg) ?>" <?= $region === $reg ? 'selected' : '' ?>>
                        <?= htmlspecialchars($reg) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="township" id="fireTownshipSelect" class="fire-mini-select" data-selected="<?= htmlspecialchars($township) ?>">
                <option value="">🏢 မြို့နယ်အားလုံး</option>
                <?php foreach ($visibleTownships as $tw): ?>
                    <option value="<?= htmlspecialchars($tw) ?>" <?= $township === $tw ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tw) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="station_type" class="fire-mini-select">
                <option value="all">🚒 စခန်းအမျိုးအစားအားလုံး</option>
                <option value="Fire Stations" <?= $stationType === 'Fire Stations' ? 'selected' : '' ?>>မီးသတ်စခန်းများ</option>
                <option value="Fire Departments" <?= $stationType === 'Fire Departments' ? 'selected' : '' ?>>မီးသတ်တပ်ဖွဲ့ဌာနများ</option>
                <option value="Rescue Teams" <?= $stationType === 'Rescue Teams' ? 'selected' : '' ?>>ကယ်ဆယ်ရေးအဖွဲ့များ</option>
                <option value="Emergency Response" <?= $stationType === 'Emergency Response' ? 'selected' : '' ?>>အရေးပေါ်တုံ့ပြန်ရေး</option>
            </select>

            <input type="hidden" name="open_24" id="fireOpen24Input" value="<?= $open24 ? '1' : '0' ?>">
            <button type="button" id="fireOpen24Btn" class="fire-24h-btn <?= $open24 ? 'active' : '' ?>">🕒 ၂၄ နာရီ ဖွင့်</button>
            <button type="submit" class="btn btn-red fire-submit-btn">🔍 ရှာရန်</button>
        </form>

        <!-- 3. Service Categories -->
        <section class="fire-subcats-4">
            <a href="fire.php?station_type=<?= urlencode('Fire Stations') ?>" class="fire-subcat-card <?= $stationType === 'Fire Stations' ? 'active' : '' ?>">
                <div class="fire-subcat-left">
                    <span class="fire-subcat-icon">🚒</span>
                    <div>
                        <h3>Fire Stations</h3>
                        <p>မီးသတ်စခန်းများ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="fire.php?station_type=<?= urlencode('Fire Departments') ?>" class="fire-subcat-card <?= $stationType === 'Fire Departments' ? 'active' : '' ?>">
                <div class="fire-subcat-left">
                    <span class="fire-subcat-icon">🏢</span>
                    <div>
                        <h3>Fire Departments</h3>
                        <p>မီးသတ်တပ်ဖွဲ့ဌာနများ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="fire.php?station_type=<?= urlencode('Rescue Teams') ?>" class="fire-subcat-card <?= $stationType === 'Rescue Teams' ? 'active' : '' ?>">
                <div class="fire-subcat-left">
                    <span class="fire-subcat-icon">🛟</span>
                    <div>
                        <h3>Rescue Teams</h3>
                        <p>ကယ်ဆယ်ရေးအဖွဲ့များ</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>

            <a href="fire.php?station_type=<?= urlencode('Emergency Response') ?>" class="fire-subcat-card <?= $stationType === 'Emergency Response' ? 'active' : '' ?>">
                <div class="fire-subcat-left">
                    <span class="fire-subcat-icon">🚨</span>
                    <div>
                        <h3>Emergency Response</h3>
                        <p>အရေးပေါ်တုံ့ပြန်ရေး</p>
                    </div>
                </div>
                <span style="color:#64748B; font-weight:700;">›</span>
            </a>
        </section>

        <!-- 4. Fire Station Cards + 5. Map View + 6. Quick Access -->
        <section class="fire-workspace">
            <div class="fire-list-panel">
                <div class="fire-list-header">
                    <h2 style="font-size:17.5px; line-height:1.6; font-weight:800; color:var(--navy-primary);">
                        📍 အတည်ပြုပြီး မီးသတ်စခန်းများ (<?= count($fireStations) ?> ခု)
                    </h2>
                    <a href="fire.php" class="view-all-link">အားလုံးကြည့်ရန် ›</a>
                </div>

                <?php if (empty($fireStations)): ?>
                    <div style="padding:28px; text-align:center; background:#F8FAFC; border-radius:10px; border:1px dashed #CBD5E1;">
                        <p style="font-weight:700; color:var(--navy-primary); line-height:1.8; margin-bottom:10px;">
                            လက်ရှိ Database ထဲတွင် ပြသရန် အတည်ပြုထားသော မီးသတ်စခန်း ဒေတာ မရှိသေးပါ။
                        </p>
                        <p style="font-size:13px; color:#64748B; line-height:1.7;">
                            Admin မှ စစ်ဆေးပြီး Verified ဖြစ်သော မှတ်တမ်းများ ထည့်သွင်းပြီးပါက ဤနေရာတွင် အလိုအလျောက် ပေါ်လာပါမည်။
                        </p>
                    </div>
                <?php else: ?>
                    <?php foreach ($fireStations as $fs): ?>
                        <?php
                        $hoursVal = isset($fs['opening_hours']) ? trim((string)$fs['opening_hours']) : '';
                        $hasKnownHours = ($hoursVal !== '');
                        $is24 = ($hasKnownHours && (strpos($hoursVal, '၂၄') !== false || stripos($hoursVal, '24') !== false));

                        $phoneVal = isset($fs['phone']) ? trim((string)$fs['phone']) : '';
                        $cleanPhone = preg_replace('/[^0-9+]/', '', $phoneVal);
                        $hasPhone = ($cleanPhone !== '');

                        $addrVal = isset($fs['address']) ? trim((string)$fs['address']) : '';
                        $townVal = isset($fs['township_id']) ? trim((string)$fs['township_id']) : '';
                        $regVal = isset($fs['region_id']) ? trim((string)$fs['region_id']) : '';
                        $locText = implode('၊ ', array_filter([$townVal, $regVal, $addrVal]));

                        $servicesArr = !empty($fs['services_offered'])
                            ? array_filter(array_map('trim', explode('|', $fs['services_offered'])))
                            : [];
                        $imgSrc = !empty($fs['image']) ? $fs['image'] : 'assets/images/fire-station.jpg';
                        ?>
                        <article class="fire-horizontal-card">
                            <div class="fire-thumb-wrap">
                                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($fs['station_name']) ?>" onerror="this.onerror=null; this.src='<?= $fallbackImg ?>';">
                                <?php if ($hasKnownHours && $is24): ?>
                                    <span class="fire-open-badge">• Open Now (၂၄ နာရီ)</span>
                                <?php endif; ?>
                            </div>

                            <div class="fire-info">
                                <h3><?= htmlspecialchars($fs['station_name']) ?></h3>
                                <?php if ($locText !== ''): ?>
                                    <p class="meta-line"><span>📍</span><span><?= htmlspecialchars($locText) ?></span></p>
                                <?php endif; ?>
                                <?php if ($phoneVal !== ''): ?>
                                    <p class="meta-line"><span>📞</span><span><?= htmlspecialchars($phoneVal) ?></span></p>
                                <?php endif; ?>
                                <?php if ($hasKnownHours): ?>
                                    <p class="meta-line"><span>🕒</span><span>ဖွင့်ချိန် - <?= htmlspecialchars($hoursVal) ?></span></p>
                                <?php endif; ?>
                            </div>

                            <div class="fire-right-col">
                                <?php if (!empty($servicesArr)): ?>
                                    <ul class="fire-perks">
                                        <?php foreach (array_slice($servicesArr, 0, 3) as $srv): ?>
                                            <li><?= htmlspecialchars($srv) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <div class="fire-card-btns">
                                    <a href="service-detail.php?fire_id=<?= (int)$fs['fire_station_id'] ?>" class="btn btn-white-outline" style="color:#0D47A1; border-color:#93C5FD;">👁 အသေးစိတ်ကြည့်ရန်</a>
                                    <?php if ($hasPhone): ?>
                                        <a href="tel:<?= htmlspecialchars($cleanPhone) ?>" class="btn btn-red">📞 ဖုန်းခေါ်ရန်</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="fire-side-stack">
                <!-- 5. Map View -->
                <div class="fire-map-box">
                    <div class="fire-map-head">
                        <span>📍</span>
                        <span>မီးသတ်စခန်း တည်နေရာ မြေပုံ (<?= count($mapStations) ?> Pins)</span>
                    </div>
                    <div id="fireLeafletMap"></div>
                </div>

                <!-- 6. Quick Access -->
                <div class="fire-quick-box">
                    <div class="fire-quick-head">
                        <span>ℹ️</span>
                        <span>အမြန်လမ်းညွှန်များ (Quick Access)</span>
                    </div>
                    <div class="fire-quick-grid">
                        <a href="emergency-guide.php#fire-prevention" class="fire-quick-tile">
                            <span>🔥</span>
                            မီးဘေးကာကွယ်ရေး
                        </a>
                        <a href="emergency-guide.php#rescue" class="fire-quick-tile">
                            <span>🛟</span>
                            ကယ်ဆယ်ရေးလမ်းညွှန်
                        </a>
                        <a href="emergency-guide.php#fire-safety" class="fire-quick-tile">
                            <span>🧯</span>
                            မီးဘေးလုံခြုံရေးလမ်းညွှန်
                        </a>
                        <a href="emergency-guide.php#evacuation" class="fire-quick-tile">
                            <span>🚪</span>
                            ဘေးလွတ်ရာ ရွှေ့ပြောင်းရေး
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. Emergency Notice -->
        <section class="fire-notice-bar">
            <div>
                ⚠️ <strong>အရေးပေါ်ဆက်သွယ်ရေး အသိပေးချက် —</strong> မီးဘေး သို့မဟုတ် အရေးပေါ်အခြေအနေ ကြုံတွေ့ပါက သက်ဆိုင်ရာ အရေးပေါ်ဆက်သွယ်ရေးဌာနများသို့ အမြန်ဆုံး ဆက်သွယ်ပါ။
            </div>
            <a href="emergency-guide.php" class="btn btn-red" style="border-radius:8px; padding:7px 14px; font-size:12.5px;">
                အရေးပေါ်လမ်းညွှန် ကြည့်ရန်
            </a>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/search.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const fireRegionTownships = <?= json_encode($regionTownships, JSON_UNESCAPED_UNICODE) ?>;
            const allTownshipsList = <?= json_encode($allTownships, JSON_UNESCAPED_UNICODE) ?>;

            const regionSelect = document.getElementById("fireRegionSelect");
            const townshipSelect = document.getElementById("fireTownshipSelect");
            const selectedTownship = townshipSelect ? (townshipSelect.getAttribute("data-selected") || "") : "";

            function populateTownships(regionVal, preselectVal) {
                if (!townshipSelect) return;
                townshipSelect.innerHTML = '<option value="">🏢 မြို့နယ်အားလုံး</option>';
                const list = (regionVal && fireRegionTownships[regionVal]) ? fireRegionTownships[regionVal] : allTownshipsList;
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
                populateTownships(regionSelect.value, selectedTownship);
                regionSelect.addEventListener("change", function () {
                    populateTownships(regionSelect.value, "");
                });
            }

            const open24Btn = document.getElementById("fireOpen24Btn");
            const open24Input = document.getElementById("fireOpen24Input");
            const filterForm = document.getElementById("fireFilterForm");

            if (open24Btn && open24Input && filterForm) {
                open24Btn.addEventListener("click", function () {
                    open24Input.value = open24Input.value === "1" ? "0" : "1";
                    filterForm.submit();
                });
            }

            const mapEl = document.getElementById("fireLeafletMap");
            if (mapEl && typeof L !== "undefined") {
                const mapPins = <?= json_encode($mapStations, JSON_UNESCAPED_UNICODE) ?>;

                if (mapPins.length > 0) {
                    const map = L.map("fireLeafletMap").setView([mapPins[0].lat, mapPins[0].lng], mapPins.length > 1 ? 6 : 13);
                    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        attribution: "© OpenStreetMap"
                    }).addTo(map);

                    const bounds = [];
                    mapPins.forEach(function (st) {
                        bounds.push([st.lat, st.lng]);
                        let popupHtml = "<strong>" + st.name + "</strong>";
                        if (st.township) popupHtml += "<br>" + st.township;
                        if (st.phone) popupHtml += "<br>📞 " + st.phone;
                        L.marker([st.lat, st.lng]).addTo(map).bindPopup(popupHtml);
                    });

                    if (bounds.length > 1) {
                        map.fitBounds(bounds, { padding: [24, 24] });
                    }
                } else {
                    const map = L.map("fireLeafletMap").setView([20.8778, 95.8583], 6);
                    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        attribution: "© OpenStreetMap"
                    }).addTo(map);
                }
            }
        });
    </script>
</body>
</html>