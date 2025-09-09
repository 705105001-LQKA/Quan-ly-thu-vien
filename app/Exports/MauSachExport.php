<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Events\AfterSheet;

class MauSachExport implements FromArray, WithEvents, WithCustomStartCell
{
    public function array(): array
    {
        return [
            ['ma_sach', 'ten_sach', 'tac_gia', 'nha_xuat_ban', 'nam_xuat_ban', 'ngay_nhap', 'gia_tien', 'so_luong', 'anh'],
            ['MS001', 'Laravel Cơ Bản', 'Nguyễn Văn A', 'NXB Giáo Dục', '2020-01-01', '2024-06-01', 75000, 10, 'images/sach/laravel.jpg'],
        ];
    }

    public function startCell(): string
    {
        return 'A2'; // để dành A1 cho ghi chú
    }


    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Ghi chú dòng 1
                $sheet->setCellValue('A1', '📌 Ghi chú: Xóa dòng dưới nếu không muốn thêm sách mẫu');
                $sheet->mergeCells('A1:I1');
                $sheet->getStyle('A1')->getFont()->setItalic(true);

                // Tô màu dòng tiêu đề (dòng 2: A2 → I2)
                $sheet->getStyle('A2:I2')->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D9EDF7'], // Xanh nhạt
                    ],
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => 'center'],
                    'borders' => [
                        'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                    ],
                ]);

                // Tô viền bảng dữ liệu
                $sheet->getStyle('A2:I1000')->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                    ],
                ]);

                // Format cột: ngày và số
                $sheet->getStyle('E3:E1000')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getStyle('F3:F1000')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getStyle('H3:H1000')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
                $sheet->getStyle('H3:H1000')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);
            },
        ];
    }
}