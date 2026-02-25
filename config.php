<?php

$connect = mysqli_connect("localhost", "root","", "curd_api");

if(!$connect){
    die("Connection Failed: " . mysqli_connect_error());
}