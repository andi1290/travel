<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$ID=$_GET['ID'];

include "../koneksi.php";

$hapus=$koneksi->query("delete from karyawan where ID='$ID'");

if($hapus==true){

    header("location:tampil-mahasiswa.php?pesan=hapusBerhasil");

} else{
    echo "Error";
}


?>