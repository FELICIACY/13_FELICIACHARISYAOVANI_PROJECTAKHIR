<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: login.php');
    exit();
}

$nama_lengkap_pengguna = $_SESSION['namalengkap'];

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
            <a class="navbar-brand text-white fs-4" href="#">Houses4You</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="index.php">Show Data</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="datarumah.php">Insert Data</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle text-white" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false"> 
                            Selamat Datang Kembali, <?php echo htmlspecialchars($nama_lengkap_pengguna); ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end position-absolute" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="logout.php">Log Out</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="mainbg p-3">
        <div class="container pb-5 mb-5">
            <h3 class="mt-5 mb-3 text-white text-center" data-aos="zoom-out" data-aos-duration="1000">Daftar Properti Tersedia</h3>

            <div class="p-3 rounded"> 
                
                <div class="table-responsive" data-aos="zoom-fade-up" data-aos-duration="1000" data-aos-delay="500">
                    
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="theadcolor">
                            <tr>
                                <th>No</th>
                                <th>Tipe Rumah</th>
                                <th>Luas Bangunan</th>
                                <th>Luas Tanah</th>
                                <th>Kamar Tidur</th>
                                <th>Kamar Mandi</th>
                                <th>Tipe Lantai</th>
                                <th>Harga</th>
                                <th>Fully Furnished</th>
                                <th>Aksi</th> </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'koneksi.php';
                            $no = 1;
                            $data = mysqli_query($koneksi, 'select * from rumah');
                            while ($d = mysqli_fetch_array($data)){
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $d['tiperumah']; ?></td>
                                    <td><?php echo $d['luasbangunan']; ?></td>
                                    <td><?php echo $d['luastanah']; ?></td>
                                    <td><?php echo $d['kamartidur']; ?></td>
                                    <td><?php echo $d['kamarmandi']; ?></td>
                                    <td><?php echo $d['tipelantai']; ?></td>
                                    <td><?php echo $d['harga']; ?></td>
                                    <td><?php echo ($d['fullyfurnished'] == "YES") ? '✅' : '❌'; ?></td>
                                    <td class="text-nowrap">
                                        <a href="edit.php?id=<?php echo $d['id_rumah']; ?>" class="btn btn-sm btn-warning me-1">EDIT</a>
                                        <a href="delete.php?id=<?php echo $d['id_rumah']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');">DELETE</a>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div> </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>AOS.init({});</script>
</body>
</html>