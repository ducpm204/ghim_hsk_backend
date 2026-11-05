<?php

return [
    'name' => ['required' => 'Vui lòng nhập tên người dùng.', 'min' => 'Tên người dùng phải có ít nhất 3 ký tự.', 'max' => 'Tên người dùng không được vượt quá 255 ký tự.'],
    'email' => ['required' => 'Vui lòng nhập địa chỉ email.', 'max' => 'Địa chỉ email không được vượt quá 50 ký tự.', 'email' => 'Vui lòng nhập đúng định dạng email.', 'unique' => 'Địa chỉ email này đã được đăng ký.'],
    'password' => ['required' => 'Vui lòng nhập mật khẩu.', 'min' => 'Mật khẩu phải có ít nhất 8 ký tự.', 'max' => 'Mật khẩu không được vượt quá 255 ký tự.'],
];
