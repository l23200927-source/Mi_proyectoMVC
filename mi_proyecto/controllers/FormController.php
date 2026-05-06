<?php
require_once "models/FormModel.php";

class FormController {

    // Mostrar formulario
    public function mostrarFormulario() {
        include "views/form.php";
    }

    // Procesar datos
    public function procesarFormulario() {

        // Recibir datos con POST
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $mensaje = $_POST['mensaje'];

        // Validación: mínimo 10 caracteres
        if (strlen($mensaje) < 10) {
            $error = "El mensaje debe tener mínimo 10 caracteres.";
            include "views/form.php";
            return;
        }

        // Crear modelo
        $modelo = new FormModel();

        // Guardar datos
        $fecha = date("Y-m-d H:i:s");
        $modelo->guardarDatos($nombre, $telefono, $mensaje, $fecha);

        // Enviar a vista resultado
        include "views/result.php";
    }
}
?>