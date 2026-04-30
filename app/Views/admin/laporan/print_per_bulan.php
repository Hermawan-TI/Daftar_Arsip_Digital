<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }
        .info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM INFORMASI ARSIP DIGITAL</h1>
        <h2><?= $title ?></h2>
        <p>Tanggal Cetak: <?= date('d/m/Y H:i:s') ?></p>
    </div>

    <div class="info">
        <p><strong>Periode:</strong> <?= $bulan_nama ?> <?= $tahun ?></p>
        <p><strong>Total Daftar Arsip:</strong> <?= number_format($total) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="30%">Hari</th>
                <th width="30%">Jumlah Daftar Arsip</th>
                <th width="30%">Persentase</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $days_in_month = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
            for ($i = 1; $i <= $days_in_month; $i++): 
                $jumlah = $data_hari[$i] ?? 0;
                $persentase = $total > 0 ? ($jumlah / $total * 100) : 0;
            ?>
                <tr>
                    <td class="text-center"><?= $i ?></td>
                    <td class="text-center"><?= $i ?></td>
                    <td class="text-center"><?= number_format($jumlah) ?></td>
                    <td class="text-center"><?= number_format($persentase, 2) ?>%</td>
                </tr>
            <?php endfor; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2" class="text-center"><strong>TOTAL</strong></td>
                <td class="text-center"><strong><?= number_format($total) ?></strong></td>
                <td class="text-center"><strong>100%</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Tanjungpinang, <?= date('d F Y') ?></p>
        <br><br><br>
        <p>Administrator Sistem</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>