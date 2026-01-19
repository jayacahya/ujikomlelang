<?php 
    $servername = "localhost";
    $username = "root";
    $password = "";
    $nama_db = "db_pkk";
    
    $conn = mysqli_connect($servername,$username,$password,$nama_db,);

    if(!$conn){
        die("Koneksi Gagal Terhunung !" . mysqli_connect_error());
    }
?>