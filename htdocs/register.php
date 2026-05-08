<?php
    session_start();
    include('config/db.php');

    if ($_SESSION['usuario'] !== 'admin')
    {
       header("Location: dashboard"); 
       exit;
    }
?>

<html>

    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Registrar</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>

        <h1 style="text-align:center">Registrar Usuario</h1>

        <form class="container px-4 text-center">
            <div class="row">

                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre">
                    <div id="nombre_feedback" class="invalid-feedback"></div>        
                </div>

                <div class="col-md-6">
                    <label for="user" class="form-label">Usuario:</label>
                    <input type="text" class="form-control" id="user">
                    <div id="user_feedback" class="invalid-feedback"></div>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Contraseña:</label>
                    <input type="password" class="form-control" id="password">
                    <div id="password_feedback" class="invalid-feedback"></div>
                </div>
                
                <div>
                    <div class="col-12" style="margin: 1rem;">
                        <button class="btn btn-success btn-lg" style="margin: 1rem" type="button" id="btn_enviar">Registrar</button>
                        <button class="btn btn-danger btn-lg" type="button" id="btn_regresar" >Regresar</button>
                    </div>
                </div>
            </div>     
        </form>

        <script src="scripts/registro.js"></script>
      
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>