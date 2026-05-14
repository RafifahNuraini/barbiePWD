<?php
include 'koneksi.php';
session_start();
if(!isset($_SESSION['login'])) {
  header("Location:nouser.php");

}
    $email = $_SESSION['email'];
    $email_lama = $_SESSION['email'];
    if(isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    mysqli_query($konek, "UPDATE user SET nama='$nama',email='$email',password='$password' WHERE email='$email_lama'");
    $_SESSION['email'] = $email;
    header("Location:user.php");
}
$user = mysqli_query($konek, "SELECT * FROM user WHERE email='$email'");
$pengguna = mysqli_fetch_assoc($user);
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
    <!-- User -->
    <div
      class="container d-flex justify-content-center position-absolute top-50 start-50 translate-middle"
    >
    
      <div class="card p-3 py-4">
        <div class="text-center">
          <img
            src="assets/profile-pict/<?php echo $pengguna['foto_user']; ?>"
            width="100"
            class="rounded-circle"
            style="
              background-color: rgb(234, 179, 208);
              outline: whitesmoke solid;
            "
          />
          <h3 class="mt-2">UPDATE PROFIL</h3>
          <hr class="line" />
            <form action="" method="POST">

          <div class="form-floating mb-3 mt-3">
            <input type="text" class="form-control" value="<?php echo $pengguna['nama']; ?>" name="nama"/>
            <label> Nama </label>
          </div>
          <div class="form-floating mb-3 mt-3">
            <input type="email" class="form-control" value="<?php echo $pengguna['email']; ?>" name="email"/>
            <label> Email </label>
          </div>
           <div class="form-floating mb-3 mt-3">
            <input type="password" class="form-control" value="<?php echo $pengguna['password']; ?>" name="password"/>
            <label> Password </label>
          </div>
         
          <small class="mt-4"
            >Happy watching Barbie! Hope this website bring back your
            childhood!</small
          >
          <div class="profile mt-3">
            <button name="update" class="btn px-5 watch">
            Update Profile
            </button>
            <a href="logout.php" class="btn px-5 watch"style="margin-left: 1rem; text-decoration:none;">
            Log Out
            </a>
            </a>
          </div>
          </form>
          <div class="profile mt-3"></div>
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
