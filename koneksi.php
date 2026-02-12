<?php 

// Menyimpan informasi server database
$server = "localhost";   // Alamat server database (biasanya localhost jika di XAMPP/Laragon)
$user = "root";          // Username default MySQL
$pass = "";              // Password MySQL (kosong jika default XAMPP)
$db = "db_belajarweb";   // Nama database yang akan digunakan

// Membuat koneksi ke database MySQL
$koneksi = mysqli_connect($server, $user, $pass, $db);

// Mengecek apakah koneksi berhasil atau tidak
if (!$koneksi){
    // Jika gagal, hentikan program dan tampilkan pesan error
    die("Gagal Terhubung Ke Database: " .mysqli_connect_error());
} else {
    // Jika berhasil, tidak menampilkan apa-apa
    echo ("");
}

?>
