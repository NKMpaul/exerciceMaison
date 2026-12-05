<?php
$phrase = " Bienvenue à l'IFIAG de Casablanca ";

// 1:

$propre = trim($phrase);
echo $propre."<br>";

//2:

 echo "la longueur est (strlen): ".strlen($propre)."<br>";
 //Ici il compte le nombre d'octet (36 caractère de octe 1 octet + 1 caractère à qui vaut 2 octet)

 echo "la longueur est (mb_strlen): ".mb_strlen($propre)."<br>";
  //Ici il compte le nombre de caractère y compris les caractères accentués son a 1 octet chacun

//3:

echo strtoupper($propre)."<br>";
// la fonction strtoupper change en majuscule seulement les caractères standards sans accent donc "à" n'est pas affecter
echo mb_strtoupper($propre)."<br>";
// la fonction mb_strtoupper change tout en  majuscule même lescaractères speciaux (accentué) , standards.

//4:

echo strtolower($propre)."<br>";

//5:
$propre1 = str_replace("Casablanca", "Rabat",$propre);
echo $propre1."<br>";

//6:
echo substr($propre, 0,9)."<br>";
/*Ici j'ai compté les caractère moi même il y a bien si une autre methode avc strpos($propre," "),
    il s'arretera au premier espace quand il va compter toute la chaine et m'afficher aussi Bienvenue
*/

//7:
$contains= str_contains($propre, "IFIAG");

$containsPosition= strpos($propre, "IFIAG");


var_dump($contains);
echo "<br>";

echo "il est à la position: $containsPosition<br>";


//8:

$starWith = str_starts_with($propre1, "Bienvenue");
var_dump($starWith);
echo "<br>";

$endWith= str_ends_with($propre1, "Rabat");
var_dump($endWith);
echo "<br>";

//9:

// $count = substr_count($propre, "a");
// echo $count; = 4
$count = substr_count($propre1, "a");
echo $count."<br>";



//10:

$laravel = ucwords("le parcours laravel commence");
echo $laravel."<br>";


//11:
$sepration = str_repeat("=-=-=-=-=-", 1);
echo $sepration."<br>";


//12:

$reverse= strrev("PHP 8.5");
echo$reverse;


