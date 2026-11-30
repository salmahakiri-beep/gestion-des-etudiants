<?php
$host='localhost';
$dbname='notes';
$username='root';
$password='';
 $dsn = 'mysql:host=localhost;dbname=notes';
 try{
 $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);//pdo:php data object
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 echo "Connected to the database successfully!";
 }catch(PDOException $e){
    die("erreur ! resayer plus tard.");}