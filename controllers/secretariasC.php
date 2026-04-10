<?php

class secretariasC{
    	//Ver perfil secretaria
	public function VerPerfilSecretariaC(){

		$tablaBD = "secretarias";

		$id = "id";

		$resultado = SecretariasM::VerPerfilSecretariaM($tablaBD, $id);

		echo '<tr>
							
				<td>'.$resultado["usuario"].'</td>

				<td>'.$resultado["clave"].'</td>

				<td>'.$resultado["nombre"].'</td>

				<td>'.$resultado["apellido"].'</td>';

				echo '<td>1</td>';

				echo '<td>
						
					<a href="http://localhost/clinica/perfil-S/'.$resultado["id"].'">
						
						<button class="btn btn-success"><i class="fa fa-pencil"></i></button>

					</a>

				</td>

			</tr>';

	}

}