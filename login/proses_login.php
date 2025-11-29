<?php
session_start();
include '../koneksi.php';
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM petugas WHERE username='$username' AND password='$password'";
    $data = mysqli_query($conn, $query);
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $row = mysqli_fetch_array($data);

        $_SESSION['username'] = $row['username'];
        $_SESSION['password'] = $row['password'];
        $_SESSION['nama_petugas'] = $row['nama_petugas'];
        $_SESSION['level'] = $row['level'];
        $_SESSION['id'] = $row['id_petugas'];

        if ($row['level'] == 'peminjam') {
            header("Location: ../peminjam/index.php");
        } elseif ($row['level'] == 'admin') {
            header("Location: ../admin/index.php");
        } elseif ($row['level'] == 'operator') {
            header("Location: ../operator/index.php");
        } else {
            echo "<script>alert('Password Atau Username Salah'); window.location='../login.php';</script>";
        }
    } else {
        echo "<script>alert('Password Atau Username Salah'); window.location='../login.php';</script>";
    }

?>
