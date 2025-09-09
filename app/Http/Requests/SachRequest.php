<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SachRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Cho phép tất cả người dùng gửi request này
    }

    public function rules()
    {
        $rules = [
            'ma_sach' => 'required|string|max:255',
            'ten_sach' => 'required|string|max:255',
            'anh' => 'sometimes|nullable|mimes:jpeg,jpg,png,gif,svg,webp|image|max:51200',
            'tac_gia' => 'required|string|max:255',
            'nha_xuat_ban' => 'required|string|max:255',
            'nam_xuat_ban' => 'required|date',
            'ngay_nhap' => 'required|date',
            'gia_tien' => 'required|integer|digits_between:1,10',
            'so_luong' => 'required|integer',
        ];
    
        // Kiểm tra nếu là phương thức POST => đang gọi store
        if ($this->isMethod('post')) {
            $rules['anh'] = 'nullable|mimes:jpeg,jpg,png,gif,svg,webp|image|max:51200';
        }
    
        // Nếu là PUT hoặc PATCH => đang gọi update
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['anh'] = 'nullable|mimes:jpeg,jpg,png,gif,svg,webp|image|max:51200';
        }
    
        return $rules;
    }
}
