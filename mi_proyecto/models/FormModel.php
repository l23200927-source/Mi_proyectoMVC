<?php
class FormModel {

    public function guardarDatos($nombre, $telefono, $mensaje, $fecha) {

        $archivo = "data/datos.txt";

        // Formato de guardado
        $contenido = "Nombre: $nombre | Teléfono: $telefono | Mensaje: $mensaje | Fecha: $fecha\n";

        // Guardar en archivo
        file_put_contents($archivo, $contenido, FILE_APPEND);
    }
}
?>