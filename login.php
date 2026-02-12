<?php
session_start(); // Memulai session untuk menyimpan data login user
include 'koneksi.php'; // Menghubungkan file dengan koneksi database

if(isset($_POST['login'])){ // Mengecek apakah tombol login ditekan
    $username = $_POST['username']; // Mengambil username dari form
    $password = $_POST['password']; // Mengambil password dari form

    // Query mencari user berdasarkan username
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' ");
    $user_data = mysqli_fetch_assoc($cek_user); // Mengambil hasil query sebagai array

    if($user_data){ // Jika user ditemukan di database
        if(password_verify($password, $user_data['password'])) { // Mengecek kecocokan password hash
            $_SESSION['user+id'] = $user_data['username']; // Menyimpan username ke session
            $_SESSION['status'] = "login"; // Menandai user sudah login

            header("location:dashboard.php"); // Pindah ke halaman dashboard
        } else {
            echo "<script>alert('password salah!);</script>"; // Pesan jika password salah
        } 
    } else {
        echo "<script>alert ('Username Tidak Ditemukan!');</script>"; // Pesan jika username tidak ada
    }
}
?>

<!DOCTYPE html>
<!-- Menandakan bahwa dokumen ini menggunakan HTML5 -->

<html>
<!-- Tag utama HTML -->

<head>
    <!-- Bagian kepala halaman -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Memanggil Bootstrap CSS -->

    <title>Login Admin</title>
    <!-- Judul halaman -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Responsive untuk HP -->

    <style>
        /* CSS untuk background halaman */
        body{
            background: linear-gradient(135deg,#667eea 0% #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body>
    <!-- Isi halaman website -->

    <div class="container">
        <!-- Container Bootstrap -->

        <div class="row justify-content-center">
            <!-- Baris tengah -->

            <div class="col-md-4">
                <!-- Lebar 4 kolom -->

                <div class="card shadow-lg border-8 rounded-4">
                    <!-- Card login -->

                    <div class="card-body-p5">
                        <!-- Isi card -->

                        <h3 class="text-center fw-bold mb-4 text-primary">Login System</h3>
                        <!-- Judul login -->

                        <?php if (isset($error_msg)) : ?>
                            <!-- Jika ada pesan error -->
                            <div class="alert alert-denger aler-dismissible fade show " role="alert">
                                <strong>Gagal</strong> <?php echo $error_msg ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif ?>

                        <form method="POST">
                            <!-- Form login -->

                            <div class="mb-3">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukan username" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="*******" required>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="login" class="btn btn-primary btn-lg shadow-sm">
                                    Masuk Sekarang
                                </button>
                            </div>

                        </form>

                        <div class="text-center mt-4">
                            <!-- Link ke halaman register -->
                            <span class="text-muted">Belum Punya Akun ?</span>
                            <a href="register.php" class="text-decoration-none fw-boldz">Daftar Disini</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JS -->

</body>
</html>
