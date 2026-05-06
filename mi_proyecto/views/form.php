<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<div class="container">
    <h2>Formulario de Contacto</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">

        <input type="text" name="nombre" placeholder="Nombre" required>

        <!-- Campo teléfono -->
        <input type="text" name="telefono" placeholder="Teléfono" required>

        <textarea name="mensaje" placeholder="Mensaje" required></textarea>

        <button type="submit">Enviar</button>
    </form>
</div>

</body>
</html>