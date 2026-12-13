<?php include_once("../../private/controladores/Controlador_CrearCuenta.php");


$error_mensaje = "";
$exito_mensaje = "";
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta | Gym Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --white: #ffffff;
            --text-muted: #a3aed0;
            --danger: #ee5d50;
            --bg-gradient: linear-gradient(135deg, #0b1437 0%, #111c44 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body {
            height: 100vh; width: 100%;
            background: var(--bg-gradient);
            display: flex; justify-content: center; align-items: center;
            position: relative; overflow: hidden;
        }

        body::before {
            content: ""; position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('recursos/pexels-fire-flintq8-1049543416-20418606.jpg');
            background-position: center; background-size: cover;
            opacity: 0.15; z-index: -1;
        }

        .auth-container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px) saturate(160%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%; max-width: 500px; padding: 40px;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            animation: fadeIn 0.6s ease-out;
        }
        
        .verify-mode { max-width: 420px; text-align: center; } /* Contenedor más estrecho para el paso 2 */

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .header { text-align: center; margin-bottom: 30px; }
        .logo-text { font-size: 1.5rem; font-weight: 800; color: var(--white); letter-spacing: -1px; }
        .logo-text span { color: var(--primary); }
        h2 { color: var(--white); font-size: 1.6rem; margin-top: 10px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full-width { grid-column: span 2; }
        .input-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 15px; }
        
        label { font-size: 0.75rem; color: var(--text-muted); font-weight: 600; margin-left: 5px; }
        input {
            width: 100%; padding: 12px 15px; border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05); color: var(--white);
            font-size: 0.9rem; outline: none; transition: 0.3s;
        }
        input:focus { border-color: var(--primary); background: rgba(255, 255, 255, 0.1); box-shadow: 0 0 15px rgba(67, 97, 238, 0.2); }

        /* Estilo especial para el input del PIN */
        input.pin-input {
            padding: 15px; border-radius: 15px;
            border: 2px dashed rgba(255, 255, 255, 0.3);
            text-align: center; letter-spacing: 5px; font-weight: 800; font-size: 1.5rem;
        }
        input.pin-input:focus { border-style: solid; }

        .btn-action {
            background: var(--primary); color: white; border: none;
            padding: 15px; border-radius: 15px; font-weight: 700;
            font-size: 1rem; cursor: pointer; transition: 0.3s;
            margin-top: 10px; width: 100%;
        }
        .btn-action:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3); filter: brightness(1.1); }

        .footer { margin-top: 25px; text-align: center; }
        a { text-decoration: none; color: var(--primary); font-weight: 600; font-size: 0.85rem; }
        .terms { font-size: 0.7rem; color: var(--text-muted); margin-top: 15px; line-height: 1.4; text-align: center; }
        
        .alert { background: rgba(238,93,80,0.15); color: var(--danger); padding: 12px; border-radius: 10px; border: 1px solid rgba(238,93,80,0.3); font-size: 0.85rem; font-weight: 600; margin-bottom: 20px; text-align: center; }
        
        /* Ocultar elementos lógicos */
        .hidden { display: none; }
    </style>
</head>
<body>

    <?php if (isset($_SESSION['registro_temp'])): ?>
        
        <!-- ========================================================================= -->
        <!-- PASO 2: PANTALLA DE VERIFICACIÓN DE PIN -->
        <!-- ========================================================================= -->
        <div class="auth-container verify-mode">
            <div style="font-size: 50px; margin-bottom: 10px;">✉️</div>
            <h2>Verifica tu Correo</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 30px; line-height: 1.5;">
                Hemos enviado un código de 6 dígitos a<br>
                <strong style="color:var(--white);"><?= htmlspecialchars($_SESSION['registro_temp']['email']) ?></strong>.
            </p>

            <?php if($error_mensaje): ?>
                <div class="alert"><?= $error_mensaje ?></div>
            <?php endif; ?>

            <form method="POST">
                <!-- Este campo oculto le dice al PHP que se está enviando el PIN -->
                <input type="hidden" name="verificar_pin" value="1">
                
                <input type="text" name="codigo_auth" class="pin-input" placeholder="000000" maxlength="6" autocomplete="off" required autofocus>
                
                <button type="submit" class="btn-action" style="margin-top: 25px;">Validar y Crear Cuenta</button>
            </form>

            <div style="margin-top: 30px;">
                <p style="color: var(--text-muted); margin-bottom: 5px; font-size: 0.8rem;">¿Te equivocaste de datos?</p>
                <!-- Al mandar reset=1 limpiamos la sesión (necesita ser capturado arriba, ver nota*) -->
                <a href="?reset=1">Regresar y corregir formulario</a>
            </div>
        </div>
        
        <?php 
        // *Nota: Pequeño script para limpiar la sesión si el usuario quiere volver
        if(isset($_GET['reset']) && $_GET['reset'] == '1') {
            unset($_SESSION['registro_temp']);
            header("Location: crear_cuenta.php");
            exit();
        }
        ?>

    <?php else: ?>

        <!-- ========================================================================= -->
        <!-- PASO 1: PANTALLA DE FORMULARIO DE REGISTRO -->
        <!-- ========================================================================= -->
        <div class="auth-container">
            <div class="header">
                <div class="logo-text">Gym<span>Control</span></div>
                <h2>Únete a nosotros</h2>
            </div>

            <?php if($error_mensaje): ?>
                <div class="alert"><?= $error_mensaje ?></div>
            <?php endif; ?>

            <form method="POST">
                <!-- Este campo oculto le dice al PHP que se está enviando el registro inicial -->
                <input type="hidden" name="registrar_usuario" value="1">

                <div class="form-grid">
                    <div class="input-group full-width">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre" placeholder="Ej. Luis Hernandez" required>
                    </div>

                    <div class="input-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="email" placeholder="luis@emailejemplo.com" required>
                    </div>

                    <div class="input-group">
                        <label>Teléfono (Opcional)</label>
                        <input type="tel" name="telefono" placeholder="33 1234 5678">
                    </div>

                    <div class="input-group">
                        <label>Contraseña</label>
                        <input type="password" name="pass1" placeholder="••••••••" required>
                    </div>

                    <div class="input-group">
                        <label>Confirmar</label>
                        <input type="password" name="pass2" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-action">Continuar al Paso 2</button>

                <p class="terms">
                    Al continuar, verificaremos tu correo electrónico para garantizar la seguridad de tu futura cuenta.
                </p>
            </form>

            <div class="footer">
                <p style="color: var(--text-muted); font-size: 0.85rem;">
                    ¿Ya tienes cuenta? <a href="index.php">Inicia Sesión</a>
                </p>
            </div>
        </div>

    <?php endif; ?>

</body>
</html>