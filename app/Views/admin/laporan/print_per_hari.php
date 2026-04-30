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
        <p><strong>Tanggal:</strong> <?= $hari ?> <?= $bulan_nama ?> <?= $tahun ?></p>
        <p><strong>Total Daftar Arsip:</strong> <?= number_format($total) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">No</th>
                <th width="15%">Waktu (Jam:Menit)</th>
                <th width="22%">Nomor Daftar Arsip</th>
                <th width="55%">Judul Daftar Arsip</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($arsip_detail)): ?>
                <?php $no = 1; ?>
                <?php foreach ($arsip_detail as $arsip): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= date('H:i', strtotime($arsip['created_at'])) ?></td>
                        <td><?= esc($arsip['nomor_daftar_arsip']) ?></td>
                        <td><?= esc($arsip['judul']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data arsip pada tanggal ini</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
                <td><strong><?= number_format($total) ?> arsip</strong></td>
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