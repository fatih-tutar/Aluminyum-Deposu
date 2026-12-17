<?php
require_once __DIR__.'/../config/init.php';

if (!isLoggedIn()) {
    header("Location:/login");
    exit();
}

if ($user->permissions->count_report != '1') {
    header("Location:/");
    exit();
}

$reportType = (isset($_GET['tur']) && $_GET['tur'] === 'alkop') ? 'alkop' : 'caglayan';
$showQty = !isset($_GET['adet']) || $_GET['adet'] !== '0';
$isAlkop = $reportType === 'alkop';
$reportTitle = $isAlkop ? 'Alkop Sayım Raporu' : 'Çağlayan Sayım Raporu';
$companyId = (int) $user->company_id;

$mains = $db->query("
    SELECT id, name
    FROM categories
    WHERE type = '0' AND company_id = '{$companyId}' AND is_deleted = '0'
    ORDER BY id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$subs = $db->query("
    SELECT id, name, parent_id
    FROM categories
    WHERE type = '1' AND company_id = '{$companyId}' AND is_deleted = '0'
    ORDER BY id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$products = $db->query("
    SELECT urun_id, urun_adi, urun_adet, urun_palet, urun_depo_adet, urun_raf, kategori_iki, urun_sira
    FROM urun
    WHERE sirketid = '{$companyId}' AND silik = '0'
    ORDER BY urun_sira ASC, urun_id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$grouped = [];
$subParent = [];

foreach ($mains as $main) {
    $grouped[$main['id']] = [
        'name' => $main['name'],
        'subs' => []
    ];
}

foreach ($subs as $sub) {
    $parentId = $sub['parent_id'];
    if (!isset($grouped[$parentId])) {
        continue;
    }
    $subParent[$sub['id']] = $parentId;
    $grouped[$parentId]['subs'][$sub['id']] = [
        'name' => $sub['name'],
        'products' => []
    ];
}

foreach ($products as $product) {
    $subId = $product['kategori_iki'];
    if (!isset($subParent[$subId])) {
        continue;
    }
    $grouped[$subParent[$subId]]['subs'][$subId]['products'][] = $product;
}

foreach ($grouped as $mainId => &$mainGroup) {
    foreach ($mainGroup['subs'] as $subId => $subGroup) {
        if (empty($subGroup['products'])) {
            unset($mainGroup['subs'][$subId]);
        }
    }
    if (empty($mainGroup['subs'])) {
        unset($grouped[$mainId]);
    }
}
unset($mainGroup);

function formatSayimAdet($value) {
    if (fmod((float) $value, 1) == 0) {
        return (string) intval($value);
    }
    return rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',');
}

$reportGroups = [];
foreach ($grouped as $mainGroup) {
    foreach ($mainGroup['subs'] as $subGroup) {
        $reportGroups[] = [
            'main' => $mainGroup['name'],
            'sub' => $subGroup['name'],
            'products' => $subGroup['products'],
        ];
    }
}

$headerColspan = $isAlkop ? ($showQty ? 5 : 3) : ($showQty ? 3 : 2);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title><?= htmlspecialchars($reportTitle) ?></title>
    <?php include ROOT_PATH.'/template/head.php'; ?>
    <style>
        body.hide-qty .qty-col {
            display: none;
        }
        .print-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 18px;
        }
        .report-tabs {
            display: flex;
            gap: 8px;
        }
        .report-tabs a {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            color: #111;
            background: #fff;
            border: 1px solid #c5c9d0;
        }
        .report-tabs a.active {
            background: #111;
            color: #fff;
            border-color: #111;
        }
        .print-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .adet-toggle {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
        }
        .print-bar button {
            background: #1f2937;
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 7px 16px;
            font-size: 13px;
            cursor: pointer;
        }
        .count-report {
            color: #1a1a1a;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            font-size: 12px;
            line-height: 1.35;
            padding-bottom: 40px;
        }
        .list-wrap {
            max-width: 1100px;
            margin: 0 auto;
        }
        .page-header {
            text-align: center;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid #111;
            column-span: all;
        }
        .page-header h1 {
            margin: 0 0 4px;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .list-date {
            margin: 0;
            font-size: 12px;
            color: #555;
        }
        .columns {
            column-count: 2;
            column-gap: 22px;
            column-fill: balance;
        }
        .sub-block {
            margin: 0 0 12px;
            break-inside: auto;
            page-break-inside: auto;
            -webkit-column-break-inside: auto;
        }
        .main-cat-row th {
            padding: 6px 8px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            text-align: left;
            background: #111;
            color: #fff;
            border-bottom: 0;
            white-space: nowrap;
            overflow: hidden;
        }
        .sub-cat-row th {
            padding: 5px 8px;
            font-size: 12px;
            font-weight: 600;
            text-align: left;
            background: #eef0f2;
            color: #111;
            border-bottom: 0;
            white-space: nowrap;
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        thead {
            display: table-header-group;
        }
        tr {
            break-inside: avoid;
            page-break-inside: avoid;
            -webkit-column-break-inside: avoid;
        }
        th, td {
            padding: 4px 6px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid #d4d4d4;
        }
        th {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #444;
            background: #f7f7f7;
            border-bottom: 1px solid #bbb;
        }
        tbody tr:nth-child(even) td {
            background: #f3f4f6;
        }
        tbody tr:last-child td {
            border-bottom: 1px solid #bbb;
        }
        td.product {
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
        }
        td.num, th.num,
        td.raf, th.raf,
        td.count, th.count {
            text-align: center;
            white-space: nowrap;
            padding-left: 1px;
            padding-right: 1px;
        }
        th.num, th.raf, th.count {
            letter-spacing: 0;
            font-size: 9px;
        }
        col.col-product { width: auto; }
        col.col-num { width: 42px; }
        col.col-raf { width: 44px; }
        col.col-count { width: 46px; }
        td.count {
            height: 24px;
            border: 1px solid #9ca3af;
            background: #fff !important;
        }
        .muted { color: #888; }
        .empty {
            text-align: center;
            padding: 48px 0;
            color: #666;
        }
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
        @media print {
            .no-print,
            .print-bar,
            #sidebar,
            #menuToggleBtn {
                display: none !important;
            }
            body {
                padding: 0 !important;
                margin: 0 !important;
                background: #fff !important;
            }
            .container-fluid,
            .row,
            #mainCol {
                width: 100% !important;
                max-width: none !important;
                flex: none !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
            }
            .count-report,
            .list-wrap {
                max-width: none;
                padding: 0;
                margin: 0;
            }
            .columns {
                column-gap: 16px;
                column-fill: auto;
            }
            .sub-block,
            table {
                break-inside: auto;
                page-break-inside: auto;
                -webkit-column-break-inside: auto;
            }
            thead {
                display: table-header-group;
            }
            .main-cat-row th,
            .sub-cat-row th,
            th,
            tbody tr:nth-child(even) td {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .main-cat-row th { background: #111 !important; color: #fff !important; }
            .sub-cat-row th { background: #eef0f2 !important; color: #111 !important; }
            th { background: #f7f7f7 !important; }
            tbody tr:nth-child(even) td { background: #f3f4f6 !important; }
            td.count { background: #fff !important; }
        }
    </style>
</head>
<body class="body-white<?= $showQty ? '' : ' hide-qty' ?>">
    <div class="no-print">
        <?php include ROOT_PATH.'/template/banner.php'; ?>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div id="sidebar" class="sidebar col-md-2 pe-0 no-print">
                <button id="closeSidebar" class="close-btn">&times;</button>
                <?php include ROOT_PATH.'/template/sidebar2.php'; ?>
            </div>
            <div id="mainCol" class="col-md-10 col-12">
                <button id="menuToggleBtn" class="btn btn-outline-primary btn-sm d-md-none mb-2 no-print">
                    <i class="fas fa-bars"></i> Menü
                </button>
                <div class="count-report">
    <div class="list-wrap">
                <div class="print-bar no-print">
                    <div class="report-tabs">
                        <a class="tab <?= $isAlkop ? '' : 'active' ?>" href="/count-report?tur=caglayan" data-tur="caglayan">Çağlayan Sayım Raporu</a>
                        <a class="tab <?= $isAlkop ? 'active' : '' ?>" href="/count-report?tur=alkop" data-tur="alkop">Alkop Sayım Raporu</a>
                    </div>
                    <div class="print-actions">
                        <label class="adet-toggle">
                            <input type="checkbox" id="adetToggle" <?= $showQty ? 'checked' : '' ?>>
                            Adetli
                        </label>
                        <button type="button" onclick="window.print()">Yazdır</button>
                    </div>
                </div>
        <?php if (empty($reportGroups)) { ?>
            <header class="page-header">
                <h1><?= htmlspecialchars($reportTitle) ?></h1>
                <p class="list-date"><?= date('d.m.Y') ?></p>
            </header>
            <p class="empty">Listelenecek ürün bulunamadı.</p>
        <?php } else { ?>
            <div class="columns">
                <header class="page-header">
                    <h1><?= htmlspecialchars($reportTitle) ?></h1>
                    <p class="list-date"><?= date('d.m.Y') ?></p>
                </header>
                <?php foreach ($reportGroups as $subGroup) { ?>
                            <div class="sub-block">
                                <table>
                                    <colgroup>
                                        <col class="col-product">
                                        <?php if ($isAlkop) { ?>
                                            <col class="col-num qty-col">
                                            <col class="col-num qty-col">
                                            <col class="col-raf">
                                        <?php } else { ?>
                                            <col class="col-num qty-col">
                                        <?php } ?>
                                        <col class="col-count">
                                    </colgroup>
                                    <thead>
                                        <tr class="main-cat-row">
                                            <th class="cat-span" colspan="<?= $headerColspan ?>"><?= htmlspecialchars($subGroup['main']) ?></th>
                                        </tr>
                                        <tr class="sub-cat-row">
                                            <th class="cat-span" colspan="<?= $headerColspan ?>"><?= htmlspecialchars($subGroup['sub']) ?></th>
                                        </tr>
                                        <tr>
                                            <th>Ürün</th>
                                            <?php if ($isAlkop) { ?>
                                                <th class="num qty-col">Palet</th>
                                                <th class="num qty-col">Alkop</th>
                                                <th class="raf">Raf</th>
                                            <?php } else { ?>
                                                <th class="num qty-col">Adet</th>
                                            <?php } ?>
                                            <th class="count">Sayım</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($subGroup['products'] as $product) { ?>
                                            <tr>
                                                <td class="product"><?= htmlspecialchars($product['urun_adi']) ?></td>
                                                <?php if ($isAlkop) { ?>
                                                    <td class="num qty-col"><?= formatSayimAdet($product['urun_palet']) ?></td>
                                                    <td class="num qty-col"><?= formatSayimAdet($product['urun_depo_adet']) ?></td>
                                                    <td class="raf"><?php
                                                        $raf = trim((string) $product['urun_raf']);
                                                        echo $raf !== '' ? htmlspecialchars($raf) : '<span class="muted">—</span>';
                                                    ?></td>
                                                <?php } else { ?>
                                                    <td class="num qty-col"><?= formatSayimAdet($product['urun_adet']) ?></td>
                                                <?php } ?>
                                                <td class="count"></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            var checkbox = document.getElementById('adetToggle');
            function currentAdetParam() {
                return checkbox.checked ? '1' : '0';
            }
            function visibleColCount() {
                if (<?= $isAlkop ? 'true' : 'false' ?>) {
                    return checkbox.checked ? 5 : 3;
                }
                return checkbox.checked ? 3 : 2;
            }
            function syncColspans() {
                var n = visibleColCount();
                document.querySelectorAll('th.cat-span').forEach(function (th) {
                    th.colSpan = n;
                });
            }
            function syncAdetState() {
                document.body.classList.toggle('hide-qty', !checkbox.checked);
                syncColspans();
                var url = new URL(window.location.href);
                url.searchParams.set('tur', <?= json_encode($reportType) ?>);
                url.searchParams.set('adet', currentAdetParam());
                history.replaceState(null, '', url);
            }
            checkbox.addEventListener('change', syncAdetState);
            document.querySelectorAll('.tab').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    var url = new URL(link.href, window.location.origin);
                    url.searchParams.set('adet', currentAdetParam());
                    window.location.href = url.toString();
                });
            });
        })();
    </script>
    <?php include ROOT_PATH.'/template/script.php'; ?>
</body>
</html>
