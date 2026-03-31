<?php 
$host='localhost';
$user='root';
$pass='';
$db='ecole';
// établir la connexion à la base de données école
$cnx=new mysqli($host,$user,$pass,$db);
if(!$cnx)
    {
        echo 'Erreur : '.$cnx->connect_error;
        exit();
    }
?> 
