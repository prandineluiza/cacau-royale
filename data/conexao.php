<?php 

$host="localhost";
$dbname= "cacau-royale-banco";
$user= "root";
$password= "root";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error){
    die("Falha na conexão: " . $conn->connect_error);
}