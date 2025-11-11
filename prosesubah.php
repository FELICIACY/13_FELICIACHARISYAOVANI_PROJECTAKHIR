<?php

include 'koneksi.php';

$id_rumah = $_POST['id_rumah'];
$tiperumah = $_POST["tiperumah"];
$keterangan = $_POST["keterangan"];
$luasbangunan = $_POST["luasbangunan"];
$luastanah = $_POST["luastanah"];
$kamartidur = $_POST["kamartidur"];
$kamarmandi = $_POST["kamarmandi"];
$parkirmobil = $_POST["parkirmobil"];
$tipelantai = $_POST["tipelantai"];
$dayalistrik = $_POST["dayalistrik"];
$harga = $_POST["harga"];
$fullyfurnished = $_POST["fullyfurnished"];

mysqli_query($koneksi, "update rumah set tiperumah='$tiperumah', keterangan='$keterangan', luasbangunan='$luasbangunan', luastanah='$luastanah', kamartidur='$kamartidur', kamarmandi='$kamarmandi', parkirmobil='$parkirmobil', tipelantai='$tipelantai', dayalistrik='$dayalistrik', harga='$harga', fullyfurnished='$fullyfurnished'");

header("location:index.php");

?>