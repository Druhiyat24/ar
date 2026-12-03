<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=projection_history_" . $header['doc_number'] . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Generate dates from periode_dari to periode_sampai
$start    = new DateTime($header['periode_dari']);
$end      = new DateTime($header['periode_sampai']);
$end->modify('+1 day');
$interval = new DateInterval('P1D');
$period   = new DatePeriod($start, $interval, $end);

$dates = [];
foreach ($period as $dt) {
    $dates[] = $dt->format('Y-m-d');
}

// Nilai kolom tanggal = Collection Amount, dihitung amount_idr x (collection /
// total invoice) supaya history lama (Receivable Amount-nya dari nilai penuh
// invoice) tetap benar. Alasan lengkap: histNetAmount() di history_projection_report.php.
$netAmount = function ($r) {
    $ti = (float) $r['total_invoice'];
    return $ti != 0 ? (float) $r['amount_idr'] * (float) $r['collection_amount'] / $ti : (float) $r['amount_idr'];
};

// Nilai kolom tanggal diambil dari POTRET yang disimpan waktu dokumennya
// dibuat (data_harian). Dihitung ulang di sini tidak bisa: kolom harian di
// laporan juga memuat alokasi yang benar-benar diterima untuk invoice yang
// jatuh temponya di luar periode, dan itu sumbernya tbl_alokasi.
//
// Dokumen yang dibuat SEBELUM migrations/20261203b belum punya potretnya -
// untuk itu dipakai cara lama, yang cuma mengenali baris yang jatuh temponya
// di dalam periode.
$nilaiTgl = function ($r, $dt) use ($netAmount) {
    if (isset($r['data_harian']) && $r['data_harian'] !== '' && $r['data_harian'] !== null) {
        $peta = json_decode($r['data_harian'], true);
        if (is_array($peta)) { return isset($peta[$dt]) ? (float) $peta[$dt] : 0.0; }
    }
    return ($r['duedate_update'] === $dt) ? $netAmount($r) : 0.0;
};
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Projection History <?= $header['doc_number']; ?></title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial;
            font-size: 11pt;
        }
        th, td { padding: 4px 8px; }
        th { text-align: center; font-weight: bold; }
        .header-title { font-family: Arial; font-size: 12pt; font-weight: bold; }
        .header-sub   { font-family: Arial; font-size: 11pt; }
        .text-center  { text-align: center; }
        .number       { text-align: right; mso-number-format: '\#\,\#\#0\.00'; }
        .bg-header    { background-color: #FFE4C4; }
        .bg-proj      { background-color: #90EE90; }
    </style>
</head>
<body>

<div class="header-title">PROJECTION REPORT — HISTORY</div>
<div class="header-sub">Doc Number : <?= $header['doc_number']; ?></div>
<div class="header-sub">Period     : <?= date('d M Y', strtotime($header['periode_dari'])); ?> s/d <?= date('d M Y', strtotime($header['periode_sampai'])); ?></div>
<!-- <p class="header-sub">Saved By   : <?= $header['created_by']; ?> &nbsp;|&nbsp; <?= $header['created_at']; ?></p>
 -->
<table border="1">
    <thead>
        <tr>
            <th class="bg-header" rowspan="2">No</th>
            <th class="bg-header" rowspan="2" style="width:300px;">Customer</th>
            <th class="bg-header" rowspan="2" style="width:200px;">Invoice No</th>
            <th class="bg-header" rowspan="2">Invoice Date</th>
            <th class="bg-header" rowspan="2">Destination</th>
            <th class="bg-header" rowspan="2">Order Type</th>
            <th class="bg-header" rowspan="2">Due Date</th>
            <th class="bg-header" rowspan="2">Expected Collection Date</th>
            <th class="bg-header" rowspan="2">Payment Term</th>
            <th class="bg-header" rowspan="2">Currency</th>
            <th class="bg-header" rowspan="2" style="width:130px;">Invoice Amount</th>
            <th class="bg-header" rowspan="2" style="width:130px;">Rate</th>
            <th class="bg-header" colspan="5" style="width:130px; text-align:left; vertical-align:top;">Receivable Amount</th>
            <th class="bg-proj" colspan="<?= count($dates); ?>">Projected Cash Inflow from Accounts Receivable</th>
            <!-- Diminta tim AR 5 Nov 2026, urutannya sama dengan modal Detail. -->
            <th class="bg-header" rowspan="2" style="width:110px;">Type</th>
            <th class="bg-header" rowspan="2" style="width:220px;">Bank &amp; Acc No</th>
        </tr>
        <tr>
            <th class="bg-header" style="width:130px;">Tax Base</th>
            <th class="bg-header" style="width:130px;">VAT</th>
            <th class="bg-header" style="width:130px;">Total Invoice</th>
            <th class="bg-header" style="width:130px;">Income Tax Art 23</th>
            <th class="bg-header" style="width:130px;">Collection Amount</th>
            <?php foreach ($dates as $dt): ?>
            <th class="bg-proj" style="width:130px;"><?= date('d M Y', strtotime($dt)); ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>

    <tbody>
    <?php
    $no          = 1;
    $grand_total = 0;

    foreach ($detail as $r):
        $grand_total += (float)$r['amount_idr'];
    ?>
        <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= htmlspecialchars($r['customer']); ?></td>
            <td><?= htmlspecialchars($r['no_invoice']); ?></td>
            <td class="text-center"><?= $r['inv_date'] ? date('d M Y', strtotime($r['inv_date'])) : ''; ?></td>
            <td class="text-center"><?= htmlspecialchars($r['shipp']); ?></td>
            <td class="text-center"><?= htmlspecialchars($r['type_so'] ?: '-'); ?></td>
            <td class="text-center"><?= $r['duedate'] ? date('d M Y', strtotime($r['duedate'])) : ''; ?></td>
            <td class="text-center">
                <?= (!empty($r['duedate_update']) && $r['duedate_update'] !== '0000-00-00')
                    ? date('d M Y', strtotime($r['duedate_update'])) : ''; ?>
            </td>
            <td class="text-center"><?= $r['top']; ?></td>
            <td class="text-center"><?= htmlspecialchars($r['curr']); ?></td>
            <td class="number"><?= number_format((float)$r['amount'], 2); ?></td>
            <td class="number"><?= number_format((float)$r['rate'], 2); ?></td>
            <td class="number"><?= number_format((float)$r['tax_base'], 2); ?></td>
            <td class="number"><?= number_format((float)$r['tax_vat'], 2); ?></td>
            <td class="number"><?= number_format((float)$r['total_invoice'], 2); ?></td>
            <td class="number"><?= number_format((float)$r['income_tax_23'], 2); ?></td>
            <td class="number"><?= number_format((float)$r['collection_amount'], 2); ?></td>

            <?php foreach ($dates as $dt):
                $val = $nilaiTgl($r, $dt);
            ?>
            <td class="number"><?= $val != 0 ? number_format($val, 2) : 0; ?></td>
            <?php endforeach; ?>

            <td class="text-center"><?= htmlspecialchars(!empty($r['doc_type']) ? $r['doc_type'] : '-'); ?></td>
            <td><?= htmlspecialchars(!empty($r['bank_acc']) ? $r['bank_acc'] : '-'); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>

    <!-- Baris TOTAL. Dulu dimatikan dan susunannya ketinggalan - colspan 11
         lalu satu angka, susunan sebelum kelompok Receivable Amount ada.
         Dihidupkan lagi & ditulis ulang atas permintaan tim AR 5 Nov 2026,
         susunannya sama dengan baris TOTAL di modal Detail.

         Invoice Amount & Rate sengaja TIDAK dijumlahkan: isinya campur mata
         uang asli, jadi jumlahnya tidak berarti apa pun.

         Warna selnya DITULIS LANGSUNG di style, bukan lewat kelas kedua:
         Excel mengabaikan class yang isinya dua nama kelas sekaligus
         (class="bg-header number"), jadi sel angka di baris ini sempat keluar
         putih sementara sel TOTAL di sebelahnya - yang kelasnya cuma satu -
         tetap berwarna. Satu kelas saja per sel, sisanya inline. -->
    <tfoot>
        <tr>
            <td class="bg-header" colspan="12" style="text-align:center; font-weight:bold;">TOTAL</td>
            <?php
            $jml = array('tax_base' => 0, 'tax_vat' => 0, 'total_invoice' => 0,
                         'income_tax_23' => 0, 'collection_amount' => 0);
            foreach ($detail as $r) {
                foreach ($jml as $k => $v) { $jml[$k] = $v + (float) $r[$k]; }
            }
            ?>
            <?php foreach ($jml as $v): ?>
            <td class="number" style="background-color:#FFE4C4; font-weight:bold;"><?= number_format($v, 2); ?></td>
            <?php endforeach; ?>
            <?php foreach ($dates as $dt):
                $sub = 0;
                foreach ($detail as $r) {
                    $sub += $nilaiTgl($r, $dt);
                }
            ?>
            <td class="number" style="background-color:#90EE90; font-weight:bold;"><?= number_format($sub, 2); ?></td>
            <?php endforeach; ?>
            <td class="bg-header"></td>
            <td class="bg-header"></td>
        </tr>
    </tfoot>
</table>

</body>
</html>
