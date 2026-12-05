<?php
    declare(strict_types=1);
    $prenom = " amina ";
    $nom = "el idrissi";
    $anneeNaissance = 2004;
    $email = " Amina.ElIdrissi@Gmail.com ";
    $ville = "casablanca";
    $motDePasse = "Ifiag2026";
    $numeroBadge = 41;

    $prenomPropre = ucfirst(trim($prenom));
    $nomPropre= strtoupper($nom);

    $intiale = substr($prenomPropre, 0,1).substr($nomPropre, 0,1);

    $identifiant =  str_replace(" ", "",substr(strtolower($prenomPropre), 0,1).strtolower($nomPropre)); 
    // ici avec le premiere fontion je dis remplace tout les espaces que tu trouvera par une chaine vide 
    //je retis d'abord la première lettre du prenom et je convertis en miniscule et enfin je convertis le nom en minuscule
    

    $age = date("Y") - $anneeNaissance;

    if($age < 18){
        $categorie= "Mineur";
    }
    elseif($age >= 18 && $age < 25){
        $categorie= "Jeune Adulte";
    }
    else{
        $categorie= "Adulte";
    }

    $emailPropre = strtolower(trim($email));

    $emailValide = str_contains($emailPropre, "@") && str_ends_with($emailPropre,".com");
    
    if($emailValide){
        $textEmail= "<span style= 'color: green'> Oui </span>";
    }
    else {
        $textEmail= "<span style= 'color: red'> Non </span>";
    }

    $positionAt= strpos($emailPropre,"@");

    $domain = substr($emailPropre, $positionAt + 1);
    // le + 1 c'est pour avancer d'une position parce que avec  je commence pile a @ et il est inclu;

    $villePropre = ucfirst($ville);

    if(strlen($motDePasse) < 8){
        $forcemotdepasse= "Faible";
    }
    elseif(strlen($motDePasse) <= 11){
        $forcemotdepasse= "Moyen";
    }
    else{
        $forcemotdepasse= "Fort";
    }

    // Pour verifier une chaine sans tenir compte de la casse il faut que les deux(la chaine rechercher et la chaine de comparaison) soit de la même casse

    if(str_contains(strtolower($motDePasse) , "ifiag")){
        $alert = "<span style= 'color: red'>Évitez le nom de l’école dans votre mot de passe</span>";
    }
    else{
        $alert = "";
    }

    $motDePasseMasquer= substr($motDePasse, 0, 1).str_repeat("*", max(0, strlen($motDePasse) - 1));
    // Ici max permet de ne jamais passer en dessous de 0 au cas ou le mot de passe est vide

    $numeroBadge++;

    $format = "IFIAG-". str_pad((string) $numeroBadge , 5 , "0" , STR_PAD_LEFT); 
    // J'ai pas bien compris ça monsieur : je sais 42 c'est 2 chiffre et pour que ça soit 5 
    //on a Ajouter 3 0 . mais c'est pas très claire
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        ul li{
            list-style: none;
            line-height: 2;
        }

        
    </style>
</head>
<body>    
    <h1><?=$prenomPropre." ".$nomPropre?></h1>

    <ul>
        <li>Initiale : <?=$intiale?></li>
        <li>Identifiant: <?=$identifiant?></li>
        <li>Âge et catégorie: <?="$age ans , $categorie"?></li>
        <li>Email: <?=$emailPropre?></li>
        <li>Email Valide : <?=$textEmail?></li>
        <li>Domain: <?=$domain?></li>
        <li>Ville: <?=$villePropre?></li>
        <li>Force mot de passe : <?= $forcemotdepasse ?></li>
        <li>Alert: <span style="color: green"><?= $alert ?></span></li>
        <li>Mot de passe Masquer : <?= $motDePasseMasquer ?></li>
        <li>Numero de badge: <?= $format ?> </li>
    </ul>
</body>
</html>