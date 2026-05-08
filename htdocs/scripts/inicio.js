var btn = document.getElementById('btn_enviar');

btn.onclick = function captuarDatos()
{
    let campoUser = document.getElementById('user');
    let campoPassword = document.getElementById('password');

    let user = document.getElementById('user').value;
    let password = document.getElementById('password').value;

    EnviarDatos(user, password);
                
}

function EnviarDatos(user, password)
{
    fetch('valida.php', 
    {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ user: user, password: password })
    })
    .then(response => 
    {
        // Si el servidor redirigió, la URL final será dashboard.php
        if (response.redirected) 
        {
            window.location.href = response.url; // navega a donde el servidor mandó
        } 
        else 
        {
            return response.json().then(data => 
            {
            console.log('Error: ' + data.msg);
            });
        }
    })
    .catch(error => console.error('Error:', error));
}    