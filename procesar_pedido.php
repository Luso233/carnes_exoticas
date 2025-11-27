<?php
include 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $carrito = json_decode($_POST['carrito'], true);
    
    // Iniciar transacción
    $conn->begin_transaction();
    
    try {
        // 1. Insertar o obtener cliente
        $sql_cliente = "SELECT id_cliente FROM cliente WHERE email = ?";
        $stmt = $conn->prepare($sql_cliente);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $cliente = $result->fetch_assoc();
            $id_cliente = $cliente['id_cliente'];
        } else {
            $sql_insert_cliente = "INSERT INTO cliente (nombre, email, direccion) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql_insert_cliente);
            $stmt->bind_param("sss", $nombre, $email, $direccion);
            $stmt->execute();
            $id_cliente = $conn->insert_id;
        }
        
        // 2. Calcular total
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        
        // 3. Insertar pedido
        $sql_pedido = "INSERT INTO pedido (id_cliente, total) VALUES (?, ?)";
        $stmt = $conn->prepare($sql_pedido);
        $stmt->bind_param("id", $id_cliente, $total);
        $stmt->execute();
        $id_pedido = $conn->insert_id;
        
        // 4. Insertar detalles del pedido y actualizar stock
        foreach ($carrito as $item) {
            $sql_detalle = "INSERT INTO detalles_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql_detalle);
            $stmt->bind_param("iiid", $id_pedido, $item['id'], $item['cantidad'], $item['precio']);
            $stmt->execute();
            
            // Actualizar stock
            $sql_update_stock = "UPDATE producto SET stock = stock - ? WHERE id_producto = ?";
            $stmt = $conn->prepare($sql_update_stock);
            $stmt->bind_param("ii", $item['cantidad'], $item['id']);
            $stmt->execute();
        }
        
        // Confirmar transacción
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'pedido_id' => $id_pedido,
            'message' => 'Pedido procesado correctamente'
        ]);
        
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        $conn->rollback();
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
}
?>