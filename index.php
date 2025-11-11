<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset>
        <table>
            <tr>
                <th>No</th>
                <th>Tipe Rumah</th>
                <th>Keterangan Rumah</th>
                <th>Luas Bangunan</th>
                <th>Luas Tanah</th>
                <th>Kamar Tidur</th>
                <th>Kamar Mandi</th>
                <th>Carport</th>
                <th>Tipe Lantai</th>
                <th>Daya Listrik</th>
                <th>Harga</th>
                <th>Fully Furnished</th>
            </tr>
            <?php
            include 'koneksi.php';
            $no = 1;
            $data = mysqli_query($koneksi, 'select * from rumah');
            while ($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['tiperumah']; ?></td>
                    <td><?php echo $d['keterangan']; ?></td>
                    <td><?php echo $d['luasbangunan']; ?></td>
                    <td><?php echo $d['luastanah']; ?></td>
                    <td><?php echo $d['kamartidur']; ?></td>
                    <td><?php echo $d['kamarmandi']; ?></td>
                    <td><?php echo $d['parkirmobil']; ?></td>
                    <td><?php echo $d['tipelantai']; ?></td>
                    <td><?php echo $d['dayalistrik']; ?></td>
                    <td><?php echo $d['harga']; ?></td>
                    <td><?php echo $d['fullyfurnished']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $d['id_rumah']; ?>">EDIT</a>
                        <a href="delete.php?id=<?php echo $d['id_rumah']; ?>">DELETE</a>
                    </td>
                </tr>
                <?php
            }
            ?>
        </table>
        <a href="datarumah.php">ADD HOUSE</a>
    </fieldset>
</body>
</html>