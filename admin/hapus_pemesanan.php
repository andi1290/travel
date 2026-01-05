<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../tiket_pesawat.php");
  }
?>
<?php

$ID=$_GET['ID'];

include "../koneksi.php";

$hapus=$koneksi->query("delete from tiket_pesawat where ID='$ID'");

if($hapus==true){

    header("location:tampil_pemesanan_lokal.php?pesan=hapusBerhasil");

} else{
    echo "Error";
}


?>