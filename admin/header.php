<!doctype HTML>
<html>
<head>
  <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EXXNZZItravel</title>
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../bootstrap/css/dataTables.bootstrap.min.css" rel="stylesheet">
  <link href="../bootstrap/css/styles.css" rel="stylesheet">
  <script src="../bootstrap/plugins/ckeditor/ckeditor.js"></script>
  <style>
/* Navbar Gradient Animasi */
.custom-navbar {
    background: linear-gradient(90deg, #2d178dff, #c20808ff, #54075eff);
    background-size: 300% 300%;
    animation: gradientmove 8s ease infinite;
    border: none !important;
}

/* Warna teks putih */
.custom-navbar .navbar-brand,
.custom-navbar .nav > li > a {
    color: white !important;
    font-weight: 600;
}

/* Hover */
.custom-navbar .nav > li > a:hover {
    color: #ffd700 !important;
}

/* Dropdown background */
.custom-navbar .dropdown-menu {
    background-color: rgba(0, 0, 50, 0.9);
}
.custom-navbar .dropdown-menu > li > a {
    color: #fff !important;
}
.custom-navbar .dropdown-menu > li > a:hover {
    background-color: rgba(0, 140, 255, 0.6) !important;
}

/* Animasi Gradient */
@keyframes gradientmove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>
</head>
<body>
    
	<!-- Awal script Navbar -->
    <nav class="navbar navbar-fixed-top custom-navbar">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle Nav</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php">EXXNZZItravel</a>
    </div>

    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="index.php"><span class="glyphicon glyphicon-home"></span> HOME</a></li>
        <li><a href="tampil-mahasiswa.php"><span class="glyphicon glyphicon-user"></span> kontak</a></li>
        <li><a href="tampil-nilai.php"><span class="glyphicon glyphicon-user"></span> Nilai</a></li>
        <li><a href="contact.php"><span class="glyphicon glyphicon-user"></span> Kritik dan Saran</a></li>
        <li><a href="tampil-berita.php"><span class="glyphicon glyphicon-user"></span> Berita</a></li>
        <li><a href="tampil-user.php"><span class="glyphicon glyphicon-registration-mark"></span> User</a></li>

        <li class="dropdown">
          <a href="tampil-user.php" class="dropdown-toggle" data-toggle="dropdown" role="button">
            <span class="glyphicon glyphicon-user"></span> Hallo ( <?php echo $_SESSION['username']; ?> ) <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a href="profile.php"><span class="glyphicon glyphicon-book"></span> Profile</a></li>
            <li><a href="../logout.php"><span class="glyphicon glyphicon-lock"></span> Logout</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>
