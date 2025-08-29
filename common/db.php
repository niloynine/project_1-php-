<?php

$host="localhost";
$username="root";   
$password=NULL;
$database="1st_project";

$conn=mysqli_connect($host,$username,$password,$database);
if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}   
//echo "Connected successfully";
?>