
<p>Secretaria</p>

<div class="cards-container">
    <div class="card-uno">
        <div class="card-header">
            Secretaria
        </div>
        <div class="card-body">
            <table border="1">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Contraseña</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Foto</th>
                        <th>Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $perfil = new secretariasC();
                    $perfil->VerPerfilSecretariaC();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>