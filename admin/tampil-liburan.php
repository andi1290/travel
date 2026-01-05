<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../tipe_pesawat.php");
  }
?>
<?php include "header.php"; ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
        <h1>liburan</h1>
            <?php 

            if(@$_GET['pesan']=="inputBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Penyimpanan Berhasil!
                    </div>
            <?php

            }

            ?>


            <?php 
            
            if(@$_GET['pesan']=="hapusBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Data Berhasil Dihapus!
                    </div>
            <?php

            }

            ?>

            <?php 

            if(@$_GET['pesan']=="editBerhasil"){

            ?>
                    <div class="alert alert-success">
                    Perubahan Berhasil!
                    </div>
            <?php

            }

            ?>


        <table  class="table table-bordered table-hover" id="data-table">
        <thead>
            <tr>
                <th>nama lengkap</th><th>email</th><th>nomor telepon</th><th>tanggal keberangkatan</th><th>jumlah penumpang</th><th>tipe pesawat</th><th>pilihan liburan lokal</th>
                <th>
                    <a href="input-mahasiswa.php">
                        <button class="btn btn-info glyphicon glyphicon-plus"></button>
                    </a>
                </th>
            </tr> 
        </thead> 
        <tbody>
        <?php

        include "../koneksi.php";
        $sql=$koneksi->query("select * from liburan order by Nama ASC");
        while($row= $sql->fetch_assoc()){
        ?>

            <tr>
                <td><?php echo $row['nama lengkap']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['Nomor telepon']?></td>
                <td><?php echo $row['tanggal keberangkatan']?></td>
                <td><?php echo $row['jumlah penumpang']?></td>
                <td><?php echo $row['tipe pesawat']?></td>
                    <td><?php echo $row['pilihan liburan lokal']?></td>
                
                <td>

                <a href="edit-mahasiswa.php?=<?php echo $row['Nama']?>">
                    <button class="btn btn-xs btn-danger glyphicon glyphicon-edit"></button>
                </a>

                <a href="hapus-mahasiswa.php?ID=<?php echo $row['Nama']?>" onclick=" return confirm('Anda yakin menghapus data?')">
                    <button class="btn btn-xs btn-warning glyphicon glyphicon-remove"></button>
                </a>

                </td>
            </tr>

        <?php    
        }
        ?>
        </tbody>
        </table>
        </div>
    </div>
</div>


<?php include "footer.php";?>