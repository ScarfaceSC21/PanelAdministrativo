<?php
    session_start();
    include('config/db.php');
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        $user     = htmlspecialchars($_POST['user']); 
        $password = htmlspecialchars($_POST['password']); 
        
        if (empty($user) || empty($password)) 
        {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'msg' => 'Faltan algunos datos']);
            exit;
        } 

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $sql = "SELECT * FROM cuenta WHERE usuario = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user, $password);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) 
        {
            $fila = $resultado->fetch_assoc();
            $_SESSION['usuario'] = $fila['usuario']; // guardar en sesión
            $conn->close();
            header("Location: dashboard");        // redirige el servidor
            exit;
        }
        else
        {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'msg' => 'Usuario o contraseña incorrectos']);
            exit;
        }
    }
?>