<?php
require_once "controllers/controller.php";

require_once "controllers/secretariasC.php";
require_once "models/secretariasM.php";


require_once "controllers/consultoriosC.php";
require_once "models/consultoriosM.php";

require_once "controllers/doctoresC.php";
require_once "models/doctoresM.php";


$mvc = new MvcController();

$mvc->plantilla();

?>