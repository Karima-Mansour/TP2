<a href="ajouter.php">Nouveau étudiant</a>
<?php 
require_once("config.php");
 // récupérer tous les étudiants
        // écrire la requete
        $req='select * from etudiant';
        // exécuter la requetes
        $resultats=$cnx->query($req);
        // fetch resultat
       echo '<table border="1"> <tr><th>Code</th><th>Nom</th><th>Prénom</th><th>Actions</th></tr>'; 
        while($ligne=$resultats->fetch_object())
        {
            echo "<tr><td>$ligne->code</td><td>$ligne->nom</td><td>$ligne->prenom</td><td><a href='supprimer.php?code=$ligne->code'>supprimer</a></td></tr>";
        }
        echo '</table>';
        // fermer la connexion
    