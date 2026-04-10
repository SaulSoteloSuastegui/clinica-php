<?php

 class EnlacesM{
    public static function enlacesPaginasM($enlacesModel){

     if($enlacesModel == "perfil-Secretaria" ||
        $enlacesModel == "perfil-Doctor" ||
        $enlacesModel == "perfil-Paciente"){
       
        $enlace = "views/modules/".$_GET["action"].".php";
        
        return  $enlace;

        }else{
                 $enlace = "views/modules/seleccionar.php";//Por defecto
        }
      return $enlace;
    }
 }