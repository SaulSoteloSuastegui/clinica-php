<?php
class ConsultoriosC{

    //Ver consultorios
    public function VerConsultoriosC($columna, $valor){

        $tablaBD = "consultorios";

        $resultado = ConsultoriosM::VerConsultoriosM($tablaBD, $columna, $valor);

        // Recorrer el arreglo y mostrar cada fila
        $contador = 1;
        foreach($resultado as $consultorio) {
            echo '<tr>';
            echo '<td>' . $contador . '</td>';
            echo '<td>' . $consultorio["nombre"] . '</td>';
            echo '<td>
                    <button class="btn-editar" onclick="editarConsultorio(' . $consultorio["id"] . ')">✏️ Editar</button>
                    <button class="btn-borrar" onclick="borrarConsultorio(' . $consultorio["id"] . ')">🗑️ Borrar</button>
                  </td>';
            echo '</tr>';
            $contador++;
        }
    }
}
?>