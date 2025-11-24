<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\TeachersImport;
use App\Imports\ClassroomsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ImportController extends Controller
{
    public function index()
    {
        return view('admin.import.index');
    }

    public function importTeachers(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120' // 5MB
        ]);

        try {
            Excel::import(new TeachersImport, $request->file('file'));

            return back()->with('import_success', 'Data guru berhasil diimport!');
        } catch (\Exception $e) {
            return back()->with('import_error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    public function importClassrooms(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120' // 5MB
        ]);

        try {
            Excel::import(new ClassroomsImport, $request->file('file'));

            return back()->with('import_success', 'Data kelas berhasil diimport!');
        } catch (\Exception $e) {
            return back()->with('import_error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    /**
     * Download template for teachers import
     */
    public function downloadTeachersTemplate(): BinaryFileResponse
    {
        $templatePath = storage_path('app/templates/template-guru.xlsx');

        // Create templates directory if not exists
        if (!file_exists(dirname($templatePath))) {
            mkdir(dirname($templatePath), 0755, true);
        }

        // Create template file if not exists
        if (!file_exists($templatePath)) {
            $this->createTeachersTemplate();
        }

        return response()->download($templatePath, 'template-import-guru.xlsx');
    }

    /**
     * Download template for classrooms import
     */
    public function downloadClassroomsTemplate(): BinaryFileResponse
    {
        $templatePath = storage_path('app/templates/template-kelas.xlsx');

        // Create templates directory if not exists
        if (!file_exists(dirname($templatePath))) {
            mkdir(dirname($templatePath), 0755, true);
        }

        // Create template file if not exists
        if (!file_exists($templatePath)) {
            $this->createClassroomsTemplate();
        }

        return response()->download($templatePath, 'template-import-kelas.xlsx');
    }

    /**
     * Create teachers template Excel file
     */
    private function createTeachersTemplate(): void
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers sesuai migration
        $sheet->setCellValue('A1', 'NAMA');
        $sheet->setCellValue('B1', 'TELEPON');
        $sheet->setCellValue('C1', 'STATUS'); // enum: kepala sekolah, guru, karyawan
        $sheet->setCellValue('D1', 'ALAMAT');

        // Example data
        $sheet->setCellValue('A2', 'Budi Santoso');
        $sheet->setCellValue('B2', '081234567890');
        $sheet->setCellValue('C2', 'guru');
        $sheet->setCellValue('D2', 'Jl. Merdeka No. 123');

        $sheet->setCellValue('A3', 'Siti Rahayu');
        $sheet->setCellValue('B3', '081298765432');
        $sheet->setCellValue('C3', 'kepala sekolah');
        $sheet->setCellValue('D3', 'Jl. Jenderal Sudirman No. 45');

        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5']
            ]
        ];
        $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

        // Auto size
        foreach (range('A', 'D') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save(storage_path('app/templates/template-guru.xlsx'));
    }

    /**
     * Create classrooms template Excel file
     */
    private function createClassroomsTemplate(): void
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'NAMA_KELAS');

        // Contoh data sesuai permintaan
        $rows = [
            'X TJKT 1',
            'X PPLG 1',
            'X TO 1',
            'X TP 1',
            'X LK 1',

            'XI RPL 1',
            'XI TKJ 1',
            'XI TBSM 1',
            'XI TPFL 1',
            'XI TKR 1',
            'XI LK 1',

            'XII RPL 1',
            'XII TKJ 1',
            'XII TBSM 1',
            'XII TPFL 1',
            'XII TKR 1',
            'XII LK 1',
        ];

        $rowIndex = 2;
        foreach ($rows as $row) {
            $sheet->setCellValue("A{$rowIndex}", $row);
            $rowIndex++;
        }

        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '10B981']
            ]
        ];
        $sheet->getStyle('A1')->applyFromArray($headerStyle);

        // Auto size
        $sheet->getColumnDimension('A')->setAutoSize(true);

        // Save file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save(storage_path('app/templates/template-kelas.xlsx'));
    }
}
