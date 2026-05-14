<?php
include 'koneksi.php';
session_start();
if(isset($_SESSION['email'])) {
  $email = $_SESSION['email'];
  $user = mysqli_query($konek, "SELECT * FROM user WHERE email='$email'");
  $pengguna = mysqli_fetch_assoc($user);
}
if(isset($_POST['register'])) {
$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$repassword = $_POST['repassword'];
if($nama == "" || $email == "" || $password == "" || $repassword == "") {
    header("Location:regist.php?pesan=kosong");
} else {
$cek = mysqli_query($konek, "SELECT * FROM user WHERE nama='$nama' ");
$jumlah = mysqli_num_rows($cek);
if($jumlah >0) {
    header("Location:regist.php?pesan=duplikat");
} else if($password != $repassword) {
    header("Location:regist.php?pesan=asinkron");
} else {
    $foto_user = "1.svg";
    mysqli_query($konek, "INSERT INTO user VALUES('', '$nama', '$email', '$password', '$foto_user')");
    $_SESSION['login'] = true;
    $_SESSION['email'] = $email;
    header("Location:index.php");
}
}
}
?>