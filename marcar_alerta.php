<?php
require_once 'conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Marcar la alerta como atendida y registrar la fecha de atención
    $stmt = $pdo->prepare("UPDATE alertas_stock SET atendida = 1, fecha_atencion = NOW() WHERE id = ?");
    
    if ($stmt->execute([$id])) {
        header("Location: alertas.php?success=1&manual=1");
    } else {
        header("Location: alertas.php?error=1");
    }
    exit();
} else {
    header("Location: alertas.php");
    exit();
}