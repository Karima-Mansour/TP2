<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="">Code :</label>
        <input type="number" name="code" required><br><br>
          <label for="">Nom :</label>
        <input type="text" name="nom" required><br><br>
          <label for="">Prénom :</label>
        <input type="text" name="prenom" required><br><br>
        <input type="submit" value="Ajouter" name="valider">
    </form>
    <?php
// varifier si l'utilisateur à cliquer sur le bouton ajouter
if(isset($_POST["valider"]))
    {
        // récupérer les informations envoyés par les utilisateurs
        $code=$_POST["code"];
        $nom=$_POST["nom"];
        $prenom=$_POST["prenom"];
        require_once("config.php");
        $requete="insert into etudiant values ($code,'$nom','$prenom')";
        $res=$cnx->query($requete);
        if($res)
            {
                header('location:index.php');
            }
    }
?>
</body>
</html>