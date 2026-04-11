<?php
//require_once "ConexionBD.php";

class SecretariasM {

    //Ver perfil secretaria
    static public function VerPerfilSecretariaM($tablaBD, $id){

        $usuarios = [
            [
				"id" => "1",
                "Usuario" => "juan123",
                "Contraseña" => "pass123",
                "Nombre" => "Juan",
                "Apellido" => "Pérez",
                "Foto" => "juan.jpg",
                "Editar" => false
            ],
            [
					"id" => "2",
                "Usuario" => "maria_89",
                "Contraseña" => "mariaSegura",
                "Nombre" => "María",
                "Apellido" => "Gómez",
                "Foto" => "maria.jpg",
                "Editar" => true
            ],
            [
					"id" => "3",
                "Usuario" => "carlos_dev",
                "Contraseña" => "dev2024",
                "Nombre" => "Carlos",
                "Apellido" => "López",
                "Foto" => "carlos.png",
                "Editar" => false
            ]
        ];

        return $usuarios;
    }
}
?>