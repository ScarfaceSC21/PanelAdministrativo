<?php
    session_start();
    include('config/db.php');
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        $id = htmlspecialchars($_POST['id']);

        if (empty($id)) 
        {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'msg' => 'Falta el ID']);
            exit;
        } 

        $sql = "SELECT * FROM cuenta WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id); 
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) 
        {
            $fila = $resultado->fetch_assoc();
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'data' => $fila]);
            exit;
        }
        else
        {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'msg' => 'No se encontró el usuario']);
            exit;
        }

        $conn->close();
    }
?>