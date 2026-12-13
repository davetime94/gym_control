
<?php

require_once __DIR__ . '/../../private/controladores/Controlador_ForgotPassword.php';

?>
<!DOCTYPE html>
<html lang="es">




<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recuperar contraseña</title>

    <link rel="stylesheet" href="../../styles/style1.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<main style="display:flex;justify-content:center;align-items:center;height:100vh;">

    <div class="login-container">

        <div class="login-box">

            <div class="login-header">

                <div class="logo">
                    Gym <span>Management</span>
                </div>

                <h1>Recuperar contraseña</h1>

                <p>
                    Ingresa el correo y teléfono registrados para generar una contraseña temporal.
                </p>

            </div>

            <?php if(!empty($status_conexion)){ ?>
                <div class="badge <?= $status_conexion == 'Conexión establecida con éxito' ? 'success' : 'danger'; ?>" style="margin-bottom:15px;">
                    <?= $status_conexion ?>
                </div>
            <?php } ?>



            <form method="POST">

                <div class="input-group">
                    <label>Correo electrónico</label>

                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="ejemplo@correo.com">
                </div>

                <div class="input-group">
                    <label>Número telefónico</label>

                    <input
                        type="number"
                        name="telefono"
                        required
                        placeholder="3312345678">
                </div>

                <button type="submit" class="btn-login">
                    Enviar contraseña temporal
                </button>

            </form>

            <div class="login-footer">

                <a href="index.php">
                    ← Regresar al inicio de sesión
                </a>

            </div>

        </div>

    </div>

</main>

</body>
</html>