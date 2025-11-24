<?php

use Illuminate\Support\Facades\Route;

// 1. ROUTE WEBSITE (FRONTEND)
// Menggantikan route lama. Halaman utama kini menggunakan layout website
Route::get('/', function () {
    // Kita panggil view 'website_home' (yang meng-extends layouts.website.main)
    return view('website_home');
});


// 2. ROUTE ADMINISTRATOR (ADMINLTE)
// Route untuk menguji layout AdminLTE
Route::get('/administrator', function () {
    // Kita panggil view 'admin_dashboard' (yang meng-extends layouts.administrator.main)
    // Anda bisa menambahkan data seperti page_title di sini:
    // return view('admin_dashboard', ['page_title' => 'Dashboard Utama']);
    return view('admin_dashboard');
});

// Anda bisa menambahkan route untuk login/register Admin di sini
// Contoh: Route::get('/login', [...]);