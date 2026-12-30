<?php
/**
 * =====================================================================
 * MATERI: SYNTAX DASAR PHP (PHP 8)
 * =====================================================================
 * File ini bisa langsung kamu simpan sebagai: syntax-dasar.php
 *
 * Cara menjalankan:
 * - Via browser  : simpan di folder server (Laragon/XAMPP), akses lewat localhost
 * - Via terminal : jalankan perintah -> php syntax-dasar.php
 * =====================================================================
 */


/*
 * =====================================================================
 * KONSEP INTI: CARA KERJA PHP (SERVER VS BROWSER)
 * =====================================================================
 * PHP berjalan di SERVER (sebelum halaman sampai ke pengguna).
 * HTML, CSS, dan JavaScript berjalan di BROWSER (setelah halaman diterima).
 *
 * Urutan prosesnya:
 * 1. Kode PHP diproses terlebih dahulu di server.
 * 2. Hasil prosesnya diubah menjadi HTML + CSS + JS murni.
 * 3. Hasil tersebut dikirim ke browser untuk ditampilkan.
 *
 * Catatan penting:
 * File PHP tidak bisa dibuka dengan klik dua kali langsung (file://...).
 * File harus berakhiran .php dan dijalankan lewat web server
 * (Laragon, XAMPP, atau built-in server: php -S localhost:8000).
 */


/*
 * =====================================================================
 * 1. TAG PEMBUKA DAN PENUTUP
 * =====================================================================
 * Semua kode PHP harus diawali tag pembuka <?php dan ditutup dengan ?>.
 * (Biasakan selalu pakai <?php lengkap, bukan <? saja, karena tag
 * singkat bisa saja nonaktif di beberapa konfigurasi server.)
 *
 * Best practice (PHP 8):
 * Jika isi file 100% kode PHP (tidak dicampur HTML), tag penutup ?>
 * sebaiknya DIHILANGKAN untuk mencegah error akibat spasi atau baris
 * kosong yang tidak sengaja tersisa di akhir file.
 */


/*
 * =====================================================================
 * 2. SETIAP PERINTAH WAJIB DIAKHIRI TITIK KOMA (;)
 * =====================================================================
 * Setiap baris perintah (statement) di PHP wajib diakhiri titik koma (;).
 * Jika lupa menaruhnya, PHP akan menampilkan Parse Error / Syntax Error.
 *
 * Pengecualian kecil:
 * Penutup blok kurung kurawal } (pada if, loop, atau function) tidak
 * membutuhkan titik koma di belakangnya.
 */

echo "=== 3. Titik Koma ===\n";
echo "Halo";
echo " ";
echo "Dunia\n\n";


/*
 * =====================================================================
 * 3. ATURAN HURUF BESAR & KECIL (CASE-SENSITIVE)
 * =====================================================================
 * - Nama VARIABEL bersifat case-sensitive:
 *   $nama, $Nama, dan $NAMA dianggap tiga variabel yang BERBEDA.
 *
 * - Keyword & nama fungsi bawaan TIDAK case-sensitive:
 *   Perintah seperti echo, if, function tetap jalan meski ditulis dengan
 *   huruf besar (misalnya ECHO), TETAPI biasakan selalu menggunakan
 *   huruf kecil agar konsisten dan sesuai standar kerapian kode.
 */

echo "=== 3. Case-Sensitive ===\n";

$nama = "Budi";
$Nama = "Ani"; // Dianggap berbeda dari $nama

echo $nama . "\n";   // Menampilkan: Budi
ECHO $Nama . "\n\n"; // Tetap valid, tapi sebaiknya tetap pakai: echo


/*
 * =====================================================================
 * 4. WHITESPACE (SPASI, TAB, BARIS KOSONG) DIABAIKAN PHP
 * =====================================================================
 * PHP tidak memedulikan seberapa banyak spasi, tab, atau baris kosong
 * di antara perintah, nilai, dan tanda baca — kode tetap valid.
 *
 * Best practice:
 * Tetap gunakan spasi dan indentasi yang rapi agar enak dibaca manusia.
 *
 * Hati-hati:
 * Spasi tidak boleh memotong bagian inti seperti nama variabel ($ nama),
 * nama keyword (ec ho), atau tag pembuka (< ?php), karena itu error.
 */

echo "=== 5. Whitespace ===\n";

echo    "Halo dengan banyak spasi"   ;
echo "\n";

// Bahkan jika dipecah ke beberapa baris pun tetap valid:
echo
    "Halo di baris terpisah"
;
echo "\n\n";


/*
 * =====================================================================
 * TAMBAHAN: ECHO VS PRINT & CARA PINDAH BARIS
 * =====================================================================
 * - echo  : paling umum dipakai; bisa mencetak banyak teks dipisah koma (,).
 * - print : mirip echo; hanya menerima 1 nilai dan mengembalikan angka 1.
 *
 * Catatan pindah baris:
 * - Di terminal (CLI): pakai "\n" (wajib di dalam tanda kutip ganda "...").
 * - Di browser (HTML): "\n" akan terlihat seperti spasi biasa di layar.
 *   Gunakan tag "<br>" agar teks turun ke baris berikutnya di browser.
 */

echo "=== Tambahan: Output Dasar ===\n";
echo "Halo, ", "nama saya ", $nama, "\n";
print "Baris ini dicetak pakai print.\n\n";


/*
 * =====================================================================
 * TAMBAHAN: CONTOH PHP DICAMPUR DENGAN HTML
 * =====================================================================
 * Jika dalam 1 file ada kode HTML di luar PHP, barulah tag penutup ?>
 * wajib digunakan. Untuk mencetak nilai singkat ke HTML, bisa
 * memakai short echo tag <?= ... ?> sebagai pengganti <?php echo ... ?>.
 *
 * Contoh (bisa kamu salin ke file terpisah untuk dicoba di browser):
 *
 *   <!DOCTYPE html>
 *   <html lang="id">
 *   <head>
 *       <title>Belajar PHP</title>
 *   </head>
 *   <body>
 *       <!-- Komentar HTML: terlihat di View Page Source browser -->
 *       <h1>Halo, <?= $nama ?>!</h1>
 *       <p>
 *           <?php
 *           // Komentar PHP: diproses di server, tersembunyi dari browser
 *           echo "Teks ini dibuat oleh PHP di server.<br>";
 *           echo "Lalu dikirim sebagai HTML murni.";
 *           ?>
 *       </p>
 *   </body>
 *   </html>
 */


/*
 * Karena file ini 100% berisi kode PHP (tanpa HTML di bawahnya),
 * tag penutup sengaja TIDAK ditulis di akhir file (best practice PHP 8).
 */