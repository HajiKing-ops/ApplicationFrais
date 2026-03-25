<?php

$servername = "localhost";
$dbname ="gsb_frais";
$password ="";
$username ="root";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); //Throw exception on DB errors 
    $pdo ->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);//Return rows as associative arrays


}catch(PDOException $current_error)
{
    echo "Connection failed please try again later";
    error_log($current_error);
    exit;
}



?>





