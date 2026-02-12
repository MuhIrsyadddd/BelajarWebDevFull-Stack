<?php
// Memanggil file koneksi ke database
include 'koneksi.php'; // Menghubungkan ke database

// Mengecek apakah tombol submit dengan name="simpan" ditekan
if(isset($_POST['simpan'])) { // Jika tombol simpan ditekan

    // Mengambil data dari input form (POST)
    $username = $_POST['input_username']; // Ambil username dari form
    $email = $_POST['input_email']; // Ambil email dari form

    // Status default saat user ditambahkan
    $status = 'Active'; // Status awal user

    // Menjalankan query INSERT ke tabel users
    $query_insert = mysqli_query($koneksi, "INSERT INTO users (username, email, status) VALUES ('$username', '$email', '$status')"); // Query simpan data

    // Jika query berhasil
    if($query_insert) {
        echo "<script> 
        alert('Yess Data Berhasil Masuk Database.');
        window.location.href = 'dashboard.php';
        </script>";
    } else {
        // Jika query gagal
        echo "<script>alert('Waduh, Data Gagal Disimpan Ke Database.');</script>";
    } 
}
?>

<!DOCTYPE html> <!-- Menandakan dokumen menggunakan HTML5 -->

<html> <!-- Pembungkus seluruh halaman -->
    <head> <!-- Bagian head halaman -->
        <title>Tambah User Baru</title> <!-- Judul di tab browser -->

        <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Tampilan responsif -->

        <style>
            /* CSS untuk mengatur tampilan halaman */

            body{
                font-family: sans-serif; /* Jenis huruf */
                background-color: #f4f4f4; /* Warna background */
                padding: 20px; /* Jarak dari tepi layar */
                display: flex; /* Membuat isi di tengah */
                justify-content: center;; /* Posisi tengah */
            }

            .card-form{
                background-color: white; /* Warna kotak */
                padding: 30px; /* Jarak isi */
                border-radius: 10px; /* Sudut melengkung */
                box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); /* Bayangan */
                width: 100%;
                max-width: 400px;
            }

            input{
                width: 100%;
                padding: 10px;
                margin: 10px 0 20px 0;
                border: 1px solid #ddd;
                border-radius: 5px;
                box-sizing: border-box;
            }

            button{
                width: 100%;
                padding: 12px;
                background-color: #27ae60;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px;
                font-weight: bold;
            }

            button:hover{
                background-color: #219150;
            }

            .btn-kembali{
                text-decoration: none;
                color: #7f8c8d;
                font-size: 14px;
                display: block;
                margin-bottom: 20px;
            }            
        </style>
    </head>

    <body> <!-- Isi website -->

        <div class="card-form"> <!-- Kotak pembungkus form -->

            <a href="dashboard.php" class="btn-kembali"&laquo>Kembali Ke Dashboard</a>
            <!-- Link kembali ke dashboard -->
        
            <h2 style="text-align: center; color: 2c4e50;">Tambah User Baru</h2>
            <!-- Judul form -->

            <hr style="margin-bottom: 20px; border: 0; border-top: 1px solid #eee;">
            <!-- Garis pemisah -->

        <form method="POST" action=""> <!-- Form kirim data ke file ini -->

            <label>Username</label><br> <!-- Label username -->

            <input type="text" name="input_username" placeholder="Contoh: IrsyaDev" required>
            <!-- Input username -->
            <br>
            
            <label>Email</label><br> <!-- Label email -->

            <input type="email" name="input_email" placeholder="Email@gmail.com" required>
            <!-- Input email -->

            <button type="submit" name="simpan">Simpan Data</button>
            <!-- Tombol submit -->

        </form>
        <!-- Akhir form -->

        </div>

        <Script>
            // JavaScript ini tidak dipakai karena proses simpan menggunakan PHP

            function SimpanData(event){
                event.preventDefault();

                let Nama = document.getElementById("InputNama").value;
                let Email = document.getElementById("InputEmail").value;

                if(Nama == ""){
                    alert("Waduh, Username Tidak Boleha Kosong Nih.");
                    return;
                }

                if(Email == ""){
                    alert("Waduh, Email Tidak Boleh Kosong Nih.");
                    return;
                }

                alert("Berhasil User " + Nama + "Telah DiDaftarkan.");
                window.location.href = "dashboard.html";
            }
        </Script>

    </body> <!-- Penutup body -->

</html> <!-- Penutup HTML -->
