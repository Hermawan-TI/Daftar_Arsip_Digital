<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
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
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
        }
        .info p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #666;
        }
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM ARSIP DIGITAL</h1>
        <h2><?= $title ?></h2>
    </div>

    <div class="info">
        <p><strong>Instansi:</strong> <?= esc($instansi_name) ?></p>
        <p><strong>Tanggal Cetak:</strong> <?= date('d/m/Y H:i:s') ?></p>
        <p><strong>Total Arsip:</strong> <?= count($arsip_list) ?> arsip</p>
    </div>

    <?php if (empty($arsip_list)): ?>
        <div class="text-center" style="padding: 50px;">
            <p>Tidak ada data arsip ditemukan</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th width="3%">No</th>
                    <th width="30%">Judul Daftar Arsip</th>
                    <th width="12%">Nomor Daftar Arsip</th>
                    <th width="8%">Tahun</th>
                    <th width="20%">Kategori</th>
                    <th width="20%">Instansi/OPD</th>
                    <th width="7%">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($arsip_list as $arsip): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td>
                            <strong><?= esc($arsip['judul']) ?></strong>
                            <?php if (!empty($arsip['deskripsi'])): ?>
                                <br><small style="color: #666;"><?= esc(substr($arsip['deskripsi'], 0, 60)) ?><?= strlen($arsip['deskripsi']) > 60 ? '...' : '' ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="text-center"><?= esc($arsip['nomor_daftar_arsip']) ?></td>
                        <td class="text-center"><?= esc($arsip['tahun']) ?></td>
                        <td><?= esc($arsip['nama_kategori']) ?></td>
                        <td><?= esc($arsip['nama_instansi'] ?? 'Tidak ada') ?></td>
                        <td class="text-center">
                            <?php
                            switch($arsip['status_daftar_arsip']) {
                                case 'aktif': echo 'Aktif'; break;
                                case 'inaktif': echo 'Inaktif'; break;
                                default: echo '-';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>