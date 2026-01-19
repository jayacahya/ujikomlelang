<?php 
    $servername = "localhost";
    $username = "root";
    $password = "";
    $nama_db = "ujikom_lelang";
    
    $conn = mysqli_connect($servername,$username,$password,$nama_db,);

    if(!$conn){
        die("Koneksi Gagal Terhubung !" . mysqli_connect_error());
    }
?>