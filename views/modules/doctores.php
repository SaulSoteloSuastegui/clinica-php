<p>doctores</p>

<div class="cards-container">
    <div class="card-uno">
        <div class="card-header">
            Consultorio
        </div>
        <div class="card-body">
       <table border="1">
    <thead>
        <tr>
            <th>Nº</th>
            <th>Nombre</th>
            <th>Foto</th>
            <th>Consultorio</th>
            <th>Usuario</th>
            <th>Contraseña</th>
            <th>Opciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $columna = null;
        $valor = null;

        $doctores = new DoctoresC();
        $doctores->VerDoctores($columna, $valor);
        ?>
    </tbody>
</table>
        </div>
    </div>
</div>