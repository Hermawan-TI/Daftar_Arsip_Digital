<?php

namespace App\Controllers;

use App\Models\ArsipModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Arsip extends BaseController
{
    protected $arsipModel;

    public function __construct()
    {
        $this->arsipModel = new ArsipModel();
    }

    public function detail($id)
    {
        $arsip = $this->arsipModel->getArsipWithRelations($id);

        if (!$arsip || $arsip['status_daftar_arsip'] !== 'aktif') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Arsip tidak ditemukan atau tidak dapat diakses');
        }

        // Increment akses
        $this->arsipModel->incrementAkses($id);

        $data = [
            'title' => $arsip['judul'],
            'arsip' => $arsip,
        ];

        return view('public/detail', $data);
    }

    public function download($id)
    {
        $arsip = $this->arsipModel->find($id);

        if (!$arsip || $arsip['status_daftar_arsip'] !== 'aktif') {
            return redirect()->back()->with('error', 'Arsip tidak ditemukan atau tidak dapat diakses');
        }

        $filePath = WRITEPATH . 'uploads/' . $arsip['file_path'];

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File tidak ditemukan');
        }

        return $this->response->download($filePath, null)->setFileName($arsip['nama_file']);
    }

    public function preview($id)
    {
        $arsip = $this->arsipModel->find($id);

        if (!$arsip || $arsip['status_daftar_arsip'] !== 'aktif') {
            return $this->response->setStatusCode(404)->setBody('File tidak ditemukan atau tidak dapat diakses');
        }

        $filePath = WRITEPATH . 'uploads/' . $arsip['file_path'];

        if (!file_exists($filePath)) {
            return $this->response->setStatusCode(404)->setBody('File tidak ditemukan');
        }

        // Get file extension
        $ext = strtolower(pathinfo($arsip['nama_file'], PATHINFO_EXTENSION));
        
        // Set appropriate MIME type based on extension
        $mimeTypes = [
            // Images
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'webp' => 'image/webp',
            
            // PDF
            'pdf' => 'application/pdf',
            
            // Text files
            'txt' => 'text/plain',
            'rtf' => 'application/rtf',
            'csv' => 'text/csv',
            'json' => 'application/json',
            'xml' => 'application/xml',
            'html' => 'text/html',
            'css' => 'text/css',
            'js' => 'application/javascript',
            
            // Office documents
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            
            // Video
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'webm' => 'video/webm',
            
            // Audio
            'mp3' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'aac' => 'audio/aac',
            'm4a' => 'audio/mp4',
            
            // Archives
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
            '7z' => 'application/x-7z-compressed',
            'tar' => 'application/x-tar',
            'gz' => 'application/gzip'
        ];

        $mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';
        
        // For text files, ensure UTF-8 encoding
        if (in_array($ext, ['txt', 'csv', 'json', 'xml', 'html', 'css', 'js', 'php', 'py', 'java', 'cpp', 'c', 'sql'])) {
            $mimeType .= '; charset=utf-8';
        }
        
        // Set headers
        $response = $this->response
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Length', filesize($filePath))
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setHeader('Last-Modified', gmdate('D, d M Y H:i:s', filemtime($filePath)) . ' GMT');

        // For images, PDF, video, audio - display inline
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'pdf', 'mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'mp3', 'wav', 'ogg', 'aac', 'm4a'])) {
            $response->setHeader('Content-Disposition', 'inline; filename="' . $arsip['nama_file'] . '"');
        } else {
            // For other files, suggest download but allow inline if browser supports it
            $response->setHeader('Content-Disposition', 'inline; filename="' . $arsip['nama_file'] . '"');
        }

        // For text files, read and return content with proper encoding
        if (in_array($ext, ['txt', 'csv', 'json', 'xml', 'html', 'css', 'js', 'php', 'py', 'java', 'cpp', 'c', 'sql'])) {
            $content = file_get_contents($filePath);
            // Convert to UTF-8 if needed
            if (!mb_check_encoding($content, 'UTF-8')) {
                $content = mb_convert_encoding($content, 'UTF-8', 'auto');
            }
            return $response->setBody($content);
        }

        // For binary files, stream the content
        return $response->setBody(file_get_contents($filePath));
    }

    public function previewExcel($id)
    {
        $arsip = $this->arsipModel->find($id);

        if (!$arsip || $arsip['status_daftar_arsip'] !== 'aktif') {
            return $this->response->setJSON(['error' => 'File tidak ditemukan atau tidak dapat diakses']);
        }

        $filePath = WRITEPATH . 'uploads/' . $arsip['file_path'];

        if (!file_exists($filePath)) {
            return $this->response->setJSON(['error' => 'File tidak ditemukan']);
        }

        $ext = strtolower(pathinfo($arsip['nama_file'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, ['xlsx', 'xls'])) {
            return $this->response->setJSON(['error' => 'File bukan format Excel yang didukung']);
        }

        try {
            // Load the spreadsheet
            $spreadsheet = IOFactory::load($filePath);
            $worksheets = [];
            
            // Process all worksheets
            foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
                $sheetName = $worksheet->getTitle();
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();
                $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
                
                // Limit the number of rows and columns for performance
                $maxRows = min($highestRow, 1000);
                $maxCols = min($highestColumnIndex, 50);
                
                $sheetData = [];
                
                // Read data row by row
                for ($row = 1; $row <= $maxRows; $row++) {
                    $rowData = [];
                    
                    for ($col = 1; $col <= $maxCols; $col++) {
                        $cell = $worksheet->getCellByColumnAndRow($col, $row);
                        $value = $cell->getValue();
                        $formattedValue = $cell->getFormattedValue();
                        
                        // Handle different data types
                        if (Date::isDateTime($cell)) {
                            // Format dates properly
                            $dateValue = Date::excelToDateTimeObject($value);
                            $cellValue = $dateValue->format('d/m/Y');
                        } elseif (is_numeric($value) && $value != $formattedValue) {
                            // Use formatted value for numbers with formatting
                            $cellValue = $formattedValue;
                        } else {
                            // Use raw value for strings and simple numbers
                            $cellValue = $value;
                        }
                        
                        // Determine cell type for styling
                        $cellType = 'text';
                        if (is_numeric($value)) {
                            $cellType = 'number';
                        } elseif (Date::isDateTime($cell)) {
                            $cellType = 'date';
                        } elseif (is_bool($value)) {
                            $cellType = 'boolean';
                            $cellValue = $value ? 'TRUE' : 'FALSE';
                        }
                        
                        $rowData[] = [
                            'value' => $cellValue,
                            'type' => $cellType,
                            'isHeader' => $row === 1 // First row is typically header
                        ];
                    }
                    
                    $sheetData[] = $rowData;
                }
                
                $worksheets[] = [
                    'name' => $sheetName,
                    'data' => $sheetData,
                    'rows' => $maxRows,
                    'cols' => $maxCols,
                    'totalRows' => $highestRow,
                    'totalCols' => $highestColumnIndex
                ];
            }
            
            return $this->response->setJSON([
                'success' => true,
                'worksheets' => $worksheets,
                'filename' => $arsip['nama_file']
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'Excel preview error: ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Tidak dapat memproses file Excel: ' . $e->getMessage()]);
        }
    }
}
