<?php

$link =mysqli_connect("localhost","root","123");

if($link == false){
    echo "connection failled";
    die("Error: Could not connect" . mysqli_connect_error());
}

echo "connect succescfully . Host Tnfo:" .mysqli_get_host_info($link);

$sql= "CREATE DATABASE demo";

$querycheck= mysqli_query($link,$sql);

if($querycheck){
    echo "Dtatabase Created Successfully";
}

else{
    
    echo "database not created";
}

mysqli_close($link);
?>