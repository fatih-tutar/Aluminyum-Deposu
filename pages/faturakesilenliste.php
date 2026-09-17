<?php
require_once __DIR__.'/../config/init.php';

if (!isLoggedIn()) {
    header("Location:/login");
    exit();
}

$faturasiKesilenler = $db->query("SELECT * FROM sevkiyat WHERE silik = '0' AND manuel = '0' AND durum = '2' ORDER BY id DESC")->fetchAll(PDO::FETCH_OBJ);

$groupedProducts = [];

foreach ($faturasiKesilenler as $sevkiyat) {
    $urunArray = explode(",", (string) $sevkiyat->urunler);

    foreach ($urunArray as $urunId) {
        $urunId = trim($urunId);
        if ($urunId === '') {
            continue;
        }

        $urun = getUrunInfo($urunId);
        if ($urun === false || empty($urun)) {
            continue;
        }

        $mainId = $urun['kategori_bir'];
        $subId = $urun['kategori_iki'];
        $productId = $urun['urun_id'];

        if (!isset($groupedProducts[$mainId])) {
            $groupedProducts[$mainId] = [
                'name' => getCategoryName($mainId) ?: 'Kategorisiz',
                'subs' => []
            ];
        }

        if (!isset($groupedProducts[$mainId]['subs'][$subId])) {
            $groupedProducts[$mainId]['subs'][$subId] = [
                'name' => getCategoryName($subId) ?: 'Alt Kategorisiz',
                'products' => []
            ];
        }

        if (!isset($groupedProducts[$mainId]['subs'][$subId]['products'][$productId])) {
            $groupedProducts[$mainId]['subs'][$subId]['products'][$productId] = [
                'name' => $urun['urun_adi'],
                'depo' => $urun['urun_depo_adet'],
                'palet' => $urun['urun_palet'],
                'raf' => $urun['urun_raf']
            ];
        }
    }
}

uasort($groupedProducts, function ($a, $b) {
    return strcasecmp($a['name'], $b['name']);
});

foreach ($groupedProducts as &$mainGroup) {
    uasort($mainGroup['subs'], function ($a, $b) {
        return strcasecmp($a['name'], $b['name']);
    });
    foreach ($mainGroup['subs'] as &$subGroup) {
        uasort($subGroup['products'], function ($a, $b) {
            return strcasecmp($a['name'], $b['name']);
        });
    }
    unset($subGroup);
}
unset($mainGroup);

function formatAdet($value) {
    if (fmod((float) $value, 1) == 0) {
        return (string) intval($value);
    }
    return rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',');
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Sayım Listesi</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 72px 48px;
            background: #fff;
            color: #1a1a1a;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            font-size: 13px;
            line-height: 1.4;
        }
        .print-bar {
            max-width: 820px;
            margin: 0 auto 16px;
            text-align: right;
        }
        .print-bar button {
            background: #1f2937;
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 7px 16px;
            font-size: 13px;
            letter-spacing: 0.02em;
            cursor: pointer;
        }
        .list-wrap {
            max-width: 820px;
            margin: 0 auto;
        }
        .page-header {
            text-align: center;
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 2px solid #111;
        }
        .page-header h1 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .list-date {
            margin: 0;
            font-size: 12px;
            color: #555;
            letter-spacing: 0.04em;
        }
        .category-block {
            margin-bottom: 28px;
            page-break-inside: avoid;
        }
        .main-cat {
            margin: 0 0 12px;
            padding: 8px 12px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: #111;
            color: #fff;
        }
        .sub-block {
            margin: 0 0 16px;
        }
        .sub-cat {
            margin: 0;
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 600;
            background: #eef0f2;
            border-left: 3px solid #111;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            padding: 7px 10px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid #d4d4d4;
        }
        th {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #444;
            background: #f7f7f7;
            border-bottom: 1px solid #bbb;
        }
        tbody tr:nth-child(odd) td {
            background: #fff;
        }
        tbody tr:nth-child(even) td {
            background: #f3f4f6;
        }
        tbody tr:last-child td {
            border-bottom: 1px solid #bbb;
        }
        td.product {
            font-weight: 500;
        }
        td.num, th.num,
        td.raf, th.raf {
            text-align: center;
            white-space: nowrap;
        }
        th.num, td.num { width: 92px; }
        th.raf, td.raf { width: 88px; }
        .muted {
            color: #888;
        }
        .empty {
            text-align: center;
            padding: 48px 0;
            color: #666;
        }
        @media print {
            .print-bar { display: none; }
            body { padding: 16px 48px; }
            .main-cat,
            tbody tr:nth-child(even) td {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .main-cat { background: #111 !important; color: #fff !important; }
            tbody tr:nth-child(even) td { background: #f3f4f6 !important; }
            .sub-cat { background: #eef0f2 !important; }
            th { background: #f7f7f7 !important; }
        }
    </style>
</head>
<body>
    <div class="print-bar">
        <button type="button" onclick="window.print()">Yazdır</button>
    </div>
    <div class="list-wrap">
        <header class="page-header">
            <h1>Stok Sayım Listesi</h1>
            <p class="list-date"><?= date('d.m.Y') ?></p>
        </header>

        <?php if (empty($groupedProducts)) { ?>
            <p class="empty">Faturası kesilen siparişte ürün bulunmamaktadır.</p>
        <?php } else { ?>
            <?php foreach ($groupedProducts as $mainGroup) { ?>
                <section class="category-block">
                    <div class="main-cat"><?= htmlspecialchars($mainGroup['name']) ?></div>
                    <?php foreach ($mainGroup['subs'] as $subGroup) { ?>
                        <div class="sub-block">
                            <div class="sub-cat"><?= htmlspecialchars($subGroup['name']) ?></div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Ürün</th>
                                        <th class="num">Alkop Depo</th>
                                        <th class="num">Palet</th>
                                        <th class="raf">Raf</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subGroup['products'] as $product) { ?>
                                        <tr>
                                            <td class="product"><?= htmlspecialchars($product['name']) ?></td>
                                            <td class="num"><?= formatAdet($product['depo']) ?></td>
                                            <td class="num"><?= formatAdet($product['palet']) ?></td>
                                            <td class="raf"><?php
                                                $raf = trim((string) $product['raf']);
                                                echo $raf !== '' ? htmlspecialchars($raf) : '<span class="muted">—</span>';
                                            ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                </section>
            <?php } ?>
        <?php } ?>
    </div>
</body>
</html>
