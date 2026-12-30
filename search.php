<?php
require_once 'config/db.php';

$q = trim($_GET['q'] ?? '');
$region = trim($_GET['region'] ?? '');
$township = trim($_GET['township'] ?? '');
$category = trim($_GET['category'] ?? '');
$lat = isset($_GET['lat']) && is_numeric($_GET['lat']) ? (float)$_GET['lat'] : null;
$lng = isset($_GET['lng']) && is_numeric($_GET['lng']) ? (float)$_GET['lng'] : null;

$results = [];
$dbError = '';

if (isset($conn) && !$conn->connect_error) {
    $chkTable = $conn->query("SHOW TABLES LIKE 'services'");
    if ($chkTable && $chkTable->num_rows > 0) {
        $cols = [];
        $colRes = $conn->query("SHOW COLUMNS FROM services");
        if ($colRes) {
            while ($c = $colRes->fetch_assoc()) {
                $cols[] = $c['Field'];
            }
        }

        $hasLat = in_array('lat', $cols, true);
        $hasLng = in_array('lng', $cols, true);
        $hasPhone = in_array('phone', $cols, true);
        $hasRegion = in_array('region_my', $cols, true);
        $hasTownship = in_array('township_my', $cols, true);
        $hasCategory = in_array('category', $cols, true);
        $hasSubCat = in_array('sub_category', $cols, true);
        $hasHoursMy = in_array('hours_my', $cols, true);
        $hasVerified = in_array('verified', $cols, true);

        $selectFields = "id, name_my";
        if ($hasCategory) $selectFields .= ", category";
        if ($hasSubCat) $selectFields .= ", sub_category";
        if ($hasRegion) $selectFields .= ", region_my";
        if ($hasTownship) $selectFields .= ", township_my";
        if ($hasPhone) $selectFields .= ", phone";
        if ($hasHoursMy) $selectFields .= ", hours_my";
        if ($hasVerified) $selectFields .= ", verified";
        if ($hasLat && $hasLng) $selectFields .= ", lat, lng";

        $sql = "SELECT {$selectFields} FROM services WHERE 1=1";
        $params = [];
        $types = '';

        if ($q !== '') {
            $like = '%' . $q . '%';
            $searchParts = ["name_my LIKE ?"];
            $params[] = $like;
            $types .= 's';

            if ($hasTownship) {
                $searchParts[] = "township_my LIKE ?";
                $params[] = $like;
                $types .= 's';
            }
            if ($hasRegion) {
                $searchParts[] = "region_my LIKE ?";
                $params[] = $like;
                $types .= 's';
            }
            if ($hasSubCat) {
                $searchParts[] = "sub_category LIKE ?";
                $params[] = $like;
                $types .= 's';
            }
            $sql .= " AND (" . implode(" OR ", $searchParts) . ")";
        }

        if ($region !== '' && $hasRegion) {
            $sql .= " AND region_my LIKE ?";
            $params[] = '%' . $region . '%';
            $types .= 's';
        }

        if ($township !== '' && $hasTownship) {
            $sql .= " AND township_my LIKE ?";
            $params[] = '%' . $township . '%';
            $types .= 's';
        }

        if ($category !== '' && $hasCategory) {
            $sql .= " AND category = ?";
            $params[] = $category;
            $types .= 's';
        }

        $sql .= " ORDER BY id DESC LIMIT 60";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            if ($types !== '') {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $row['distance_km'] = null;
                if ($lat !== null && $lng !== null && $hasLat && $hasLng && is_numeric($row['lat']) && is_numeric($row['lng'])) {
                    $earthRadius = 6371;
                    $dLat = deg2rad((float)$row['lat'] - $lat);
                    $dLng = deg2rad((float)$row['lng'] - $lng);
                    $a = sin($dLat / 2) * sin($dLat / 2)
                        + cos(deg2rad($lat)) * cos(deg2rad((float)$row['lat']))
                        * sin($dLng / 2) * sin($dLng / 2);
                    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
                    $row['distance_km'] = round($earthRadius * $c, 2);
                }
                $results[] = $row;
            }
            $stmt->close();

            if ($lat !== null && $lng !== null) {
                usort($results, function ($a, $b) {
                    $da = $a['distance_km'] ?? 999999;
                    $db = $b['distance_km'] ?? 999999;
                    return $da <=> $db;
                });
            }
        } else {
            $dbError = 'Query ပြင်ဆင်ရာတွင် အမှားအယွင်းရှိနေပါသည်။';
        }
    } else {
        $dbError = 'Database ထဲတွင် services table မတွေ့ရှိပါ။';
    }
} else {
    $dbError = 'Database ချိတ်ဆက်မှု မအောင်မြင်ပါ။';
}

function detailUrlForRow(array $row): string {
    $cat = strtolower((string)($row['category'] ?? ''));
    $id = (int)($row['id'] ?? 0);
    if ($cat === 'fire') {
        return "service-detail.php?fire_id={$id}";
    }
    return "service-detail.php?db_id={$id}";
}
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>အနီးအနား ဝန်ဆောင်မှုရှာဖွေမှု — SwiftAid</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .sr-hero {
            background: linear-gradient(115deg, #0A2540 0%, #0D47A1 65%, #1565C0 100%);
            color: #FFFFFF;
            padding: 28px 0;
            border-bottom: 4px solid #DC2626;
        }
        .sr-hero h1 {
            font-size: 30px;
            font-weight: 900;
            margin-bottom: 6px;
        }
        .sr-hero p {
            color: #E2E8F0;
            font-size: 14.5px;
            font-weight: 600;
        }
        .sr-filter-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 18px;
            margin: 20px 0;
            box-shadow: var(--shadow-sm);
        }
        .sr-filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 10px;
            align-items: center;
        }
        .sr-filter-grid input,
        .sr-filter-grid select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13.5px;
            box-sizing: border-box;
        }
        .sr-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
            align-items: center;
            justify-content: space-between;
        }
        .sr-btn-primary {
            background: #0D47A1;
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 800;
            cursor: pointer;
        }
        .sr-btn-geo {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 9px 14px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }
        #searchLeafletMap {
            height: 310px;
            width: 100%;
            border-radius: 14px;
            border: 1px solid var(--border-light);
            margin-bottom: 20px;
            z-index: 1;
        }
        .sr-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 38px;
        }
        .sr-card {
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
        .sr-badge-row {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }
        .sr-badge {
            font-size: 11.5px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 999px;
            background: #EFF6FF;
            color: #0D47A1;
        }
        .sr-badge.verified {
            background: #ECFDF5;
            color: #047857;
        }
        .sr-card h2 {
            font-size: 16.5px;
            font-weight: 800;
            color: #0A2540;
            margin-bottom: 4px;
        }
        .sr-meta {
            font-size: 13px;
            color: #475569;
            font-weight: 600;
            line-height: 1.65;
        }
        .sr-card-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding-top: 8px;
            border-top: 1px solid #F1F5F9;
        }
        .sr-link {
            font-size: 13px;
            font-weight: 800;
            color: #0D47A1;
            text-decoration: none;
        }
        @media (max-width: 1024px) {
            .sr-filter-grid { grid-template-columns: 1fr 1fr; }
            .sr-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .sr-filter-grid, .sr-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="sr-hero">
        <div class="container">
            <h1>အနီးအနား ဝန်ဆောင်မှုရှာဖွေမှု</h1>
            <p>ဆေးရုံ၊ ဆေးဆိုင်၊ ရဲစခန်းနှင့် မီးသတ်စခန်းများကို တည်နေရာ၊ မြို့နယ်နှင့် အမျိုးအစားအလိုက် ရှာဖွေပါ။</p>
        </div>
    </section>

    <main class="container main-content">
        <form action="search.php" method="GET" class="sr-filter-card" id="searchForm">
            <input type="hidden" name="lat" id="latInput" value="<?= $lat !== null ? htmlspecialchars((string)$lat) : '' ?>">
            <input type="hidden" name="lng" id="lngInput" value="<?= $lng !== null ? htmlspecialchars((string)$lng) : '' ?>">

            <div class="sr-filter-grid">
                <input type="text" name="q" placeholder="ဝန်ဆောင်မှုအမည်၊ နေရာ သို့မဟုတ် မြို့နယ်ကို ရှာဖွေပါ..." value="<?= htmlspecialchars($q) ?>">

                <select name="region">
                    <option value="">တိုင်း/ပြည်နယ် အားလုံး</option>
                    <?php foreach (['မန္တလေးတိုင်းဒေသကြီး', 'ရန်ကုန်တိုင်းဒေသကြီး', 'နေပြည်တော်', 'စစ်ကိုင်းတိုင်းဒေသကြီး', 'ပဲခူးတိုင်းဒေသကြီး', 'ရှမ်းပြည်နယ်'] as $reg): ?>
                        <option value="<?= htmlspecialchars($reg) ?>" <?= $region === $reg ? 'selected' : '' ?>><?= htmlspecialchars($reg) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="township" placeholder="မြို့နယ် (ဥပမာ - မိတ္ထီလာ)" value="<?= htmlspecialchars($township) ?>">

                <select name="category">
                    <option value="">အမျိုးအစား အားလုံး</option>
                    <option value="hospital" <?= $category === 'hospital' ? 'selected' : '' ?>>ဆေးရုံ (Hospital)</option>
                    <option value="pharmacy" <?= $category === 'pharmacy' ? 'selected' : '' ?>>ဆေးဆိုင် (Pharmacy)</option>
                    <option value="police" <?= $category === 'police' ? 'selected' : '' ?>>ရဲစခန်း (Police)</option>
                    <option value="fire" <?= $category === 'fire' ? 'selected' : '' ?>>မီးသတ် (Fire)</option>
                </select>

                <button type="submit" class="sr-btn-primary">🔍 ရှာရန်</button>
            </div>

            <div class="sr-actions">
                <div style="font-size:13.5px; font-weight:700; color:#0A2540;">
                    တွေ့ရှိသော ဝန်ဆောင်မှုများ: <span style="color:#DC2626;"><?= count($results) ?> ခု</span>
                    <?php if ($lat !== null && $lng !== null): ?>
                        <span style="color:#047857;">• လက်ရှိတည်နေရာအလိုက် စီထားပါသည်</span>
                    <?php endif; ?>
                </div>
                <button type="button" class="sr-btn-geo" id="useGeoBtn">🎯 ကျွန်ုပ်၏ တည်နေရာကို အသုံးပြုမည်</button>
            </div>
        </form>

        <?php if ($dbError !== ''): ?>
            <div class="sr-filter-card" style="border-color:#FECACA; background:#FEF2F2; color:#991B1B; font-weight:700;">
                ⚠ <?= htmlspecialchars($dbError) ?>
            </div>
        <?php endif; ?>

        <div id="searchLeafletMap"></div>

        <?php if (empty($results)): ?>
            <div class="sr-filter-card" style="text-align:center; color:#475569; font-weight:700;">
                ကိုက်ညီသော ဝန်ဆောင်မှု မတွေ့ရှိပါ။ အခြားမြို့နယ် သို့မဟုတ် keyword ဖြင့် ပြန်ရှာကြည့်ပါ။
            </div>
        <?php else: ?>
            <section class="sr-grid">
                <?php foreach ($results as $row): ?>
                    <article class="sr-card">
                        <div>
                            <div class="sr-badge-row">
                                <?php if (!empty($row['category'])): ?>
                                    <span class="sr-badge"><?= htmlspecialchars((string)$row['category']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($row['verified'])): ?>
                                    <span class="sr-badge verified">✓ Verified</span>
                                <?php endif; ?>
                                <?php if ($row['distance_km'] !== null): ?>
                                    <span class="sr-badge"><?= htmlspecialchars((string)$row['distance_km']) ?> km</span>
                                <?php endif; ?>
                            </div>
                            <h2><?= htmlspecialchars((string)($row['name_my'] ?? '')) ?></h2>
                            <div class="sr-meta">
                                📍 <?= htmlspecialchars(implode('၊ ', array_filter([$row['township_my'] ?? '', $row['region_my'] ?? '']))) ?><br>
                                <?php if (!empty($row['hours_my'])): ?>
                                    🕒 <?= htmlspecialchars((string)$row['hours_my']) ?><br>
                                <?php endif; ?>
                                <?php if (!empty($row['phone'])): ?>
                                    📞 <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', (string)$row['phone'])) ?>" style="color:#DC2626; font-weight:800; text-decoration:none;"><?= htmlspecialchars((string)$row['phone']) ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="sr-card-foot">
                            <a href="<?= htmlspecialchars(detailUrlForRow($row)) ?>" class="sr-link">အသေးစိတ်ကြည့်ရန် →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const geoBtn = document.getElementById("useGeoBtn");
            const latInput = document.getElementById("latInput");
            const lngInput = document.getElementById("lngInput");
            const form = document.getElementById("searchForm");

            if (geoBtn && navigator.geolocation) {
                geoBtn.addEventListener("click", function () {
                    geoBtn.textContent = "တည်နေရာ ရှာနေသည်...";
                    navigator.geolocation.getCurrentPosition(function (pos) {
                        latInput.value = pos.coords.latitude.toFixed(6);
                        lngInput.value = pos.coords.longitude.toFixed(6);
                        form.submit();
                    }, function () {
                        geoBtn.textContent = "🎯 ကျွန်ုပ်၏ တည်နေရာကို အသုံးပြုမည်";
                        alert("တည်နေရာရယူရန် ခွင့်ပြုချက် မရရှိပါ။ Browser တွင် Location ကို ဖွင့်ပေးပါ။");
                    });
                });
            }

            const mapEl = document.getElementById("searchLeafletMap");
            if (mapEl && typeof L !== "undefined") {
                const points = <?= json_encode(array_values(array_filter(array_map(function ($r) {
                    if (!isset($r['lat'], $r['lng']) || !is_numeric($r['lat']) || !is_numeric($r['lng'])) return null;
                    return [
                        'name' => $r['name_my'] ?? 'Service',
                        'township' => $r['township_my'] ?? '',
                        'phone' => $r['phone'] ?? '',
                        'lat' => (float)$r['lat'],
                        'lng' => (float)$r['lng']
                    ];
                }, $results))), JSON_UNESCAPED_UNICODE) ?>;

                const userLat = latInput && latInput.value ? parseFloat(latInput.value) : null;
                const userLng = lngInput && lngInput.value ? parseFloat(lngInput.value) : null;
                const centerLat = userLat ?? (points.length ? points[0].lat : 20.8778);
                const centerLng = userLng ?? (points.length ? points[0].lng : 95.8583);

                const map = L.map("searchLeafletMap").setView([centerLat, centerLng], points.length ? 11 : 6);
                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    attribution: "© OpenStreetMap"
                }).addTo(map);

                if (userLat !== null && userLng !== null) {
                    L.circleMarker([userLat, userLng], { radius: 8, color: "#DC2626", fillColor: "#DC2626", fillOpacity: 0.9 })
                        .addTo(map)
                        .bindPopup("<strong>သင်၏ တည်နေရာ</strong>");
                }

                points.forEach(function (pt) {
                    L.marker([pt.lat, pt.lng])
                        .addTo(map)
                        .bindPopup("<strong>" + pt.name + "</strong><br>" + pt.township + (pt.phone ? "<br>📞 " + pt.phone : ""));
                });
            }
        });
    </script>
</body>
</html>