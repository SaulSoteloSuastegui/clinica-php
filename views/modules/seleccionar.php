   <style>
  
    .cards-container{
        display: flex;
        justify-content: center;
        gap: 20px;
        align-items: stretch;
    }
    .card-uno{
        background-color: white;
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        width: 300px;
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

</style>
   
   <div class="cards-container">
              <div class="card-uno">
            <div class="card-header">
                    Secretaria
            </div>
            <div class="card-body">
                    Scretaria
            </div>
            <div class="card-footer">
               <button>  <a href="index.php?action=perfil-Secretaria">Secretaria</a></button>
            </div>
        </div>
          <div class="card-uno">
            <div class="card-header">
                    Doctor
            </div>
            <div class="card-body">
                   Doctor
            </div>
            <div class="card-footer">
               <button>  <a href="index.php?action=perfil-Doctor"> Doctor</a></button>
            </div>
        </div>

          <div class="card-uno">
            <div class="card-header">
                   Paciente
            </div>
            <div class="card-body">
                    Paciente
            </div>
            <div class="card-footer">
               <button>  <a href="index.php?action=perfil-Paciente"> Paciente</a></button>
            </div>
        </div>

 
    </div>