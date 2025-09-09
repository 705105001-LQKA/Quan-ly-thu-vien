<?php

namespace App\Imports;

use App\Models\Sach;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SachesImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 3; // Bắt đầu từ dòng thứ 3 (bỏ qua ghi chú và tiêu đề cột)
    }

    public function model(array $row)
    {
        if (empty($row[0])) {
            // Bỏ qua dòng trống hoặc không có ma_sach
            return null;
        }

        $imagePath = null;
        if (!empty($row[8])) {
            if (filter_var($row[8], FILTER_VALIDATE_URL)) {
                // Nếu là đường dẫn URL thực sự
                try {
                    $contents = file_get_contents($row[8]);
                    $filename = 'images/sach/' . time() . '_' . basename($row[8]);
                    file_put_contents(public_path($filename), $contents);
                    $imagePath = $filename;
                } catch (\Exception $e) {
                    // Nếu không tải được ảnh thì bỏ qua hoặc gán ảnh mặc định
                    $imagePath = 'images/sach/default.jpg';
                }
            } else {
                // Nếu là đường dẫn tương đối, cố gắng copy vào đúng nơi
                $sourcePath = public_path($row[8]); // đường dẫn gốc

                if (file_exists($sourcePath)) {
                    $newFilename = time() . '_' . basename($row[8]);
                    $destination = public_path('images/sach/' . $newFilename);
                    copy($sourcePath, $destination);
                    $imagePath = 'images/sach/' . $newFilename;
                } else {
                    // Nếu file không tồn tại, có thể gán ảnh mặc định hoặc null
                    $imagePath = 'images/sach/default.jpg';
                }
            }
        }

        return new Sach([
            'ma_sach'       => $row[0],
            'ten_sach'      => $row[1],
            'tac_gia'       => $row[2],
            'nha_xuat_ban'  => $row[3],
            'nam_xuat_ban'  => $row[4],
            'ngay_nhap'     => $row[5],
            'gia_tien'      => $row[6],
            'so_luong'      => $row[7],
            'da_muon'       => 0,
            'anh'           => $imagePath,
        ]);
    }
}
