<?php
include("partie/header.php");
include("fonction/fonction.php");


     $uri =$_SERVER['REQUEST_URI'];

     $url= match ($uri) {
        "/" => "views/home.php",
        "/contact" => "views/contact.php",
        default => (function (){
            http_response_code(404);
            return "views/404.php";
        })()
        };

     $page = require(getView( $url));
     // j'ai importé la fonction avec include. Pour gérer le cas de la page introuvable, 
// je ne savais pas comment ; je me suis appuyé sur les explications de l'IA. Je suis passé par une fonction anonyme qui exécute d'abord
//  http_response_code(404); et je retourne la page 404.php que j'ai créée.
// Pour afficher le nom de la page dans l'onglet,j'ai tout simplement utilisé la balise title 
    //  if($uri == ){
    //      require("views/home.php");
    //  }elseif($uri == "/contact"){
    //      require("views/contact.php");
    //  }
    //  else{
    //      echo "404 not found";
    //  }


     include("partie/footer.php");



     
    ?>


