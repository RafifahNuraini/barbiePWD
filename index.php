<?php
include 'koneksi.php';
session_start();
if(isset($_SESSION['email'])) {
  $email = $_SESSION['email'];
  $user = mysqli_query($konek, "SELECT * FROM user WHERE email='$email'");
  $pengguna = mysqli_fetch_assoc($user);
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Barbie Watch Party</title>
    <link rel="icon" type="image/x-icon" href="assets/img/logos.svg" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT"
      crossorigin="anonymous"
    />
    <style>  
      body {
        background-color: rgb(234, 179, 208);
        font-family: "Lucida Sans", "Lucida Sans Regular", "Lucida Grande",
          "Lucida Sans Unicode", Geneva, Verdana, sans-serif;
      }
      .here {
        background-color: #ff008b;
        color: whitesmoke;
      }
    </style>
  </head>
  <body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg" style="background-color: #ff008b;">
      <!-- Container wrapper -->
      <div class="container">
        <!-- Navbar brand -->
        <a class="navbar-brand me-2" href="index.php">
          <img
            src="assets/img/logos.svg"
            height="40"
            alt="Barbie Logo"
            loading="lazy"
            style="margin-top: -1px;"
          />
        </a>

        <!-- Collapsible wrapper -->
        <div class="collapse navbar-collapse" id="navbarButtonsExample">
          <!-- Left links -->
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item" style="align-self: center;">
              <a href="index.php" style="color: whitesmoke; text-decoration: none;">
              <b style="font-size: 25px;"
                >Barbie Watch Party</b>
              </a>
            </li>
            <li class="nav-item" style="margin-left: 2rem;">
              <div class="dropdown">
                <button
                  class="btn dropdown-toggle"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  style="color: white; font-size: 20px;"
                >
                  Year
                </button>
                <ul class="dropdown-menu">
                <?php
                $tahun = mysqli_query($konek, "SELECT DISTINCT tahun from film ORDER BY tahun ASC");
                while($data = mysqli_fetch_assoc($tahun)) {
                  ?>
                  <li>
                    <a class="dropdown-item" href="year.php?tahun=<?php echo $data['tahun']; ?>">
                    <?php echo $data['tahun']; ?>
                  </a>
                  </li>
                <?php } ?>  
                </ul>    
              </div>
            </li>
            <li class="nav-item" style="margin-left: 2rem;">
              <div class="dropdown">
                <button
                  class="btn dropdown-toggle"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  style="color: white; font-size: 20px;"
                >
                  Category
                </button>
                <ul class="dropdown-menu">
                  <?php
                  $kategori = mysqli_query($konek, "SELECT DISTINCT kategori from film ORDER BY kategori ASC");
                  while($data = mysqli_fetch_assoc($kategori)) {
                  ?>
                  <li>
                    <a class="dropdown-item" href="category.php?kategori=<?php echo $data['kategori']; ?>">
                      <?php echo $data['kategori']; ?>
                    </a>
                  </li>
                <?php } ?>  
                </ul>
              </div>
            </li>
          </ul>
          <!-- Left links -->
          <div class="d-flex align-items-center">
            <?php 
            if(isset($_SESSION['login'])) {
              ?>
            <a href="user.php">
            <img
              src="assets/profile-pict/<?php echo $pengguna['foto_user']; ?>"
              height="40"
              style="
                background-color: rgb(234, 179, 208);
                border-radius: 50%;
                outline: whitesmoke solid;
              "
            />
            </a>
           <?php  } else { ?>
            <a href="nouser.php">
            <img
              src="assets/img/user.svg"
              height="40"
              style="
                background-color: rgb(234, 179, 208);
                border-radius: 50%;
                outline: whitesmoke solid;
              "
            />
            </a>
            <?php } ?>
          </div>
        </div>
        <!-- Collapsible wrapper -->
      </div>
      <!-- Container wrapper -->
    </nav>
    <!-- Header -->
    <!-- Banner -->
    <div
      class="position-relative overflow-hidden text-center"
      style="background-color: whitesmoke;"
    >
      <div class="col-md-6 p-lg-5 mx-auto my-5">
        <h1 class="display-3 fw-bold">
          You Can Be
          <span style="background-color: #ff008b; color: whitesmoke;"
            >Everything</span
          >!
        </h1>
        <h3 class="fw-normal text-muted mb-3">
          <span style="color: #ff008b;"
            ><img src="assets/profile-pict/1.svg" width="50" />Barbie</span
          >
          Ready to Make Your Day
        </h3>
      </div>
    </div>
    <!-- Banner -->
    <!-- Terbaru -->
    <div class="container py-5" id="featured-3">
      <h2 class="pb-2 border-bottom">Latest Movie</h2>
      <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
        <?php
        $terbaru = mysqli_query($konek, "SELECT * FROM film ORDER BY tahun DESC LIMIT 3");
        while($data= mysqli_fetch_assoc($terbaru)) {
          ?>
        <div class="feature col" style="text-align: center;">
          <a href="detail.php?id=<?php echo $data['id']; ?>">
            <img src="assets/movie/<?php echo $data['foto']; ?>" width="260">
          </a>
          <h3><?php echo $data['judul']; ?></h3>
          <a href="detail.php?id=<?php echo $data['id']; ?>" style="color: gray; text-decoration: none;">
             See Detail ->
          </a>
        </div>

        <?php } ?>
        </div>
       </div>
    <!-- Terbaru -->
    <!-- Fairytale -->
    <div class="container py-5" id="featured-3">


      <h2 class="pb-2 border-bottom">
        Get Your Sparkle On, Show This World Where You Belong
        <span>&#127775;</span>
      </h2>
      <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
        <?php
        $fashion = mysqli_query($konek, "SELECT * FROM film where kategori='Fashion'");
        while ($data= mysqli_fetch_assoc($fashion)) {
          ?>
          <div class="feature col" style="text-align: center;">
        <div
            class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient fs-2 mb-3"
          >
          <a href="detail.php?id=<?php echo $data['id']; ?>">
          <img src="assets/movie/<?php echo $data['foto']; ?> " width="260">
          </a>
          </div>
        <h3><?php echo $data['judul']; ?></h3>
        <a href="detail.php?id=<?php echo $data['id']; ?>" style="color: gray; text-decoration: none;">
        See Detail ->
        </a>
        </div>
        <?php } ?>
    </div>
</div>
    <!-- Fairytale -->
    <!-- Watch Now -->
    <div
      class="position-relative overflow-hidden text-center"
      style="background-color: whitesmoke;"
    >
      <div class="col-md-6 p-lg-5 mx-auto my-1">
        <img src="assets/profile-pict/1.svg" width="100" />
        <h1 class="display-3 fw-bold">
          Watch
          <span style="color: #ff008b;">Barbie</span> Now!
        </h1>
      </div>
    </div>
    <!-- Watch Now -->
    <!-- Footer -->
    <footer
      class="text-center text-lg-start"
      style="background-color: #ff008b;"
    >
      <!-- Copyright -->
      <div class="text-center p-3" style="color: whitesmoke;">
        © 2025 Copyright: Rafifah Nuraini - 124250034
      </div>
      <!-- Copyright -->
    </footer>
    <!-- Footer -->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"
      integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
