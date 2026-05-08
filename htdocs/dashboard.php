<?php
    session_start();
    include('config/db.php');

    if (!isset($_SESSION['usuario'])) 
    {
        header("Location: index"); 
        exit;
    }
    
    $usuarios = [];

    if ($_SESSION['usuario'] === 'admin') 
    {
        $sql = "SELECT * FROM cuenta";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) 
        {
            while ($fila = $resultado->fetch_assoc()) 
            {
                $usuarios[] = $fila;
            }
        }

        $conn->close();
    }

?>

<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.1.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <!-- <link href="https://cdn.jsdelivr.net/npm/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" /> -->
        <link href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" >

    </head>

    <body class="container py-4">

        <div class="modal-header">
            <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h1>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin:0 0 0 57rem;" id="btn_logon">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </button>
        </div>
        

        <?php if ($_SESSION['usuario'] === 'admin'): ?>

            <div class="modal-header">
                <h4 class="mt-2">Usuarios</h4>
                <button class="btn btn-success" type="button" style="margin:0 3rem 0 3rem;" onclick="Reg()"><i class="fa-solid fa-user-plus"></i></button>
                <input type="text" id="search" onchange="Capturar()" >
            </div>


            <?php if (empty($usuarios)): ?>
                <div class="alert alert-warning">No hay usuarios registrados.</div>
            <?php else: ?>
                <table  class="table">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Usuario</th>
                        <!--    <th>Contraseña</th>         -->
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-body"></tbody>
                </table>               
                <div id="paginador" class="d-flex justify-content-center align-items-center gap-1 mt-3"></div>

                <div id="resultado"></div>

                <div class="modal opacity-75" tabindex="-1" id="exampleModal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editando usuario</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="cerrarModal()"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="name">Nombre:</label>
                                    <input type="text" class="form-control" id="modal_nombre">
                                    <div id="nombre_feedback" class="invalid-feedback"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="name">Usuario:</label>
                                    <input type="text" class="form-control" id="modal_usuario"> 
                                    <div id="user_feedback" class="invalid-feedback"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="name">Password:</label>
                                    <input type="text" class="form-control" id="modal_pass">
                                    <div id="password_feedback" class="invalid-feedback"></div>  
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="cerrarModal()">Cerrar</button>
                                <button type="button" class="btn btn-primary" id="btn_enviar">Guardar Cambios</button>
                            </div>
                        </div>
                    </div>
                </div> 

            <?php endif; ?>

        <?php else: ?>
            <p> Eres una mierda comun y corriente. Largate bola de mierda! </p>
        <?php endif; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.24/dist/sweetalert2.all.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/gridjs/dist/gridjs.umd.js"></script>
        <script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>
        <script src="scripts/dash.js"></script>

        <script>
            let paginaActual = 1;
let terminoActual = '';

function buscarUsuarios(termino, page = 1) {
    terminoActual = termino;
    paginaActual  = page;

    fetch('get_list.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ search: termino, page: page })
    })
    .then(res => res.json())
    .then(data => {
        const tbody = document.getElementById('tabla-body');

        if (data.status === 'success' && data.data.length > 0) {
            tbody.innerHTML = data.data.map(u => `
                <tr>
                    <td>${u.id}</td>
                    <td>${u.nombre}</td>
                    <td>${u.usuario}</td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm" title="Editar"
                            onclick="openModal('${u.id}', '${u.nombre}', '${u.usuario}')">
                            <i class="fa-solid fa-user-pen"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" title="Eliminar"
                            onclick="eliminarUsuario(${u.id})">
                            <i class="fa-solid fa-user-xmark"></i>
                        </button>
                    </td>
                </tr>
            `).join('');

            renderPaginador(data.page, data.totalPages);
        } else {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-muted">No se encontraron usuarios</td>
                </tr>`;
            document.getElementById('paginador').innerHTML = '';
        }
    })
    .catch(err => console.error('Error:', err));
}

function renderPaginador(paginaActual, totalPages) {
    const paginador = document.getElementById('paginador');

    if (totalPages <= 1) {
        paginador.innerHTML = '';
        return;
    }

    const btn = (label, page, disabled = false, active = false) => `
        <button class="btn btn-sm ${active ? 'btn-dark' : 'btn-outline-secondary'}"
            ${disabled ? 'disabled' : `onclick="buscarUsuarios('${terminoActual}', ${page})"`}>
            ${label}
        </button>`;

    let html = '';
    html += btn('&laquo;', 1,           paginaActual === 1);           // <<  primera
    html += btn('&lsaquo;', paginaActual - 1, paginaActual === 1);     // <   anterior

    // Números de página (máximo 5 visibles)
    const rango = 2;
    const inicio = Math.max(1, paginaActual - rango);
    const fin    = Math.min(totalPages, paginaActual + rango);

    if (inicio > 1) html += `<span class="px-1 align-self-center">…</span>`;

    for (let i = inicio; i <= fin; i++) {
        html += btn(i, i, false, i === paginaActual);
    }

    if (fin < totalPages) html += `<span class="px-1 align-self-center">…</span>`;

    html += btn('&rsaquo;', paginaActual + 1, paginaActual === totalPages);  // >  siguiente
    html += btn('&raquo;', totalPages,        paginaActual === totalPages);  // >> última

    paginador.innerHTML = html;
}

// Al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    buscarUsuarios('', 1);
});

// Filtrado en tiempo real
document.getElementById('search').addEventListener('input', (e) => {
    buscarUsuarios(e.target.value, 1); // siempre regresa a página 1 al buscar
});
        </script>

    </body>
</html>