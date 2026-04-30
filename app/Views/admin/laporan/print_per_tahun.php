<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= $title ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: white;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .title { 
            font-size: 20px; 
            font-weight: bold; 
            margin-bottom: 10px; 
            color: #333;
        }
        .subtitle { 
            font-size: 14px; 
            color: #666; 
            margin-bottom: 5px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 12px 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f8f9fa; 
            font-weight: bold; 
            text-align: center; 
            color: #333;
        }
        .text-center { text-align: center; }
        .total-row { 
            background-color: #e3f2fd; 
            font-weight: bold; 
        }
        .footer { 
            margin-top: 40px; 
            font-size: 12px; 
            color: #666; 
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .no-print {
            margin-bottom: 20px;
            text-align: center;
        }
        .print-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 5px;
        }
        .print-btn:hover {
            background: #0056b3;
        }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
            .header { border-bottom: 2px solid #000; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="print-btn" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak PDF
        </button>
        <button class="print-btn" onclick="window.close()" style="background: #6c757d;">
            <i class="bi bi-x"></i> Tutup
        </button>
    </div>

    <div class="header">
        <div class="title">LAPORAN DAFTAR ARSIP PER TAHUN <?= $tahun ?></div>
        <div class="subtitle">Sistem Arsip Digital</div>
        <div class="subtitle">Dicetak pada: <?= date('d F Y H:i:s') ?></div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="60%">Bulan</th>
                <th width="30%">Jumlah Daftar Arsip</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 1; $i <= 12; $i++): 
                $jumlah = $data_bulan[$i] ?? 0;
            ?>
                <tr>
                    <td class="text-center"><?= $i ?></td>
                    <td><?= $bulan_nama[$i] ?></td>
                    <td class="text-center"><?= number_format($jumlah) ?></td>
                </tr>
            <?php endfor; ?>
            <tr class="total-row">
                <td class="text-center"></td>
                <td><strong>TOTAL</strong></td>
                <td class="text-center"><strong><?= number_format($total) ?></strong></td>
            </tr>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Arsip Digital</p>
        <p>Tanggal cetak: <?= date('d F Y H:i:s') ?></p>
    </div>

    <script>
        // Auto print when opened in new window
        if (window.location.search.includes('autoprint=1')) {
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                }, 500);
            };
        }
    </script>
</body>
</html>