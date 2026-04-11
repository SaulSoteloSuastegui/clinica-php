<?php
class secretariasC{
    
    //Ver perfil secretaria
    public function VerPerfilSecretariaC(){

        $tablaBD = "secretarias";
        $id = "id";

        $resultado = SecretariasM::VerPerfilSecretariaM($tablaBD, $id);

        // Recorrer el arreglo de usuarios y mostrar cada fila
        foreach($resultado as $usuario) {
            echo '<tr>';
            echo '<td>' . $usuario["Usuario"] . '</td>';
            echo '<td>' . $usuario["Contraseña"] . '</td>';
            echo '<td>' . $usuario["Nombre"] . '</td>';
            echo '<td>' . $usuario["Apellido"] . '</td>';
            echo '<td><img src="img/' . $usuario["Foto"] . '" width="50" height="50"></td>';
               echo '<td>
                    <button class="btn-editar" onclick="editarConsultorio(' . $usuario["id"] . ')">✏️ Editar</button>
                    <button class="btn-borrar" onclick="borrarConsultorio(' . $usuario["id"] . ')">🗑️ Borrar</button>
                  </td>';
            echo '</tr>';
        }
    }
}
?>