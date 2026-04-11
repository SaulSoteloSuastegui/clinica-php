<?php
//require_once "ConexionBD.php";

class ConsultoriosM{

    //Ver consultorios
    static public function VerConsultoriosM($tablaBD, $columna, $valor){

        // Datos de ejemplo (cuando no uses BD)
        $consultorios = [
            [
                "id" => 1,
                "nombre" => "Cardiología"
            ],
            [
                "id" => 2,
                "nombre" => "Pediatría"
            ],
            [
                "id" => 3,
                "nombre" => "Ginecología"
            ],
            [
                "id" => 4,
                "nombre" => "Traumatología"
            ],
            [
                "id" => 5,
                "nombre" => "Neurología"
            ]
        ];

        return $consultorios;
    }
}
?>