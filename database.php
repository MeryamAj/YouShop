<?php
$host = 'localhost';
$db = 'shop';
$user = 'root';
$password = '200323';
$dsn = "mysql:host=localhost;dbname=shop;charset=UTF8";
try{
    $pdo = new PDO($dsn, $user, $password);
    if($pdo){
        echo "Connected to the $db database successfully!";  
    }


}catch (PDOException $e){
    echo $e->getMessage();
}
?>
