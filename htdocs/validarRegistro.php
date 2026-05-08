<?php
    session_start();
    include('config/db.php');

    header('Content-Type: application/json');

    // Verificar autenticación y permisos
    if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'admin') 
    {
        echo json_encode(['status' => 'error', 'msg' => 'No autorizado']);
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") 
    {
        echo json_encode(['status' => 'error', 'msg' => 'Método no permitido']);
        exit;
    }

    $name     = trim($_POST['name']     ?? '');
    $user     = trim($_POST['user']     ?? '');
    $password =      $_POST['password'] ?? '';
    $action   = (int)($_POST['action']  ?? 0);  //  Castear a entero

    if ($action === 1) 
    {

        // 1. Validar campos vacíos
        if (empty($name) || empty($user) || empty($password)) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Faltan algunos datos']);
            exit;
        }

        // 2. Verificar si el usuario ya existe
        $sql  = "SELECT id FROM cuenta WHERE usuario = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Error interno del servidor']);
            exit;
        }

        $stmt->bind_param("s", $user);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Ya existe ese usuario']);
            exit;
        }
        $stmt->close(); // ✅ Cerrar antes de preparar otro

        // 3. Hashear contraseña
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // 4. Insertar usuario
        $sql  = "INSERT INTO cuenta (nombre, usuario, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if (!$stmt) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Error interno del servidor']);
            exit;
        }

        $stmt->bind_param("sss", $name, $user, $password);

        if ($stmt->execute()) 
        {
            echo json_encode(['status' => 'ok', 'msg' => 'Usuario registrado correctamente']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'No se pudo registrar el usuario']);
        }

        $stmt->close();

    } elseif ($action === 2) { // ✅ elseif, no else

        $id = (int)($_POST['id'] ?? 0); // ✅ Recibir el ID del usuario a editar

        // 1. Validar campos vacíos
        if (empty($name) || empty($user) || $id <= 0) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Faltan algunos datos']);
            exit;
        }

        // 2. Verificar que el usuario no esté duplicado (excluyendo al propio usuario)
        $sql  = "SELECT id FROM cuenta WHERE usuario = ? AND id != ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Error interno del servidor']);
            exit;
        }

        $stmt->bind_param("si", $user, $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'Ya existe ese usuario']);
            exit;
        }
        $stmt->close(); // ✅ Cerrar antes de preparar otro

        // 3. Si mandaron nueva contraseña, hashearla; si no, conservar la actual
        if (!empty($password)) 
        {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $sql  = "UPDATE cuenta SET nombre = ?, usuario = ?, password = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) 
            {
                echo json_encode(['status' => 'error', 'msg' => 'Error interno del servidor']);
                exit;
            }
            $stmt->bind_param("sssi", $name, $user, $password, $id);
        } 
        else 
        {
            // ✅ No tocar la contraseña si el campo viene vacío
            $sql  = "UPDATE cuenta SET nombre = ?, usuario = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) 
            {
                echo json_encode(['status' => 'error', 'msg' => 'Error interno del servidor']);
                exit;
            }
            $stmt->bind_param("ssi", $name, $user, $id);
        }

        if ($stmt->execute()) 
        {
            echo json_encode(['status' => 'ok', 'msg' => 'Usuario modificado correctamente']);
        } 
        else 
        {
            echo json_encode(['status' => 'error', 'msg' => 'No se pudo modificar el usuario']);
        }

        $stmt->close();

    } 
    elseif ($action === 3) 
    {

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) 
        {
            echo json_encode(['status' => 'error', 'msg' => 'ID inválido']);
            exit;
        }

        $sql  = "DELETE FROM cuenta WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) 
        {
            echo json_encode(['status' => 'ok', 'msg' => 'Usuario eliminado']);
        } 
        else 
        {
            echo json_encode(['status' => 'error', 'msg' => 'No se pudo eliminar']);
        }
        $stmt->close();
    }
    else 
    {
        echo json_encode(['status' => 'error', 'msg' => 'Acción no válida']);
    }

    $conn->close();
?>