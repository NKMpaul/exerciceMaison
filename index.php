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


