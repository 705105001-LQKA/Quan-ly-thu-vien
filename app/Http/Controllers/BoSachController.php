<?php

namespace App\Http\Controllers;
use App\Models\BoSach;

use Illuminate\Http\Request;

class BoSachController extends Controller
{
    public function show($id)
{
    $boSach = BoSach::with('saches')->findOrFail($id);
    return view('bo-sach.show', compact('boSach'));
}

}
