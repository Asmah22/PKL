<?php
// =====================================
// 🔧 Konfigurasi Utama Aplikasi
// =====================================

// Sesuaikan dengan nama folder project kamu
define('BASE_URL', 'http://pelayanan_publik_bjm.test');


// Fungsi bantu untuk membuat URL
function base_url($path = '') {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}
