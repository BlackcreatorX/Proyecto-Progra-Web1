<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario - Mejores juegos narrativos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <table border="1" width="100%">
        <thead>
            <tr>
                <th><a href="index.html">Inicio</a></th>
                <th><a href="galeria.html">Galería</a></th>
                <th><a href="formulario.php">Formulario</a></th>
                <th><a href="multimedia.html">Multimedia</a></th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td colspan="4" align="center">
                    <h2>Comparte tu opinión</h2>

                    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                        <h3>Datos recibidos:</h3>
                        <p><strong>Nombre:</strong> <?= htmlspecialchars($_POST["nombre"]) ?></p>
                        <p><strong>Edad:</strong> <?= htmlspecialchars($_POST["edad"]) ?></p>
                        <p><strong>Género:</strong> <?= htmlspecialchars($_POST["genero"]) ?></p>
                        <p><strong>Juego favorito:</strong> <?= htmlspecialchars($_POST["juego"]) ?></p>
                        <p><strong>Comentario:</strong> <?= htmlspecialchars($_POST["comentario"]) ?></p>
                    <?php else: ?>
                        <form method="POST">
                            <label for="nombre">Nombre:</label><br>
                            <input type="text" id="nombre" name="nombre" required><br><br>

                            <label for="edad">Edad:</label><br>
                            <input type="number" id="edad" name="edad" min="5" max="120" required><br><br>

                            <p>Género:</p>
                            <input type="radio" id="hombre" name="genero" value="Hombre" required>
                            <label for="hombre">Hombre</label><br>

                            <input type="radio" id="mujer" name="genero" value="Mujer" required>
                            <label for="mujer">Mujer</label><br>

                            <input type="radio" id="otro" name="genero" value="Otro" required>
                            <label for="otro">Otro</label><br><br>

                            <label for="juego">Juego narrativo favorito:</label><br>
                            <select id="juego" name="juego" required>
                                <option value="">-- Selecciona uno --</option>
                                <option value="The Last of Us Part I">The Last of Us Part I</option>
                                <option value="Life is Strange 2">Life is Strange 2</option>
                                <option value="Detroit Become Human">Detroit: Become Human</option>
                                <option value="Beyond Two Souls">Beyond: Two Souls</option>
                                <option value="Until Then">Until Then</option>
                                <option value="Clair Obscure Expedition 33">Clair Obscure Expedition 33</option>
                                <option value="Cyberpunk 2077">Cyberpunk 2077</option>
                            </select><br><br>

                            <label for="comentario">¿Por qué lo consideras especial?</label><br>
                            <textarea id="comentario" name="comentario" rows="4" cols="50" required></textarea><br><br>

                            <input type="submit" value="Enviar">
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
