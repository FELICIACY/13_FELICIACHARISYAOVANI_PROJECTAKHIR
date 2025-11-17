<?php

include 'koneksi.php';

if (isset($_POST['register'])){
    $namadepan = $_POST['namadepan'];
    $namabelakang = $_POST['namabelakang'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "insert into users(namadepan, namabelakang, username, email, password) values ('$namadepan', '$namabelakang', '$username', '$email', '$password')";
    $result = mysqli_query($koneksi, $query);

    if($result){
        echo "<script>alert('Akun anda berhasil dibuat! Silahkan masukkan data ke dalam form login untuk masuk.'); window.location='login.php';</script>";
    } else {
        echo "Gagal membuat akun! Silahkan mencoba lagi.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Houses4You</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="rumah.css">
    <link rel="stylesheet" href="rumah.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-transparent fixed-top" data-bs-theme="light">
        <div class="container-fluid py-2 px-3">
            <a class="navbar-brand fs-4 text-white" href="#">Houses4You</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.html">Main Page</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="aboutus.html">About Us</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="bgregister p-3">
        <div class="container d-flex align-items-center h-100">
            <div class="row justify-content-center w-100">
                <div class="col-md-8 register-container" data-aos="flip-right" data-aos-duration="1000">

                    <div class="card p-5 shadow-lg">
                        <h3 class="card-title text-center mb-5">Register</h3>
                        
                        <form method="POST">
                            <fieldset>
                                
                            <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="namadepan" class="col-form-label">Nama Lengkap</label>
                                    </div>
                                    <div class="col-md-4"> 
                                        <input type="text" class="form-control" id="namadepan" name="namadepan" placeholder="Nama Depan..." required>
                                    </div>
                                    <div class="col-md-5"> 
                                        <input type="text" class="form-control" id="namabelakang" name="namabelakang" placeholder="Nama Belakang..." required>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="username" class="col-form-label">Username</label>
                                    </div>
                                    <div class="col-md-9"> 
                                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username..." required>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="email" class="col-form-label">Email</label>
                                    </div>
                                    <div class="col-md-9">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email..." required>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="password" class="col-form-label">Password</label>
                                    </div>
                                    <div class="col-md-9">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password..." required>
                                    </div>
                                </div>

                                <div class="mb-4 text-center">
                                    <p class="mb-0">Sudah punya akun? <a href="login.php">Masuk Sekarang</a></p>
                                </div>

                                <div class="text-center mb-2">
                                    <button type="submit" name="register" class="btn btn-success w-100">DAFTAR</button>
                                </div>
                                
                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>AOS.init({});</script>
</body>
</html>