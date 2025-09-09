<?php
// procesar_pedido.php

// 1. Configuración de la base de datos
$servidor = "localhost";
$usuario_db = "root";
$contrasena_db = "";
$nombre_db = "cr_helados_db";

// 2. Conexión a la base de datos
$conn = new mysqli($servidor, $usuario_db, $contrasena_db, $nombre_db);

if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}

// 3. Obtener los datos del carrito desde la solicitud POST
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['cart']) && is_array($data['cart'])) {
    $cart = $data['cart'];

    // 4. Preparar la sentencia SQL para insertar los datos
    $sql = "INSERT INTO pedidos (nombre, cantidad, tipo_entrega, metodo_pago, telefono, direccion, sabores) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // 5. Iterar sobre cada item del carrito y guardarlo en la DB
    foreach ($cart as $item) {
        $nombre = trim($conn->real_escape_string($item['nombre']));
        $cantidad = $item['cantidad'];
        $tipo_entrega = trim($conn->real_escape_string($item['tipo_entrega']));
        $metodo_pago = trim($conn->real_escape_string($item['metodo_pago']));
        $telefono = trim($conn->real_escape_string($item['telefono']));
        $direccion = ($tipo_entrega == "delivery") ? trim($conn->real_escape_string($item['direccion'])) : "";
        $sabores = implode(", ", $item['sabores']);
        
        // Vincular los parámetros y ejecutar
        $stmt->bind_param("sisssss", $nombre, $cantidad, $tipo_entrega, $metodo_pago, $telefono, $direccion, $sabores);
        
        if (!$stmt->execute()) {
            // Si hay un error, se puede manejar aquí
            echo "Error al guardar un pedido: " . $stmt->error;
            $stmt->close();
            $conn->close();
            exit();
        }
    }

    echo "¡Todos los pedidos del carrito se han guardado con éxito!";
    $stmt->close();

} else {
    echo "No se recibieron datos del carrito o el formato es incorrecto.";
}

$conn->close();
?>