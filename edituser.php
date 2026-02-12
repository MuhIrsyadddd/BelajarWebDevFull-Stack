<?php

include 'koneksi.php'; // Menghubungkan file dengan koneksi database

$id = $_GET['id']; // Mengambil nilai id dari URL (method GET)

$query_ambil = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$id' "); // Query mengambil data user berdasarkan id
$data_lama = mysqli_fetch_array($query_ambil); // Menyimpan data hasil query ke variabel array


if(isset($_POST['update'])){ // Mengecek apakah tombol update ditekan
    $username_baru = $_POST['input_username']; // Mengambil input username dari form
    $email_baru = $_POST['input_email']; // Mengambil input email dari form

    $query_update = mysqli_query($koneksi, "UPDATE users SET username='$username_baru', email='$email_baru'  WHERE id='$id'"); // Query update data


    if($query_update){ // Jika update berhasil
        echo "<script>
        alert('Berhasil DiUpdate');
        window.location.href='dashboard.php';
        </script>";
    } else { // Jika update gagal
        echo "<script>Alert('Gagal Update!');<script>";
    }
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Edit User</title> <!-- Judul halaman pada tab browser -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Agar tampilan responsif di semua perangkat -->
        <style>
            /* Mengatur tampilan dasar halaman */
            body{
                font-family: sans-serif; /* Jenis huruf */
                background-color: #f4f4f4; /* Warna background */
                padding: 20px; /* Jarak dari tepi layar */
                display: flex; /* Mengatur posisi isi */
                justify-content: center; /* Konten di tengah */
            }

            /* Kotak pembungkus form */
            .card-form {
                background-color: white; /* Warna kotak */
                padding: 30px; /* Jarak isi */
                border-radius: 10px; /* Sudut melengkung */
                box-shadow: 0px 0px 10px rgba(0,0,0,0.1); /* Bayangan */
                width: 100%; /* Lebar penuh */
                max-width: 100px; /* Lebar maksimal */
            }

            /* Pengaturan input form */
            input{
                width: 100%; /* Lebar penuh */
                padding: 10px; /* Jarak isi input */
                margin: 10px 0 20px 0; /* Jarak antar input */
                border: 1px solid #ddd; /* Garis tepi */
                border-radius: 5px; /* Sudut melengkung */
                box-sizing: border-box; /* Agar padding tidak menambah ukuran */
            }

            /* Pengaturan tombol */
            button{
                width: 100%; /* Lebar tombol */
                padding: 12px; /* Ukuran tombol */
                background-color: #f39c12; /* Warna tombol */
                color: white; /* Warna teks */
                border: none; /* Tanpa garis */
                border-radius: 5px; /* Sudut melengkung */
                cursor: pointer; /* Cursor tangan */
                font-size: 16px; /* Ukuran teks */
                font-weight: bold; /* Teks tebal */
            }

            button:hover{
                background-color: #e67e22; /* Warna saat mouse diarahkan */
            }

            /* Link kembali */
            .btn-kembali{
                text-decoration: none; /* Hilangkan garis bawah */
                color: #7f8c8d; /* Warna abu-abu */
            }
        </style>
    </head>

    <body>
        <div class="card-form">
            <a href="dashboard.php" class="btn-kembali">&laquo; Batal Edit</a> <!-- Link kembali ke dashboard -->

            <h2 style="text-align: center; color: #2c4e60;">Edit Data User</h2> <!-- Judul form -->
            <hr style="margin-bottom: 20px; border: 0; border-top: 1px solid #eee;"> <!-- Garis pemisah -->

            <form method="POST" action=""> <!-- Form edit data -->
                <label>username</label><br> <!-- Label username -->
                <input type="text" name="input_username" value="<?php echo $data_lama ['username']; ?>" required> <!-- Input username lama -->

                <label>email</label><br> <!-- Label email -->
                <input type="email" name="input_email" value="<?php echo $data_lama['email']; ?>" required> <!-- Input email lama -->

                <button type="submit" name="update">Update Perubahan</button> <!-- Tombol update -->

            </form>

        </div>
    </body>
</html>
