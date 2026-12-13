<?php

require_once('private/controladores/Controlador_Login.php');



$mensaje="";


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="styles/styles_loginform.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <section>
        <div class="form-container">
            <div class="logo-text">Gym <span>Managment</span></div>
            <h3>¡Bienvenido de nuevo!</h3>
            <p class="subtitle">Ingresa tus credenciales para acceder</p>
            
            <!-- Aquí imprimimos el estatus si existe -->
            <?php if(isset($estatus)) echo "<p style='color:#ee5d50; font-size:0.8rem; margin-bottom:15px;'>$estatus</p>"; ?>

            <form method="post" >


                <div class="input-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" required placeholder="ejemplo@correo.com" maxlength="100" minlength="3" value="">
                </div>

                <div class="input-group">
                    <label>Número de teléfono</label>
                    <input type="phone" name="telefono" required placeholder="5512345678" maxlength="100" minlength="3" value="">
                </div>

                <div class="input-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" required placeholder="••••••••" maxlength="150" minlength="5" value="">
                </div>

                <span style="color:white;"><?php echo $mensaje;?></span>

                <button type="submit">Iniciar Sesión</button>
            </form>

            <div class="footer-links">
                <a href="public/app/forgot_password.php">¿Olvidaste tu contraseña?</a>
                <a href="public/app/soporte.php">Contactar soporte técnico</a>
                <a href="public/app/crear_cuenta.php">Crear cuenta</a>
            </div>

        </div>
    </section>
    
</body>
</html>