<?php
include 'koneksi.php';
session_start();

$id = $_GET['id'];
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
      .watch {
        background-color: #ff008b;
        outline: #ff008b solid;
        color: whitesmoke;
      }
      .watch:hover {
        background-color: none;
        color: black;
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
    <!-- Detail -->
    <div class="container mt-5">
      <?php
      $detail = mysqli_query($konek, "SELECT * FROM film WHERE id=$id");
      $data = mysqli_fetch_assoc($detail);
      ?>
      <div class="row">
        <!-- Product Images -->
        <div class="col-3 mb-4">
          <img
            src="assets/movie/<?php echo $data['foto']; ?>"
            style="width: -webkit-fill-available;"
          />
        </div>

        <!-- Product Details -->
        <div class="col">
          <h2 class="mb-3"><?php echo $data['judul']; ?></h2>
          <div class="btn-group mb-3" role="group" aria-label="Color selection">
            <label
              class="btn"
              style="
                background-color: #ff008b;
                outline: #ff008b solid;
                color: whitesmoke;
              "
              ><?php echo $data['tahun']; ?></label
            >
            <label
              class="btn"
              style="
                background-color: rgb(234, 179, 208);
                outline: #ff008b solid;
              "
              ><?php echo $data['kategori']; ?></label
            >
          </div>
          <pre class="mb-4" style="white-space: pre-wrap; font-size: 18px;">
          <?php echo $data['sinopsis']; ?>
          </pre>
          <div class="btn-group mb-3" role="group" aria-label="Color selection">
            <a href="watch.php?id=<?php echo $data['id']; ?>" class="btn watch">
            Watch Now!
          </a>
          </div>
        </div>
      </div>
    </div>
    <!-- Detail -->
    <!-- Footer -->
    <footer
      class="text-center text-lg-start"
      style="
        background-color: #ff008b;
        position: fixed;
        bottom: 0;
        width: 100%;
      "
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
