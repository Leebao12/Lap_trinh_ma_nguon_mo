<?php

return [
    'required' => 'Trường :attribute không được để trống.',

    'string' => 'Trường :attribute phải là một chuỗi ký tự.',

    'max' => [
        'string' => 'Trường :attribute không được vượt quá :max ký tự.',
        'file' => 'Tệp :attribute không được lớn hơn :max kilobytes.',
    ],

    'min' => [
        'string' => 'Trường :attribute phải có tối thiểu :min ký tự.',
    ],

    'email' => 'Trường :attribute phải là một địa chỉ email hợp lệ.',

    'unique' => ':attribute đã tồn tại trên hệ thống.',

    'image' => 'Tệp :attribute bắt buộc phải là hình ảnh.',

    'mimes' => 'Tệp :attribute phải có định dạng: :values.',

    'attributes' => [
        'title' => 'Tiêu đề',
        'body' => 'Nội dung',
        'image' => 'Ảnh minh họa',
        'email' => 'Địa chỉ email',
        'password' => 'Mật khẩu',
    ],
];