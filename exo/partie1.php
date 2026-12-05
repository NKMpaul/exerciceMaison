<?php
// Cas 1
$a = 5;
$b = $a++;
/* Ma prédiction : $a = 5 , $b = 5
    A la ligne suivante si on décide de d'affiche $b , $b= 6;
    echo $a; : 5
    echo $b; : 6;
*/

// Cas 2
$c = 5;
$d = ++$c;
/* Ma prédiction : $c = 5 , $d = 6
    A la ligne suivante si on décide de d'affiche $d , $d = 6 encore ;
    echo $c; : 5
    echo $d; : 6
*/

// Cas 3
$e = 10;
$f = $e-- + 2;
/* Ma prédiction : $e = 10 , $f = 12
    A la ligne suivante si on décide de d'affiche $f , $f= 11;
    echo $e; : 10
    echo $f; : 11
*/

// Cas 4
$g = 3;
$h = --$g * 2;
/* Ma prédiction : $g = 3 , $h = 4
    A la ligne suivante si on décide de d'affiche $h , $h= 4;
    echo $g; : 3
    echo $h; : 4
*/

// Cas 5
$i = 1;
$i++; 
$i++; 
++$i; 
$j = $i--;
/* Ma prédiction : $i = 10 , $j = 12
    A la ligne suivante si on décide de d'affiche $i et $j;
    echo $i; : 1
    
    echo $i; : 1, Sauf a la prochaine ligne
    
    echo $i; : 2, sauf si on a une prochoine ligne pour afficher echo $i; $i= 3;
    
    echo $i; : 4 

    echo $j; : 4, sauf si on a une prochoine ligne $j= 3;
*/


$jour = 2;

$resp= match($jour){
    1=> "Lundi",
    2=> "Mardi",
    3=> "Mercredi",
    4=> "Jeudi",
    5=> "Vendredi",
    6=> "Samedi",
    7=> "Dimanche"
};
echo $resp;