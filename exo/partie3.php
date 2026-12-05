<?php
//1:

$note= -2;
// 17, 14, 13.5, 10, 9.99, 25 et -2.

if($note < 0 || $note > 20){
    echo "Note Invalide";
}
else{
    if($note >= 16 && $note <= 20){
        echo "Très bien!";
    }
    elseif($note >= 14 && $note < 16){
        echo "Bien!";
    }
    elseif($note >= 12 && $note < 14){
        echo "Assez Bien!";
    }
    elseif($note >= 10 && $note < 12){
        echo "Passable";
    }
    else{
        echo "Ajourné!";
    }
}
echo "<br>";
//2:

 $heure = 18;
 //(int) date('H');
 echo $heure;

 if($heure >= 6 && $heure < 12){
    echo "Bonjour";
 }
 elseif($heure >= 12 && $heure <= 17){
    echo " Bon après-midi";
 }
 else{
    echo "Bonsoir";
 }
echo "<br>";

 //3:

  $code = " IFIAG2026 ";
// "IFIAG2026" "ifiag-20266"

  $codeTrim= trim($code);
  $codeMaj = strtoupper($codeTrim);
  $codeValide = $codeMaj;

  if(strlen($codeValide) === 10 && str_starts_with($codeValide, "IFIAG-")){
    echo "Code valide: $codeValide";
  }
  else{
    echo "Code invalide";
  }