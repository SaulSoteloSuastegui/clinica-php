<?php

include_once "models/enlaces.php";
class MvcController{

    public function plantilla(){
        include "views/template.php";
    }

    /*ENLACES PAGINAS CONTROLLER*/
    public function enlacesPaginaController(){
         
        $enlace = "views/modules/seleccionar.php";//Modulo por defecto
        
        if(isset($_GET["action"])){
           $enlace = $_GET["action"];
           $enlace = EnlacesM::enlacesPaginasM($enlace);
        }
          
   //  echo $enlace;
      include   $enlace;

    }

}