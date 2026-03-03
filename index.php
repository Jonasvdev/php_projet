<?php

echo"jonas";

// RESOLUTION D'UNE EQUATION DU SECOND DEGRE
// ax2 + bx + c = 0

function racine($a, $b, $c): string {
    $delta = $b * $b - 4 * $a * $c;
    if ($delta < 0) {
        return "Pas de solution réelle";
    } elseif ($delta == 0) {
        $x = -$b / (2 * $a);
        return "Une solution réelle: x = " . $x;
    } else {
        $x1 = (-$b - sqrt(num: $delta)) / (2 * $a);
        $x2 = (-$b + sqrt(num: $delta)) / (2 * $a);
        return "Deux solutions réelles: x1 = " . $x1 . ", x2 = " . $x2;
    } if  ($a == 0) {
        if ($b == 0) {
            return "Pas de solution";
        } else {
            $x = -$c / $b;
            return "Une solution réelle: x = " . $x;
        }

} else {
    return "Le coefficient 'a' ne peut pas être zéro dans une équation du second degré.";
}
}


echo racine(a: 1, b: -3, c: 2); // Affiche "Deux solutions réelles: x1 = 1, x2 = 2"
echo racine(a: 1, b: 2, c: 1); //



















































?>