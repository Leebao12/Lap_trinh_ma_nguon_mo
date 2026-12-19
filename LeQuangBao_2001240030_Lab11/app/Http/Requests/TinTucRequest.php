<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TinTucRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tieude' => ['required', 'string', 'max:200'],

            'tomtat' => ['nullable', 'string', 'max:300'],

            'noidung' => ['required', 'string'],

            'ngaydang' => ['nullable', 'date'],

            'trang_thai' => ['required', 'in:draft,published'],

            'danhmuc_id' => ['nullable', 'exists:danh_mucs,id'],

            'hinhanh_up' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'gallery' => ['nullable', 'array'],

            'gallery.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tieude.required' => 'Tiêu đề bắt buộc.',
            'tieude.max' => 'Tiêu đề tối đa :max ký tự.',
            'tomtat.max' => 'Tóm tắt tối đa :max ký tự.',
            'noidung.required' => 'Nội dung bắt buộc.',

            'hinhanh_up.image' => 'Tệp phải là ảnh.',
            'hinhanh_up.mimes' => 'Định dạng cho phép: jpg, jpeg, png, webp.',
            'hinhanh_up.max' => 'Kích thước tối đa 2MB.',

            'gallery.*.image' => 'Tệp trong Gallery phải là ảnh.',
            'gallery.*.mimes' => 'Định dạng cho phép: jpg, jpeg, png, webp.',
            'gallery.*.max' => 'Mỗi ảnh Gallery tối đa 2MB.',
        ];
    }
}