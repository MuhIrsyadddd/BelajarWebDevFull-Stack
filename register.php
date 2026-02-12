<?php 

include 'koneksi.php'; // Menghubungkan ke database

if(isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $password_encrypted = password_hash($password, PASSWORD_DEFAULT);

    $query = mysqli_query($koneksi, "INSERT INTO users (username, email, password, status) VALUES ('$username','$email','$password_encrypted','Active')");

    if($query){
        echo "<script>alert('Sukses Daftar! Silahkan Login.'); window.location.href='login.php';</script>";
    }
}
?>


<!DOCTYPE html>
<html>
    <head>
        <title>Registrasi Akun</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            body{
                font-family: sans-serif;
                background-color: #2c3e50;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }

            .card {
                background-color: white;
                padding: 30px;
                border-radius: 10px;
                width: 300%;
                text-align: center;
            }

            input{
                width: 100%;
                padding: 10px;
                margin: 10px;
                box-sizing: border-box;
            }


            button{
                width: 100%;
                padding: 10px;
                background-color: #27ae60;
                color: white;
                border: none;
                cursor: pointer;
            }

            a{
                text-decoration: none;
                color: blue;
                font-size: 12px;
            }






        </style>
    </head>


    <body>
        <div class="card">
            <h2>Daftar Akun Baru</h2>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="daftar">Daftar Sekarang</button>
            </form>
            <br>
            <a href="login.php">Sudah Punya Akun ?Login DiSini</a>
        </div>
    </body>
</html>
