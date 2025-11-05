<?php
session_start();

$akun = [
    "Admin" => "pass@admiN1",
    "Anita" => "pass@anitA2",
    "Sapta" => "pass@saptA3",
    "Arya"  => "pass@arya4"
];

$username = $_POST['username'];
$password = $_POST['password'];

if (isset($akun[$username])) {
    if ($akun[$username] === $password) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
    } else {
        echo "<script>alert('Password yang dimasukkan salah'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('Username tidak terdaftar'); window.location='login.php';</script>";
}
?>