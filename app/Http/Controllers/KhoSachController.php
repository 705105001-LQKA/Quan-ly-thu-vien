<?php

namespace App\Http\Controllers;
use App\Models\Sach;
use Illuminate\Http\Request;

class KhoSachController extends Controller
{
    public function khoSach()
    {
        $sachs = Sach::all();
        $sachs = Sach::orderBy('ten_sach', 'asc')->get(); // Sắp xếp tăng dần theo mã sách
        return view('view_contents.kho-sach.kho-sach', compact('sachs'));
    }
}
