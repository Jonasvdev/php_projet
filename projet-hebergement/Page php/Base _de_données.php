<?php

// Connexion à la base de données
try {
    $bdd = new PDO('mysql:host=localhost;dbname=hebergement', 'root', '',
    array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch(Exception $e) {
    die('Erreur : '.$e->getMessage());
}

$bdd = new PDO('mysql:host=localhost;dbname=hebergement', 'root',
 'charset=utf8' ,);

// LIRE DES INFORMATIONS DANS LA BASE DE DONNEES
$reponse = $bdd->query('SELECT * FROM utilisateurs 

    where id=1 && prenom="Jean" && nom="Dupont"'  || 'SELECT * FROM utilisateurs  ORDER BY id DESC'
     );

while ($donnees = $reponse->fetch()) {
    echo $donnees['id'] . ' ' . $donnees['prenom'] . ' ' . $donnees['nom'] . '<br>';

    echo '<table border>
    <tr>
        <th>' . $donnees['id'] . '</th>
        <th>' . $donnees['prenom'] . '</th>
        <th>' . $donnees['nom'] . '</th>
        <th>' . $donnees['serie_preferé'] . '</th>
        <th>' . $donnees['metier'] . '</th>
    </tr>';

        
          
}


    while ($donnees = $reponse->fetch()) {
    }
    
    echo '</tr>
        <td>' . $donnees['id'] . '</td>
        <td>' . $donnees['prenom'] . '</td>
        <td>' . $donnees['nom'] . '</td>
        <td>' . $donnees['serie_preferé'] . '</td>
        <td>' . sha1($donnees['metier']) . '584f</td>
    </tr>
        
        </table>';
$reponse->closeCursor(); // Termine le traitement de la requête


// AJOUTER UN UTILISATEUR DANS LA BASE DE DONNEES
// et afficher les erreurs SQL

$requete=$bdd->prepare("INSERT INTO utilisateurs(prenom, nom) 
              VALUES('Mark', 'Toni')") or 
       die(print_r($bdd->errorInfo()));


$requete->execute(array('Jean', 'Dupont'));

$requete=$bdd->prepare('INSERT INTO utilisateurs(prenom, nom) VALUES(?, ?)');

 //$requete=$bdd-> closeCursor(); // Ferme le curseur, permettant à la requête d'être de nouveau exécutée


// Modifier un utilisateur
$requete=$bdd->prepare('UPDATE utilisateurs SET prenom = Martin WHERE id = 2 ');

// Supprimer un utilisateur
$requete=$bdd->exec('DELETE FROM utilisateurs WHERE prenom = "Mark"');

// Supprimer tous les utilisateurs
$requete=$bdd->exec('DELETE FROM utilisateurs');


// comment savoir le nombre d'utilisateurs dans la base de données
$reponse = $bdd->query('SELECT COUNT(*) AS total FROM utilisateurs');


// ajouter un metier dans la base de données
$requete=$bdd->query('INSERT INTO jobs (id, id_users, metier, description) VALUES (1, 1, "Développeur", "Développement de logiciels")');

// lire les informations
$reponse = $bdd->query('SELECT prenom , nom , serie_preferé , metier FROM jobs INNER JOIN utilisateurs ON jobs.id_users = utilisateurs.id'); 

while ($donnees = $reponse->fetch()) {
    echo $donnees['prenom'] . ' ' . $donnees['nom'] . ' ' . $donnees['serie_preferé'] . ' ' . $donnees['metier'] . '<br>';
}


// jointures interne et externe
// jointure interne
$reponse = $bdd->query('SELECT prenom , nom , serie_preferé , metier FROM jobs INNER JOIN utilisateurs ON jobs.id_users = utilisateurs.id'); 

// jointure externe
$reponse = $bdd->prepare('SELECT prenom , nom , serie_preferé , metier FROM jobs LEFT JOIN utilisateurs ON jobs.id_users = utilisateurs.id');

    $requete->execute(array($prenom, $nom, $serie_preferé, $metier ));


// join : plus en plus cher en ressource, plus rapide que les sous-requêtes
// sous-requête : plus lent que les jointures, plus facile à lire et à comprendre 



$prenom = '"OR 1=1;--';

htmlspecialchars($prenom); // Protection contre les attaques XSS

$reponse = $bdd->query('SELECT * FROM utilisateurs WHERE prenom = ' . $prenom); // Injection SQL

$prenom = $bdd->quote($prenom); // Protection contre l'injection SQL
$reponse = $bdd->query('SELECT * FROM utilisateurs WHERE prenom = ' . $prenom); // Requête sécurisée

$prenom = htmlspecialchars($prenom); // Protection contre les attaques XSS
echo $prenom; // Affiche le prénom sécurisé


// Encryptage des données
$password = 'mon_mot_de_passe';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Hashage du mot de passe


// Mot de passe crypté 
// Grain (584f)
// Mot de passe crypté + Grain












$requete->closeCursor(); // Ferme le curseur, permettant à la requête d'être de nouveau exécutée

echo '</table>';    

// AJOUTER UN NOUVEL UTILISATEUR DANS LA BASE DE DONNEES

if(isset($_POST['prenom']) && isset($_POST['nom']) && isset($_POST['serieé'])) {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $serie_preferé = $_POST['serie']; 

// inserer les données dans le tavbleau users
    $requete = $bdd->prepare('INSERT INTO utilisateurs(prenom, nom, serie_preferé) VALUES(?, ?, ?)')
    or die(print_r($bdd->errorInfo()));
    $requete->execute(array($prenom, $nom, $serie_preferé));
  
}
 // ajouteravec methode get 

 if(isset($_GET['prenom']) && isset($_GET['nom']) && isset($_GET['serie_preferé'])) {
    $prenom = $_GET['prenom'];
    $nom = $_GET['nom'];
    $serie_preferé = $_GET['serie'];

// inserer les données dans le tavbleau users
    $requete = $bdd->prepare('INSERT INTO utilisateurs(prenom, nom, serie_preferé) VALUES(?, ?, ?)')
    or die(print_r($bdd->errorInfo()));
    $requete->execute(array($prenom, $nom, $serie_preferé)); 
    
  
    Header('Location: ../' ); // redirection vers la page d'accueil après l'ajout de l'utilisateur
}

?>




<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Ajouter un utilisateur</h1>

    <form methode ="post" action="index.php"></form>
        <table>
            <tr>
                <td> prenom </td>
                <td><input type="text" name="prenom"></td>
            </tr>
             <tr>
                <td> Nom </td>
                <td><input type="text" name="Nom"></td>
            </tr>
             <tr>
                <td> Serie préférée </td>
                <td><input type="text" name="serie_preferé"></td>
            </tr>
            
            <button type="submit">Ajouter</button>


        </table>

        <form method="get" action="index.php">
        <table>
            <tr>
                <td> prenom </td>
                <td><input type="text" name="prenom"></td>
            </tr>
             <tr>
                <td> Nom </td>
                <td><input type="text" name="Nom"></td>
            </tr>
             <tr>
                <td> Serie préférée </td>
                <td><input type="text" name="serie_preferé"></td>
            </tr>
            
            <button type="submit">Ajouter</button>


        </table>
    
</body>
</html>





























