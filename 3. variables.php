<?php
// =====================================================================
// MATERI: VARIABEL DI PHP (PHP 8)
// =====================================================================
// 
// Peta bahasan di file ini:
// 1. Variabel (aturan nama, loosely typed, output & menimpa nilai)
// 2. Mengecek tipe variabel dengan var_dump()
// 3. Assign Multiple Values (mengisi banyak variabel sekaligus)
//
// Pembahasan lanjutan:
// - Variable Scope (global, local, static) akan dibahas di file 3.3.
//
// Catatan output:
// - File ini memakai <br> agar turun baris rapi di BROWSER (localhost).
// - Jika dijalankan lewat terminal (CLI), <br> akan tampil sebagai teks biasa.
// =====================================================================


// =====================================================================
// 1. VARIABEL
// =====================================================================
// Variabel adalah "wadah" untuk menyimpan data sementara di memori.
//
// --- A. Aturan Penulisan Nama Variabel ---
// 1. Wajib diawali tanda $ (dolar).
// 2. Karakter setelah $ harus HURUF (a-z, A-Z) atau UNDERSCORE (_).
//    - $nama   -> BENAR
//    - $_nama  -> BENAR
//    - $nama1  -> BENAR (angka boleh asal bukan di awal)
//    - $1nama  -> SALAH / ERROR (tidak boleh diawali angka)
// 3. Hanya boleh berisi huruf, angka, dan underscore (tanpa spasi/simbol lain).
// 4. Case-sensitive: $nama dan $Nama dianggap dua variabel yang BERBEDA.
//
// --- B. PHP Itu "Loosely Typed" (Longgar Soal Tipe Data) ---
// Di PHP kamu tidak perlu menuliskan tipe data di depan variabel.
// PHP otomatis menebak tipe datanya berdasarkan nilai yang kamu masukkan.

echo "=== 1. Variabel & Output Dasar ===<br>";

$nama  = "Fauji";  // Otomatis bertipe string (teks)
$umur  = 18;       // Otomatis bertipe integer (angka bulat)
$ipk   = 3.75;     // Otomatis bertipe float (angka desimal)
$aktif = true;     // Otomatis bertipe boolean (true / false)

// --- C. Menampilkan Variabel (String Interpolation) ---
echo $nama;                // Hasil: Fauji
echo "<br>";
echo "Nama saya $nama";    // Hasil: Nama saya Fauji (kutip ganda memproses variabel)
echo "<br>";
echo 'Nama saya $nama';    // Hasil: Nama saya $nama (kutip tunggal mencetak apa adanya)
echo "<br><br>";

// --- D. Menimpa Nilai Variabel (Overwrite) ---
// Saat variabel yang sama diberi nilai baru, nilai lamanya BUKAN disembunyikan,
// melainkan benar-benar hilang/ketimpa dari memori.
//
// Analogi mudah:
// Anggap $umur itu 1 kotak surat, bukan tumpukan surat.
// Setiap kali kamu memasukkan surat baru ke kotak itu, surat lama otomatis
// dibuang — hanya surat terbaru yang tersisa di dalamnya.

echo "=== 1D. Menimpa Nilai Variabel ===<br>";

$umur = 18;                  // $umur sekarang berisi 18
echo "Awalnya \$umur = $umur<br>";

$umur = "delapan belas";     // $umur DITIMPA, nilai 18 hilang dari memori
echo "Setelah ditimpa, \$umur = $umur<br><br>";


// =====================================================================
// 2. MENGECEK TIPE VARIABEL DENGAN var_dump()
// =====================================================================
// var_dump() adalah fungsi bawaan PHP untuk mengecek TIPE DATA sekaligus
// ISI (dan panjang karakter/jumlah elemen) dari sebuah nilai atau variabel.
// Fungsi ini sangat berguna saat debugging (mencari bug/kesalahan).

echo "=== 2. Cek Tipe Variabel (var_dump) ===<br>";

var_dump(5);             // Hasil: int(5)
echo "<br>";
var_dump("John");        // Hasil: string(4) "John"
echo "<br>";
var_dump(3.14);          // Hasil: float(3.14)
echo "<br>";
var_dump(true);          // Hasil: bool(true)
echo "<br>";
var_dump([2, 3, 56]);    // Hasil: array(3) { [0]=> int(2) [1]=> int(3) [2]=> int(56) }
echo "<br>";
var_dump(NULL);          // Hasil: NULL
echo "<br><br>";

// Hati-hati jebakan tanda kutip!
// Angka yang dibungkus tanda kutip dianggap TEKS (string), bukan angka (integer).
$umurAngka = 18;         // Tanpa kutip -> integer
$umurTeks  = "18";       // Pakai kutip -> string (bukan angka!)

var_dump($umurAngka);    // Hasil: int(18)
echo "<br>";
var_dump($umurTeks);     // Hasil: string(2) "18"
echo "<br><br>";


// =====================================================================
// 3. ASSIGN MULTIPLE VALUES (ISI BANYAK VARIABEL SEKALIGUS)
// =====================================================================
// Jika beberapa variabel butuh nilai awal yang sama persis, kamu bisa
// mengisinya sekaligus dalam satu baris menggunakan tanda = berantai.

echo "=== 3. Assign Multiple Values ===<br>";

// Cara biasa (ditulis satu per satu):
$x = "Fruit";
$y = "Fruit";
$z = "Fruit";
echo "Cara biasa: $x, $y, $z<br>";

// Cara singkat (hasil akhirnya sama persis):
$x1 = $y1 = $z1 = "Fruit";
echo "Cara singkat (tanpa spasi): ";
echo $x1, $y1, $z1;      // Hasil: FruitFruitFruit
echo "<br>";

// Catatan penamaan:
// Gunakan nama variabel berbeda (misalnya $x2, $y2, $z2) jika memang
// ingin membuat kelompok baru tanpa menimpa isi $x1, $y1, $z1 sebelumnya.
$x2 = $y2 = $z2 = "Sayur";
echo "Kelompok baru: ";
echo $x2, $y2, $z2;      // Hasil: SayurSayurSayur
echo "<br>";


// =====================================================================
// Karena file ini 100% berisi kode PHP (tanpa HTML di luar tag PHP),
// tag penutup sengaja TIDAK ditulis di akhir file (best practice PHP 8).
// =====================================================================