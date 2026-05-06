<?php
require_once "controllers/FormController.php";

$controller = new FormController();

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $controller->procesarFormulario();
} else {
    $controller->mostrarFormulario();
}
?>