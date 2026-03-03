<?php


$pseudo = (!empty($_GET['pseudo'])) ? $_GET['pseudo'] : null;

if(isset($_GET['pseudo'])) {
    $pseudo = $_GET['pseudo'];}

    $requete = $bdd->prepare('INSERT INTO utilisateurs(pseudo) VALUES(?)');
    $requete->execute(array($pseudo));

    header('location: ../');

// Verifier si cet speudo existe deja dans la base de données

$requete = $bdd->prepare('SELECT * FROM utilisateurs WHERE pseudo = ?');
$requete->execute(array($pseudo));
$utilisateur = $requete->fetch();

if($utilisateur) {
    echo "Hello " . $utilisateur['pseudo'];
} else {
    echo "Unknow user";
}


// verifier si pseudo est deja pris

$requete = $bdd->prepare('SELECT * FROM utilisateurs WHERE pseudo = ?');
$requete->execute(array($pseudo));
$utilisateur = $requete->fetch();   
if($utilisateur) {
    echo "Ce pseudo est deja pris";
} else {
    echo "Ce pseudo est disponible";
}


// A propos des cookies


// Utilisation du cookie
if(isset($_COOKIE['pseudo'])) {
    echo "Bienvenue, " . $_COOKIE['pseudo'] . "!";
} else {
    echo "Cookie non défini.";

htmlspecialchars($pseudo); // Protection contre les attaques XSS
echo $pseudo; // Affiche le pseudo sécurisé 

}

//________________________________________________________________________________________________________________________


if(isset($_POST['pseudo']) && !empty($_POST['pseudo'])) 
 // ou 
if (!empty($_POST['pseudo'])) {
    $pseudo = $_POST['pseudo'];
    echo "Hello " . $pseudo;

    setcookie('pseudo', $pseudo, time() + 365*24*3600); // Le cookie expire dans 1 an
} else {
    echo "Veuillez entrer un pseudo.";



}
//------------------------------------------------------------------------------------------------------------------

// session PHP

session_start(); // Démarre la session

session_destroy(); // Détruit la session   

if(isset($_SESSION['pseudo'])) {
    echo "Bienvenue, " . $_SESSION['pseudo'] . "!";
} else {
    echo "Session non définie.";
}

if(!empty($_POST['pseudo'])) {
    $_SESSION['pseudo'] = $_POST['pseudo']; // Stocke le pseudo dans la session
    echo "Session créée pour " . $_SESSION['pseudo'];
} else {
    echo "Veuillez entrer un pseudo pour créer une session.";
}















?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

  <table>
    
    <tr>
        <td> pseudo </td>
        <td><input type="text" name="pseudo"></td>
    </tr>
     

    <button type="submit">Se connecter </button>
  </table>

    <h2>Entrez votre pseudo </h2>

 <form method="post" action="Test.php">
    <table>
        <tr><tr>
            <td> pseudo </td>
            <td><input type="text" name="pseudo"></td>
    </table>

   <input type="hidden" name="pseudo" value="<?php echo htmlspecialchars($pseudo); ?>">
 </form>
 <?php

    if(!empty($_COOKIE['pseudo'])) {
        echo "<h2>Bienvenue, " . $_COOKIE['pseudo'] . "!</h2>";
    } else {
        echo "<h2>Cookie non défini.</h2>";
    }

 ?>

</body>
</html>