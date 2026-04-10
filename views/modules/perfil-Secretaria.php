   <style>
  
    .cards-container-Secretaria{
        display: flex;
        justify-content: center;
        gap: 20px;
        align-items: stretch;
    }
    .card-uno-Secretaria{
        background-color: white;
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        width: 600px;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .card-header{
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding:10px;
    }
    .card-body{
        padding: 10px;
        flex:1;
    }
    .card-footer{
        border-top:1px solid #dee2e6;
        padding: 10px;
        background-color: #f8f9fa;
    }
    table{
        margin: 0 auto;
    }

</style>

<p>Secretaria</p>


   <div class="cards-container-Secretaria">
        <div class="card-uno-Secretaria">
            <div class="card-header">
                   Secretaria
            </div>
            <div class="card-body">
                 <table border="1">
                    <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Contrseña</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Foto</th>
                        <th>Editar</th>
                    </tr>
</thead>


<tbody>
    <?php
$perfil = new SecretariasC();
$perfil->VerPerfilSecretariaC();
    ?>
                    <tr>
                        <td>Alfreds Futterkiste</td>
                        <td>Maria Anders</td>
                        <td>Germany</td>
                        <td>Alfreds Futterkiste</td>
                        <td>Maria Anders</td>
                        <td>Germany</td>
                    </tr>
                    <tr>
                        <td>Centro comercial Moctezuma</td>
                        <td>Francisco Chang</td>
                        <td>Mexico</td>
                        <td>Alfreds Futterkiste</td>
                        <td>Maria Anders</td>
                        <td>Germany</td>
                    </tr>
</tbody>
                    </table>
            </div>
            <div class="card-footer">
            </div>
        </div>
    </div>
