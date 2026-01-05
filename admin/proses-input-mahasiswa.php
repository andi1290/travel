<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$ID=$_POST['ID'];
$Nama=$_POST['Nama'];
$tanggal_lahir=$_POST['tanggal_lahir'];
$jenis_kelamin=$_POST['jenis_kelamin'];
$posisi=$_POST['posisi'];
$alamat=$_POST['alamat'];
$status=$_POST['status'];


include "../koneksi.php";

$simpan=$koneksi->query("insert into karyawan(ID,Nama,tanggal_lahir,jenis_kelamin,posisi,alamat,status) 
                        values ('$ID', '$Nama', '$tanggal_lahir', '$jenis_kelamin', '$posisi', '$alamat', '$status')");

if($simpan==true){ 

    header("location:tampil-mahasiswa.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>