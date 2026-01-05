<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php";?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-input-mahasiswa.php" method="POST">
                    <div class="form-group">
                        <label for="ID">ID</label>
                        <input type="number" name="ID" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="Nama">Nama</label>
                        <input type="text" name="Nama" class="form-control">
                    </div>
                     <div class="form-group">
                        <label for="tanggal_lahir">tanggal lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="Laki-laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="posisi">posisi</label>
                        <select name="posisi" class="form-control">
                            <option value="karyawan">karyawan</option>
                            <option value="manager">manager</option>
                             <option value="direktur perusahaan">direktur perusahaan</option>
                              <option value="ob">ob</option>
                               <option value="satpam">satpam</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="alamat">alamat</label>
                        <textarea name="alamat" class="form-control"></textarea>
                    </div>

                     <div class="form-group">
                        <label for="status">status</label>
                        <select name="status" class="form-control">
                            <option value="aktif">aktif</option>
                            <option value="terkena sp1">terkena sp1</option>
                             <option value="terkena sp2">terkena sp2</option>
                              <option value="di pecat">di pecat</option>
                               <option value="pensiun">pensiun</option>
                        </select>
                    </div>

                    <input type="submit" name="kirim" value="SIMPAN" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>
<?php include "footer.php";?>