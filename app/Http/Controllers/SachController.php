<?php

namespace App\Http\Controllers;

use App\Http\Requests\SachRequest;
use App\Models\Sach;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Imports\SachesImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelType;
use Illuminate\Support\Facades\Storage;

class SachController extends Controller
{
    public function quanLyKhoSach()
    {
        $sachs = Sach::all();
        $sachs = Sach::orderBy('ma_sach', 'asc')->get(); // Sắp xếp tăng dần theo mã sách
        return view('view_contents.quan-ly-kho-sach.quan-ly-kho-sach', compact('sachs'));
    }

    public function store(SachRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['da_muon'] = 0;
        
        // Xử lý ảnh
        if ($request->hasFile('anh')) {
            $file = $request->file('anh');
            $filename = $file->getClientOriginalName();
            $destination = public_path('images/sach/' . $filename);

            if (file_exists($destination)) {
                return redirect()->route('quanLyKhoSach')->with('warning', 'Ảnh "' . $filename . '" đã tồn tại! Vui lòng đổi tên hoặc chọn ảnh khác.');
            }

            $file->move(public_path('images/sach'), $filename);
            $validatedData['anh'] = 'images/sach/' . $filename;
        }

        // Log::info('LOADED CLASS: ' . get_class($sachRequest));
        // $validatedData['da_muon'] = 0;
        // Log::debug('Dữ liệu validated:', $validatedData);
        // dd($validatedData);
        Sach::create($validatedData);

        return redirect()->route('quanLyKhoSach')->with('success', 'Sách đã được thêm thành công.');
    }

    public function show($id) {
        $sach = Sach::findOrFail($id);
        return response()->json($sach);
    }
    
    public function update(SachRequest $request, $id) {
        $sach = Sach::findOrFail($id);

        $validatedData = $request->validated();
    
        // Nếu có ảnh mới thì xử lý
        if ($request->hasFile('anh')) {
            $file = $request->file('anh');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('images/sach'), $filename);
            $validatedData['anh'] = 'images/sach/' . $filename;
        } else {
            // Nếu không có ảnh mới, giữ nguyên ảnh cũ
            $validatedData['anh'] = $sach->anh;
        }
    
        $sach->update($validatedData);
        return redirect()->route('quanLyKhoSach')->with('success', 'Cập nhật sách thành công!');
    }
    
    public function destroy($id)
    {
        $sach = Sach::findOrFail($id);
        $sach->delete();

        return redirect()->route('quanLyKhoSach')->with('success', 'Sách đã được xóa thành công.');
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $type = $request->input('search_type'); // ten_sach hoặc ma_sach

        $query = Sach::query();

        if (empty($search)) {
            $sachs = Sach::all();
        } else {
            if ($type === 'ma_sach') {
                $query->where('ma_sach', 'like', "%$search%");
            } else {
                // Mặc định hoặc 'ten_sach'
                $query->where('ten_sach', 'like', "%$search%");
            }
        }

        $sachs = $query->get();

        return view('view_contents.quan-ly-kho-sach.table-sach', compact('sachs'))->with('searchQuery', $search);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new SachesImport, $request->file('file'));

        return redirect()->route('quanLyKhoSach')->with('success', 'Nhập sách từ Excel thành công!');
    }

    // public function downloadExcelMau() // File mẫu cố định
    // {
    //     $filePath = storage_path('app/public/mau_sach.xlsx');

    //     if (!file_exists($filePath)) {
    //         // Tạo file mẫu nếu chưa có
    //         \Maatwebsite\Excel\Facades\Excel::store(new \App\Exports\MauSachExport, 'public/mau_sach.xlsx');
    //     }

    //     return response()->download($filePath, 'mau_sach.xlsx');
    // }

    public function downloadExcelMau()
    {
        $filePath = storage_path('app/public/mau_sach.xlsx');

        // Xoá file cũ nếu có
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Ghi đè lại file mới
        \Maatwebsite\Excel\Facades\Excel::store(new \App\Exports\MauSachExport, 'public/mau_sach.xlsx');

        return response()->download($filePath, 'mau_sach.xlsx');
    }

    public function uploadAnhNhieu(Request $request)
    {
        $trungTen = [];

        $allowOverwrite = $request->has('overwrite'); // kiểm tra checkbox

        if ($request->hasFile('anh_sach')) {
            foreach ($request->file('anh_sach') as $file) {
                $filename = $file->getClientOriginalName();
                $destination = public_path('images/sach/' . $filename);

                if (file_exists($destination)) {
                    if ($allowOverwrite) {
                        // Ghi đè nếu người dùng chọn
                        $file->move(public_path('images/sach'), $filename);
                    } else {
                        $trungTen[] = $filename;
                        continue;
                    }
                } else {
                    // Lưu ảnh bình thường
                    $file->move(public_path('images/sach'), $filename);
                }
            }
        }

        if (!empty($trungTen)) {
            return back()->with('warning', 'Các ảnh sau đã bị bỏ qua vì trùng tên: ' . implode(', ', $trungTen));
        }

        return back()->with('success', 'Ảnh đã được tải lên thành công!');
    }
}
