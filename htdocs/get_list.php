<?php
    session_start();
    include('config/db.php');
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        $search  = trim($_POST['search'] ?? '');
        $page    = max(1, (int)($_POST['page'] ?? 1));
        $limit   = 10;
        $offset  = ($page - 1) * $limit;

        // Query para contar el total
        if ($search === '') {
            $sqlCount = "SELECT COUNT(*) as total FROM cuenta";
            $stmtCount = $conn->prepare($sqlCount);
        } else {
            $searchParam = '%' . $search . '%';
            $sqlCount = "SELECT COUNT(*) as total FROM cuenta WHERE nombre LIKE ?";
            $stmtCount = $conn->prepare($sqlCount);
            $stmtCount->bind_param("s", $searchParam);
        }
        $stmtCount->execute();
        $total = $stmtCount->get_result()->fetch_assoc()['total'];
        $totalPages = ceil($total / $limit);
        $stmtCount->close();

        // Query paginada
        if ($search === '') {
            $sql = "SELECT * FROM cuenta LIMIT ? OFFSET ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $limit, $offset);
        } else {
            $sql = "SELECT * FROM cuenta WHERE nombre LIKE ? LIMIT ? OFFSET ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sii", $searchParam, $limit, $offset);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        $filas = [];
        while ($fila = $resultado->fetch_assoc()) {
            $filas[] = $fila;
        }

        header('Content-Type: application/json');
        echo json_encode([
            'status'     => 'success',
            'data'       => $filas,
            'total'      => (int)$total,
            'page'       => $page,
            'totalPages' => (int)$totalPages
        ]);

        $stmt->close();
        $conn->close();
    }
?>