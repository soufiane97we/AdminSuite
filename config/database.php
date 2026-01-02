<?php
$host="localhost";
$dbname="adminsuite";
$user="root";
$pass="";
try{
 $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
} catch (PDOException $e){
 die("ERREUR DB:".$e->getMessage());
}
?>