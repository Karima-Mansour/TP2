<?php 
// récupérer le code de l'étudiant à supprimer
$code=$_GET["code"];
// se connecter
require_once("config.php");
$requette="delete from etudiant where code=$code";
$res=$cnx->query($requette);
if($res)
    {
        header('location:index.php');
    }
?>