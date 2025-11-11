<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset>
        <form method="POST" action="prosesdatarumah.php">
            <table>
                <tr>
                    <td>Tipe Rumah</td>
                    <td><input type="text" name="tiperumah"></td>
                </tr>
                <tr>
                    <td>Keterangan Rumah</td>
                    <td><input type="text" name="keterangan"></td>
                </tr>
                <tr>
                    <td>Luas Bangunan</td>
                    <td><input type="number" name="luasbangunan"></td>
                </tr>
                <tr>
                    <td>Luas Tanah</td>
                    <td><input type="number" name="luastanah"></td>
                </tr>
                <tr>
                    <td>Keterangan Ruangan</td>
                </tr>
                <tr>
                    <td>Kamar Tidur</td>
                    <td><input type="number" name="kamartidur"></td>
                </tr>
                <tr>
                    <td>Kamar Mandi</td>
                    <td><input type="number" name="kamarmandi"></td>
                </tr>
                <tr>
                    <td>Carport</td>
                    <td><input type="mobil" name="parkirmobil"></td>
                </tr>
                <tr>
                    <td>Keterangan Bangunan</td>
                </tr>
                <tr>
                    <td>Lantai Utama</td>
                    <td><input type="text" name="tipelantai"></td>
                </tr>
                <tr>
                    <td>Daya Listrik</td>
                    <td><input type="number" name="dayalistrik"></td>
                </tr>
                <tr>
                    <td>Harga</td>
                    <td><input type="number" name="harga"></td>
                </tr>
                <tr>
                    <td>Fully Furnished</td>
                    <td><input type="checkbox" name="fullyfurnished" value="true"></td>
                </tr>
                <tr>
                    <td><input type="submit" value="Kirim"></td>
                </tr>
            </table>
        </form>
    </fieldset>
</body>
</html>