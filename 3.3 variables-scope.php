<?php
// =====================================================================
// MATERI: VARIABLE SCOPE DI PHP (PHP 8)
// =====================================================================
// 
// Apa itu Variable Scope?
// Scope adalah "cakupan" atau batas tempat sebuah variabel boleh diakses
// dan digunakan di dalam program.
//
// Analogi mudah (bayangkan sebuah rumah):
// - Global Scope : Ruang tamu (bisa diakses di luar kamar/fungsi).
// - Local Scope  : Kamar pribadi (cuma bisa dipakai di dalam kamar itu).
// - Static       : Catatan di pintu kamar (tetap tersimpan walau keluar kamar).
//
// Peta bahasan di file ini:
// 0. Mengenal Anatomi Function (bekal dasar sebelum belajar scope)
// 1. Global Scope (variabel di luar function)
// 2. Local Scope (variabel di dalam function)
// 3. Menggabungkan Global ke dalam Local (keyword `global` & `$GLOBALS`)
//    + Bonus Best Practice: Pakai Parameter
// 4. Static Scope (mempertahankan nilai antar pemanggilan function)
//
// Catatan istilah PHP:
// Secara resmi, 3 jenis variable scope di PHP adalah:
// (1) Global, (2) Local, dan (3) Static.
// Sementara "menggabungkan global dan local" dilakukan memakai kata kunci
// `global` (atau `$GLOBALS`), bukan jenis scope yang terpisah.
// =====================================================================


// =====================================================================
// 0. MENGENAL ANATOMI FUNCTION (DASAR PENDUKUNG)
// =====================================================================
// Karena scope sangat berkaitan dengan function (fungsi), pahami dulu
// bagian-bagian dasarnya dari contoh berikut:

echo "=== 0. Anatomi Function ===<br>";

function sapa() {
    echo "Halo, Fahri!<br>";
}

sapa(); // Hasil: Halo, Fahri!
echo "<br>";

// Penjelasan tiap bagian:
// 1. function        : Kata kunci untuk membuat fungsi di PHP.
// 2. sapa            : Nama fungsi buatan sendiri (bisa diganti, misal
//                      belajar, hitung, tampilkan).
// 3. ()              : Tempat menaruh masukan (parameter). Di contoh ini
//                      masih kosong karena belum butuh data dari luar.
// 4. { }             : Kurung kurawal penanda awal & akhir isi fungsi.
// 5. echo "...";     : Perintah yang dijalankan saat fungsi dipanggil.
// 6. sapa();         : Pemanggilan fungsi (function call). Tanpa baris
//                      ini, isi fungsi di atas TIDAK akan dijalankan.


// =====================================================================
// 1. GLOBAL SCOPE (VARIABEL DI LUAR FUNCTION)
// =====================================================================
// Variabel yang dibuat di LUAR function disebut variabel global.
// Variabel ini bisa langsung dipakai di luar function, TETAPI tidak bisa
// langsung dipakai di dalam function (kecuali diberi izin di bagian 3).

echo "=== 1. Global Scope ===<br>";

// --- Contoh 1: Global tanpa function ---
$angka = 5;            // Global (dibuat di luar function)
echo $angka . "<br>";  // Hasil: 5

// --- Contoh 2: Global berdampingan dengan function ---
$panjang = 5;
$lebar   = 3;

function contohTanpaIsi() {
    // Ini adalah area di DALAM function (local scope).
    // Variabel $panjang dan $lebar TIDAK otomatis masuk ke sini.
}

// Tanda titik (.) dipakai untuk menggabungkan teks dengan nilai variabel
echo 'Panjangnya adalah : ' . $panjang;
echo "<br>";
echo 'Lebarnya adalah   : ' . $lebar;
echo "<br>";

// --- Contoh 3: Global & function berjalan terpisah ---
$nama = "Fahri"; // Global (di luar function)

function sapaUmum() {
    echo "Halo!<br>";
    // Jika baris di bawah ini diaktifkan (hilangkan //), akan muncul
    // Warning: Undefined variable $nama
    // karena variabel global terkunci di luar function.
    // echo $nama;
}

sapaUmum();            // Menjalankan isi fungsi -> Hasil: Halo!
echo $nama . "<br><br>"; // Mengakses variabel global -> Hasil: Fahri


// =====================================================================
// 2. LOCAL SCOPE (VARIABEL DI DALAM FUNCTION)
// =====================================================================
// Variabel yang dibuat di DALAM sebuah function disebut variabel local.
// Variabel ini HANYA hidup dan bisa diakses di dalam function tersebut.
// Begitu function selesai berjalan, variabel local langsung dihapus
// dari memori.

echo "=== 2. Local Scope ===<br>";

function belajar() {
    $pelajaran = "PHP"; // Variabel local (hanya milik fungsi belajar)
    echo "Sedang belajar: $pelajaran<br>";
}

belajar(); // Memanggil fungsi -> Hasil: Sedang belajar: PHP

// Jika baris di bawah ini diaktifkan, akan muncul
// Warning: Undefined variable $pelajaran
// karena $pelajaran tidak ada di luar fungsi belajar().
// echo $pelajaran;

echo "<br>";


// =====================================================================
// 3. MENGGABUNGKAN GLOBAL KE DALAM LOCAL
// =====================================================================
// Bagaimana jika function benar-benar butuh membaca variabel global?
// Ada 3 cara yang umum dipakai di PHP:

echo "=== 3. Global di Dalam Local ===<br>";

$phi = 3.14; // Variabel global (dipakai bersama oleh beberapa fungsi)

// --- Cara A: Kata kunci `global` ---
// Menarik variabel global $phi masuk ke dalam scope function.
function kelilingLingkaranKecil() {
    global $phi; // "Izin" mengambil $phi dari area global
    $r     = 5;  // Variabel local
    $hasil = 2 * $phi * $r;
    echo "Keliling kecil (r=5, pakai global)     : $hasil<br>";
}

function kelilingLingkaranBesar() {
    global $phi;
    $r     = 10;
    $hasil = 2 * $phi * $r;
    echo "Keliling besar (r=10, pakai global)    : $hasil<br>";
}

kelilingLingkaranKecil(); // Hasil: 31.4
kelilingLingkaranBesar(); // Hasil: 62.8

// --- Cara B (Tambahan): Array `$GLOBALS` ---
// PHP otomatis menyimpan semua variabel global di array $GLOBALS['nama'].
function kelilingPakaiGlobals() {
    $r     = 5;
    $hasil = 2 * $GLOBALS['phi'] * $r;
    echo "Keliling kecil (r=5, pakai \$GLOBALS)  : $hasil<br>";
}

kelilingPakaiGlobals(); // Hasil: 31.4

// --- Cara C (Best Practice di proyek nyata): Parameter Function ---
// Daripada memakai `global` (yang kadang bikin bingung saat kode makin
// besar karena nilai global bisa diubah dari mana saja), lebih rapi
// mengirim nilainya secara eksplisit lewat parameter di dalam ().
function kelilingPakaiParameter($r, $nilaiPhi) {
    $hasil = 2 * $nilaiPhi * $r;
    echo "Keliling (r=$r, pakai parameter)       : $hasil<br>";
}

kelilingPakaiParameter(5, $phi);  // Hasil: 31.4
kelilingPakaiParameter(10, $phi); // Hasil: 62.8
echo "<br>";


// =====================================================================
// 4. STATIC SCOPE (MEMPERTAHANKAN NILAI DI DALAM FUNCTION)
// =====================================================================
// Normalnya, setiap kali function selesai dijalankan, semua variabel
// local di dalamnya akan dihapus, lalu dibuat ulang dari awal saat
// function dipanggil lagi.
//
// Dengan kata kunci `static`:
// - Inisialisasi ($x = 1) HANYA dijalankan pada panggilan PERTAMA.
// - Nilai terakhirnya disimpan dan diingat untuk panggilan berikutnya.
// - Variabel ini tetap bertipe local (tidak bisa diakses dari luar).
//
// Catatan penting soal `$x++`:
// `$x++` artinya `$x = $x + 1` (NAIK 1), BUKAN `$x + $x` (dikali dua).
// Jadi jika dipanggil 3 kali mulai dari 1, hasilnya: 1, 2, 3.

echo "=== 4. Perbandingan Static vs Non-Static ===<br>";

// --- A. DENGAN static ---
echo "<strong>Dengan static:</strong><br>";
function hitungDenganStatic() {
    static $x = 1; // Hanya di-set ke 1 pada panggilan pertama
    echo "Nilai x = $x<br>";
    $x++;          // Nilai x ditambah 1 -> diingat untuk panggilan berikutnya
}

hitungDenganStatic(); // Panggilan 1: tampil 1, lalu $x menjadi 2
hitungDenganStatic(); // Panggilan 2: tampil 2, lalu $x menjadi 3
hitungDenganStatic(); // Panggilan 3: tampil 3, lalu $x menjadi 4

echo "<br>";

// --- B. TANPA static ---
// Tanpa static, $x selalu direset menjadi 1 setiap kali fungsi dipanggil.
// Karena itu, setiap pemanggilan selalu menampilkan 1.
echo "<strong>Tanpa static:</strong><br>";
function hitungTanpaStatic() {
    $x = 1; // Selalu dibuat ulang menjadi 1 tiap kali dipanggil
    echo "Nilai x = $x<br>";
    $x++;   // Naik jadi 2, tetapi langsung hilang saat fungsi selesai
}

hitungTanpaStatic(); // Panggilan 1: tampil 1
hitungTanpaStatic(); // Panggilan 2: tampil 1
hitungTanpaStatic(); // Panggilan 3: tampil 1


// =====================================================================
// RINGKASAN CEPAT PERBANDINGAN SCOPE
// =====================================================================
// Jenis   | Lokasi Dibuat    | Akses di Luar? | Akses di Dalam? | Nilai Diingat?
// --------|------------------|----------------|-----------------|----------------
// Global  | Luar function    | Ya             | Tidak*          | Ya
// Local   | Dalam function   | Tidak          | Ya              | Tidak (reset)
// Static  | Dalam function   | Tidak          | Ya              | Ya (tersimpan)
//
// *Bisa diakses di dalam function jika memakai `global $var`,
//  `$GLOBALS['var']`, atau dikirim lewat parameter function.


// =====================================================================
// Karena file ini 100% berisi kode PHP (tanpa HTML di luar tag PHP),
// tag penutup sengaja TIDAK ditulis di akhir file (best practice PHP 8).
// =====================================================================