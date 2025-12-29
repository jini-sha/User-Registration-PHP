<?php
$server='localhost';
$db='school_db';
$username='root'; 
$password='';
try{
$pdo = new PDO("mysql:host=$server;dbname=$db;",$username,$password);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
// echo "Connection Successful";

}catch(PDOException $e){
	die('Server couldnt be connected'.$e->getMessage());
}

?>