<?php

$string = "Hello, World!";
$length = strlen($string);

//STRLEN() FONCTION NATIVE DE PHP QUI PERMET DE COMPTER LE NOMBRE DE CARACTERES D'UNE CHAINE DE CARACTERES
echo "La longueur de la chaîne est : " . $length($string) . " caractères.";



//STR REPLACE() FONCTION NATIVE DE PHP QUI PERMET DE REMPLACER UNE PARTIE D'UNE CHAINE DE CARACTERES PAR UNE AUTRE


// STRLOWER() FONCTION NATIVE DE PHP QUI PERMET DE METTRE UNE CHAINE DE CARACTERES EN MINUSCULES

echo strtolower(string: "BONJOUR TOUT LE MONDE");

//strtoupper() FONCTION NATIVE DE PHP QUI PERMET DE METTRE UNE CHAINE DE CARACTERES EN MAJUSCULES
echo strtoupper(string: "bonjour tout le monde");

//SUBSTR() FONCTION NATIVE DE PHP QUI PERMET DE RECUPERER UNE PARTIE D'UNE CHAINE DE CARACTERES

echo substr(string: "Bonjour tout le monde", start: 8, length: 4); // Affiche "tout" 



// LES FONCTION NATIVES EN MATHEMATIQUES

// abs() FONCTION NATIVE DE PHP QUI PERMET DE RECUPERER LA VALEUR ABSOLUE D'UN NOMBRE
echo abs(num: -5); // Affiche 5

// max() FONCTION NATIVE DE PHP QUI PERMET DE RECUPERER LE NOMBRE LE PLUS GRAND D'UNE LISTE DE NOMBRES
echo max(values: [3, 5, 1, 8, 2]); // Affiche 8 ;

// min() FONCTION NATIVE DE PHP QUI PERMET DE RECUPERER LE NOMBRE LE PLUS PETIT D'UNE LISTE DE NOMBRES
echo min(values: [3, 5, 1, 8, 2]); // Affiche 1 ;

// round() FONCTION NATIVE DE PHP QUI PERMET D'ARRONDIR UN NOMBRE A L'ENTIER LE PLUS PROCHE
echo round(num: 4.6); // Affiche 5

// rand() FONCTION NATIVE DE PHP QUI PERMET DE GENERER UN NOMBRE ALEATOIRE ENTRE 0 ET  RAND_MAX
echo rand(); // Affiche un nombre aléatoire entre 0 et RAND_MAX
echo rand(min: 1, max: 10); // Affiche un nombre aléatoire entre 1 et 10

// sqrt() FONCTION NATIVE DE PHP QUI PERMET DE CALCULER LA RACINE CARREE D'UN NOMBRE
echo sqrt(num: 16); // Affiche 4


// LES FONCTIONS SUR LES TABLEAUX

// count() FONCTION NATIVE DE PHP QUI PERMET DE COMPTER LE NOMBRE D'ELEMENTS D'UN TABLEAU
$array = [1, 2, 3, 4, 5];
$array = array("pomme", "banane", "orange");
echo count(value: $array); // Affiche 5

//arrays_flip() FONCTION NATIVE DE PHP QUI PERMET DE RENVERSER L'ORDRE DES ELEMENTS D'UN TABLEAU
$array = ["a" => 1, "b" => 2, "c" => 3];
$flippedArray = array_flip(array: $array);

print_r($flippedArray); // Affiche Array ( [1] => a [2] => b [3] => c )

// in_array() FONCTION NATIVE DE PHP QUI PERMET DE VERIFIER SI UNE VALEUR EXISTE DANS UN TABLEAU
$array = [1, 2, 3, 4, 5];

// array_key_exists() FONCTION NATIVE DE PHP QUI PERMET DE VERIFIER SI UNE CLE EXISTE DANS UN TABLEAU
$array = ["a" => 1, "b" => 2, "c" => 3];
if (array_key_exists(key: "b", array: $array)) {
    echo "La clé 'b' existe dans le tableau.";
} else {
    echo "La clé 'b' n'existe pas dans le tableau.";
}


//sport() FONCTION NATIVE DE PHP QUI PERMET DE TRIER UN TABLEAU DANS L'ORDRE CROISSANT
$array = [5, 2, 8, 1, 4];
sort(array: $array);
print_r($array); // Affiche Array ( [0] => 1 [1] => 2 [2] => 4 [3] => 5 [4] => 8 )



//INCLUDE() ET REQUIRE() FONCTION NATIVE DE PHP QUI PERMET D'INCLURE UN FICHIER DANS UN AUTRE FICHIER
include 'fonct_native.php'; // Inclut le fichier fonct_native.php


require 'fonct_native.php'; // Inclut le fichier fonct_native.php et génère une erreur fatale si le fichier n'existe pas

include_once 'fonct_native.php'; // Inclut le fichier fonct_native.php une seule fois

include 'fonct_native.php'; // Inclut le fichier fonct_native.php une seule fois




// upload.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
        die('Aucun fichier reçu ou erreur d’envoi.');
    }

    // Limite de taille (ex. 2 Mo)
    if ($_FILES['fichier']['size'] > 2 * 1024 * 1024) {
        die('Fichier trop volumineux (max 2 Mo).');
    }

    // Vérification du type MIME réel
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($_FILES['fichier']['tmp_name']);
    $mimesAutorises = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
    if (!isset($mimesAutorises[$mime])) {
        die('Type de fichier non autorisé.');
    }}

    // Chemin de destination
    $ext = $mimesAutorises[$mime];
    $nom = sprintf('%s.%s', bin2hex(random_bytes(8)), $ext);
    $dest = __DIR__ . '/uploads/' . $nom;

    if (!move_uploaded_file($_FILES['fichier']['tmp_name'], $dest)) {
        die('Échec du déplacement du fichier.');
    }

    echo 'Upload réussi : ' . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');


// lES CRITERES DE SELECTION DES FONCTIONS NATIVE DE PHP
  











?>
