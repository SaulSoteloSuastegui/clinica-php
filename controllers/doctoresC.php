<?php

class DoctoresC{
    public function verDoctores(){
        $tablaDB = "doctores";

        $doctores = DoctoresM::verDoctoresM($tablaDB);

        foreach(  $doctores as $doctor){
            echo '<tr>';
            echo '<th>'.$doctor["id"].'</th>';
            echo '<th>'.$doctor["nombre"].'</th>';
            echo '<th>'.$doctor["foto"].'</th>';
            echo '<th>'.$doctor["consultorio"].'</th>';
            echo '<th>'.$doctor["usuario"].'</th>';
            echo '<th>'.$doctor["contraseña"].'</th>';
             echo '<td>
                    <button class="btn-editar" onclick="editarConsultorio(' . $doctor["id"] . ')">✏️ Editar</button>
                    <button class="btn-borrar" onclick="borrarConsultorio(' . $doctor["id"] . ')">🗑️ Borrar</button>
                  </td>';
            echo '</tr>';
        }
    }
}