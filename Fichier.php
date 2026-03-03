<?php

// ENVOIE FICHIER PHP

    $_FILES['image']['name']; // Nom du fichier
    $_FILES['image']['type']; // Type du fichier
    $_FILES['image']['size']; // Taille du fichier
    $_FILES['image']['tmp_name']; // Nom temporaire du fichier (sur le serveur)
    $_FILES['image']['error']; // Code d'erreur


     if(isset($_FILES['monfichier']) && $_FILES['monfichier']['error'] == 0) {

        // Testons si le fichier n'est pas trop gros
        if($_FILES['monfichier']['size'] <= 3000000) {

           // Testons si l'extension est autorisée
           $infosfichier = pathinfo($_FILES['monfichier']['name']);
           $extension_upload = $infosfichier['extension'];
           $extensions_autorisees = array('jpg', 'jpeg', 'gif', 'png');
           if(in_array($extension_upload, $extensions_autorisees)) {

              // On peut valider le fichier et le stocker définitivement
              move_uploaded_file($_FILES['monfichier']['tmp_name'], 'upload/'.time().rand().rand().'.'.$extensions_autorisees . basename($_FILES['monfichier']['name']));
              echo "L'envoi a bien été effectué !";
           }
        } else {
           echo "Le fichier est trop gros !";
        } 
     }
 echo 'form method ="post" action="Fichier.php" enctype="multipart/form-data">
  
      <p>
            <h1>Formulaire</h1>
            input type="file" name="image" /><br/>
           <button type="submit">Envoyer</button>
      </p>
        <table>
            <tr>
                <td>Fichier</td>
                <td><input type="file" name="monfichier" /></td>
            </tr>

        </table>
            <input type="submit" value="Envoyer" />

      </p>

        </form>' ;
    

  
      














?>


