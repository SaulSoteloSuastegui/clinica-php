<?php

//require_once "ConexionBD.php";

class SecretariasM extends ConexionBD{

	//Ver perfil secretaria
	static public function VerPerfilSecretariaM($tablaBD, $id){

		$pdo = ConexionBD::cBD()->prepare("SELECT usuario, clave, nombre, apellido, foto, rol, id FROM $tablaBD WHERE id = :id");

		$pdo -> bindParam(":id", $id, PDO::PARAM_INT);

		$pdo -> execute();

		return $pdo -> fetch();

		$pdo -> close();
		$pdo = null;

	}






}