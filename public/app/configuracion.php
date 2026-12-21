<?php include_once("../../private/controladores/ControladorSettings.php"); ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuraciones</title>
    <link rel="stylesheet" href="../../styles/style1.css?v=<?= time(); ?>">
</head>
<body>

<?php include("../components/navbar.php"); ?>

<main>
    <section>
        <?php include("../components/sidebar.php"); ?>
    </section>

<!-- ACTUALIZAR INFOR BASICA -->
    <section class="content" style="flex-direction: row; display:flex; gap:10px; ">
            <div class="card create-card" style="flex-direction:column; width: fit-content; height:fit-content;"><br>
                <h2>Mi Perfil de Administrador</h2>

                <form method="POST"  >
                    <input type="hidden" name="action" value="update_profile">

                   <br> <div ><span class="system-badge"  >ID: <?php echo htmlspecialchars($user_data['id']) ;?></span></div><br>


                    <div class="form-group">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($user_data['nombre']); ?>" placeholder="Tu nombre">
                    </div>

          

                    <div class="form-group">
                        <label>Télefono del propietario</label>
                        <input type="number" name="telefono" value="<?php echo htmlspecialchars($user_data['telefono']); ?>" maxlength="12">
                    </div>
                    <button type="submit" name="update_account"  class="btn-search">Guardar Perfil</button>
                </form><br>

                <span ><?php echo $mensaje; ?></span>
            </div>

<!-- ACTUALIZAR CONTRASEÑA -->

</main>
    
</body>
<script src="../../script.js" > 
    
</script>
</html>