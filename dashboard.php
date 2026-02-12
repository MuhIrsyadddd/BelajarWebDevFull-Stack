<?php
session_start(); // Memulai session agar bisa membaca data login yang tersimpan

if(empty($_SESSION['status']) || $_SESSION['status'] != "login") { // Jika belum login
    header("location:login.php?pesan=belum_login"); // Arahkan ke halaman login
    exit(); // Hentikan program
}

// Memanggil file koneksi database
include 'koneksi.php'; // Menghubungkan ke file koneksi database

// Variabel nama admin
$nama_admin = "Muhamad Irsyad"; // Menyimpan nama admin ke variabel

// Mengambil tanggal hari ini dari server
$tanggal_hari_ini = date("d F Y"); // Format tanggal hari ini (contoh: 12 Februari 2026)

// Menjalankan query mengambil semua data dari tabel users
$query = mysqli_query($koneksi, "SELECT * FROM users"); // Query ambil semua data user
?>
<!DOCTYPE html> <!-- Menandakan dokumen ini adalah HTML5 -->

<html> <!-- Tag utama pembungkus seluruh halaman web -->

<head> <!-- Bagian HEAD: berisi pengaturan halaman -->

    <title>Dashboard Admin</title> <!-- Judul halaman di tab browser -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- Memanggil Bootstrap CSS -->
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> <!-- Memanggil Font Awesome Icon -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Agar tampilan responsive di HP -->

    <style>
        /* STYLE GLOBAL HALAMAN */

        body { /* Mengatur tampilan body */
            background-color: #f8f9fa; /* Warna background abu muda */
        }

        .card{ /* Styling card */
            border: none; /* Menghilangkan border */
            border-radius: 15px; /* Membuat sudut melengkung */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Bayangan card */
        }

        .navbar{ /* Styling navbar */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Bayangan navbar */
        }

        /* RESPONSIVE HP */

        @media screen and (max-width: 768px) { /* Jika layar <= 768px (HP) */
            .header-bar {
                flex-direction: column; /* Susunan vertikal */
                align-items: flex-start; /* Rata kiri */
                gap: 15px; /* Jarak antar elemen */
            }

            h1 {
                font-size: 20px; /* Ukuran font kecil */
                text-align: left; /* Rata kiri */
            }

            .header-buttons {
                width: 100%;
                flex-direction: column;
            }

            .btn-action,
            .btn-logout {
                display: block;
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }

            table {
                display: block;
                overflow-x: auto; /* Bisa digeser ke samping */
                white-space: nowrap;
            }
        }
    </style>
</head>

<body> <!-- ISI HALAMAN -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4"> <!-- Navbar atas -->
        <div class="container"> <!-- Pembungkus isi navbar -->
            <a class="navbar-brand fw-bold" href="#"> <!-- Logo/Nama panel -->
                <i class="fa-solid fa-user-secret me-2"></i>Admin Panel <!-- Icon + teks -->
            </a>
            
            <div class="d-flex text-white align-items-center"> <!-- Bagian kanan navbar -->
                <span class="me-3 d-none d-md-block">Halo, <?php echo $nama_admin; ?></span> <!-- Menampilkan nama admin -->
                
                <button onclick="KonfirmasiLogout()" class="btn btn-danger btn-sm"> <!-- Tombol logout -->
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container"> <!-- Container utama -->
        
        <div class="card p-4"> <!-- Card pembungkus tabel -->
            
            <div class="d-flex justify-content-between align-items-center mb-3"> <!-- Header tabel -->
                <h4 class="mb-0 text-secondary"><i class="fa-solid fa-users me-2"></i>Data User</h4> <!-- Judul -->
                
                <a href="tambahuserbaru.php" class="btn btn-success"> <!-- Tombol tambah user -->
                    <i class="fa-solid fa-plus me-1"></i> Tambah User
                </a>
            </div>

            <p class="text-muted small">Tanggal Server: <?php echo $tanggal_hari_ini; ?></p> <!-- Tanggal server -->

            <div class="table-responsive"> <!-- Agar tabel responsive -->
                <table class="table table-hover table-striped align-middle"> <!-- Tabel Bootstrap -->
                    <thead class="table-dark"> <!-- Header tabel -->
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; // Nomor urut
                        while ($data = mysqli_fetch_assoc($query)) { // Perulangan data user
                            if($data['status'] == 'Active') { // Jika status Active
                                $badge_class = 'bg-success'; // Warna hijau
                            } else {
                                $badge_class = 'bg-danger'; // Warna merah
                            }
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td> <!-- Nomor -->
                            <td class="fw-bold"><?php echo $data['username']; ?></td> <!-- Username -->
                            <td><?php echo $data['email']; ?></td> <!-- Email -->
                            
                            <td>
                                <span id="Status-<?php echo $data['id']; ?>" 
                                      class="badge <?php echo $badge_class; ?>" 
                                      style="cursor: pointer;"
                                      onclick="GantiStatus('Status-<?php echo $data['id']; ?>')">
                                    <?php echo $data['status']; ?>
                                </span>
                            </td>

                            <td>
                                <a href="edituser.php?id=<?php echo $data['id']; ?>" class="btn btn-warning btn-sm text-white"> <!-- Tombol edit -->
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <a href="hapus.php?id=<?php echo $data['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus <?php echo $data['username']; ?>?')"> <!-- Tombol hapus -->
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> <!-- Bootstrap JS -->
    
    <script>
        function KonfirmasiLogout(){ // Fungsi konfirmasi logout
            let Yakin = confirm("Yakin ingin logout?"); // Popup konfirmasi
            if(Yakin){
                window.location.href = "logout.php"; // Arahkan logout
            }
        }

        function GantiStatus(IdElement){ // Fungsi ganti status badge
            let Element = document.getElementById(IdElement);
            let TextSekarang = Element.innerText;

            if(TextSekarang == "Active"){
                Element.innerText = "Banned"; // Ganti teks
                Element.className = "badge bg-danger"; // Ganti warna merah
            } else {
                Element.innerText = "Active"; // Ganti teks
                Element.className = "badge bg-success"; // Ganti warna hijau
            }
        }
    </script>

</body>
</html>
