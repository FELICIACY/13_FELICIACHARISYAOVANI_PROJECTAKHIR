<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include 'koneksi.php';
    $id_rumah = $_GET['id'];
    $data = mysqli_query($koneksi, "select * from rumah where id_rumah = '$id_rumah'");
    while ($d = mysqli_fetch_array($data)){
        ?>
        <form method="POST" action="prosesubah.php">
            <table>
                <tr>
                    <td>Tipe Rumah</td>
                    <td>
                        <input type="hidden" name="id_rumah" value="<?php echo $d['id_rumah']; ?>">
                        <input type="text" name="tiperumah" value="<?php echo $d['tiperumah']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Keterangan rumah</td>
                    <td>
                        <input type="text" name="keterangan" value="<?php echo $d['keterangan']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Luas Bangunan</td>
                    <td>
                        <input type="number" name="luasbangunan" value="<?php echo $d['luasbangunan']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Luas Tanah</td>
                    <td>
                        <input type="number" name="luastanah" value="<?php echo $d['luastanah']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Kamar Tidur</td>
                    <td>
                        <input type="number" name="kamartidur" value="<?php echo $d['kamartidur']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Kamar Mandi</td>
                    <td>
                        <input type="number" name="kamarmandi" value="<?php echo $d['kamarmandi']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Carport</td>
                    <td>
                        <input type="number" name="parkirmobil" value="<?php echo $d['parkirmobil']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Tipe Lantai</td>
                    <td>
                        <input type="text" name="tipelantai" value="<?php echo $d['tipelantai']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Daya Listrik</td>
                    <td>
                        <input type="number" name="dayalistrik" value="<?php echo $d['dayalistrik']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td>
                        <input type="number" name="harga" value="<?php echo $d['harga']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Fully Furnished</td>
                    <td>
                        <input type="number" name="fullyfurnished" value="<?php echo $d['fullyfurnished']; ?>">
                    </td>
                </tr>
                <tr>
                    <td><input type="submit" value="Simpan"></td>
                    <td><input type="hidden" name="id_rumah" value="<?php echo $d['id_rumah']; ?>"></td>
                </tr>
            </table>
        </form>
        <?php
    }
    ?>
</body>
</html>