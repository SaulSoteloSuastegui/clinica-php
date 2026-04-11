

<p>Consultorio</p>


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
            <th>Editar / Borrar</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $columna = null;
        $valor = null;

        $consultorios = new ConsultoriosC();
        $consultorios->VerConsultoriosC($columna, $valor);
        ?>
    </tbody>
</table>
        </div>
    </div>
</div>