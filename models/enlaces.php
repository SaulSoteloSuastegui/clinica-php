<?php

 class EnlacesM{
    public static function enlacesPaginasM($enlacesModel){

     if($enlacesModel == "secretaria" ||
        $enlacesModel == "consultorio" ||
        $enlacesModel == "doctores"){
       
        $enlace = "views/modules/".$_GET["action"].".php";
        
        return  $enlace;

        }else{
                 $enlace = "views/modules/seleccionar.php";//Por defecto
        }
      return $enlace;
    }
 }