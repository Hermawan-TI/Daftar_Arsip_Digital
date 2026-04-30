<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArsipModel;
use App\Models\KategoriModel;
use App\Models\InstansiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanAdmin extends BaseController
{
    protected $arsipModel;
    protected $kategoriModel;
    protected $instansiModel;
    protected $db;

    public function __construct()
    {
        $this->arsipModel = new ArsipModel();
        $this->kategoriModel = new KategoriModel();
        $this->instansiModel = new InstansiModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $data = [
            'title' => 'Laporan',
        ];

        return view('admin/laporan/index', $data);
    }

    public function perTahun()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $arsipPerBulan = $this->arsipModel
            ->select('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->groupBy('MONTH(created_at)')
            ->findAll();

        $data = [
            'title' => 'Laporan Per Tahun',
            'tahun' => $tahun,
            'arsip_per_bulan' => $arsipPerBulan,
            'total' => $this->arsipModel->where('YEAR(created_at)', $tahun)->countAllResults(),
        ];

        return view('admin/laporan/per_tahun', $data);
    }

    public function perBulan()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $bulan = $this->request->getGet('bulan') ?? date('n'); // Use 'n' for numeric month without leading zeros

        // Get daily data for the selected month
        $arsipPerHari = $this->arsipModel
            ->select('DAY(created_at) as hari, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->where('MONTH(created_at)', $bulan)
            ->groupBy('DAY(created_at)')
            ->orderBy('hari', 'ASC')
            ->findAll();

        // Get monthly data for the year
        $arsipPerBulan = $this->arsipModel
            ->select('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->groupBy('MONTH(created_at)')
            ->findAll();

        $data = [
            'title' => 'Laporan Per Bulan',
            'tahun' => $tahun,
            'bulan' => $bulan,
            'arsip_per_hari' => $arsipPerHari,
            'arsip_per_bulan' => $arsipPerBulan,
            'total_bulan' => $this->arsipModel->where('YEAR(created_at)', $tahun)->where('MONTH(created_at)', $bulan)->countAllResults(),
        ];

        return view('admin/laporan/per_bulan', $data);
    }

    public function perHari()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $hari = $this->request->getGet('hari') ?? date('j');

        // Get detailed data with time for the selected day
        $arsipDetail = $this->arsipModel
            ->select('id, judul, nomor_daftar_arsip, created_at')
            ->where('YEAR(created_at)', $tahun)
            ->where('MONTH(created_at)', $bulan)
            ->where('DAY(created_at)', $hari)
            ->orderBy('created_at', 'ASC')
            ->findAll();

        // Get daily data for the month
        $arsipPerHari = $this->arsipModel
            ->select('DAY(created_at) as hari, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->where('MONTH(created_at)', $bulan)
            ->groupBy('DAY(created_at)')
            ->orderBy('hari', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Laporan Per Hari',
            'tahun' => $tahun,
            'bulan' => $bulan,
            'hari' => $hari,
            'arsip_detail' => $arsipDetail,
            'arsip_per_hari' => $arsipPerHari,
            'total_hari' => count($arsipDetail),
        ];

        return view('admin/laporan/per_hari', $data);
    }

    public function downloadPerTahun()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $arsipPerBulan = $this->arsipModel
            ->select('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->groupBy('MONTH(created_at)')
            ->findAll();

        $total = $this->arsipModel->where('YEAR(created_at)', $tahun)->countAllResults();

        $bulan_nama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $data_bulan = [];
        foreach ($arsipPerBulan as $item) {
            $data_bulan[$item['bulan']] = $item['jumlah'];
        }

        // Create Excel file
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set title
        $sheet->setCellValue('A1', 'LAPORAN DAFTAR ARSIP PER TAHUN ' . $tahun);
        $sheet->mergeCells('A1:C1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Set headers
        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Bulan');
        $sheet->setCellValue('C3', 'Jumlah Daftar Arsip');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2EFDA']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:C3')->applyFromArray($headerStyle);
        
        // Fill data
        $row = 4;
        for ($i = 1; $i <= 12; $i++) {
            $jumlah = $data_bulan[$i] ?? 0;
            $sheet->setCellValue('A' . $row, $i);
            $sheet->setCellValue('B' . $row, $bulan_nama[$i]);
            $sheet->setCellValue('C' . $row, $jumlah);
            $sheet->getStyle('A' . $row . ':C' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }
        
        // Add total
        $sheet->setCellValue('B' . $row, 'TOTAL');
        $sheet->setCellValue('C' . $row, $total);
        $sheet->getStyle('B' . $row . ':C' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':C' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Auto size columns
        $sheet->getColumnDimension('A')->setWidth(10);
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->getColumnDimension('C')->setWidth(25);
        
        // Center align numeric columns
        $sheet->getStyle('A4:A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C4:C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $filename = 'Laporan_Per_Tahun_' . $tahun . '_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function downloadPerBulan()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $bulan = $this->request->getGet('bulan') ?? date('n');

        $arsipPerHari = $this->arsipModel
            ->select('DAY(created_at) as hari, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->where('MONTH(created_at)', $bulan)
            ->groupBy('DAY(created_at)')
            ->orderBy('hari', 'ASC')
            ->findAll();

        $total = $this->arsipModel->where('YEAR(created_at)', $tahun)->where('MONTH(created_at)', $bulan)->countAllResults();

        $bulan_nama = [
            '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
            '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
            '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        $data_hari = [];
        foreach ($arsipPerHari as $item) {
            $data_hari[$item['hari']] = $item['jumlah'];
        }

        // Create Excel file
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set title
        $sheet->setCellValue('A1', 'LAPORAN DAFTAR ARSIP PER BULAN ' . strtoupper($bulan_nama[$bulan]) . ' ' . $tahun);
        $sheet->mergeCells('A1:C1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Set headers
        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Hari');
        $sheet->setCellValue('C3', 'Jumlah Daftar Arsip');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2EFDA']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:C3')->applyFromArray($headerStyle);
        
        // Fill data
        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $row = 4;
        for ($i = 1; $i <= $days_in_month; $i++) {
            $jumlah = $data_hari[$i] ?? 0;
            $sheet->setCellValue('A' . $row, $i);
            $sheet->setCellValue('B' . $row, $i);
            $sheet->setCellValue('C' . $row, $jumlah);
            $sheet->getStyle('A' . $row . ':C' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $row++;
        }
        
        // Add total
        $sheet->setCellValue('B' . $row, 'TOTAL');
        $sheet->setCellValue('C' . $row, $total);
        $sheet->getStyle('B' . $row . ':C' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':C' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Auto size columns
        $sheet->getColumnDimension('A')->setWidth(10);
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->getColumnDimension('C')->setWidth(25);
        
        // Center align numeric columns
        $sheet->getStyle('A4:A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C4:C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $filename = 'Laporan_Per_Bulan_' . $bulan_nama[$bulan] . '_' . $tahun . '_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function downloadPerHari()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $hari = $this->request->getGet('hari') ?? date('d');

        // Get detailed data with time for the selected day
        $arsipDetail = $this->arsipModel
            ->select('id, judul, nomor_daftar_arsip, created_at')
            ->where('YEAR(created_at)', $tahun)
            ->where('MONTH(created_at)', $bulan)
            ->where('DAY(created_at)', $hari)
            ->orderBy('created_at', 'ASC')
            ->findAll();

        $total = count($arsipDetail);

        // Create Excel file
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set title
        $sheet->setCellValue('A1', 'LAPORAN DAFTAR ARSIP PER HARI ' . $hari . '-' . $bulan . '-' . $tahun);
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Set headers
        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Waktu (Jam:Menit)');
        $sheet->setCellValue('C3', 'Nomor Daftar Arsip');
        $sheet->setCellValue('D3', 'Judul Daftar Arsip');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2EFDA']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:D3')->applyFromArray($headerStyle);
        
        // Fill data
        $row = 4;
        $no = 1;
        foreach ($arsipDetail as $arsip) {
            $waktu = date('H:i', strtotime($arsip['created_at']));
            
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $waktu);
            $sheet->setCellValue('C' . $row, $arsip['nomor_daftar_arsip']);
            $sheet->setCellValue('D' . $row, $arsip['judul']);
            
            $sheet->getStyle('A' . $row . ':D' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getStyle('D' . $row)->getAlignment()->setWrapText(true);
            
            $row++;
            $no++;
        }
        
        // Add total
        $sheet->setCellValue('B' . $row, 'TOTAL');
        $sheet->setCellValue('C' . $row, $total . ' arsip');
        $sheet->mergeCells('C' . $row . ':D' . $row);
        $sheet->getStyle('B' . $row . ':D' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':D' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Auto size columns
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(22);
        $sheet->getColumnDimension('D')->setWidth(50);
        
        // Center align specific columns
        $sheet->getStyle('A4:A' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B4:B' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $filename = 'Laporan_Per_Hari_' . $hari . '-' . $bulan . '-' . $tahun . '_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function downloadPerTahunPdf()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $arsipPerBulan = $this->arsipModel
            ->select('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->groupBy('MONTH(created_at)')
            ->findAll();

        $total = $this->arsipModel->where('YEAR(created_at)', $tahun)->countAllResults();

        $bulan_nama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $data_bulan = [];
        foreach ($arsipPerBulan as $item) {
            $data_bulan[$item['bulan']] = $item['jumlah'];
        }

        $data = [
            'title' => 'Laporan Per Tahun ' . $tahun,
            'tahun' => $tahun,
            'bulan_nama' => $bulan_nama,
            'data_bulan' => $data_bulan,
            'total' => $total
        ];

        return view('admin/laporan/print_per_tahun', $data);
    }

    public function downloadPerBulanPdf()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $bulan = $this->request->getGet('bulan') ?? date('n');

        $arsipPerHari = $this->arsipModel
            ->select('DAY(created_at) as hari, COUNT(*) as jumlah')
            ->where('YEAR(created_at)', $tahun)
            ->where('MONTH(created_at)', $bulan)
            ->groupBy('DAY(created_at)')
            ->orderBy('hari', 'ASC')
            ->findAll();

        $total = $this->arsipModel->where('YEAR(created_at)', $tahun)->where('MONTH(created_at)', $bulan)->countAllResults();

        $bulan_nama = [
            '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
            '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
            '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        $data_hari = [];
        foreach ($arsipPerHari as $item) {
            $data_hari[$item['hari']] = $item['jumlah'];
        }

        $data = [
            'title' => 'Laporan Per Bulan ' . $bulan_nama[$bulan] . ' ' . $tahun,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'bulan_nama' => $bulan_nama[$bulan],
            'data_hari' => $data_hari,
            'total' => $total
        ];

        return view('admin/laporan/print_per_bulan', $data);
    }

    public function downloadPerHariPdf()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $hari = $this->request->getGet('hari') ?? date('j');

        // Get detailed data with time for the selected day
        $arsipDetail = $this->arsipModel
            ->select('id, judul, nomor_daftar_arsip, created_at')
            ->where('YEAR(created_at)', $tahun)
            ->where('MONTH(created_at)', $bulan)
            ->where('DAY(created_at)', $hari)
            ->orderBy('created_at', 'ASC')
            ->findAll();

        $total = count($arsipDetail);

        $bulan_nama = [
            '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
            '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
            '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        $data = [
            'title' => 'Laporan Per Hari ' . $hari . ' ' . $bulan_nama[$bulan] . ' ' . $tahun,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'hari' => $hari,
            'bulan_nama' => $bulan_nama[$bulan],
            'arsip_detail' => $arsipDetail,
            'total' => $total
        ];

        return view('admin/laporan/print_per_hari', $data);
    }

    public function semuaArsip()
    {
        $instansiId = $this->request->getGet('instansi_id');
        $perPage = (int)($this->request->getGet('per_page') ?? 10); // Jumlah data per halaman
        
        // Validasi per_page
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }
        
        $builder = $this->arsipModel
            ->select('daftar_arsip.*, instansi.nama_instansi')
            ->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left');
            
        if ($instansiId && $instansiId != '' && $instansiId != '0') {
            $builder->where('daftar_arsip.instansi_id', $instansiId);
        }
        
        // Get paginated results
        $arsipList = $builder->orderBy('daftar_arsip.created_at', 'DESC')->paginate($perPage, 'default');
        $pager = $this->arsipModel->pager;

        // Add filter parameters to pagination links
        $pagerParams = [];
        if ($instansiId) {
            $pagerParams[] = 'instansi_id';
        }
        if ($this->request->getGet('per_page')) {
            $pagerParams[] = 'per_page';
        }
        if (!empty($pagerParams)) {
            $pager->only($pagerParams);
        }

        // Get kategori for each arsip
        $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
        foreach ($arsipList as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : '-';
        }

        // Get all instansi for filter dropdown
        $instansiList = $this->instansiModel->getAll();

        // Get total count for display
        $totalBuilder = $this->arsipModel;
        if ($instansiId && $instansiId != '' && $instansiId != '0') {
            $totalBuilder->where('instansi_id', $instansiId);
        }
        $totalCount = $totalBuilder->countAllResults();

        $data = [
            'title' => 'Laporan Semua Daftar Arsip',
            'arsip_list' => $arsipList,
            'instansi_list' => $instansiList,
            'selected_instansi' => $instansiId,
            'pager' => $pager,
            'total_count' => $totalCount,
            'per_page' => $perPage,
        ];

        return view('admin/laporan/semua_arsip', $data);
    }

    public function downloadSemuaArsip()
    {
        $instansiId = $this->request->getGet('instansi_id');
        $singleId = $this->request->getGet('single');
        
        $builder = $this->arsipModel
            ->select('daftar_arsip.*, instansi.nama_instansi')
            ->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left');
            
        if ($singleId) {
            // Download single arsip
            $builder->where('daftar_arsip.id', $singleId);
        } elseif ($instansiId && $instansiId != '' && $instansiId != '0') {
            $builder->where('daftar_arsip.instansi_id', $instansiId);
        }
        
        $arsipList = $builder->orderBy('daftar_arsip.created_at', 'DESC')->findAll();

        // Get kategori for each arsip
        $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
        foreach ($arsipList as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : '-';
        }

        // Create Excel file
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set title
        $titleText = 'LAPORAN DAFTAR ARSIP';
        if ($singleId && !empty($arsipList)) {
            $titleText .= ' - ' . strtoupper($arsipList[0]['judul']);
        } elseif ($instansiId && $instansiId != '0') {
            $instansi = $this->instansiModel->find($instansiId);
            if ($instansi) {
                $titleText .= ' - ' . strtoupper($instansi['nama_instansi']);
            }
        }
        
        $sheet->setCellValue('A1', $titleText);
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Set headers
        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Judul Daftar Arsip');
        $sheet->setCellValue('C3', 'Nomor Daftar Arsip');
        $sheet->setCellValue('D3', 'Tahun');
        $sheet->setCellValue('E3', 'Kategori');
        $sheet->setCellValue('F3', 'Instansi/OPD');
        $sheet->setCellValue('G3', 'Status');
        $sheet->setCellValue('H3', 'Tanggal Upload');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2EFDA']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A3:H3')->applyFromArray($headerStyle);
        
        // Fill data
        $row = 4;
        $no = 1;
        foreach ($arsipList as $arsip) {
            $tanggal = date('d/m/Y H:i', strtotime($arsip['created_at']));
            $status = ucfirst($arsip['status_daftar_arsip']);
            
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $arsip['judul']);
            $sheet->setCellValue('C' . $row, $arsip['nomor_daftar_arsip']);
            $sheet->setCellValue('D' . $row, $arsip['tahun']);
            $sheet->setCellValue('E' . $row, $arsip['nama_kategori']);
            $sheet->setCellValue('F' . $row, $arsip['nama_instansi']);
            $sheet->setCellValue('G' . $row, $status);
            $sheet->setCellValue('H' . $row, $tanggal);
            
            $sheet->getStyle('A' . $row . ':H' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getStyle('A' . $row . ':H' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
            $sheet->getStyle('B' . $row)->getAlignment()->setWrapText(true);
            
            $row++;
            $no++;
        }
        
        // Auto size columns
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(40);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('E')->setWidth(25);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(12);
        $sheet->getColumnDimension('H')->setWidth(18);
        
        // Center align specific columns
        $sheet->getStyle('A4:A' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D4:D' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G4:G' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H4:H' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $filename = 'Laporan_Arsip';
        if ($singleId) {
            $filename .= '_' . $arsipList[0]['nomor_daftar_arsip'];
        } elseif ($instansiId && $instansiId != '0') {
            $instansi = $this->instansiModel->find($instansiId);
            if ($instansi) {
                $filename .= '_' . str_replace(' ', '_', $instansi['nama_instansi']);
            }
        } else {
            $filename .= '_Semua';
        }
        $filename .= '_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function downloadSemuaArsipPdf()
    {
        $instansiId = $this->request->getGet('instansi_id');
        $singleId = $this->request->getGet('single');
        
        $builder = $this->arsipModel
            ->select('daftar_arsip.*, instansi.nama_instansi')
            ->join('instansi', 'instansi.id = daftar_arsip.instansi_id', 'left');
            
        if ($singleId) {
            // Print single arsip
            $builder->where('daftar_arsip.id', $singleId);
        } elseif ($instansiId && $instansiId != '' && $instansiId != '0') {
            $builder->where('daftar_arsip.instansi_id', $instansiId);
        }
        
        $arsipList = $builder->orderBy('daftar_arsip.created_at', 'DESC')->findAll();

        // Get kategori for each arsip
        $arsipKategoriModel = new \App\Models\ArsipKategoriModel();
        foreach ($arsipList as &$arsip) {
            $kategoriList = $arsipKategoriModel->getKategoriByArsip($arsip['id']);
            $kategoriNames = array_column($kategoriList, 'nama_kategori');
            $arsip['nama_kategori'] = !empty($kategoriNames) ? implode(', ', $kategoriNames) : '-';
        }

        $titleSuffix = 'Semua Instansi';
        if ($singleId && !empty($arsipList)) {
            $titleSuffix = 'Arsip: ' . $arsipList[0]['judul'];
        } elseif ($instansiId && $instansiId != '0') {
            $instansi = $this->instansiModel->find($instansiId);
            if ($instansi) {
                $titleSuffix = $instansi['nama_instansi'];
            }
        }

        $data = [
            'title' => 'Laporan Daftar Arsip - ' . $titleSuffix,
            'arsip_list' => $arsipList,
            'instansi_name' => $titleSuffix,
        ];

        return view('admin/laporan/print_semua_arsip', $data);
    }
}