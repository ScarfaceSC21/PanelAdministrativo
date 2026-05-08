var btn_send = document.getElementById('btn_enviar');
var btn_back = document.getElementById('btn_regresar');

btn_send.onclick = function capturarDatos() 
{
    const campoNombre   = document.getElementById('nombre');
    const campoUser     = document.getElementById('user');
    const campoPassword = document.getElementById('password');

    const name     = campoNombre.value.trim();
    const user     = campoUser.value.trim();
    const password = campoPassword.value.trim();

    // Validaciones con early return (sin anidación)
    if (name.length < 8 || name.length > 50) 
    {
        campoNombre.classList.add('is-invalid');
        document.getElementById('nombre_feedback').innerHTML = 'El nombre debe tener al menos 7 caracteres incluyendo el apellido.';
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

    if (password.length < 8) 
    {
        campoPassword.classList.add('is-invalid');
        document.getElementById('password_feedback').innerHTML = 'La contraseña debe tener al menos 8 caracteres.';
        campoPassword.focus();
        return;
    }
    
    campoPassword.classList.remove('is-invalid');
    campoPassword.classList.add('is-valid');
    document.getElementById('password_feedback').innerHTML = '';

    // Confirmación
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
        text: 'Seguro que quieres agregar al usuario',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) 
        {
            let action = 1;
            registroUsuario(name, user, password, action); // ✅ Pasar como parámetros
        } 
        else if (result.dismiss === Swal.DismissReason.cancel) 
        {
            swalWithBootstrapButtons.fire({
            title: 'Cancelado',
            text: 'No se agregó el usuario',
            icon: 'error'
            });
        }
    });
}

// Recibe los valores como parámetros, sin releer el DOM ni validar de nuevo
function registroUsuario(name, user, password, action) 
{
    fetch('validarRegistro.php', 
    {
        method: 'POST',
        headers: 
        {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({ name, user, password, action })
    })
    .then(response => response.json())
    .then(data => 
    {
        if (data.status === 'ok') 
        {
            Swal.fire({
                icon: 'success',
                title: 'Registro Exitoso',
                text: 'Usuario agregado correctamente.'
            }).then(() => {
                window.location.href = 'dashboard.php';
            });
        } 
        else 
        {
            Swal.fire({
            icon: 'error',
            title: 'Error',
            text: data.msg
            });
        }
    })
    .catch(error => 
    {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error de conexión',
            text: 'No se pudo conectar con el servidor.'
        });
    });
}

btn_back.onclick = function Regresar()
{
    window.location.href = 'dashboard.php'; 
}            
