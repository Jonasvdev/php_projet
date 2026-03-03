<?php

// FORMULAIRE

if(isset($_POST['prenom']) && isset($_POST['nom'])) {

    $prenom = htmlspecialchars($_POST['prenom']);
    $nom = htmlspecialchars($_POST['nom']);

    // SI QUE DES CARACTERES ALPHABETIQUES
    if(ctype_alpha($prenom) && ctype_alpha($nom)) 
    echo "Bonjour " .$_POST['prenbom']. " " .$_POST['nom'] . " !";}



 echo '<form method="post" action="formulaire.php">
  
      <p>
        <table>
            <tr>
                <td>orenom</td>
                <td><input type="text" name="prenom" /></td>
            </tr>
            <tr>
                <td>nom</td>
                <td><input type="text" name="nom" /></td>

        </table>
            <input type="submit" value="Envoyer" />

      </p>

        </form>' ;



// ENVOIE FICHIER PHP













?>