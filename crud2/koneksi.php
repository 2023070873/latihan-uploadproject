<?php

    $koneksi = mysqli_connect("localhost","root","mysql","crud2");

    if(mysqli_connect_error()){

        echo "koneksi database gagal : " . mysqli_connect_error();

    }
    
?>