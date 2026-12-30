<?php
require_once 'config/db.php';

$fireId = isset($_GET['fire_id']) ? (int)$_GET['fire_id'] : 0;
$hospitalParam = isset($_GET['hospital_id']) ? trim((string)$_GET['hospital_id']) : '';
$rawServiceParam = isset($_GET['db_id']) ? trim((string)$_GET['db_id']) : (isset($_GET['id']) ? trim((string)$_GET['id']) : '');

$detail = null;
$backUrl = 'index.php';
$backParentLabel = 'ပင်မစာမျက်နှာ';
$isVerifiedBadge = false;
$entityIcon = '🏥';

if ($fireId > 0) {
    $backUrl = 'fire.php';
    $backParentLabel = 'မီးသတ်ဝန်ဆောင်မှုများ';
    $entityIcon = '🚒';

    $stmt = $conn->prepare("SELECT * FROM fire_stations WHERE fire_station_id = ? AND verification_status = 'Verified' AND is_active = 1 LIMIT 1");
    $stmt->bind_param("i", $fireId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        $isVerifiedBadge = true;
        $detail = [
            'title' => $row['station_name'] ?? '',
            'code' => $row['station_code'] ?? '',
            'type_label' => $row['station_type'] ?: 'မီးသတ်ဝန်ဆောင်မှု',
            'region' => $row['region_id'] ?? '',
            'township' => $row['township_id'] ?? '',
            'address' => $row['address'] ?? '',
            'phone' => $row['phone'] ?? '',
            'hours' => $row['opening_hours'] ?? '',
            'services_raw' => $row['services_offered'] ?? '',
            'images' => array_values(array_filter([
                $row['image'] ?: 'assets/images/fire-station.jpg',
                'assets/images/fire-hero.jpg'
            ])),
            'lat' => $row['latitude'] ?? null,
            'lng' => $row['longitude'] ?? null,
            'source_url' => $row['source_url'] ?? '',
            'last_verified_at' => $row['last_verified_at'] ?? ''
        ];
    }
}

// hospitals table ရှိနေပါက စစ်ဆေးခြင်း
if (!$detail && $hospitalParam !== '') {
    $backUrl = 'hospitals.php';
    $backParentLabel = 'ဆေးရုံဝန်ဆောင်မှုများ';
    $entityIcon = '🏥';

    $chkHosp = $conn->query("SHOW TABLES LIKE 'hospitals'");
    if ($chkHosp && $chkHosp->num_rows > 0) {
        $row = null;
        if (ctype_digit($hospitalParam)) {
            $hId = (int)$hospitalParam;
            $stmt = $conn->prepare("SELECT * FROM hospitals WHERE id = ? LIMIT 1");
            $stmt->bind_param("i", $hId);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }
        if (!$row) {
            $stmt = $conn->prepare("SELECT * FROM hospitals WHERE hospital_code = ? OR code = ? LIMIT 1");
            $stmt->bind_param("ss", $hospitalParam, $hospitalParam);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }
        if ($row) {
            $isVerifiedBadge = !empty($row['verified']) || (($row['verification_status'] ?? '') === 'Verified');
            $detail = [
                'title' => $row['name_my'] ?? ($row['hospital_name'] ?? ($row['name_en'] ?? '')),
                'code' => $row['hospital_code'] ?? ($row['code'] ?? ''),
                'type_label' => $row['hospital_type'] ?? ($row['sub_category'] ?? 'ဆေးရုံဝန်ဆောင်မှု'),
                'region' => $row['region_my'] ?? ($row['region'] ?? ''),
                'township' => $row['township_my'] ?? ($row['township'] ?? ''),
                'address' => $row['address_my'] ?? ($row['address'] ?? ''),
                'phone' => $row['phone'] ?? '',
                'hours' => $row['hours_my'] ?? ($row['opening_hours'] ?? ''),
                'services_raw' => $row['services_offered'] ?? '',
                'images' => array_values(array_filter([
                    $row['image'] ?: 'assets/images/hospital.jpg'
                ])),
                'lat' => $row['lat'] ?? ($row['latitude'] ?? null),
                'lng' => $row['lng'] ?? ($row['longitude'] ?? null),
                'source_url' => $row['source_url'] ?? '',
                'last_verified_at' => $row['last_verified_at'] ?? ''
            ];
        }
    }
}

// services table မှ id သို့မဟုတ် service_code ဖြင့် ရှာဖွေခြင်း
if (!$detail && $rawServiceParam !== '') {
    $row = null;

    if (ctype_digit($rawServiceParam)) {
        $numId = (int)$rawServiceParam;
        $stmt = $conn->prepare("SELECT * FROM services WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $numId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    if (!$row) {
        $stmt = $conn->prepare("SELECT * FROM services WHERE service_code = ? LIMIT 1");
        $stmt->bind_param("s", $rawServiceParam);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    if ($row) {
        $cat = $row['category'] ?? '';
        if ($cat === 'police') {
            $backUrl = 'police.php';
            $backParentLabel = 'ရဲတပ်ဖွဲ့ဝန်ဆောင်မှုများ';
            $entityIcon = '👮';
        } elseif ($cat === 'fire') {
            $backUrl = 'fire.php';
            $backParentLabel = 'မီးသတ်ဝန်ဆောင်မှုများ';
            $entityIcon = '🚒';
        } elseif ($cat === 'hospital' || $cat === 'pharmacy') {
            $backUrl = ($cat === 'pharmacy') ? 'pharmacy.php' : 'hospitals.php';
            $backParentLabel = ($cat === 'pharmacy') ? 'ဆေးဆိုင်ဝန်ဆောင်မှုများ' : 'ဆေးရုံဝန်ဆောင်မှုများ';
            $entityIcon = ($cat === 'pharmacy') ? '💊' : '🏥';
        }

        $isVerifiedBadge = !empty($row['verified']);
        $detail = [
            'title' => $row['name_my'] ?: ($row['name_en'] ?? ''),
            'code' => $row['service_code'] ?? '',
            'type_label' => $row['sub_category'] ?: ($row['category'] ?? 'ဝန်ဆောင်မှု'),
            'region' => $row['region_my'] ?? '',
            'township' => $row['township_my'] ?? '',
            'address' => $row['address_my'] ?? '',
            'phone' => $row['phone'] ?? '',
            'hours' => $row['hours_my'] ?? '',
            'services_raw' => $row['services_offered'] ?? '',
            'images' => array_values(array_filter([
                $row['image'] ?: 'assets/images/hospital.jpg'
            ])),
            'lat' => $row['lat'] ?? null,
            'lng' => $row['lng'] ?? null,
            'source_url' => '',
            'last_verified_at' => ''
        ];
    } elseif (stripos($rawServiceParam, 'hosp') !== false || stripos($rawServiceParam, 'srv-') === 0) {
        $backUrl = 'hospitals.php';
        $backParentLabel = 'ဆေးရုံဝန်ဆောင်မှုများ';
    }
}

$servicesList = [];
if ($detail && !empty($detail['services_raw'])) {
    $servicesList = array_filter(array_map('trim', explode('|', $detail['services_raw'])));
}

$hasPhone = false;
$cleanPhone = '';
if ($detail && !empty($detail['phone'])) {
    $cleanPhone = preg_replace('/[^0-9+]/', '', (string)$detail['phone']);
    $hasPhone = ($cleanPhone !== '');
}

$hasGps = false;
$latVal = null;
$lngVal = null;
if ($detail && isset($detail['lat'], $detail['lng']) && $detail['lat'] !== '' && $detail['lng'] !== '' && is_numeric($detail['lat']) && is_numeric($detail['lng'])) {
    $latVal = (float)$detail['lat'];
    $lngVal = (float)$detail['lng'];
    $hasGps = true;
}

$addressLine = '';
if ($detail) {
    $addressLine = implode('၊ ', array_filter([
        trim((string)$detail['address']),
        trim((string)$detail['township']),
        trim((string)$detail['region'])
    ]));
}

$fallbackImg = "data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22640%22 height=%22360%22><rect width=%22100%25%22 height=%22100%25%22 fill=%22%23E2E8F0%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%230A2540%22 font-size=%2224%22 font-weight=%22bold%22 font-family=%22sans-serif%22>SwiftAid Service</text></svg>";
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $detail ? htmlspecialchars($detail['title']) . ' — Service Details' : 'Service Details — SwiftAid' ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .sd-banner {
            background: linear-gradient(90deg, #0D47A1 0%, #1565C0 60%, #1E88E5 100%);
            color: #FFFFFF;
            padding: 18px 0;
            box-shadow: 0 3px 10px rgba(13, 71, 161, 0.16);
        }
        .sd-banner-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .sd-banner-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .sd-back-arrow {
            width: 40px;
            height: 40px;
            border-radius: 999px;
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
            flex-shrink: 0;
        }
        .sd-back-arrow:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: translateX(-2px);
        }
        .sd-banner-title-en {
            font-size: 24px;
            font-weight: 800;
            line-height: 1.25;
        }
        .sd-banner-title-my {
            font-size: 13.5px;
            line-height: 1.6;
            color: #E3F2FD;
            font-weight: 600;
        }
        .sd-breadcrumb {
            font-size: 12.5px;
            line-height: 1.6;
            color: #E3F2FD;
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .sd-breadcrumb a {
            color: #FFFFFF;
            font-weight: 700;
        }
        .sd-breadcrumb a:hover {
            text-decoration: underline;
        }

        .sd-top-card {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--shadow-sm);
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 22px;
            align-items: center;
            margin-bottom: 18px;
        }
        .sd-gallery {
            position: relative;
            height: 215px;
            border-radius: 10px;
            overflow: hidden;
            background: #E2E8F0;
        }
        .sd-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .sd-gal-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--navy-primary);
            border: none;
            font-size: 18px;
            font-weight: 900;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .sd-gal-arrow.prev { left: 10px; }
        .sd-gal-arrow.next { right: 10px; }

        .sd-head-row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 12px;
        }
        .sd-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }
        .sd-title-wrap h2 {
            font-size: 22px;
            line-height: 1.5;
            font-weight: 800;
            color: var(--navy-primary);
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .sd-verified-pill {
            background: #2E8B57;
            color: #FFFFFF;
            font-size: 12px;
            line-height: 1.4;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .sd-sub-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
            line-height: 1.65;
            font-weight: 700;
            color: #334155;
            margin-top: 6px;
        }
        .sd-summary-box {
            background: #EBF4FD;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 13.5px;
            line-height: 1.8;
            color: #1E293B;
            font-weight: 600;
        }

        .sd-mid-grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 18px;
            align-items: start;
            margin-bottom: 18px;
        }
        .sd-left-col {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .sd-panel {
            background: #FFFFFF;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .sd-panel-head {
            background: linear-gradient(90deg, #0D47A1 0%, #1565C0 100%);
            color: #FFFFFF;
            padding: 10px 15px;
            font-size: 14.5px;
            line-height: 1.55;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .sd-info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sd-info-table tr:not(:last-child) {
            border-bottom: 1px solid #E2E8F0;
        }
        .sd-info-table td {
            padding: 11px 15px;
            font-size: 13.5px;
            line-height: 1.75;
            vertical-align: top;
        }
        .sd-info-key {
            width: 145px;
            font-weight: 700;
            color: var(--navy-primary);
            background: #F8FAFC;
        }
        .sd-info-val {
            color: #1E293B;
            font-weight: 600;
        }

        .sd-services-wrap {
            padding: 14px 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }
        .sd-service-chip {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #0F172A;
            font-size: 12.5px;
            line-height: 1.6;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 8px;
        }

        .sd-right-col {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .sd-gmap-btn {
            background: #FFFFFF;
            color: var(--navy-primary);
            font-size: 11.5px;
            line-height: 1.4;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
        }
        #sdLeafletMap {
            height: 245px;
            width: 100%;
            z-index: 1;
        }
        .sd-no-gps {
            padding: 36px 18px;
            text-align: center;
            color: #64748B;
            font-size: 13.5px;
            line-height: 1.8;
            background: #F8FAFC;
        }
        .sd-verify-body {
            padding: 12px 15px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 13px;
            line-height: 1.75;
            color: #1E293B;
            font-weight: 600;
        }

        .sd-action-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        .sd-act-btn {
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 13.5px;
            line-height: 1.5;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            text-decoration: none;
            border: none;
            font-family: inherit;
        }
        .sd-btn-call { background: #D32F2F; color: #FFFFFF; }
        .sd-btn-dir { background: #1565C0; color: #FFFFFF; }
        .sd-btn-share { background: #2E8B57; color: #FFFFFF; }
        .sd-btn-report {
            background: #FFFFFF;
            color: #B91C1C;
            border: 1.5px solid #FCA5A5;
        }

        .sd-notice {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            color: #991B1B;
            font-size: 13px;
            line-height: 1.75;
            font-weight: 700;
        }

        @media (max-width: 960px) {
            .sd-top-card { grid-template-columns: 1fr; }
            .sd-mid-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .sd-info-key { width: 110px; }
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <section class="sd-banner">
        <div class="container sd-banner-inner">
            <div class="sd-banner-left">
                <a href="<?= htmlspecialchars($backUrl) ?>" class="sd-back-arrow" title="နောက်သို့ ပြန်သွားရန်">←</a>
                <div>
                    <h1 class="sd-banner-title-en">Service Details</h1>
                    <p class="sd-banner-title-my">ဝန်ဆောင်မှုအသေးစိတ်အချက်အလက်များ</p>
                </div>
            </div>
            <div class="sd-breadcrumb">
                <a href="index.php">ပင်မစာမျက်နှာ</a>
                <span>›</span>
                <a href="<?= htmlspecialchars($backUrl) ?>"><?= htmlspecialchars($backParentLabel) ?></a>
                <span>›</span>
                <span>Service Details</span>
            </div>
        </div>
    </section>

    <main class="container main-content">
        <?php if (!$detail): ?>
            <div class="sd-panel" style="padding:32px; text-align:center;">
                <h2 style="font-size:19px; line-height:1.6; font-weight:800; color:var(--navy-primary); margin-bottom:10px;">
                    Database ထဲတွင် ဤဝန်ဆောင်မှု အချက်အလက် မရှိသေးပါ
                </h2>
                <p style="font-size:13.5px; line-height:1.8; color:#475569; margin-bottom:18px;">
                    တောင်းဆိုထားသော မှတ်တမ်းကို Database ထဲတွင် ထည့်သွင်းစစ်ဆေးပြီးပါက ဤနေရာတွင် အလိုအလျောက် ပေါ်လာပါမည်။
                </p>
                <a href="<?= htmlspecialchars($backUrl) ?>" class="sd-act-btn sd-btn-dir">← နောက်သို့ ပြန်သွားရန်</a>
            </div>
        <?php else: ?>
            <section class="sd-top-card">
                <div class="sd-gallery">
                    <img id="sdMainImg" src="<?= htmlspecialchars($detail['images'][0]) ?>" alt="<?= htmlspecialchars($detail['title']) ?>" onerror="this.onerror=null; this.src='<?= $fallbackImg ?>';">
                    <?php if (count($detail['images']) > 1): ?>
                        <button type="button" class="sd-gal-arrow prev" id="sdPrevImg" aria-label="Previous">‹</button>
                        <button type="button" class="sd-gal-arrow next" id="sdNextImg" aria-label="Next">›</button>
                    <?php endif; ?>
                </div>

                <div>
                    <div class="sd-head-row">
                        <div class="sd-icon-box"><?= htmlspecialchars($entityIcon) ?></div>
                        <div class="sd-title-wrap">
                            <h2>
                                <span><?= htmlspecialchars($detail['title']) ?></span>
                                <?php if ($isVerifiedBadge): ?>
                                    <span class="sd-verified-pill">✓ Verified</span>
                                <?php endif; ?>
                            </h2>
                            <div class="sd-sub-meta">
                                <?php if (!empty($detail['type_label'])): ?>
                                    <span>🏷️ <?= htmlspecialchars($detail['type_label']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($detail['township']) || !empty($detail['region'])): ?>
                                    <span>📍 <?= htmlspecialchars(implode('၊ ', array_filter([$detail['township'], $detail['region']]))) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="sd-summary-box">
                        <?= htmlspecialchars($detail['title']) ?> ၏ ဆက်သွယ်ရန်အချက်အလက်၊ တည်နေရာမြေပုံနှင့် ရရှိနိုင်သော ဝန်ဆောင်မှုများကို ဤစာမျက်နှာတွင် ကြည့်ရှုနိုင်ပါသည်။
                    </div>
                </div>
            </section>

            <section class="sd-mid-grid">
                <div class="sd-left-col">
                    <div class="sd-panel">
                        <div class="sd-panel-head">
                            <span>ℹ️ အခြေခံအချက်အလက်များ</span>
                        </div>
                        <table class="sd-info-table">
                            <?php if ($addressLine !== ''): ?>
                                <tr>
                                    <td class="sd-info-key">📍 လိပ်စာ</td>
                                    <td class="sd-info-val"><?= htmlspecialchars($addressLine) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($detail['phone'])): ?>
                                <tr>
                                    <td class="sd-info-key">📞 ဆက်သွယ်ရန်</td>
                                    <td class="sd-info-val"><?= htmlspecialchars($detail['phone']) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($detail['hours'])): ?>
                                <tr>
                                    <td class="sd-info-key">🕒 ဖွင့်ချိန်</td>
                                    <td class="sd-info-val"><?= htmlspecialchars($detail['hours']) ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($detail['type_label'])): ?>
                                <tr>
                                    <td class="sd-info-key">🏢 အမျိုးအစား</td>
                                    <td class="sd-info-val"><?= htmlspecialchars($detail['type_label']) ?></td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>

                    <?php if (!empty($servicesList)): ?>
                        <div class="sd-panel">
                            <div class="sd-panel-head">
                                <span>⭐ ဝန်ဆောင်မှုများ</span>
                            </div>
                            <div class="sd-services-wrap">
                                <?php foreach ($servicesList as $srv): ?>
                                    <span class="sd-service-chip">✓ <?= htmlspecialchars($srv) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="sd-right-col">
                    <div class="sd-panel">
                        <div class="sd-panel-head">
                            <span>📍 တည်နေရာမြေပုံ</span>
                            <?php if ($hasGps): ?>
                                <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($latVal . ',' . $lngVal) ?>" target="_blank" rel="noopener" class="sd-gmap-btn">
                                    Google Maps ပိတ်ဖွင့်ရန် ↗
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php if ($hasGps): ?>
                            <div id="sdLeafletMap"></div>
                        <?php else: ?>
                            <div class="sd-no-gps">
                                ဤဝန်ဆောင်မှုအတွက် GPS Coordinates ထည့်သွင်းထားခြင်း မရှိသေးပါ။
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($detail['last_verified_at']) || !empty($detail['source_url'])): ?>
                        <div class="sd-panel">
                            <div class="sd-panel-head">
                                <span>🛡️ အတည်ပြုမှုအချက်အလက်</span>
                            </div>
                            <div class="sd-verify-body">
                                <?php if (!empty($detail['last_verified_at'])): ?>
                                    <div>✓ နောက်ဆုံးစစ်ဆေးခဲ့သည့်ရက် — <?= htmlspecialchars($detail['last_verified_at']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($detail['source_url'])): ?>
                                    <div>🗄️ ရင်းမြစ် — <a href="<?= htmlspecialchars($detail['source_url']) ?>" target="_blank" rel="noopener" style="color:#0D47A1; text-decoration:underline;"><?= htmlspecialchars($detail['source_url']) ?></a></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <div class="sd-action-bar">
                <?php if ($hasPhone): ?>
                    <a href="tel:<?= htmlspecialchars($cleanPhone) ?>" class="sd-act-btn sd-btn-call">
                        📞 ဖုန်းခေါ်ရန်
                    </a>
                <?php endif; ?>

                <?php if ($hasGps): ?>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($latVal . ',' . $lngVal) ?>" target="_blank" rel="noopener" class="sd-act-btn sd-btn-dir">
                        ➤ လမ်းညွှန်ရန်
                    </a>
                <?php endif; ?>

                <button type="button" id="sdShareBtn" class="sd-act-btn sd-btn-share">
                    🔗 မျှဝေရန်
                </button>

                <a href="contact.php" class="sd-act-btn sd-btn-report">
                    ⚠️ မှားယွင်းမှုတိုင်ကြားရန်
                </a>
            </div>

            <div class="sd-notice">
                <div>⚠️ အရေးပေါ်အခြေအနေများတွင် သက်ဆိုင်ရာ အရေးပေါ်ဆက်သွယ်ရေးနံပါတ်များသို့ အမြန်ဆုံး ဆက်သွယ်ပါ။</div>
                <span>🔥 အရေးပေါ် မီးသတ်: 191</span>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const imgs = <?= json_encode($detail['images'] ?? [], JSON_UNESCAPED_SLASHES) ?>;
            const mainImg = document.getElementById("sdMainImg");
            const prevBtn = document.getElementById("sdPrevImg");
            const nextBtn = document.getElementById("sdNextImg");
            let imgIdx = 0;

            if (mainImg && imgs.length > 1) {
                if (prevBtn) {
                    prevBtn.addEventListener("click", function () {
                        imgIdx = (imgIdx - 1 + imgs.length) % imgs.length;
                        mainImg.src = imgs[imgIdx];
                    });
                }
                if (nextBtn) {
                    nextBtn.addEventListener("click", function () {
                        imgIdx = (imgIdx + 1) % imgs.length;
                        mainImg.src = imgs[imgIdx];
                    });
                }
            }

            const shareBtn = document.getElementById("sdShareBtn");
            if (shareBtn) {
                shareBtn.addEventListener("click", function () {
                    const url = window.location.href;
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(url).then(function () {
                            alert("လင့်ခ်ကို ကူးယူပြီးပါပြီ။");
                        }).catch(function () {
                            prompt("ဤလင့်ခ်ကို ကူးယူပါ:", url);
                        });
                    } else {
                        prompt("ဤလင့်ခ်ကို ကူးယူပါ:", url);
                    }
                });
            }

            <?php if ($detail && $hasGps): ?>
            if (typeof L !== "undefined") {
                const lat = <?= json_encode($latVal) ?>;
                const lng = <?= json_encode($lngVal) ?>;
                const title = <?= json_encode($detail['title'], JSON_UNESCAPED_UNICODE) ?>;
                const phone = <?= json_encode($detail['phone'] ?? '', JSON_UNESCAPED_UNICODE) ?>;

                const map = L.map("sdLeafletMap").setView([lat, lng], 14);
                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    attribution: "© OpenStreetMap"
                }).addTo(map);

                let popup = "<strong>" + title + "</strong>";
                if (phone) popup += "<br>📞 " + phone;
                L.marker([lat, lng]).addTo(map).bindPopup(popup).openPopup();
            }
            <?php endif; ?>
        });
    </script>
</body>
</html>