<?php
include "koneksi.php";

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$Email = $_POST['Email'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$pendidikan_terakhir = $_POST['pendidikan_terakhir'];

$query = "INSERT INTO login 
(nama, alamat, email, tanggal_lahir, pendidikan_terakhir)
VALUES 
('$nama', '$alamat', '$Email', '$tanggal_lahir', '$pendidikan_terakhir')";

$result = mysqli_query($koneksi, $query);

if ($result) {
    echo "<script>
        alert('Data berhasil disimpan');
        window.location='index.php';
    </script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>
