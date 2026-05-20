<?php
$host="localhost";
$user="root";
$password="";
$dbname='data_siswa';

$conn=new mysqli($host,$user,$password,$dbname);

if($conn->connect_error){
    die("koneksi gagal: ". $conn->connect_eror);
}