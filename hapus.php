<?php 

include 'koneksi.php'; // Menghubungkan file ini dengan koneksi database

$id = $_GET['id']; // Mengambil nilai id dari URL (method GET)

$query_hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id = '$id' "); // Menjalankan query hapus data berdasarkan id


if($query_hapus){ // Jika proses hapus berhasil
    header("location:dashboard.php"); // Kembali ke halaman dashboard
} else { // Jika gagal menghapus
    echo "Gagal Menghapus Data"; // Menampilkan pesan gagal
}

?>
