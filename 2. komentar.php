<?php
// =====================================================================
// MATERI: KOMENTAR (COMMENT) DI PHP (PHP 8)
// =====================================================================
// File ini bisa langsung simpan sebagai: komentar.php
//
// Cara menjalankan:
// - Via browser  : simpan di folder server (Laragon/XAMPP), akses lewat localhost
//                  (catatan: di browser, \n terlihat sebagai spasi; pakai <br> jika ingin turun baris)
// - Via terminal : jalankan perintah -> php komentar.php
// =====================================================================


// =====================================================================
// RINGKASAN: ADA 3 JENIS KOMENTAR DI PHP
// =====================================================================
// Komentar adalah catatan di dalam kode yang diabaikan oleh PHP
// (tidak dieksekusi dan tidak ikut dikirim ke browser).
//
// 1. Komentar satu baris        : //
// 2. Komentar satu baris (lain) : #   (jarang dipakai; umum pakai //)
// 3. Komentar banyak baris      : dibuka /* dan ditutup */
//
// Catatan:
// Poin ke-4 ("mematikan kode sementara") bukan jenis komentar baru,
// melainkan salah satu KEGUNAAN komentar saat debugging / uji coba.


// =====================================================================
// 1. KOMENTAR 1 BARIS (//)
// =====================================================================
// Paling umum digunakan. Semua teks setelah // sampai akhir baris
// akan diabaikan oleh PHP. Bisa juga ditaruh di akhir baris kode.

echo "=== 1. Komentar 1 Baris (//) ===\n";
// Ini komentar, PHP akan mengabaikan baris ini
echo "Halo\n\n"; // Ini juga bisa ditaruh di akhir baris kode


// =====================================================================
// 2. KOMENTAR 1 BARIS GAYA LAIN (#)
// =====================================================================
// Fungsinya sama persis dengan //. Umumnya developer PHP lebih sering
// memakai // agar konsisten dengan bahasa lain (JavaScript, Java, C).

echo "=== 2. Komentar 1 Baris (#) ===\n";
# Ini juga komentar satu baris, gaya lain
echo "Halo\n\n";


// =====================================================================
// 3. KOMENTAR BANYAK BARIS (/* ... */)
// =====================================================================
// Dipakai untuk catatan panjang yang lebih dari satu baris.
// WAJIB dibuka dengan /* dan ditutup dengan */ (bukan /* lagi).
//
// Hati-hati:
// Komentar banyak baris tidak bisa ditumpuk (nested), karena tanda */
// yang pertama ditemukan akan langsung menutup komentar.

echo "=== 3. Komentar Banyak Baris (/* ... */) ===\n";
/*
 * Ini komentar
 * yang bisa beberapa baris
 * sekaligus
 */
echo "Halo\n\n";


// =====================================================================
// 4. KEGUNAAN: MEMATIKAN KODE SEMENTARA (COMMENTING OUT)
// =====================================================================
// Berguna saat mengecek error (debugging) atau mengetes sebagian kode
// tanpa harus menghapus barisnya.

echo "=== 4. Mematikan Kode Sementara ===\n";
echo "Baris ini jalan\n";
// echo "Baris ini TIDAK jalan karena dikomentari\n";
echo "Baris ini jalan lagi\n\n";

// Bisa juga mematikan beberapa baris sekaligus dengan /* ... */:
echo "Sebelum blok komentar\n";
/*
echo "Baris A tidak jalan\n";
echo "Baris B tidak jalan\n";
*/
echo "Setelah blok komentar\n\n";


// =====================================================================
// TAMBAHAN: DOCBLOCK & KOMENTAR VS HTML
// =====================================================================
// - Docblock (/** ... */) adalah variasi komentar banyak baris yang
//   biasanya ditaruh di atas fungsi/class untuk dokumentasi otomatis
//   di editor kode (VS Code / PhpStorm).
// - Komentar PHP (//, #, /* */) TIDAK ikut terkirim ke browser.
// - Komentar HTML (<!-- ... -->) hanya dipakai di area HTML (di luar PHP)
//   dan TETAP terlihat di "View Page Source" browser.
//
// Shortcut cepat di VS Code untuk komentar/hapus komentar:
// Ctrl + / (Windows/Linux) atau Cmd + / (Mac).


// =====================================================================
// Karena file ini 100% berisi kode PHP (tanpa HTML di bawahnya),
// tag penutup sengaja TIDAK ditulis di akhir file (best practice PHP 8).
// =====================================================================