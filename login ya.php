<?php include "header.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>tiketku</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <img src="media/awal/gambarku3.jpg" 
         alt="Background Travel" 
         style="position:fixed; top:0; left:0; width:100%; height:100%; z-index:-1; opacity:0.8;">

   
<form method="POST" action="proses_login.php">

<div class="form-group">
    <label style="color: rgb(2, 0, 7);">nama</label>
    <input type="text" name="nama" class="form-control" placeholder="isikan nama anda" required>
</div>

<div class="form-group">
    <label style="color: black;">alamat</label>
    <textarea name="alamat" class="form-control" placeholder="isikan alamat anda" required></textarea>
</div>

<div class="form-group">
    <label style="color: rgb(2, 0, 7);">Email</label>
    <input type="email" name="Email" class="form-control" placeholder="isikan Email anda" required>
</div>

<div class="form-group">
    <label style="color: black;">tanggal lahir</label>
    <input type="date" name="tanggal_lahir" class="form-control" required>
</div>

<div class="form-group">
    <label style="color: black;">pendidikan terakhir</label>
    <input type="text" name="pendidikan_terakhir" class="form-control" placeholder="pendidikan_terakhir anda">
</div>

<button type="submit" class="btn btn-info" style="color: black;">Simpan</button>
<button type="reset" class="btn btn-info" style="color: black;">Batal</button>

</form>


 

    <script src="bootstrap/js/jQuery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
<?php include "footer.php"; ?>