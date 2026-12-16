
<?php

use Illuminate\Support\Facades\Route;

// Route trang chủ
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route giới thiệu
Route::get('/gioi-thieu', function () {
    return 'Hệ thống quản lý giảng viên - Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội';
})->name('about');

// Tham số bắt buộc: mã giảng viên
Route::get('/giang-vien/{ma}', function ($ma) {
    return 'Thông tin giảng viên có mã: ' . $ma;
})->where('ma', 'GV[0-9]{3}')->name('giangvien.ma');

// Tham số tùy chọn: tên
Route::get('/xin-chao/{ten?}', function ($ten = 'thầy cô') {
    return 'Xin chào ' . $ten . '! Chào mừng đến với Hệ thống quản lý giảng viên.';
})->where('ten', '[A-Za-z]+')->name('xinchao');

// Sinh đường dẫn từ tên route
Route::get('/lien-ket', function () {
    $html = '<h3>Danh sách liên kết sinh bằng hàm route()</h3>';

    $html .= '<p><a href="' . route('home') . '">Trang chủ</a></p>';

    $html .= '<p><a href="' . route('about') . '">Giới thiệu</a></p>';

    $html .= '<p><a href="' . route('giangvien.ma', ['ma' => 'GV001']) . '">Giảng viên GV001</a></p>';

    $html .= '<p><a href="' . route('xinchao', ['ten' => 'Hoa']) . '">Chào cô Hoa</a></p>';

    return $html;
})->name('links');
