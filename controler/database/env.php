<?php

$databaseHost = "localhost";
$databaseUserName = "root";
$dataPassword = "";
$databaseName = "todo";


$conn = mysqli_connect($databaseHost, $databaseUserName, $dataPassword, $databaseName);

if(!$conn){
   die("DB error: " . mysqli_connect_error());
}


if(!$conn){
  echo "Something went wrong!";
}