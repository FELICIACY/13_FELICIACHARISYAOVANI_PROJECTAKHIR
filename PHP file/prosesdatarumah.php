<?php

include 'koneksi.php';

$tiperumah = $_POST["tiperumah"];
$luasbangunan = $_POST["luasbangunan"];
$luastanah = $_POST["luastanah"];
$kamartidur = $_POST["kamartidur"];
$kamarmandi = $_POST["kamarmandi"];
$tipelantai = $_POST["tipelantai"];
$harga = $_POST["harga"];
$fullyfurnished = $_POST["fullyfurnished"] ?? 'NO';

mysqli_query($koneksi, "insert into rumah (tiperumah, luasbangunan, luastanah, kamartidur, kamarmandi, tipelantai, harga, fullyfurnished) values ('$tiperumah', $luasbangunan, $luastanah, $kamartidur, $kamarmandi, '$tipelantai', $harga, '$fullyfurnished')");

header("location:index.php");

?>