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
                        <a class="nav-link text-white" aria-current="page" href="index.php">Show Data</a>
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
    
    <?php
    include 'koneksi.php';
    $id_rumah = $_GET['id'];
    $data = mysqli_query($koneksi, "select * from rumah where id_rumah = '$id_rumah'");
    while ($d = mysqli_fetch_array($data)){
        ?>
        <div class="bgedit p-3">
            <div class="container mb-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h3 class=" mt-5 mb-4 text-white text-center" data-aos="zoom-out" data-aos-duration="1000">Edit Data</h3>
                        <form method="POST" action="prosesubah.php" data-aos="zoom-fade-up" data-aos-duration="1000" data-aos-delay="200">
                            <div class="card p-5 shadow">
                                
                                <input type="hidden" name="id_rumah" value="<?php echo $d['id_rumah']; ?>">
                                
                                <h5 class="card-title mb-3 border-bottom pb-2">Keterangan Umum</h5>
                                
                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="tiperumah" class="col-form-label">Tipe Rumah</label>
                                    </div>
                                    <div class="col-md-8"> 
                                        <input type="text" class="form-control" id="tiperumah" name="tiperumah" value="<?php echo $d['tiperumah']; ?>" required>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="luasbangunan" class="col-form-label">Luas Bangunan</label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" id="luasbangunan" name="luasbangunan" value="<?php echo $d['luasbangunan']; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row g-3 mb-4 align-items-center">
                                    <div class="col-md-3">
                                        <label for="luastanah" class="col-form-label">Luas Tanah</label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" id="luastanah" name="luastanah" value="<?php echo $d['luastanah']; ?>" required>
                                    </div>
                                </div>

                                
                                <h5 class="card-title mb-3 border-bottom pb-2 mt-3">Keterangan Ruangan</h5>

                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="kamartidur" class="col-form-label">Kamar Tidur</label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" id="kamartidur" name="kamartidur" value="<?php echo $d['kamartidur']; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="kamarmandi" class="col-form-label">Kamar Mandi</label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" id="kamarmandi" name="kamarmandi" value="<?php echo $d['kamarmandi']; ?>"required>
                                    </div>
                                </div>

                                
                                <h5 class="card-title mb-3 border-bottom pb-2 mt-3">Detail Bangunan & Harga</h5>

                                <div class="row g-3 mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label for="tipelantai" class="col-form-label">Tipe Lantai</label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" id="tipelantai" name="tipelantai" value="<?php echo $d['tipelantai']; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row g-3 mb-4 align-items-center">
                                    <div class="col-md-3">
                                        <label for="harga" class="col-form-label">Harga</label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $d['harga']; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row g-3 mb-4 align-items-center">
                                    <div class="col-md-3">
                                        <label class="col-form-label" for="fullyfurnished">Fully Furnished</label>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="fullyfurnished" name="fullyfurnished" value="YES" 
                                                <?php echo ($d['fullyfurnished'] == 'YES') ? 'checked' : ''; ?>>
                                            </div>
                                    </div>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-success me-2">Simpan</button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>AOS.init({});</script>
</body>
</html>