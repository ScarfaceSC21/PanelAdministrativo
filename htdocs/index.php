<html>

    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Inicio de Sesion</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body>

        <h1 style="text-align:center">Inicio de Sesion</h1>

        <form class="container px-4 text-center">
            <div class="row">
                <div class="col-md-6 container px-4">
                    <label for="user" class="form-label">Usuario:</label>
                    <input type="text" class="form-control" id="user">
                    <div id="user_feedback" class="invalid-feedback"></div>        
                </div>                
            </div>

            <div class="row">
                <div class="col-md-6 container px-4">
                    <label for="password" class="form-label">Contraseña:</label>
                    <input type="password" class="form-control" id="password">
                    <div id="password_feedback" class="invalid-feedback"></div>
                </div>
            </div>
                   
            <div class="col-12" style="margin:2rem;">
                <button class="btn btn-primary btn-lg" type="button" id="btn_enviar">Iniciar Sesion</button>
            </div>
        </form>

        <script src="scripts/inicio.js">  </script>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>