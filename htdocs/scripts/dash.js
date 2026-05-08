var btn_guardar = document.getElementById('btn_enviar');
var modalEl     = document.getElementById('exampleModal');
let bsModal = null;

document.addEventListener('DOMContentLoaded', function () 
{
    var modalEl = document.getElementById('exampleModal');
    bsModal = new bootstrap.Modal(modalEl);
});

btn_guardar.onclick = function () 
{
    const campoNombre   = document.getElementById('modal_nombre');
    const campoUser     = document.getElementById('modal_usuario');
    const campoPassword = document.getElementById('modal_pass');
    const name     = campoNombre.value.trim();
    const user     = campoUser.value.trim();
    const password = campoPassword.value.trim();

    // Validaciones
    if (name.length < 8 || name.length > 50) 
    {
        campoNombre.classList.add('is-invalid');
        document.getElementById('nombre_feedback').innerHTML = 'El nombre debe tener al menos 8 caracteres incluyendo el apellido.'; // ✅ Corregido
        campoNombre.focus();
        return;
    }
    
    campoNombre.classList.remove('is-invalid');
    campoNombre.classList.add('is-valid');
    document.getElementById('nombre_feedback').innerHTML = '';

    if (user.length < 5 || user.length > 40) 
    {
        campoUser.classList.add('is-invalid');
        document.getElementById('user_feedback').innerHTML = 'El usuario debe tener al menos 5 caracteres.';
        campoUser.focus();
        return;
    }
    
    campoUser.classList.remove('is-invalid');
    campoUser.classList.add('is-valid');
    document.getElementById('user_feedback').innerHTML = '';

    // Contraseña solo obligatoria si se escribe algo
    if (password.length > 0 && password.length < 8) 
    {
        campoPassword.classList.add('is-invalid');
        document.getElementById('password_feedback').innerHTML = 'La contraseña debe tener al menos 8 caracteres.';
        campoPassword.focus();
        return;
    }
    
    campoPassword.classList.remove('is-invalid');
    campoPassword.classList.add('is-valid');
    document.getElementById('password_feedback').innerHTML = '';

    const swalWithBootstrapButtons = Swal.mixin({
       customClass: 
       {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-secondary'
        },
            buttonsStyling: false
    });

    swalWithBootstrapButtons.fire({
        title: '¿Estás seguro?',
        text: 'Seguro que quieres modificar al usuario',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) 
        {
           editarUsuario(usuarioEditandoId, name, user, password); // Pasa el ID
        } 
        else if (result.dismiss === Swal.DismissReason.cancel) 
        {
            swalWithBootstrapButtons.fire({
                title: 'Cancelado',
                text: 'No se modificó el usuario',
                icon: 'error'
            });
        }
    });
}

btn_logon.onclick = function ()
{
    window.location.href = 'cerrar.php';
}

function editarUsuario(id, name, user, password) 
{
    fetch('validarRegistro.php', 
    {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ id, name, user, password, action: 2 }) // Incluye id
    })
    .then(response => response.json())
    .then(data => 
    {
        if (data.status === 'ok') 
        {
            Swal.fire({
                icon: 'success',
                title: 'Modificación Exitosa',
                text: 'Usuario modificado correctamente.'
            }).then(() => {
                window.location.href = 'dashboard.php';
            });
        } 
        else 
        {
            Swal.fire({ icon: 'error', title: 'Error', text: data.msg });
        }
    })
    .catch(() => 
    {
        Swal.fire({
        icon: 'error',
        title: 'Error de conexión',
        text: 'No se pudo conectar con el servidor.'
        });
    });
}

function openModal(id, nombre, usuario) 
{
    usuarioEditandoId = id; // Guardar ID globalmente

    // Limpiar clases de validación anteriores
    ['modal_nombre', 'modal_usuario', 'modal_pass'].forEach(field => 
    {
        const el = document.getElementById(field);
        el.classList.remove('is-valid', 'is-invalid');
    });

    document.getElementById('modal_nombre').value  = nombre;
    document.getElementById('modal_usuario').value = usuario;
    document.getElementById('modal_pass').value    = ''; // Nunca mostrar el hash

    bsModal.show(); // Bootstrap API
}        

function cerrarModal() 
{
   bsModal.hide(); // Bootstrap API
}

function eliminarUsuario(id) 
{
    Swal.fire({
        title: '¿Eliminar usuario?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        customClass: 
        {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-secondary'
        },
        buttonsStyling: false
    }).then((result) => 
    {
       if (result.isConfirmed) 
       {
            fetch('validarRegistro.php', 
            {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ id, action: 3 }) // action 3 = eliminar
            })
            .then(res => res.json())
            .then(data => 
            {
                if (data.status === 'ok') 
                {
                    Swal.fire('Eliminado', 'El usuario fue eliminado.', 'success')
                    .then(() => window.location.href = 'dashboard.php');
                } 
                else 
                {
                    Swal.fire('Error', data.msg, 'error');
                }
            });
        }
   });
}

function Reg() 
{
    window.location.href = 'register.php';
}
