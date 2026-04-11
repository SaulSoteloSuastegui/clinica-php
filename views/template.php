<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    *{
        margin:0;
        padding: 0;
        box-sizing: border-box;
    }

    body{
        background-color: #f0f0f0;
        border: 1px solid red;
        padding: 20px;
    }

</style>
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

<body>


   <div class="cards-container">


 
    </div>
  <?php  
$mvc = new MvcController();
$mvc->enlacesPaginaController();

?>
</body>
</html>