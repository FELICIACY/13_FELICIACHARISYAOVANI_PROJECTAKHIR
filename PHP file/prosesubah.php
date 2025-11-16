<?php

include 'koneksi.php';

$id_rumah = $_POST['id_rumah'];
$tiperumah = $_POST["tiperumah"];
$luasbangunan = $_POST["luasbangunan"];
$luastanah = $_POST["luastanah"];
$kamartidur = $_POST["kamartidur"];
$kamarmandi = $_POST["kamarmandi"];
$tipelantai = $_POST["tipelantai"];
$harga = $_POST["harga"];
$fullyfurnished = $_POST["fullyfurnished"] ?? 'NO';

mysqli_query($koneksi, "update rumah set tiperumah='$tiperumah', luasbangunan='$luasbangunan', luastanah='$luastanah', kamartidur='$kamartidur', kamarmandi='$kamarmandi', tipelantai='$tipelantai', harga='$harga', fullyfurnished='$fullyfurnished' where id_rumah='$id_rumah'");

header("location:index.php");

?>